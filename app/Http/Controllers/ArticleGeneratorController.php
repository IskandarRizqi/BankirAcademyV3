<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Keyword;
use App\Models\LokerModel;
use App\Services\SitemapService;
use App\Services\TelegramArticlePublisher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleGeneratorController extends Controller
{
    public function __construct(
        private SitemapService $sitemap,
        private TelegramArticlePublisher $telegramArticlePublisher
    ) {}

    public function index()
    {
        // Ambil data statistik dan daftar artikel
        $stats = [
            'total_artikel' => Article::count(),
            'total_keyword' => Article::distinct('keyword')->count(),
            'artikel_terbaru' => Article::latest()->first()?->created_at?->diffForHumans() ?? '-',
        ];

        $articles = Article::latest()->get();

        return view('articles.create', compact('articles', 'stats'));
    }

    public function apiDocumentation()
    {
        return view('docs.api-article');
    }

    public function apiIndex(): JsonResponse
    {
        // Mengambil artikel dengan status 1 dan mengurutkannya dari yang terbaru
        $articles = Article::where('status', 1)
            ->latest()
            ->paginate(10); // Bisa diganti ->get() jika tidak ingin memakai pagination

        return response()->json([
            'success' => true,
            'message' => 'Data artikel berhasil diambil',
            'data' => $articles,
        ], 200);
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'keyword' => 'required|string|max:255',
        ]);

        try {
            $response = Http::timeout(90)->post(config('services.n8n.webhook_url'), [
                'keyword' => $validated['keyword'],
            ]);

            if ($response->successful()) {
                return back()->with('success', 'Permintaan generate artikel berhasil dikirim ke n8n!');
            }

            return back()->with('error', 'Gagal memproses artikel dari n8n.');
        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke n8n error/timeout: '.$e->getMessage());
        }
    }

    public function publicIndex(Request $request)
    {
        // Menangkap input pencarian
        $search = $request->input('search');

        $articles = Article::where('status', 1)
            ->when($search, function ($query, $search) {
                // Gunakan closure agar orWhere tidak merusak kondisi status = 1
                return $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%")
                        ->orWhere('keyword', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString(); // Mempertahankan parameter URL (search) pada link pagination

        return view('frontend.pages.article.index', compact('articles'));
    }

    public function publicShow($slug)
    {
        $article = Article::where('status', 1)
            ->where('slug', $slug)
            ->firstOrFail();

        Article::whereKey($article->id)->increment('views');
        $article->refresh();

        // Prioritaskan artikel lain dengan keyword yang sama
        $relatedArticles = Article::where('status', 1)
            ->where('id', '!=', $article->id)
            ->where('keyword', $article->keyword)
            ->latest()
            ->take(4)
            ->get();

        // Jika artikel dengan keyword sama kurang dari 4, ambil artikel acak/terbaru lainnya
        if ($relatedArticles->count() < 4) {
            $additional = Article::where('status', 1)
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $relatedArticles->pluck('id'))
                ->latest()
                ->take(4 - $relatedArticles->count())
                ->get();

            $relatedArticles = $relatedArticles->merge($additional);
        }

        $relatedJobs = LokerModel::where('status', 1)
            ->whereDate('tanggal_awal', '<=', now())
            ->whereDate('tanggal_akhir', '>=', now())
            ->latest()
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles', 'relatedJobs'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        $relatedArticles = Article::where('status', 0)
            ->where('id', '!=', $article->id) // Hindari artikel yang sedang dibaca muncul di sidebar
            ->take(4)                         // Ambil 4 artikel saja
            ->get();
        $user = auth()->user();
        if (! $article->status) {
            $isAuthorized = $user && ($user->role == 0 || $user->email === 'cb@bankir.academy');

            if (! $isAuthorized) {
                return back();
            }
        }

        $relatedJobs = LokerModel::where('status', 1)
            ->whereDate('tanggal_awal', '<=', now())
            ->whereDate('tanggal_akhir', '>=', now())
            ->latest()
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles', 'relatedJobs'));
    }

    public function getNextKeyword()
    {
        // Ambil keyword yang artikelnya belum mencapai 5,
        // diurutkan dari yang belum pernah dipakai / paling lama tidak dipakai
        $keyword = Keyword::where('articles_count', '<', 5)
            ->where(function ($query) {
                // Hindari mengambil keyword yang baru saja digunakan hari ini jika ada keyword lain
                $query->whereNull('last_used_at')
                    ->orWhere('last_used_at', '<', now()->subHours(12));
            })
            ->inRandomOrder() // Acak dari kandidat yang tersedia
            ->first();

        // Fallback jika semua keyword baru saja digunakan < 12 jam lalu
        if (! $keyword) {
            $keyword = Keyword::where('articles_count', '<', 5)
                ->inRandomOrder()
                ->first();
        }

        if (! $keyword) {
            return response()->json([
                'status' => 'empty',
                'message' => 'Semua keyword sudah mencapai batas maksimal 5 artikel.',
            ], 404);
        }

        // Update last_used_at agar tidak terpilih langsung di eksekusi berikutnya
        $keyword->update([
            'last_used_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $keyword->id,
                'keyword' => $keyword->keyword,
                'articles_count' => $keyword->articles_count,
            ],
        ], 200);
    }

    public function storeFromN8n(Request $request)
    {
        $validated = $request->validate([
            'keyword_id' => 'nullable|integer',
            'keyword' => 'required|string',
            'title' => 'required|string',
            'content' => 'required',
            'meta_description' => 'required',
            'meta_keywords' => 'required',
            'slug' => 'required',
            'image_url' => 'nullable',
        ]);

        $image = $validated['image_url'] ?? null;
        $isDataUri = is_string($image) && Str::startsWith($image, 'data:');

        $article = Article::create([
            'keyword' => $validated['keyword'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'meta_description' => $validated['meta_description'],
            'meta_keywords' => $validated['meta_keywords'],
            'slug' => $validated['slug'],
            'status' => 1,
            'image_url' => $isDataUri ? null : $image,
            'image_base64' => $image,
        ]);

        $this->telegramArticlePublisher->sendPublishedArticle($article);

        // Keyword ID is optional; use the keyword text for tracking when it is omitted.
        $kw = ! empty($validated['keyword_id'])
            ? Keyword::find($validated['keyword_id'])
            : Keyword::where('keyword', $validated['keyword'])->first();

        if ($kw) {
            $newCount = $kw->articles_count + 1;

            $kw->update([
                'articles_count' => $newCount,
                'status' => ($newCount >= 5) ? 'completed' : 'processing',
                'used_at' => now(),
                'last_used_at' => now(),
            ]);
        }

        $this->regenerateSitemap();

        return response()->json([
            'status' => 'success',
            'message' => 'Artikel berhasil disimpan dan dipublikasikan otomatis',
            'data' => [
                'id' => $article->id,
                'slug' => $article->slug,
                'status' => 'published',
            ],
        ], 201);
    }

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    public function publish(Article $article)
    {
        $wasPublished = (int) $article->status === 1;
        $article->update(['status' => 1]);

        if (! $wasPublished) {
            $this->telegramArticlePublisher->sendPublishedArticle($article);
        }

        $this->regenerateSitemap();

        return back()->with('success', 'Artikel berhasil dipublikasikan!');
    }

    public function unpublish(Article $article)
    {
        $article->update(['status' => 0]);
        $this->regenerateSitemap();

        return back()->with('success', 'Artikel berhasil di-unpublish!');
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'keyword' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:articles,slug,'.$article->id,
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp', // Validasi file upload
        ]);

        // Opsi handling gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama di storage lokal jika sebelumnya tersimpan secara lokal
            if ($article->image_url && ! filter_var($article->image_url, FILTER_VALIDATE_URL)) {
                $oldPath = str_replace('/storage/', '', $article->image_url);
                Storage::disk('public')->delete($oldPath);
            }

            // Simpan gambar baru ke storage/app/public/articles
            $path = $request->file('image')->store('articles', 'public');
            $validated['image_url'] = Storage::url($path); // Output: /storage/articles/filename.jpg
            $validated['image_base64'] = null;
        }

        $article->update($validated);

        if ((int) $article->status === 1) {
            $this->regenerateSitemap();
        }

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function upload(Request $request)
    {
        // 1. Validasi request
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp', // maks 5MB
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // 2. Buat nama file acak sepanjang 40 karakter (contoh: fLxLfGU12qjjntZSfsONadLzN4KBBzsurYPGBDdU.jpg)
            $extension = $file->getClientOriginalExtension();
            $filename = Str::random(40).'.'.$extension;

            // 3. Simpan file ke storage/app/public/articles/
            $file->storeAs('public/articles', $filename);

            // 4. Return path relatif sesuai format yang Anda minta
            $imageUrl = '/storage/articles/'.$filename;

            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully',
                'image_url' => $imageUrl,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'No image provided',
        ], 400);
    }

    public function exportPdf(Article $article)
    {
        $pdf = Pdf::loadView('articles.pdf_single', compact('article'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Artikel-'.$article->slug.'.pdf');
    }

    public function exportAllPdf()
    {
        $articles = Article::latest()->get();

        $pdf = Pdf::loadView('articles.pdf_all', compact('articles'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Daftar-Semua-Artikel-'.date('Y-m-d').'.pdf');
    }

    public function destroy(Article $article)
    {
        $wasPublished = (int) $article->status === 1;
        $article->delete();

        if ($wasPublished) {
            $this->regenerateSitemap();
        }

        return back()->with('success', 'Artikel berhasil dihapus!');
    }

    private function regenerateSitemap(): void
    {
        try {
            $this->sitemap->generate();
        } catch (\Throwable $exception) {
            Log::error('Gagal memperbarui sitemap artikel.', [
                'exception' => $exception,
            ]);
        }
    }
}

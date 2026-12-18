<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\LokerModel;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('frontend.information.index', array_merge($request->query(), ['tab' => 'news']));
    }

    public function activities(Request $request)
    {
        return redirect()->route('frontend.information.index', array_merge($request->query(), ['tab' => 'activities']));
    }

    public function information(Request $request)
    {
        $tabs = [
            'all' => ['label' => 'Semua', 'category' => null],
            'news' => ['label' => 'Berita', 'category' => News::CATEGORY_NEWS],
            'activities' => ['label' => 'Galeri Kegiatan', 'category' => News::CATEGORY_ACTIVITY],
        ];
        $activeTab = $request->input('tab', 'all');
        $activeTab = is_string($activeTab) ? $activeTab : 'all';
        $activeTab = array_key_exists($activeTab, $tabs) ? $activeTab : 'all';
        $category = $tabs[$activeTab]['category'];

        $news = News::published()
            ->when($category !== null, fn($query) => $query->category($category))
            ->with('bannerImages')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $categoryLabel = 'Informasi';
        $listingRoute = 'frontend.information.index';
        $detailRoute = 'frontend.information.show';

        return view('news.index', compact('news', 'category', 'categoryLabel', 'listingRoute', 'detailRoute', 'tabs', 'activeTab'));
    }

    public function show(string $slug)
    {
        return $this->showByCategory($slug, News::CATEGORY_NEWS);
    }

    public function activity(string $slug)
    {
        return $this->showByCategory($slug, News::CATEGORY_ACTIVITY);
    }

    public function informationShow(string $slug)
    {
        $content = News::published()->where('slug', $slug)->firstOrFail();
        $tab = $content->category === News::CATEGORY_ACTIVITY ? 'activities' : 'news';

        return $this->showByCategory(
            $slug,
            $content->category,
            'frontend.information.index',
            'frontend.information.show',
            ['tab' => $tab],
        );
    }

    private function showByCategory(
        string $slug,
        string $category,
        ?string $listingRoute = null,
        ?string $detailRoute = null,
        array $listingParameters = [],
    )
    {
        $news = News::published()->category($category)->with('bannerImages')->where('slug', $slug)->firstOrFail();
        News::whereKey($news->id)->increment('views');
        $news->refresh();
        $news->load('bannerImages');

        $relatedNews = News::published()->category($category)
            ->with('bannerImages')
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->take(3)
            ->get();
        $relatedArticles = Article::where('status', 1)->latest()->take(3)->get();
        $relatedJobs = LokerModel::where('status', 1)
            ->whereDate('tanggal_awal', '<=', now())
            ->whereDate('tanggal_akhir', '>=', now())
            ->latest()
            ->take(3)
            ->get();

        $isActivity = $category === News::CATEGORY_ACTIVITY;
        $categoryLabel = $isActivity ? 'Galeri Kegiatan' : 'Berita';
        $listingRoute ??= $isActivity ? 'frontend.activities.index' : 'frontend.news.index';
        $detailRoute ??= $isActivity ? 'frontend.activities.show' : 'frontend.news.show';

        return view('news.show', compact('news', 'relatedNews', 'relatedArticles', 'relatedJobs', 'categoryLabel', 'listingRoute', 'detailRoute', 'listingParameters'));
    }
}

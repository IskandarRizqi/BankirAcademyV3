<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi API Artikel Otomatis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html {
            scroll-behavior: smooth;
        }

        pre {
            tab-size: 2;
        }
    </style>
</head>

<body class="bg-[#f6f8fb] text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">
        <aside class="border-b border-slate-800 bg-[#101827] text-slate-300 lg:fixed lg:inset-y-0 lg:w-72 lg:border-b-0">
            <div class="flex items-center gap-3 border-b border-white/10 px-6 py-5">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-cyan-400 text-sm font-black text-slate-950">A</span>
                <div>
                    <p class="text-sm font-bold tracking-wide text-white">Bankir Academy</p>
                    <p class="text-xs text-slate-400">API reference</p>
                </div>
            </div>

            <nav class="flex gap-2 overflow-x-auto px-4 py-4 text-sm lg:block lg:space-y-7 lg:overflow-visible">
                <div class="min-w-max">
                    <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[.18em] text-slate-500">Artikel otomatis</p>
                    <a href="#overview" class="block rounded-lg bg-white/10 px-3 py-2 font-medium text-white">Ringkasan alur</a>
                    <a href="#keyword" class="mt-1 block rounded-lg px-3 py-2 hover:bg-white/10 hover:text-white">1. Ambil keyword</a>
                    <a href="#image" class="mt-1 block rounded-lg px-3 py-2 hover:bg-white/10 hover:text-white">2. Upload gambar</a>
                    <a href="#store" class="mt-1 block rounded-lg px-3 py-2 hover:bg-white/10 hover:text-white">3. Simpan artikel</a>
                </div>
                <div class="min-w-max">
                    <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-[.18em] text-slate-500">Referensi</p>
                    <a href="#fields" class="block rounded-lg px-3 py-2 hover:bg-white/10 hover:text-white">Field request</a>
                    <a href="#responses" class="mt-1 block rounded-lg px-3 py-2 hover:bg-white/10 hover:text-white">Response & error</a>
                    <a href="#checklist" class="mt-1 block rounded-lg px-3 py-2 hover:bg-white/10 hover:text-white">Checklist integrasi</a>
                </div>
            </nav>
        </aside>

        <main class="w-full px-5 py-8 sm:px-8 lg:ml-72 lg:max-w-6xl lg:px-14 lg:py-12">
            <header id="overview" class="mb-10 border-b border-slate-200 pb-10">
                <div class="mb-5 flex flex-wrap items-center gap-2 text-xs font-semibold uppercase tracking-[.16em] text-cyan-700">
                    <span class="rounded-full bg-cyan-100 px-3 py-1">Internal API</span>
                    <span class="text-slate-400">v1 - n8n / automation</span>
                </div>
                <h1 class="max-w-3xl text-3xl font-black tracking-tight text-slate-950 sm:text-5xl">Posting artikel otomatis</h1>
                <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">Panduan untuk menghubungkan workflow n8n atau aplikasi lain dengan API Bankir Academy untuk memilih keyword, mengunggah gambar, dan menyimpan artikel secara otomatis.</p>

                <div class="mt-7 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Base URL</p>
                        <code class="mt-2 block break-all text-sm font-semibold text-slate-900">{{ url('/api') }}</code>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Format</p>
                        <p class="mt-2 text-sm font-semibold text-slate-900">JSON / multipart</p>
                    </div>
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Status awal</p>
                        <p class="mt-2 text-sm font-semibold text-amber-950">Published otomatis</p>
                    </div>
                </div>
            </header>

            <section class="mb-12 rounded-2xl border border-cyan-200 bg-cyan-50 p-5 sm:p-6">
                <div class="flex gap-3">
                    <div class="mt-0.5 text-xl text-cyan-700">i</div>
                    <div>
                        <h2 class="font-bold text-cyan-950">Urutan workflow yang disarankan</h2>
                        <p class="mt-1 text-sm leading-6 text-cyan-900">Jalankan endpoint secara berurutan. Simpan nilai <code class="rounded bg-white/70 px-1">keyword</code> dari langkah pertama untuk dikirim pada langkah terakhir. <code class="rounded bg-white/70 px-1">keyword_id</code> tidak wajib.</p>
                        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs font-bold text-cyan-950">
                            <span class="rounded-lg bg-white px-3 py-2 shadow-sm">GET keyword</span>
                            <span class="text-cyan-500">&rarr;</span>
                            <span class="rounded-lg bg-white px-3 py-2 shadow-sm">POST gambar (opsional)</span>
                            <span class="text-cyan-500">&rarr;</span>
                            <span class="rounded-lg bg-white px-3 py-2 shadow-sm">POST artikel</span>
                        </div>
                    </div>
                </div>
            </section>

            <section id="keyword" class="mb-12 scroll-mt-6">
                <div class="mb-4 flex items-start gap-3">
                    <span class="rounded-md bg-blue-100 px-2 py-1 text-xs font-black text-blue-700">01</span>
                    <div>
                        <h2 class="text-2xl font-black text-slate-950">Ambil keyword berikutnya</h2>
                        <p class="mt-1 text-sm text-slate-600">Endpoint memilih keyword yang belum mencapai batas lima artikel.</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-md bg-blue-600 px-2.5 py-1 text-xs font-black text-white">GET</span>
                        <code class="text-sm font-bold text-slate-800">/api/keywords/next</code>
                    </div>
                    <pre class="mt-5 overflow-x-auto rounded-xl bg-[#111827] p-5 text-sm leading-6 text-cyan-300"><code>curl -X GET "{{ url('/api/keywords/next') }}" \
  -H "Accept: application/json"</code></pre>
                    <div class="mt-5 grid gap-4 md:grid-cols-2">
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">200 - tersedia</p>
                            <pre class="overflow-x-auto rounded-xl bg-slate-900 p-4 text-xs leading-5 text-emerald-300"><code>{
  "status": "success",
  "data": {
    "id": 12,
    "keyword": "Tips interview bank",
    "articles_count": 2
  }
}</code></pre>
                        </div>
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">404 - keyword habis</p>
                            <pre class="overflow-x-auto rounded-xl bg-slate-900 p-4 text-xs leading-5 text-amber-300"><code>{
  "status": "empty",
  "message": "Semua keyword sudah mencapai batas maksimal 5 artikel."
}</code></pre>
                        </div>
                    </div>
                </div>
            </section>

            <section id="image" class="mb-12 scroll-mt-6">
                <div class="mb-4 flex items-start gap-3">
                    <span class="rounded-md bg-violet-100 px-2 py-1 text-xs font-black text-violet-700">02</span>
                    <div>
                        <h2 class="text-2xl font-black text-slate-950">Upload gambar artikel <span class="text-base font-medium text-slate-400">opsional</span></h2>
                        <p class="mt-1 text-sm text-slate-600">Kirim file gambar. Gunakan nilai <code>image_url</code> dari response pada request simpan artikel.</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-md bg-violet-600 px-2.5 py-1 text-xs font-black text-white">POST</span>
                        <code class="text-sm font-bold text-slate-800">/api/upload-article-image</code>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-500">multipart/form-data</span>
                    </div>
                    <pre class="mt-5 overflow-x-auto rounded-xl bg-[#111827] p-5 text-sm leading-6 text-violet-300"><code>curl -X POST "{{ url('/api/upload-article-image') }}" \
  -H "Accept: application/json" \
  -H "X-Scraper-Api-Key: article_live_your_api_key" \
  -F "image=@./artikel.jpg"</code></pre>
                    <div class="mt-5 grid gap-4 md:grid-cols-2">
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">Field</p>
                            <div class="rounded-xl border border-slate-200 p-4 text-sm">
                                <div class="flex justify-between gap-4"><code class="font-bold">image</code><span class="text-slate-500">required - jpeg/png/jpg/webp</span></div>
                            </div>
                        </div>
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-400">200 - berhasil</p>
                            <pre class="overflow-x-auto rounded-xl bg-slate-900 p-4 text-xs leading-5 text-emerald-300"><code>{
  "success": true,
  "image_url": "/storage/articles/abc.jpg"
}</code></pre>
                        </div>
                    </div>
                </div>
            </section>

            <section id="store" class="mb-12 scroll-mt-6">
                <div class="mb-4 flex items-start gap-3">
                    <span class="rounded-md bg-emerald-100 px-2 py-1 text-xs font-black text-emerald-700">03</span>
                    <div>
                        <h2 class="text-2xl font-black text-slate-950">Simpan artikel dari n8n</h2>
                        <p class="mt-1 text-sm text-slate-600">Artikel langsung berstatus published dan masuk sitemap setelah request berhasil.</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-md bg-emerald-600 px-2.5 py-1 text-xs font-black text-white">POST</span>
                        <code class="text-sm font-bold text-slate-800">/api/articles/store-n8n</code>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-500">application/json</span>
                    </div>
                    <pre class="mt-5 overflow-x-auto rounded-xl bg-[#111827] p-5 text-sm leading-6 text-emerald-300"><code>curl -X POST "{{ url('/api/articles/store-n8n') }}" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "X-Scraper-Api-Key: your_api_key" \
  -d '{
    "keyword": "Tips interview bank",
    "title": "7 Tips Interview Bank untuk Calon Bankir",
    "content": "&lt;h2&gt;Persiapan interview&lt;/h2&gt;&lt;p&gt;...&lt;/p&gt;",
    "meta_description": "Panduan praktis mempersiapkan interview bank.",
    "meta_keywords": "interview bank, calon bankir",
    "slug": "tips-interview-bank-calon-bankir",
    "image_url": "/storage/articles/abc.jpg"
  }'</code></pre>
                    <div class="mt-5 rounded-xl bg-emerald-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">201 - berhasil</p>
                        <pre class="mt-2 overflow-x-auto text-xs leading-5 text-emerald-950"><code>{
  "status": "success",
  "message": "Artikel berhasil disimpan ke Database Laravel"
}</code></pre>
                    </div>
                </div>
            </section>

            <section id="fields" class="mb-12 scroll-mt-6">
                <div class="mb-4">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-cyan-700">Request reference</p>
                    <h2 class="mt-1 text-2xl font-black text-slate-950">Field pada endpoint simpan artikel</h2>
                </div>
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px] text-left text-sm">
                            <thead class="bg-slate-900 text-xs uppercase tracking-wider text-slate-300">
                                <tr><th class="px-5 py-4">Field</th><th class="px-5 py-4">Tipe</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Keterangan</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr><td class="px-5 py-4 font-mono font-bold">keyword_id</td><td class="px-5 py-4 text-slate-500">integer</td><td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-bold text-slate-600">opsional</span></td><td class="px-5 py-4 text-slate-600">Tidak perlu dikirim. Jika dikosongkan, sistem mencari keyword berdasarkan field <code>keyword</code>.</td></tr>
                                <tr><td class="px-5 py-4 font-mono font-bold">keyword</td><td class="px-5 py-4 text-slate-500">string</td><td class="px-5 py-4"><span class="rounded-full bg-red-100 px-2 py-1 text-xs font-bold text-red-700">wajib</span></td><td class="px-5 py-4 text-slate-600">Keyword utama artikel.</td></tr>
                                <tr><td class="px-5 py-4 font-mono font-bold">title</td><td class="px-5 py-4 text-slate-500">string</td><td class="px-5 py-4"><span class="rounded-full bg-red-100 px-2 py-1 text-xs font-bold text-red-700">wajib</span></td><td class="px-5 py-4 text-slate-600">Judul artikel.</td></tr>
                                <tr><td class="px-5 py-4 font-mono font-bold">content</td><td class="px-5 py-4 text-slate-500">string / HTML</td><td class="px-5 py-4"><span class="rounded-full bg-red-100 px-2 py-1 text-xs font-bold text-red-700">wajib</span></td><td class="px-5 py-4 text-slate-600">Isi artikel. HTML diperbolehkan sesuai output generator.</td></tr>
                                <tr><td class="px-5 py-4 font-mono font-bold">meta_description</td><td class="px-5 py-4 text-slate-500">string</td><td class="px-5 py-4"><span class="rounded-full bg-red-100 px-2 py-1 text-xs font-bold text-red-700">wajib</span></td><td class="px-5 py-4 text-slate-600">Deskripsi SEO artikel.</td></tr>
                                <tr><td class="px-5 py-4 font-mono font-bold">meta_keywords</td><td class="px-5 py-4 text-slate-500">string</td><td class="px-5 py-4"><span class="rounded-full bg-red-100 px-2 py-1 text-xs font-bold text-red-700">wajib</span></td><td class="px-5 py-4 text-slate-600">Daftar keyword SEO, biasanya dipisahkan koma.</td></tr>
                                <tr><td class="px-5 py-4 font-mono font-bold">slug</td><td class="px-5 py-4 text-slate-500">string</td><td class="px-5 py-4"><span class="rounded-full bg-red-100 px-2 py-1 text-xs font-bold text-red-700">wajib</span></td><td class="px-5 py-4 text-slate-600">Slug URL artikel.</td></tr>
                                <tr><td class="px-5 py-4 font-mono font-bold">image_url</td><td class="px-5 py-4 text-slate-500">string / data URI</td><td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-bold text-slate-600">opsional</span></td><td class="px-5 py-4 text-slate-600">URL hasil upload atau data URI gambar. Boleh null.</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="responses" class="mb-12 scroll-mt-6">
                <div class="mb-4">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-cyan-700">Troubleshooting</p>
                    <h2 class="mt-1 text-2xl font-black text-slate-950">Response & error umum</h2>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5"><span class="text-xs font-black text-emerald-700">201 CREATED</span><p class="mt-2 text-sm leading-6 text-emerald-950">Artikel langsung tersimpan sebagai published dan masuk sitemap.</p></div>
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5"><span class="text-xs font-black text-amber-700">404 NOT FOUND</span><p class="mt-2 text-sm leading-6 text-amber-950">Tidak ada keyword yang tersedia pada endpoint <code>/keywords/next</code>.</p></div>
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-5"><span class="text-xs font-black text-red-700">422 UNPROCESSABLE</span><p class="mt-2 text-sm leading-6 text-red-950">Salah satu field wajib kosong atau payload bukan JSON yang valid.</p></div>
                </div>
            </section>

            <section id="checklist" class="rounded-2xl bg-[#101827] p-6 text-white shadow-xl sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[.16em] text-cyan-300">Sebelum go-live</p>
                <h2 class="mt-2 text-2xl font-black">Checklist integrasi</h2>
                <div class="mt-5 grid gap-3 text-sm text-slate-300 sm:grid-cols-2">
                    <p class="rounded-xl border border-white/10 bg-white/5 p-3">&#10003; Kirim <code class="text-cyan-300">X-Scraper-Api-Key</code> yang aktif pada request simpan artikel.</p>
                    <p class="rounded-xl border border-white/10 bg-white/5 p-3">&#10003; Pastikan workflow mengirim <code class="text-cyan-300">Content-Type: application/json</code>.</p>
                    <p class="rounded-xl border border-white/10 bg-white/5 p-3">&#10003; Kirim <code class="text-cyan-300">keyword</code>; <code class="text-cyan-300">keyword_id</code> boleh dihilangkan.</p>
                    <p class="rounded-xl border border-white/10 bg-white/5 p-3">&#10003; Pastikan <code class="text-cyan-300">slug</code> unik dan URL-friendly.</p>
                    <p class="rounded-xl border border-white/10 bg-white/5 p-3">&#10003; Pastikan response mengembalikan status <code class="text-cyan-300">published</code>.</p>
                </div>
                <div class="mt-6 border-t border-white/10 pt-5 text-xs leading-5 text-slate-400">
                    Catatan keamanan: endpoint POST artikel memerlukan API key artikel aktif pada header <code class="text-cyan-300">X-Scraper-Api-Key</code>. Buat key dari halaman admin <code class="text-cyan-300">/docs/api/article-key</code>. Key loker tidak dapat digunakan untuk endpoint artikel.
                </div>
            </section>
        </main>
    </div>
</body>

</html>

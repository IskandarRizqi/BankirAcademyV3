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
        return $this->indexByCategory($request, News::CATEGORY_NEWS);
    }

    public function activities(Request $request)
    {
        return $this->indexByCategory($request, News::CATEGORY_ACTIVITY);
    }

    private function indexByCategory(Request $request, string $category)
    {
        $news = News::published()->category($category)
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

        $isActivity = $category === News::CATEGORY_ACTIVITY;
        $categoryLabel = $isActivity ? 'Kegiatan' : 'Berita';
        $listingRoute = $isActivity ? 'frontend.activities.index' : 'frontend.news.index';
        $detailRoute = $isActivity ? 'frontend.activities.show' : 'frontend.news.show';

        return view('news.index', compact('news', 'category', 'categoryLabel', 'listingRoute', 'detailRoute'));
    }

    public function show(string $slug)
    {
        return $this->showByCategory($slug, News::CATEGORY_NEWS);
    }

    public function activity(string $slug)
    {
        return $this->showByCategory($slug, News::CATEGORY_ACTIVITY);
    }

    private function showByCategory(string $slug, string $category)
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
        $categoryLabel = $isActivity ? 'Kegiatan' : 'Berita';
        $listingRoute = $isActivity ? 'frontend.activities.index' : 'frontend.news.index';
        $detailRoute = $isActivity ? 'frontend.activities.show' : 'frontend.news.show';

        return view('news.show', compact('news', 'relatedNews', 'relatedArticles', 'relatedJobs', 'categoryLabel', 'listingRoute', 'detailRoute'));
    }
}

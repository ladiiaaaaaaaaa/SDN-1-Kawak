<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(10);
        return view('news.index', compact('news'));
    }

    public function show(News $news)
    {
        if (!$news->is_published && !auth()->check()) {
            abort(404);
        }
        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();
        return view('news.show', compact('news', 'relatedNews'));
    }
}

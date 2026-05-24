<?php

namespace App\Http\Controllers;

use App\Models\NewsArticle;

class NewsController extends Controller
{
    public function index()
    {
        $news = NewsArticle::published()
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        return view('news.index', compact('news'));
    }

    public function show(string $slug)
    {
        $article = NewsArticle::where('slug', $slug)
            ->published()
            ->firstOrFail();

        $related = NewsArticle::published()
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('news.show', compact('article', 'related'));
    }
}

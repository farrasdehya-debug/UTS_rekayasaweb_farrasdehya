<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Service;
use Illuminate\Http\Request;

class PublicContentController extends Controller
{
    public function services()
    {
        $services = Service::orderByDesc('is_featured')->latest()->get();

        return view('services.index', compact('services'));
    }

    public function articles(Request $request)
    {
        $search = $request->query('search');

        $articles = Article::query()
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->latest('published_at')
            ->get();

        return view('articles.index', compact('articles', 'search'));
    }

    public function showArticle(Article $article)
    {
        $recentArticles = Article::where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'recentArticles'));
    }
}

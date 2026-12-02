<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('site.articles.index', [
            'articles' => Article::live()->with(['category', 'media'])->latest('published_at')->paginate(12),
        ]);
    }

    public function show(string $slug): View
    {
        $article = Article::live()->with(['category', 'media'])->where('slug', $slug)->firstOrFail();

        return view('site.articles.show', [
            'article' => $article,
            'related' => Article::live()->with('media')->whereKeyNot($article->getKey())
                ->when($article->article_category_id, fn ($q, $id) => $q->where('article_category_id', $id))
                ->latest('published_at')->limit(3)->get(),
        ]);
    }
}

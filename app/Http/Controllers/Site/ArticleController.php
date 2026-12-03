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
        return $this->render(Article::live()->with(['category', 'media'])->where('slug', $slug)->firstOrFail());
    }

    /**
     * Draft preview for the doctor's review. Only reachable through a
     * short-lived signed link from the admin panel; never indexed.
     */
    public function preview(string $slug): View
    {
        return $this->render(Article::with(['category', 'media'])->where('slug', $slug)->firstOrFail(), preview: true);
    }

    private function render(Article $article, bool $preview = false): View
    {
        return view('site.articles.show', [
            'preview' => $preview,
            'article' => $article,
            'related' => Article::live()->with('media')->whereKeyNot($article->getKey())
                ->when($article->article_category_id, fn ($q, $id) => $q->where('article_category_id', $id))
                ->latest('published_at')->limit(3)->get(),
        ]);
    }
}

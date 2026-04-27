<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Seo\SeoService;
use App\Services\ArticleService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(
        private readonly ArticleService $service,
        private readonly SeoService $seo,
    ) {
    }

    public function index(Request $request): View
    {
        $filters  = $request->only('category', 'tag');
        $articles = $this->service->listPublic($request->user(), $filters);

        $categories = Category::orderBy('name')->get();
        $tags       = Tag::orderBy('name')->get();

        $seo = $this->seo->default(
            title:       'Articles',
            description: 'Browse free and premium trading articles from our mentor.',
        );

        return view('articles.index', compact('articles', 'seo', 'categories', 'tags'));
    }

    public function show(Request $request, Article $article): View
    {
        $this->authorize('view', $article);

        $article->loadMissing(['author', 'category', 'tags']);

        $seo = $this->seo->fromArticle($article);

        $related = Article::with('author')
            ->where('author_id', $article->author_id)
            ->where('id', '!=', $article->id)
            ->where('status', ArticleStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($related->isEmpty()) {
            $related = Article::with('author')
                ->where('id', '!=', $article->id)
                ->where('status', ArticleStatus::Published)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->orderByDesc('published_at')
                ->limit(3)
                ->get();
        }

        return view('articles.show', compact('article', 'seo', 'related'));
    }
}

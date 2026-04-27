<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Seo\SeoService;
use App\Services\ArticleService;
use Illuminate\Http\RedirectResponse;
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
        $articles = $this->service->listPublic($request->user());

        $seo = $this->seo->default(
            title:       'Articles',
            description: 'Browse free and premium trading articles from our mentor.',
        );

        return view('articles.index', compact('articles', 'seo'));
    }

    public function show(Request $request, Article $article): View
    {
        $this->authorize('view', $article);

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

    public function create(): View
    {
        $this->authorize('create', Article::class);

        return view('articles.create');
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $article = $this->service->create($request->user(), $request->validated());

        return redirect()->route('articles.show', $article)
            ->with('success', 'Article published successfully.');
    }

    public function edit(Article $article): View
    {
        $this->authorize('update', $article);

        return view('articles.edit', compact('article'));
    }

    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $this->service->update($article, $request->validated());

        return redirect()->route('articles.show', $article)
            ->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->authorize('delete', $article);

        $this->service->delete($article);

        return redirect()->route('articles.index')
            ->with('success', 'Article deleted.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(private readonly ArticleService $service)
    {
    }

    public function index(Request $request): View
    {
        $search = $request->query('search', '');
        $status = $request->query('status', '');

        $articles = Article::query()
            ->with('author:id,name')
            ->when(
                $search !== '',
                fn ($q) => $q->where('title', 'like', "%{$search}%"),
            )
            ->when(
                in_array($status, ['draft', 'published'], true),
                fn ($q) => $q->where('status', $status),
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'search', 'status'));
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->service->delete($article);

        return redirect()->route('admin.articles.index')
            ->with('success', "Article '{$article->title}' deleted.");
    }
}

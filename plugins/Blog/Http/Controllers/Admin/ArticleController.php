<?php

namespace Plugins\Blog\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Plugins\Blog\Http\Requests\StoreArticleRequest;
use Plugins\Blog\Http\Requests\UpdateArticleRequest;
use Plugins\Blog\Models\Article;
use Plugins\Blog\Models\Category;
use Plugins\Blog\Models\Tag;
use Plugins\Blog\Services\ArticleService;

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
            ->with(['author:id,name', 'category'])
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

        return view('blog::admin.index', compact('articles', 'search', 'status'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $tags       = Tag::orderBy('name')->get();
        $authors    = User::whereIn('role', [Role::Author, Role::Admin])
            ->orderBy('name')
            ->get();

        return view('blog::admin.create', compact('categories', 'tags', 'authors'));
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $authorId = $request->integer('author_id') ?: $request->user()->id;
        /** @var User $author */
        $author = User::findOrFail($authorId);

        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('articles', 'public');
        } else {
            unset($data['cover_image']);
        }

        $article = $this->service->create($author, $data);

        return redirect()->route('admin.articles.edit', $article)
            ->with('success', 'Article created.');
    }

    public function edit(Article $article): View
    {
        $article->loadMissing(['tags', 'category']);

        $categories = Category::orderBy('name')->get();
        $tags       = Tag::orderBy('name')->get();
        $authors    = User::whereIn('role', [Role::Author, Role::Admin])
            ->orderBy('name')
            ->get();

        return view('blog::admin.edit', compact('article', 'categories', 'tags', 'authors'));
    }

    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $data = $request->validated();
        unset($data['cover_image'], $data['remove_cover_image']);

        if ($request->boolean('remove_cover_image')) {
            if ($article->cover_image) {
                Storage::disk('public')->delete($article->cover_image);
            }
            $data['cover_image'] = null;
        } elseif ($request->hasFile('cover_image')) {
            if ($article->cover_image) {
                Storage::disk('public')->delete($article->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('articles', 'public');
        }

        if ($request->filled('author_id')) {
            $data['author_id'] = $request->integer('author_id');
        }

        $this->service->update($article, $data);

        return redirect()->route('admin.articles.edit', $article)
            ->with('success', 'Article updated.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->service->delete($article);

        return redirect()->route('admin.articles.index')
            ->with('success', "Article '{$article->title}' deleted.");
    }
}

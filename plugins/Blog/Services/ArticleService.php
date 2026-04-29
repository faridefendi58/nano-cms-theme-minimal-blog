<?php

namespace Plugins\Blog\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Plugins\Blog\Enums\ArticleStatus;
use Plugins\Blog\Models\Article;

class ArticleService
{
    private const PER_PAGE = 12;

    /**
     * Return a paginated list of articles visible to the given viewer.
     *
     * - Guests   → published + free only
     * - Members+ → all published
     * - Authors/Admins acting in management context use listForAuthor / listAll
     *
     * @param  array<string, string>          $filters
     * @return LengthAwarePaginator<int, Article>
     */
    public function listPublic(?User $viewer, array $filters = []): LengthAwarePaginator
    {
        $query = Article::query()->published()->latest('published_at');

        if (! $viewer || ! $viewer->canAccessPremiumContent()) {
            $query->free();
        }

        if (! empty($filters['category'])) {
            $query->whereHas(
                'category',
                fn ($q) => $q->where('slug', $filters['category']),
            );
        }

        if (! empty($filters['tag'])) {
            $query->whereHas(
                'tags',
                fn ($q) => $q->where('slug', $filters['tag']),
            );
        }

        return $query->with(['author:id,name', 'category', 'tags'])->paginate(self::PER_PAGE)->withQueryString();
    }

    /**
     * Return all articles authored by the given user (any status).
     *
     * @return LengthAwarePaginator<int, Article>
     */
    public function listForAuthor(User $author): LengthAwarePaginator
    {
        return Article::query()
            ->where('author_id', $author->id)
            ->latest()
            ->paginate(self::PER_PAGE);
    }

    /**
     * Admin view — every article regardless of author or status.
     *
     * @return LengthAwarePaginator<int, Article>
     */
    public function listAll(): LengthAwarePaginator
    {
        return Article::query()
            ->with('author:id,name')
            ->latest()
            ->paginate(self::PER_PAGE);
    }

    /**
     * Create a new article.
     *
     * @param array{
     *     title:string,content:string,excerpt?:string,
     *     is_premium:bool,status:string,published_at?:string,
     *     category_id?:int|null,tags?:array<int>
     * } $data
     */
    public function create(User $author, array $data): Article
    {
        $tagIds            = $data['tags'] ?? [];
        $data['author_id'] = $author->id;
        $data['slug']      = $this->uniqueSlug($data['title']);

        unset($data['tags']);

        if ($data['status'] === ArticleStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $article = Article::create($data);

        if (! empty($tagIds)) {
            $article->tags()->sync($tagIds);
        }

        return $article;
    }

    /**
     * Update an existing article.
     *
     * @param array{
     *     title?:string,content?:string,excerpt?:string,
     *     is_premium?:bool,status?:string,published_at?:string,
     *     category_id?:int|null,tags?:array<int>
     * } $data
     */
    public function update(Article $article, array $data): Article
    {
        $tagIds = $data['tags'] ?? null;

        unset($data['tags']);

        if (isset($data['title'])) {
            $data['slug'] = $this->uniqueSlug($data['title'], $article->id);
        }

        if (
            isset($data['status'])
            && $data['status'] === ArticleStatus::Published->value
            && $article->published_at === null
        ) {
            $data['published_at'] = now();
        }

        $article->update($data);

        if ($tagIds !== null) {
            $article->tags()->sync($tagIds);
        }

        return $article->refresh();
    }

    public function delete(Article $article): void
    {
        $article->delete();
    }

    // -------------------------------------------------------------------------
    // Internals
    // -------------------------------------------------------------------------

    private function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i    = 1;

        while (
            Article::query()
                ->where('slug', $slug)
                ->when($exceptId !== null, fn ($q) => $q->where('id', '!=', $exceptId))
                ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}

<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ArticleService
{
    private const PER_PAGE = 12;

    /**
     * Return a paginated list of articles visible to the given viewer.
     *
     * - Guests   → published + free only
     * - Members+ → all published
     * - Authors/Admins acting in management context use listForAuthor / listAll
     */
    /** @return LengthAwarePaginator<int, Article> */
    public function listPublic(?User $viewer): LengthAwarePaginator
    {
        $query = Article::query()->published()->latest('published_at');

        if (! $viewer || ! $viewer->canAccessPremiumContent()) {
            $query->free();
        }

        return $query->with('author:id,name')->paginate(self::PER_PAGE);
    }

    /**
     * Return all articles authored by the given user (any status).
     */
    /** @return LengthAwarePaginator<int, Article> */
    public function listForAuthor(User $author): LengthAwarePaginator
    {
        return Article::query()
            ->where('author_id', $author->id)
            ->latest()
            ->paginate(self::PER_PAGE);
    }

    /**
     * Admin view — every article regardless of author or status.
     */
    /** @return LengthAwarePaginator<int, Article> */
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
     *     is_premium:bool,status:string,published_at?:string
     * } $data
     */
    public function create(User $author, array $data): Article
    {
        $data['author_id'] = $author->id;
        $data['slug']      = $this->uniqueSlug($data['title']);

        if ($data['status'] === ArticleStatus::Published->value && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return Article::create($data);
    }

    /**
     * Update an existing article.
     *
     * @param array{
     *     title?:string,content?:string,excerpt?:string,
     *     is_premium?:bool,status?:string,published_at?:string
     * } $data
     */
    public function update(Article $article, array $data): Article
    {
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

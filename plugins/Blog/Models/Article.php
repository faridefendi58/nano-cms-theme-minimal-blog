<?php

namespace Plugins\Blog\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Plugins\Blog\Database\Factories\ArticleFactory;
use Plugins\Blog\Enums\ArticleStatus;

/**
 * @property int                             $id
 * @property int                             $author_id
 * @property int|null                        $category_id
 * @property-read Category|null             $category
 * @property string                          $title
 * @property string                          $slug
 * @property string                          $content
 * @property string|null                     $excerpt
 * @property string|null                     $cover_image
 * @property string|null                     $seo_title
 * @property string|null                     $seo_description
 * @property bool                            $is_premium
 * @property ArticleStatus                   $status
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property \Illuminate\Support\Carbon      $created_at
 * @property \Illuminate\Support\Carbon      $updated_at
 * @property-read User                       $author
 */
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    protected $fillable = [
        'author_id',
        'category_id',
        'title',
        'slug',
        'content',
        'excerpt',
        'cover_image',
        'seo_title',
        'seo_description',
        'is_premium',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_premium'   => 'boolean',
            'status'       => ArticleStatus::class,
            'published_at' => 'datetime',
        ];
    }

    protected static function newFactory(): ArticleFactory
    {
        return ArticleFactory::new();
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsToMany<Tag, $this> */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * Only articles that are published and visible to the public.
     *
     * @param Builder<self> $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ArticleStatus::Published)
              ->whereNotNull('published_at')
              ->where('published_at', '<=', now());
    }

    /**
     * Only free (non-premium) articles.
     *
     * @param Builder<self> $query
     */
    public function scopeFree(Builder $query): void
    {
        $query->where('is_premium', false);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isPublished(): bool
    {
        return $this->status === ArticleStatus::Published && $this->published_at !== null;
    }

    public function isDraft(): bool
    {
        return $this->status === ArticleStatus::Draft;
    }
}

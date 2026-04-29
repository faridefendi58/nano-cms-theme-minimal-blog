<?php

namespace Plugins\Blog\Seo;

use App\Seo\SeoData;
use App\Seo\SeoService;
use Illuminate\Support\Facades\Storage;
use Plugins\Blog\Models\Article;

/**
 * Extends the core SeoService with article-specific SEO generation.
 * Lives in the Blog plugin so the core SeoService has no plugin knowledge.
 */
class BlogSeoService extends SeoService
{
    /**
     * Build rich SEO data from an Article model.
     */
    public function fromArticle(Article $article): SeoData
    {
        $description = $article->seo_description
            ?? $article->excerpt
            ?? $this->truncate(strip_tags($article->content));

        $ogImage = $article->cover_image
            ? Storage::disk('public')->url($article->cover_image)
            : null;

        return new SeoData(
            title:        $article->seo_title ?? $article->title,
            description:  $this->truncate($description),
            canonicalUrl: route('articles.show', $article),
            ogType:       'article',
            ogImage:      $ogImage,
            publishedAt:  $article->published_at?->toIso8601String(),
            authorName:   $article->author->name,
            noIndex:      $article->isDraft() || $article->is_premium,
        );
    }
}

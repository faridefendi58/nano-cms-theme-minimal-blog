<?php

namespace App\Seo;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;

class SeoService
{
    private const DESCRIPTION_MAX = 160;

    /**
     * Default page SEO (used for non-article pages that don't pass custom SEO).
     */
    public function default(string $title = '', string $description = ''): SeoData
    {
        return new SeoData(
            title:        $title ?: (string) config('app.name'),
            description:  $this->truncate($description ?: (string) config('seo.default_description', '')),
            canonicalUrl: url()->current(),
        );
    }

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

    // -------------------------------------------------------------------------
    // Internals
    // -------------------------------------------------------------------------

    private function truncate(string $text): string
    {
        $text = preg_replace('/\s+/', ' ', trim($text)) ?? $text;

        if (mb_strlen($text) <= self::DESCRIPTION_MAX) {
            return $text;
        }

        return mb_substr($text, 0, self::DESCRIPTION_MAX - 1) . '…';
    }
}

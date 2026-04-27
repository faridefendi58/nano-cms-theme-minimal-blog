<?php

namespace App\Seo;

/**
 * Immutable value object carrying all SEO data for a page.
 * Constructed by SeoService, consumed by the <x-seo-head> component.
 */
final class SeoData
{
    public function __construct(
        public readonly string $title,
        public readonly string $description,
        public readonly string $canonicalUrl,
        public readonly string $ogType = 'website',
        public readonly ?string $ogImage = null,
        public readonly ?string $publishedAt = null,
        public readonly ?string $authorName = null,
        public readonly bool $noIndex = false,
    ) {
    }

    /** Full browser-tab title: "Page Title · Site Name" */
    public function fullTitle(): string
    {
        $site = config('app.name', 'Trader');

        if ($this->title === $site) {
            return $site;
        }

        return $this->title . ' · ' . $site;
    }
}

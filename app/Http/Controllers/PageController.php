<?php

namespace App\Http\Controllers;

use App\Core\ThemeManager;
use App\Models\Page;
use App\Seo\SeoData;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly ThemeManager $themes)
    {
    }

    public function show(string $slug): View
    {
        $themeSlug = $this->themes->active()->slug();

        // Priority 1: full custom template file in theme views root.
        // Naming convention: page-{slug}.blade.php (WordPress-style).
        // The template is self-contained — no DB record required.
        if (view()->exists('page-' . $slug)) {
            return view('page-' . $slug);
        }

        // Priority 2 & 3: DB-backed page (must be published).
        $page = Page::where('theme_slug', $themeSlug)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $seo = new SeoData(
            title:        $page->meta_title ?: $page->title,
            description:  $page->meta_description ?? '',
            canonicalUrl: route('page.show', $slug),
        );

        // Priority 2: per-slug partial template (pages/{slug}.blade.php).
        // Priority 3: generic fallback.
        $view = view()->exists("pages.{$slug}") ? "pages.{$slug}" : 'pages.generic';

        return view($view, compact('page', 'seo'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Plugins\Blog\Models\Article;

class SitemapController extends Controller
{
    /**
     * Generate and stream the XML sitemap.
     *
     * Placement: GET /sitemap.xml (registered in web.php, no auth middleware).
     * Declared in robots.txt so crawlers can autodiscover it.
     *
     * Only published, non-premium articles are included — premium content
     * should not appear in search results.
     */
    public function __invoke(): Response
    {
        $articles = Article::query()
            ->published()
            ->free()
            ->select(['slug', 'updated_at', 'published_at'])
            ->latest('published_at')
            ->get();

        $xml = view('sitemap', compact('articles'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}

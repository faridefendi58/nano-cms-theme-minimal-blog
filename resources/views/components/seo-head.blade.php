{{--
    SEO Head Component
    ==================
    Renders every SEO-related <head> element for a page.

    Usage:
        <x-seo-head :seo="$seo" />

    Where $seo is an App\Seo\SeoData instance (built by SeoService).
    Falls back to a safe default when no $seo is passed.

    PLACEMENT: Inside <head>, after <meta charset> and <meta viewport>.
--}}

@props(['seo' => null])

@php
/** @var \App\Seo\SeoData|null $seo */
$appName = config('app.name', 'Trader');
$appUrl  = config('app.url', url('/'));

$title       = $seo?->fullTitle()   ?? $appName;
$description = $seo?->description   ?? '';
$canonical   = $seo?->canonicalUrl  ?? url()->current();
$ogType      = $seo?->ogType        ?? 'website';
$ogImage     = $seo?->ogImage       ?? null;
$noIndex     = $seo?->noIndex       ?? false;
@endphp

{{-- ① Title — every page must have a unique, concise title --}}
<title>{{ $title }}</title>

{{-- ② Core meta --}}
<meta name="description"     content="{{ $description }}">
<meta name="robots"          content="{{ $noIndex ? 'noindex, nofollow' : 'index, follow' }}">

{{-- ③ Canonical URL — prevents duplicate-content issues --}}
<link rel="canonical" href="{{ $canonical }}">

{{-- ④ OpenGraph — controls how the page looks when shared on social media --}}
<meta property="og:type"         content="{{ $ogType }}">
<meta property="og:title"        content="{{ $title }}">
<meta property="og:description"  content="{{ $description }}">
<meta property="og:url"          content="{{ $canonical }}">
<meta property="og:site_name"    content="{{ $appName }}">
@if ($ogImage)
<meta property="og:image"        content="{{ $ogImage }}">
<meta property="og:image:alt"    content="{{ $title }}">
@endif

{{-- ⑤ Article-specific OG tags (published_time, author) --}}
@if ($ogType === 'article' && $seo !== null)
@if ($seo->publishedAt)
<meta property="article:published_time" content="{{ $seo->publishedAt }}">
@endif
@if ($seo->authorName)
<meta property="article:author" content="{{ $seo->authorName }}">
@endif
@endif

{{-- ⑥ Twitter Card — similar to OG but for Twitter/X --}}
<meta name="twitter:card"        content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title"       content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
@if ($ogImage)
<meta name="twitter:image"       content="{{ $ogImage }}">
@endif

{{-- ⑦ JSON-LD Structured Data
     Placed last in <head> — non-render-blocking.
     'Article' schema helps Google show rich results (author, date).
     Built in a php block so no {{ }} tags appear inside the JSON string,
     which would produce a PHP syntax error in the compiled Blade cache.
--}}
@php
if ($ogType === 'article' && $seo !== null) {
    $ldJson = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Article',
        'headline'    => $seo->title,
        'description' => $seo->description,
        'url'         => $canonical,
        'author'      => [
            '@type' => 'Person',
            'name'  => $seo->authorName ?? $appName,
        ],
        'publisher'   => [
            '@type' => 'Organization',
            'name'  => $appName,
            'url'   => $appUrl,
        ],
    ];
    if ($seo->publishedAt) {
        $ldJson['datePublished'] = $seo->publishedAt;
    }
} else {
    $ldJson = [
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        'name'     => $appName,
        'url'      => $appUrl,
    ];
}
@endphp
<script type="application/ld+json">{!! json_encode($ldJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

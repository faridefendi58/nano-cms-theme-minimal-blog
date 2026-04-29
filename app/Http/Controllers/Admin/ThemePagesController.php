<?php

namespace App\Http\Controllers\Admin;

use App\Core\Contracts\ThemeContract;
use App\Core\ThemeManager;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePageRequest;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ThemePagesController extends Controller
{
    public function __construct(private readonly ThemeManager $themes)
    {
    }

    public function index(string $themeSlug): View
    {
        $theme = $this->findThemeOrFail($themeSlug);

        // Ensure all pages declared by the theme exist in the DB.
        $this->themes->syncPages($theme);

        $pages = Page::where('theme_slug', $themeSlug)
            ->orderBy('slug')
            ->get();

        return view('admin.theme-pages.index', compact('theme', 'pages'));
    }

    public function create(string $themeSlug): View
    {
        $theme = $this->findThemeOrFail($themeSlug);

        return view('admin.theme-pages.create', compact('theme'));
    }

    public function store(StorePageRequest $request, string $themeSlug): RedirectResponse
    {
        $this->findThemeOrFail($themeSlug);

        $data = $request->validated();

        Page::create(array_merge($data, ['theme_slug' => $themeSlug]));

        return redirect()
            ->route('admin.theme-pages.index', $themeSlug)
            ->with('success', "\"{$data['title']}\" created.");
    }

    public function edit(string $themeSlug, string $pageSlug): View
    {
        $theme = $this->findThemeOrFail($themeSlug);
        $page  = Page::where('theme_slug', $themeSlug)->where('slug', $pageSlug)->firstOrFail();

        return view('admin.theme-pages.edit', compact('theme', 'page'));
    }

    public function update(UpdatePageRequest $request, string $themeSlug, string $pageSlug): RedirectResponse
    {
        $page = Page::where('theme_slug', $themeSlug)->where('slug', $pageSlug)->firstOrFail();
        $page->update($request->validated());

        return redirect()
            ->route('admin.theme-pages.index', $themeSlug)
            ->with('success', "\"{$page->title}\" saved.");
    }

    public function destroy(string $themeSlug, string $pageSlug): RedirectResponse
    {
        $this->findThemeOrFail($themeSlug);

        $page = Page::where('theme_slug', $themeSlug)->where('slug', $pageSlug)->firstOrFail();
        $title = $page->title;
        $page->delete();

        return redirect()
            ->route('admin.theme-pages.index', $themeSlug)
            ->with('success', "\"{$title}\" deleted.");
    }

    private function findThemeOrFail(string $slug): ThemeContract
    {
        $theme = $this->themes->discover()->first(fn (ThemeContract $t) => $t->slug() === $slug);

        abort_if($theme === null, 404, "Theme [{$slug}] not found.");

        return $theme;
    }
}

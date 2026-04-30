<?php

namespace App\Http\Controllers\Admin;

use App\Core\Contracts\ThemeContract;
use App\Core\PluginManager;
use App\Core\ThemeManager;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateMenuRequest;
use App\Http\Requests\Admin\UpdateSiteIdentityRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ThemeCustomizeController extends Controller
{
    public function __construct(
        private readonly ThemeManager $themes,
        private readonly PluginManager $plugins,
    ) {
    }

    // ── Hub ───────────────────────────────────────────────────────────────────

    public function index(string $themeSlug): View
    {
        $theme     = $this->findThemeOrAbort($themeSlug);
        $pageCount = \Illuminate\Support\Facades\DB::table('pages')
            ->where('theme_slug', $themeSlug)
            ->count();

        return view('admin.theme-customize.index', compact('theme', 'pageCount'));
    }

    // ── Site Identity ─────────────────────────────────────────────────────────

    public function identity(string $themeSlug): View
    {
        $theme = $this->findThemeOrAbort($themeSlug);

        $logoPath = $this->themes->getSetting($themeSlug, 'logo_path');
        $iconPath = $this->themes->getSetting($themeSlug, 'icon_path');

        $logoUrl = is_string($logoPath) && $logoPath !== ''
            ? Storage::disk('public')->url($logoPath)
            : null;

        $iconUrl = is_string($iconPath) && $iconPath !== ''
            ? Storage::disk('public')->url($iconPath)
            : null;

        return view('admin.theme-customize.identity', compact('theme', 'logoUrl', 'iconUrl'));
    }

    public function updateIdentity(UpdateSiteIdentityRequest $request, string $themeSlug): RedirectResponse
    {
        $this->findThemeOrAbort($themeSlug);

        // ── Logo ──────────────────────────────────────────────────────────────
        if ($request->boolean('remove_logo')) {
            $this->deleteFile($this->themes->getSetting($themeSlug, 'logo_path'));
            $this->themes->setSetting($themeSlug, 'logo_path', null);
        } elseif ($request->hasFile('site_logo')) {
            $this->deleteFile($this->themes->getSetting($themeSlug, 'logo_path'));
            $path = $request->file('site_logo')->store("identity/{$themeSlug}", 'public');
            $this->themes->setSetting($themeSlug, 'logo_path', $path);
        }

        // ── Favicon ───────────────────────────────────────────────────────────
        if ($request->boolean('remove_icon')) {
            $this->deleteFile($this->themes->getSetting($themeSlug, 'icon_path'));
            $this->themes->setSetting($themeSlug, 'icon_path', null);
        } elseif ($request->hasFile('site_icon')) {
            $this->deleteFile($this->themes->getSetting($themeSlug, 'icon_path'));
            $path = $request->file('site_icon')->store("identity/{$themeSlug}", 'public');
            $this->themes->setSetting($themeSlug, 'icon_path', $path);
        }

        return back()->with('success', 'Site identity updated.');
    }

    // ── Navigation Menu ───────────────────────────────────────────────────────

    public function menu(string $themeSlug): View
    {
        $theme = $this->findThemeOrAbort($themeSlug);

        $raw   = $this->themes->getSetting($themeSlug, 'nav_items');
        /** @var array<int, array{label: string, url: string, open_new_tab: bool}> $items */
        $items = is_array($raw) ? $raw : (is_string($raw) ? json_decode($raw, true) ?? [] : []);

        $pluginItems = $this->plugins->active()
            ->flatMap(fn ($plugin) => $plugin->navMenu())
            ->values();

        return view('admin.theme-customize.menu', compact('theme', 'items', 'pluginItems'));
    }

    public function updateMenu(UpdateMenuRequest $request, string $themeSlug): RedirectResponse
    {
        $this->findThemeOrAbort($themeSlug);

        /** @var array<int, array{label: string, url: string, open_new_tab?: bool}> $raw */
        $raw = $request->validated()['items'] ?? [];

        $items = array_values(array_filter(
            array_map(fn (array $item) => [
                'label'        => trim($item['label']),
                'url'          => trim($item['url']),
                'open_new_tab' => ! empty($item['open_new_tab']),
            ], $raw),
            fn (array $item) => $item['label'] !== '',
        ));

        $this->themes->setSetting($themeSlug, 'nav_items', $items);

        return back()->with('success', 'Navigation menu saved.');
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    private function findThemeOrAbort(string $slug): ThemeContract
    {
        $theme = $this->themes->discover()
            ->first(fn (ThemeContract $t) => $t->slug() === $slug);

        if ($theme === null) {
            abort(404, "Theme [{$slug}] not found.");
        }

        return $theme;
    }

    private function deleteFile(mixed $path): void
    {
        if (is_string($path) && $path !== '') {
            Storage::disk('public')->delete($path);
        }
    }
}

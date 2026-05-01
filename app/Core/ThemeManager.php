<?php

namespace App\Core;

use App\Core\Contracts\ThemeContract;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class ThemeManager
{
    private ?ThemeContract $resolved = null;

    /** @var Collection<int, ThemeContract>|null */
    private ?Collection $discovered = null;

    /**
     * Scan the themes/ directory and return every Theme.php instance found.
     *
     * @return Collection<int, ThemeContract>
     */
    public function discover(): Collection
    {
        if ($this->discovered !== null) {
            return $this->discovered;
        }

        $themes   = collect();
        $themesBase = base_path('themes');

        if (! is_dir($themesBase)) {
            $this->discovered = $themes;
            return $themes;
        }

        foreach (scandir($themesBase) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $themeFile = $themesBase . '/' . $entry . '/Theme.php';

            if (! is_file($themeFile)) {
                continue;
            }

            $class = "Themes\\" . $this->slugToClass($entry) . "\\Theme";

            if (! class_exists($class)) {
                require_once $themeFile;
            }

            if (class_exists($class)) {
                /** @var ThemeContract $instance */
                $instance = app($class);
                $themes->push($instance);
            }
        }

        $this->discovered = $themes;

        return $themes;
    }

    /**
     * Return the active ThemeContract instance.
     * Priority:
     *   1. settings table `active_theme` key  (admin-configurable)
     *   2. themes table `is_active = true`     (legacy / backward-compat)
     *   3. config/env PLATFORM_THEME           (developer bootstrap fallback)
     *   4. NullTheme                           (no theme at all)
     */
    public function active(): ThemeContract
    {
        if ($this->resolved !== null) {
            return $this->resolved;
        }

        $slug = '';

        // 1. Settings table — admin-configurable source of truth.
        try {
            if (Schema::hasTable('settings')) {
                $slug = (string) DB::table('settings')
                    ->where('key', 'active_theme')
                    ->value('value');
            }
        } catch (\Exception $e) {
            // Database may not exist yet; fall through to next resolution step.
        }

        // 2. Themes table — legacy fallback (kept in sync by ThemeController).
        try {
            if ($slug === '' && Schema::hasTable('themes')) {
                $slug = (string) DB::table('themes')
                    ->where('is_active', true)
                    ->value('slug');
            }
        } catch (\Exception $e) {
            // Database may not exist yet; fall through to next resolution step.
        }

        // 3. Env / config — developer bootstrap fallback.
        if ($slug === '') {
            $slug = (string) config('platform.active_theme', '');
        }

        if ($slug !== '') {
            $themeFile = base_path("themes/{$slug}/Theme.php");
            $class     = "Themes\\" . $this->slugToClass($slug) . "\\Theme";

            if (is_file($themeFile) && ! class_exists($class)) {
                require_once $themeFile;
            }

            if (class_exists($class)) {
                /** @var ThemeContract $theme */
                $theme = app($class);
                $this->resolved = $theme;
                return $theme;
            }
        }

        // No theme found — use the built-in NullTheme (renders core views only).
        $this->resolved = new NullTheme();

        return $this->resolved;
    }

    /**
     * Clear the in-memory discovery and resolution caches.
     * Call this after installing or removing a theme from the filesystem so that
     * the next discover() / active() call re-scans from disk.
     */
    public function resetCache(): void
    {
        $this->resolved   = null;
        $this->discovered = null;
    }

    /**
     * Set a theme as the active one in the themes table.
     * Deactivates all other themes. Resets the resolved cache.
     * Seeds any missing page definitions declared by the theme.
     */
    public function activate(string $slug): void
    {
        DB::table('themes')->update(['is_active' => false, 'updated_at' => now()]);
        DB::table('themes')
            ->where('slug', $slug)
            ->update(['is_active' => true, 'updated_at' => now()]);

        // Reset cache so the next active() call re-resolves.
        $this->resolved   = null;
        $this->discovered = null;

        // Seed pages defined by the newly-activated theme (never overwrites existing).
        $this->syncPages($this->active());
    }

    /**
     * Insert any page definitions declared by $theme that are not yet in the
     * pages table. Existing rows are never modified — only missing ones added.
     */
    public function syncPages(ThemeContract $theme): void
    {
        try {
            if (! Schema::hasTable('pages')) {
                return;
            }
        } catch (\Exception $e) {
            return;
        }

        foreach ($theme->pages() as $def) {
            $exists = DB::table('pages')
                ->where('theme_slug', $theme->slug())
                ->where('slug', $def['slug'])
                ->exists();

            if (! $exists) {
                DB::table('pages')->insert([
                    'theme_slug'   => $theme->slug(),
                    'slug'         => $def['slug'],
                    'title'        => $def['title'],
                    'content'      => $def['content'] ?? '',
                    'is_published' => true,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }
        }
    }

    /**
     * Prepend the active theme's view directory to Laravel's ViewFinder so
     * theme files shadow both plugin and core views.
     *
     * Also prepends to any registered plugin namespaces whose name matches a
     * subdirectory of the theme's views/ directory, allowing the theme to
     * override namespaced views like blog::index or membership::show.
     */
    public function applyToViewFinder(): void
    {
        $theme = $this->active();
        $path  = $theme->viewPath();

        if ($path === '' || ! is_dir($path)) {
            return;
        }

        // Prepend for non-namespaced views (layouts, welcome, dashboard, …)
        View::prependLocation($path);

        // Prepend to matching plugin namespaces so the theme can override
        // namespaced views (e.g. themes/TraderMentor/views/blog/ shadows blog::*)
        $finder = View::getFinder();

        if (! ($finder instanceof \Illuminate\View\FileViewFinder)) {
            return;
        }

        $hints = $finder->getHints();

        foreach (scandir($path) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $namespaceDir = $path . DIRECTORY_SEPARATOR . $entry;

            if (is_dir($namespaceDir) && array_key_exists($entry, $hints)) {
                View::prependNamespace($entry, $namespaceDir);
            }
        }
    }

    /**
     * Return the absolute path to the active theme's compiled Vite manifest.
     * Falls back to the core public/build/manifest.json when unavailable.
     */
    public function assetManifest(): string
    {
        $manifest = $this->active()->assetManifest();

        if ($manifest !== '' && is_file($manifest)) {
            return $manifest;
        }

        return public_path('build/manifest.json');
    }

    /**
     * Get a value from the theme's settings JSON column.
     * Returns $default when the theme row does not exist or the key is absent.
     */
    public function getSetting(string $slug, string $key, mixed $default = null): mixed
    {
        try {
            if (! Schema::hasTable('themes')) {
                return $default;
            }

            $raw = DB::table('themes')->where('slug', $slug)->value('settings');

            if ($raw === null) {
                return $default;
            }

            /** @var array<string, mixed> $settings */
            $settings = json_decode((string) $raw, true);

            return $settings[$key] ?? $default;
        } catch (\Exception) {
            return $default;
        }
    }

    /**
     * Persist a value into the theme's settings JSON column.
     * Passing null removes the key.
     */
    public function setSetting(string $slug, string $key, mixed $value): void
    {
        $raw = DB::table('themes')->where('slug', $slug)->value('settings');

        /** @var array<string, mixed> $settings */
        $settings = $raw !== null ? (json_decode((string) $raw, true) ?: []) : [];

        if ($value === null) {
            unset($settings[$key]);
        } else {
            $settings[$key] = $value;
        }

        DB::table('themes')
            ->where('slug', $slug)
            ->update(['settings' => json_encode($settings), 'updated_at' => now()]);
    }

    /**
     * Return the absolute filesystem path to the root directory of the
     * theme identified by $slug. Does not guarantee the directory exists.
     *
     * e.g. "trader-mentor" → /var/www/html/nano-cms/themes/TraderMentor
     */
    public function themeDirectory(string $slug): string
    {
        return base_path('themes' . DIRECTORY_SEPARATOR . $this->slugToClass($slug));
    }

    /**
     * Locate a screenshot image for the given theme slug.
     *
     * Searches the theme root for screenshot.{png,jpg,jpeg,webp} in order
     * and returns the absolute path of the first match, or an empty string
     * when none is found.
     */
    public function screenshotPath(string $slug): string
    {
        $dir = $this->themeDirectory($slug);

        foreach (['screenshot.png', 'screenshot.jpg', 'screenshot.jpeg', 'screenshot.webp'] as $filename) {
            $path = $dir . DIRECTORY_SEPARATOR . $filename;
            if (is_file($path)) {
                return $path;
            }
        }

        return '';
    }

    /**
     * Convert a kebab-case slug into a PascalCase class name segment.
     * e.g. "trader-mentor" → "TraderMentor"
     */
    private function slugToClass(string $slug): string
    {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $slug)));
    }
}

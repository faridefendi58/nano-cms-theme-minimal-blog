<?php

namespace App\Core;

use App\Core\Contracts\ThemeContract;
use Illuminate\Support\Facades\View;

class ThemeManager
{
    private ?ThemeContract $resolved = null;

    /**
     * Return the active ThemeContract instance.
     * Resolves from config/platform.php → themes/{slug}/Theme.php.
     * Falls back to a NullTheme (core views only) when no theme is configured.
     */
    public function active(): ThemeContract
    {
        if ($this->resolved !== null) {
            return $this->resolved;
        }

        $slug = (string) config('platform.active_theme', '');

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
     * Prepend the active theme's view directory to Laravel's ViewFinder so
     * theme files shadow both plugin and core views.
     */
    public function applyToViewFinder(): void
    {
        $theme = $this->active();
        $path  = $theme->viewPath();

        if ($path !== '' && is_dir($path)) {
            View::prependLocation($path);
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
     * Convert a kebab-case slug into a PascalCase class name segment.
     * e.g. "trader-mentor" → "TraderMentor"
     */
    private function slugToClass(string $slug): string
    {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $slug)));
    }
}

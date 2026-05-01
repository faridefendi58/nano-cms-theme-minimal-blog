<?php

namespace App\Providers;

use App\Core\ThemeManager;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class ThemeServiceProvider extends ServiceProvider
{
    /**
     * Register the ThemeManager singleton.
     */
    public function register(): void
    {
        $this->app->singleton(ThemeManager::class);
    }

    /**
     * Prepend the active theme's view path to Laravel's ViewFinder and
     * register the @themeVite Blade directive.
     */
    public function boot(): void
    {
        /** @var ThemeManager $manager */
        $manager = $this->app->make(ThemeManager::class);

        // Prepend theme views so they shadow plugin and core views.
        $manager->applyToViewFinder();

        // @themeVite(['css/app.css', 'js/app.js'])
        // Delegates to Laravel's built-in @vite but resolves the manifest from
        // the active theme.  Falls back to public/build/manifest.json (core).
        Blade::directive('themeVite', function (string $expression): string {
            // Resolve the manifest at *runtime* so the compiled template stays
            // correct after the active theme changes (e.g. after activation or
            // view:clear).  Falls back to the core manifest when the theme has
            // no custom asset pipeline.
            return '<?php
$__themeManifest = app(\App\Core\ThemeManager::class)->assetManifest();
$__manifestFile = ($__themeManifest !== \'\') ? basename($__themeManifest) : \'manifest.json\';
echo app(\Illuminate\Foundation\Vite::class)
    ->useManifestFilename($__manifestFile)
    ->withEntryPoints(' . $expression . ')
    ->toHtml();
unset($__themeManifest, $__manifestFile); ?>';
        });
    }
}

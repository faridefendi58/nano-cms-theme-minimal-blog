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
            $manifest = app(ThemeManager::class)->assetManifest();

            // Write the manifest path into a local var so the generated PHP
            // does not re-resolve it on every render pass.
            return '<?php
$__themeManifest = ' . var_export($manifest, true) . ';
echo app(\Illuminate\Foundation\Vite::class)
    ->useManifestFilename(basename($__themeManifest))
    ->withEntryPoints(' . $expression . ')
    ->toHtml();
unset($__themeManifest); ?>';
        });
    }
}

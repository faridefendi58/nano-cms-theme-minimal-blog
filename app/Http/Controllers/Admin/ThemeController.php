<?php

namespace App\Http\Controllers\Admin;

use App\Core\Contracts\ThemeContract;
use App\Core\ThemeManager;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UploadThemeRequest;
use App\Services\Admin\ThemeInstallerService;
use App\Services\Admin\ThemeMarketplaceService;
use App\Services\Admin\ThemePluginDependencyService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use RuntimeException;

class ThemeController extends Controller
{
    public function __construct(
        private readonly ThemeManager $manager,
        private readonly SettingsService $settings,
        private readonly ThemeInstallerService $installer,
        private readonly ThemeMarketplaceService $marketplace,
        private readonly ThemePluginDependencyService $dependencyService,
    ) {
    }

    // -----------------------------------------------------------------------
    // Installed themes list
    // -----------------------------------------------------------------------

    public function index(): View
    {
        $discovered  = $this->manager->discover();
        $activeTheme = $this->manager->active();
        $activeSlug  = $activeTheme->slug();

        $dbThemes = Schema::hasTable('themes')
            ? DB::table('themes')->get()->keyBy('slug')
            : collect();

        // Dependency status map: theme slug → [plugin slug → 'active'|'will_enable'|'missing']
        $themeDeps = [];
        foreach ($discovered as $theme) {
            $themeDeps[$theme->slug()] = $this->dependencyService->analyse($theme);
        }

        // Warning banner: any required plugins missing for the currently-active theme.
        $activeDepsUnmet = $this->dependencyService->missing($activeTheme);

        return view('admin.themes.index', compact(
            'discovered',
            'activeSlug',
            'dbThemes',
            'themeDeps',
            'activeDepsUnmet',
        ));
    }

    // -----------------------------------------------------------------------
    // Screenshot
    // -----------------------------------------------------------------------

    /**
     * Serve the theme's screenshot image directly from the themes/ directory.
     * Returns 404 when the theme is unknown or has no screenshot file.
     */
    public function screenshot(string $slug): Response
    {
        $theme = $this->manager->discover()
            ->first(fn (ThemeContract $t): bool => $t->slug() === $slug);

        if ($theme === null) {
            abort(404);
        }

        $path = $this->manager->screenshotPath($slug);

        if ($path === '') {
            abort(404);
        }

        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp'        => 'image/webp',
            default       => 'image/png',
        };

        return response(file_get_contents($path) ?: '', 200, [
            'Content-Type'  => $mime,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    // -----------------------------------------------------------------------
    // Activate an installed theme
    // -----------------------------------------------------------------------

    public function activate(string $slug): RedirectResponse
    {
        $theme = $this->manager->discover()
            ->first(fn (ThemeContract $t): bool => $t->slug() === $slug);

        if ($theme === null) {
            return back()->with('error', "Theme [{$slug}] not found.");
        }

        // Block activation when required plugins are not installed at all.
        $missingPlugins = $this->dependencyService->missing($theme);

        if ($missingPlugins !== []) {
            $list = implode(', ', $missingPlugins);

            return back()->with(
                'error',
                "\"{$theme->name()}\" requires the following plugins which are not installed: {$list}. "
                    . 'Please install them from the Plugins page and try again.'
            );
        }

        // Auto-enable any required plugins that are installed but currently inactive.
        $enabledPlugins = $this->dependencyService->enableMissing($theme);

        // Upsert into themes table in case it was never seeded.
        DB::table('themes')->upsert(
            [
                'slug'         => $theme->slug(),
                'name'         => $theme->name(),
                'version'      => $theme->version(),
                'is_active'    => false,
                'installed_at' => now(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            uniqueBy: ['slug'],
            update: ['name', 'version', 'updated_at'],
        );

        $this->manager->activate($slug);
        $this->settings->set('active_theme', $slug);
        Artisan::call('view:clear');

        $message = "\"{$theme->name()}\" is now the active theme.";

        if ($enabledPlugins !== []) {
            $pluginList = implode(', ', $enabledPlugins);
            $message   .= " The following required plugins were automatically enabled: {$pluginList}.";
        }

        return back()->with('success', $message);
    }

    // -----------------------------------------------------------------------
    // Marketplace
    // -----------------------------------------------------------------------

    public function marketplace(): View
    {
        $available      = $this->marketplace->fetchAvailable();
        $installedSlugs = $this->manager->discover()
            ->map(fn (ThemeContract $t): string => $t->slug())
            ->all();

        return view('admin.themes.marketplace', compact('available', 'installedSlugs'));
    }

    public function refreshMarketplace(): RedirectResponse
    {
        $this->marketplace->clearCache();

        return redirect()
            ->route('admin.themes.marketplace')
            ->with('success', 'Marketplace registry has been refreshed.');
    }

    public function installFromMarketplace(string $slug): RedirectResponse
    {
        $entry = $this->marketplace->findBySlug($slug);

        if ($entry === null) {
            return back()->with('error', "Theme [{$slug}] was not found in the marketplace.");
        }

        $downloadUrl = (string) ($entry['download_url'] ?? '');

        if ($downloadUrl === '') {
            return back()->with('error', "Marketplace entry for [{$slug}] has no download URL.");
        }

        try {
            $theme = $this->installer->installFromUrl($downloadUrl);
        } catch (RuntimeException $e) {
            return back()->with('error', "Installation failed: {$e->getMessage()}");
        }

        return redirect()
            ->route('admin.themes.index')
            ->with('success', "\"{$theme->name()}\" has been installed from the marketplace.");
    }

    // -----------------------------------------------------------------------
    // Upload
    // -----------------------------------------------------------------------

    public function upload(UploadThemeRequest $request): RedirectResponse
    {
        $file = $request->file('theme_zip');

        if ($file === null) {
            return back()->with('error', 'No file was received.');
        }

        try {
            $theme = $this->installer->installFromUpload($file);
        } catch (RuntimeException $e) {
            return back()->with('error', "Installation failed: {$e->getMessage()}");
        }

        return redirect()
            ->route('admin.themes.index')
            ->with('success', "\"{$theme->name()}\" has been installed successfully.");
    }
}

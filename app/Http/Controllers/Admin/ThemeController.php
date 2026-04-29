<?php

namespace App\Http\Controllers\Admin;

use App\Core\Contracts\ThemeContract;
use App\Core\ThemeManager;
use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ThemeController extends Controller
{
    public function __construct(
        private readonly ThemeManager $manager,
        private readonly SettingsService $settings,
    ) {
    }

    public function index(): View
    {
        $discovered = $this->manager->discover();
        $activeSlug = $this->manager->active()->slug();

        // Pull version/installed_at from DB for registered themes.
        $dbThemes = Schema::hasTable('themes')
            ? DB::table('themes')->get()->keyBy('slug')
            : collect();

        return view('admin.themes.index', compact('discovered', 'activeSlug', 'dbThemes'));
    }

    public function activate(string $slug): RedirectResponse
    {
        $theme = $this->manager->discover()
            ->first(fn (ThemeContract $t) => $t->slug() === $slug);

        if ($theme === null) {
            return back()->with('error', "Theme [{$slug}] not found.");
        }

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

        // Keep the settings table in sync so the Settings page reflects the change.
        $this->settings->set('active_theme', $slug);

        // Clear compiled views so the new theme's paths take effect immediately.
        Artisan::call('view:clear');

        return back()->with('success', "\"{$theme->name()}\" is now the active theme.");
    }
}

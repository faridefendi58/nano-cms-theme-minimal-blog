<?php

namespace App\Http\Controllers\Admin;

use App\Core\ThemeManager;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Services\SettingsService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SettingsService $settings,
        private readonly ThemeManager $themes,
    ) {
    }

    public function index(): View
    {
        return view('admin.settings.index', [
            'settings'   => $this->settings->all(),
            'allThemes'  => $this->themes->discover(),
            'activeSlug' => $this->themes->active()->slug(),
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $previousTheme = $this->settings->get('active_theme', '');
        $newTheme      = $data['active_theme'] ?? '';

        $this->settings->setMany($data);

        // When the active theme changed, sync the themes table and clear views.
        if ($newTheme !== '' && $newTheme !== $previousTheme) {
            $this->themes->activate($newTheme);
            Artisan::call('view:clear');
        }

        return back()->with('success', 'Settings saved.');
    }
}

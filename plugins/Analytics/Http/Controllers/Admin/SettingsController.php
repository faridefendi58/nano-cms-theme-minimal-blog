<?php

namespace Plugins\Analytics\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Plugins\Analytics\Http\Requests\Admin\UpdateSettingsRequest;

class SettingsController extends Controller
{
    public function __construct(private readonly SettingsService $settings) {}

    public function index(): View
    {
        /** @phpstan-ignore argument.type */
        return view('analytics::admin.settings', [
            'enabled' => (bool) $this->settings->get('analytics_enabled', false),
            'ga4Id'   => $this->settings->get('analytics_ga4_id', ''),
            'gtmId'   => $this->settings->get('analytics_gtm_id', ''),
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $this->settings->setMany([
            'analytics_enabled' => $request->boolean('enabled') ? '1' : '0',
            'analytics_ga4_id'  => $request->input('ga4_id', ''),
            'analytics_gtm_id'  => $request->input('gtm_id', ''),
        ]);

        return back()->with('success', 'Analytics settings saved.');
    }
}

<?php

namespace Plugins\Analytics;

use App\Core\Contracts\PluginContract;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

class Plugin implements PluginContract
{
    public function name(): string
    {
        return 'Analytics';
    }

    public function slug(): string
    {
        return 'analytics';
    }

    public function version(): string
    {
        return '1.0.0';
    }

    public function install(): void {}

    public function boot(): void
    {
        View::addNamespace('analytics', plugins_path('Analytics/resources/views'));

        Route::middleware('web')->group(plugins_path('Analytics/routes/web.php'));
    }

    public function deactivate(): void {}

    /** @return array<string> */
    public function requires(): array
    {
        return [];
    }

    public function cmsRequires(): string
    {
        return '>=1.0.0';
    }

    public function upgrade(string $fromVersion): void {}

    /**
     * @return array<int, array{title: string, adminOnly?: bool, items: array<int, array{label: string, route: string, pattern: string, icon: string}>}>
     */
    public function adminMenu(): array
    {
        return [
            [
                'title'     => 'Analytics',
                'adminOnly' => true,
                'items'     => [
                    [
                        'label'   => 'Tracking Code',
                        'route'   => 'admin.analytics.settings',
                        'pattern' => 'admin.analytics.*',
                        'icon'    => 'analytics',
                    ],
                ],
            ],
        ];
    }

    /** @return array<int, array{label: string, route: string, pattern: string, authOnly?: bool}> */
    public function navMenu(): array
    {
        return [];
    }
}

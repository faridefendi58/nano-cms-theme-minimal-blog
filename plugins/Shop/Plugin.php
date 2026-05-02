<?php

namespace Plugins\Shop;

use App\Core\Contracts\PluginContract;
use App\Core\DashboardWidget;
use App\Events\CollectDashboardWidgets;
use App\Models\User;
use App\Services\SettingsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Plugins\Shop\Enums\OrderStatus;
use Plugins\Shop\Models\Order;
use Plugins\Shop\Models\Product;
use Plugins\Shop\Policies\OrderPolicy;
use Plugins\Shop\Policies\ProductPolicy;
use Plugins\Shop\Services\CartService;

class Plugin implements PluginContract
{
    public function name(): string
    {
        return 'Shop';
    }

    public function slug(): string
    {
        return 'shop';
    }

    public function version(): string
    {
        return '1.0.0';
    }

    public function install(): void
    {
        \Illuminate\Support\Facades\Artisan::call('migrate', [
            '--path'  => 'plugins/Shop/Database/Migrations',
            '--force' => true,
        ]);
    }

    public function boot(): void
    {
        // Self-healing migration guard: if the shop tables were never created
        // (e.g. plugin was activated before install() contained migration logic),
        // run them now so the plugin is never broken on an existing installation.
        if (!Schema::hasTable('products')) {
            \Illuminate\Support\Facades\Artisan::call('migrate', [
                '--path'  => 'plugins/Shop/Database/Migrations',
                '--force' => true,
            ]);
        }

        // Merge persisted settings from the database into the 'shop' config,
        // allowing admins to override file-based defaults at runtime.
        $this->applyDatabaseSettings();

        // View namespace: shop::index, shop::show, …
        View::addNamespace('shop', plugins_path('Shop/resources/views'));

        // Routes
        Route::middleware('web')->group(plugins_path('Shop/routes/web.php'));

        // Policies
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);

        // CartService is request-scoped (session is per-request)
        app()->scoped(CartService::class);

        // Dynamic User → orders relationship
        User::resolveRelationUsing(
            'shopOrders',
            fn (User $user) => $user->hasMany(Order::class),
        );

        // Dashboard widgets
        Event::listen(
            CollectDashboardWidgets::class,
            function (CollectDashboardWidgets $event): void {
                /** @var \App\Models\User|null $user */
                $user = Auth::user();

                if ($user === null || ! $user->isAdmin()) {
                    return;
                }

                $pending = Order::where('status', OrderStatus::PendingPayment)->count();

                $event->add(
                    new DashboardWidget(
                        'Active Products',
                        Product::where('is_active', true)->count(),
                        'emerald',
                    ),
                    new DashboardWidget(
                        'Pending Orders',
                        $pending,
                        $pending > 0 ? 'yellow' : 'gray',
                        href: $pending > 0
                            ? route('admin.shop.orders.index', ['status' => 'pending_payment'])
                            : null,
                        description: $pending > 0 ? 'Awaiting payment confirmation' : null,
                        urgent: $pending > 0,
                    ),
                );
            },
        );
    }

    public function deactivate(): void
    {
        // No runtime teardown required; routes/views are registered per-request.
    }

    /**
     * @return array<string>
     */
    public function requires(): array
    {
        return [];
    }

    public function cmsRequires(): string
    {
        return '>=1.0.0';
    }

    public function upgrade(string $fromVersion): void
    {
        // Add version-specific upgrade logic here as Shop evolves.
    }

    /**
     * @return array<int, array{title: string, adminOnly?: bool, items: array<int, array{label: string, route: string, pattern: string, icon: string}>}>
     */
    public function adminMenu(): array
    {
        return [
            [
                'title'     => 'Shop',
                'adminOnly' => true,
                'items'     => [
                    [
                        'label'   => 'Products',
                        'route'   => 'admin.shop.products.index',
                        'pattern' => 'admin.shop.products.*',
                        'icon'    => 'shop',
                    ],
                    [
                        'label'   => 'Categories',
                        'route'   => 'admin.shop.categories.index',
                        'pattern' => 'admin.shop.categories.*',
                        'icon'    => 'folder',
                    ],
                    [
                        'label'   => 'Orders',
                        'route'   => 'admin.shop.orders.index',
                        'pattern' => 'admin.shop.orders.*',
                        'icon'    => 'order',
                    ],
                    [
                        'label'   => 'Coupons',
                        'route'   => 'admin.shop.coupons.index',
                        'pattern' => 'admin.shop.coupons.*',
                        'icon'    => 'coupon',
                    ],
                    [
                        'label'   => 'Settings',
                        'route'   => 'admin.shop.settings',
                        'pattern' => 'admin.shop.settings*',
                        'icon'    => 'settings',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{label: string, route: string, pattern: string, authOnly?: bool}>
     */
    public function navMenu(): array
    {
        return [
            ['label' => 'Shop', 'route' => 'shop.index', 'pattern' => 'shop.*'],
        ];
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    /**
     * Read shop_* keys from the settings table and push them into the 'shop' config,
     * so all parts of the application see up-to-date values via config('shop.*').
     */
    private function applyDatabaseSettings(): void
    {
        try {
            /** @var SettingsService $settings */
            $settings = app(SettingsService::class);

            $map = [
                'shop_per_page'                => ['shop.per_page',                 'int'],
                'shop_currency'                => ['shop.currency',                 'string'],
                'shop_currency_symbol'         => ['shop.currency_symbol',          'string'],
                'shop_guest_checkout'          => ['shop.guest_checkout',           'bool'],
                'shop_free_shipping_threshold' => ['shop.free_shipping_threshold',  'float_nullable'],
                'shop_shipping_rate'           => ['shop.shipping_rate',            'float'],
            ];

            foreach ($map as $dbKey => [$configKey, $cast]) {
                $raw = $settings->get($dbKey);

                if ($raw === null) {
                    continue;
                }

                $value = match ($cast) {
                    'int'          => (int) $raw,
                    'float'        => (float) $raw,
                    'bool'         => $raw === '1' || $raw === 'true',
                    'float_nullable' => $raw === '' ? null : (float) $raw,
                    default        => (string) $raw,
                };

                Config::set($configKey, $value);
            }
        } catch (\Exception) {
            // Settings table may not exist yet (before first migration). Silently use config file defaults.
        }
    }
}

<?php

namespace Plugins\Membership;

use App\Core\Contracts\PluginContract;
use App\Core\DashboardWidget;
use App\Events\CollectDashboardWidgets;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Plugins\Membership\Enums\PaymentStatus;
use Plugins\Membership\Enums\SubscriptionStatus;
use Plugins\Membership\Models\Membership;
use Plugins\Membership\Models\Payment;

class Plugin implements PluginContract
{
    public function slug(): string
    {
        return 'membership';
    }

    public function name(): string
    {
        return 'Membership';
    }

    public function version(): string
    {
        return '1.0.0';
    }

    /**
     * @return array<string>
     */
    public function requires(): array
    {
        return [];
    }

    public function install(): void
    {
        // Migrations live in database/migrations/ (existing files are not re-run).
        // Future membership-only migrations go in plugins/Membership/Database/Migrations/.
    }

    public function boot(): void
    {
        // Register plugin routes
        Route::middleware('web')->group(plugins_path('Membership/routes/web.php'));

        // Register view namespace — views/membership/show → membership::show
        View::addNamespace('membership', plugins_path('Membership/resources/views'));

        // Register dynamic User relationships so core User has no plugin imports
        User::resolveRelationUsing(
            'membership',
            fn (User $user) => $user->hasOne(Membership::class)->latestOfMany(),
        );

        User::resolveRelationUsing(
            'memberships',
            fn (User $user) => $user->hasMany(Membership::class),
        );

        User::resolveRelationUsing(
            'payments',
            fn (User $user) => $user->hasMany(Payment::class),
        );

        Event::listen(CollectDashboardWidgets::class, function (CollectDashboardWidgets $event): void {
            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            if ($user === null || ! $user->isAdmin()) {
                return;
            }

            $pending = Payment::where('status', PaymentStatus::Pending)->count();

            $event->add(
                new DashboardWidget(
                    'Active Members',
                    Membership::where('status', SubscriptionStatus::Active)->count(),
                    'green',
                ),
                new DashboardWidget(
                    'Pending Payments',
                    $pending,
                    $pending > 0 ? 'yellow' : 'gray',
                    href: $pending > 0 ? route('admin.payments.index', ['status' => 'pending']) : null,
                    description: $pending > 0 ? 'Requires review' : null,
                    urgent: $pending > 0,
                ),
            );
        });
    }

    public function deactivate(): void {}

    public function cmsRequires(): string
    {
        return '>=1.0.0';
    }

    public function upgrade(string $fromVersion): void
    {
        // Add version-specific upgrade logic here as Membership evolves.
        // Example: if (version_compare($fromVersion, '1.1.0', '<')) { ... }
    }

    /**
     * @return array<int, array{title: string, adminOnly?: bool, items: array<int, array{label: string, route: string, pattern: string, icon: string}>}>
     */
    public function adminMenu(): array
    {
        return [
            [
                'title'     => 'Membership',
                'adminOnly' => true,
                'items'     => [
                    ['label' => 'Payments', 'route' => 'admin.payments.index', 'pattern' => 'admin.payments.*', 'icon' => 'payment'],
                    ['label' => 'Plans',    'route' => 'admin.plans.index',    'pattern' => 'admin.plans.*',    'icon' => 'plan'],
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
            ['label' => 'Membership', 'route' => 'membership.show', 'pattern' => 'membership.*', 'authOnly' => true],
        ];
    }
}

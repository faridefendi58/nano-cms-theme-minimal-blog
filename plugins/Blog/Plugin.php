<?php

namespace Plugins\Blog;

use App\Core\Contracts\PluginContract;
use App\Core\DashboardWidget;
use App\Events\CollectDashboardWidgets;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Plugins\Blog\Enums\ArticleStatus;
use Plugins\Blog\Models\Article;
use Plugins\Blog\Policies\ArticlePolicy;

class Plugin implements PluginContract
{
    public function name(): string
    {
        return 'Blog';
    }

    public function slug(): string
    {
        return 'blog';
    }

    public function version(): string
    {
        return '1.0.0';
    }

    public function install(): void
    {
        // Migrations live in database/migrations/ (existing files are not re-run).
        // Future blog-only migrations go in plugins/Blog/database/migrations/.
    }

    /**
     * Called on every request while the plugin is active.
     * Registers routes, view namespace, policy, and dynamic User relationship.
     */
    public function boot(): void
    {
        View::addNamespace('blog', plugins_path('Blog/resources/views'));

        Route::middleware('web')->group(plugins_path('Blog/routes/web.php'));

        Gate::policy(Article::class, ArticlePolicy::class);

        User::resolveRelationUsing(
            'articles',
            fn (User $model) => $model->hasMany(Article::class, 'author_id'),
        );

        View::composer('welcome', function (\Illuminate\View\View $view): void {
            $view->with('latestArticles', Article::with('author')
                ->where('status', ArticleStatus::Published)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->orderByDesc('published_at')
                ->limit(3)
                ->get());
        });

        Event::listen(CollectDashboardWidgets::class, function (CollectDashboardWidgets $event): void {
            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            if ($user === null) {
                return;
            }

            if ($user->isAdmin()) {
                $event->add(
                    new DashboardWidget('Total Articles', Article::count(), 'indigo'),
                    new DashboardWidget('Published', Article::where('status', ArticleStatus::Published)->count(), 'green'),
                    new DashboardWidget('Premium', Article::where('is_premium', true)->count(), 'amber'),
                );

                return;
            }

            // Authors see only their own stats.
            $event->add(
                new DashboardWidget('My Articles', Article::where('author_id', $user->id)->count(), 'indigo'),
                new DashboardWidget(
                    'Published',
                    Article::where('author_id', $user->id)->where('status', ArticleStatus::Published)->count(),
                    'green',
                ),
                new DashboardWidget(
                    'Drafts',
                    Article::where('author_id', $user->id)->where('status', ArticleStatus::Draft)->count(),
                    'gray',
                ),
            );
        });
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

    public function upgrade(string $fromVersion): void
    {
        // Add version-specific upgrade logic here as Blog evolves.
        // Example: if (version_compare($fromVersion, '1.1.0', '<')) { ... }
    }

    /**
     * @return array<int, array{title: string, adminOnly?: bool, items: array<int, array{label: string, route: string, pattern: string, icon: string}>}>
     */
    public function adminMenu(): array
    {
        return [
            [
                'title' => 'Blog',
                'items' => [
                    ['label' => 'Articles',   'route' => 'admin.articles.index',   'pattern' => 'admin.articles.*',   'icon' => 'article'],
                    ['label' => 'Categories', 'route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'folder'],
                    ['label' => 'Tags',       'route' => 'admin.tags.index',       'pattern' => 'admin.tags.*',       'icon' => 'tag'],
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
            ['label' => 'Articles', 'route' => 'articles.index', 'pattern' => 'articles.*'],
        ];
    }
}

<?php

namespace App\Providers;

use App\Core\HookDispatcher;
use App\Core\PluginManager;
use Illuminate\Support\ServiceProvider;

class PluginServiceProvider extends ServiceProvider
{
    /**
     * Register core singleton services so they are available during boot().
     */
    public function register(): void
    {
        $this->app->singleton(PluginManager::class);
        $this->app->singleton(HookDispatcher::class);
    }

    /**
     * Boot all active plugins.
     * Each plugin's boot() registers its own routes, view namespaces,
     * policies, and event listeners.
     * Migrations are loaded from every discovered plugin regardless of
     * active status so they are available for install/uninstall workflows.
     */
    public function boot(): void
    {
        /** @var PluginManager $manager */
        $manager = $this->app->make(PluginManager::class);

        // Register migration paths for all discovered plugins.
        foreach ($manager->discover() as $plugin) {
            // Derive directory name from class: Plugins\Blog\Plugin → Blog
            $parts   = explode('\\', get_class($plugin));
            $dirName = $parts[1] ?? '';
            $path    = plugins_path($dirName . '/Database/Migrations');

            if (is_dir($path)) {
                $this->loadMigrationsFrom($path);
            }
        }

        $manager->bootAll();
    }
}

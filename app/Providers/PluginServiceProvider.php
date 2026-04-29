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
     */
    public function boot(): void
    {
        /** @var PluginManager $manager */
        $manager = $this->app->make(PluginManager::class);
        $manager->bootAll();
    }
}

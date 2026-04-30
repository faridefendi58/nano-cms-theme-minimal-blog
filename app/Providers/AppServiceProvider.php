<?php

namespace App\Providers;

use App\Console\Commands\NanoStatusCommand;
use App\Console\Commands\NanoUpgradeCommand;
use App\Services\SettingsService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SettingsService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                NanoStatusCommand::class,
                NanoUpgradeCommand::class,
            ]);
        }
    }
}

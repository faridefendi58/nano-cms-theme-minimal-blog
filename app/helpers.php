<?php

use App\Services\SettingsService;

if (! function_exists('setting')) {
    /**
     * Get a setting value via the SettingsService singleton.
     *
     * Usage:
     *   setting('site_name')              // returns value or null
     *   setting('site_name', 'MyApp')     // returns value or 'MyApp'
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SettingsService::class)->get($key, $default);
    }
}

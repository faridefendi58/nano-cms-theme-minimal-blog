<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Active Theme
    |--------------------------------------------------------------------------
    |
    | The slug of the theme that is currently active.  The ThemeManager will
    | look for themes/{slug}/Theme.php and prepend its views/ directory to
    | Laravel's ViewFinder so the theme can override any core or plugin view.
    |
    | Set to an empty string to disable theme resolution (core views only).
    |
    */

    'active_theme' => env('PLATFORM_THEME', ''),

    /*
    |--------------------------------------------------------------------------
    | Plugin Settings
    |--------------------------------------------------------------------------
    |
    | Per-plugin configuration overrides.  Each key is a plugin slug;
    | the value is a free-form array that the plugin reads via
    | config('platform.plugins.<slug>.<key>').
    |
    | Runtime enable/disable state is stored in the plugins DB table, not here.
    |
    */

    'plugins' => [
        // 'blog' => [
        //     'articles_per_page' => 12,
        // ],
    ],

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nano CMS Version
    |--------------------------------------------------------------------------
    |
    | The current version of the Nano CMS core platform.  Plugin and theme
    | manifests declare a cmsRequires() constraint against this value so that
    | incompatible extensions are caught before migrations run.
    |
    */

    'version' => '1.0.0',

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

    /*
    |--------------------------------------------------------------------------
    | Theme Marketplace Registry URL
    |--------------------------------------------------------------------------
    |
    | A publicly accessible JSON file that lists themes available for
    | one-click installation from the admin panel. The expected schema is a
    | JSON array of objects with at minimum these keys:
    |
    |   slug         string   kebab-case identifier, e.g. "minimal-blog"
    |   name         string   Human-readable name
    |   description  string   Short description shown in the marketplace
    |   version      string   Latest available version, e.g. "1.0.0"
    |   author       string   Theme author or organisation
    |   preview_url  string   URL of a screenshot / preview image
    |   download_url string   Direct URL to the installable ZIP archive
    |   requires_cms string   Min CMS version constraint, e.g. ">=1.0.0"
    |   tags         string[] Optional array of category tags
    |
    | Set to an empty string (or leave THEME_MARKETPLACE_URL unset) to disable
    | the marketplace feature.
    |
    */

    'theme_marketplace_url' => env(
        'THEME_MARKETPLACE_URL',
        'https://raw.githubusercontent.com/faridefendi58/nano-cms-theme-registry/main/themes.json'
    ),

    /*
    |--------------------------------------------------------------------------
    | Theme Marketplace Token
    |--------------------------------------------------------------------------
    |
    | A GitHub Personal Access Token (PAT) used to authenticate requests to
    | the registry JSON and theme ZIP download URLs. Required when the registry
    | repo or theme repos are private. Leave empty for public repos.
    |
    | Minimum required scope: Contents (read-only) on the relevant repos.
    |
    | Generate at: https://github.com/settings/personal-access-tokens/new
    |
    */

    'theme_marketplace_token' => env('THEME_MARKETPLACE_TOKEN', ''),

    'plugins' => [
        // 'blog' => [
        //     'articles_per_page' => 12,
        // ],
    ],

];

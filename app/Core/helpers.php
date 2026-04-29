<?php

if (! function_exists('plugins_path')) {
    /**
     * Resolve a path relative to the plugins/ root directory.
     *
     * Usage:
     *   plugins_path()               // /var/www/html/trader/plugins
     *   plugins_path('Blog')         // /var/www/html/trader/plugins/Blog
     *   plugins_path('Blog/routes')  // /var/www/html/trader/plugins/Blog/routes
     */
    function plugins_path(string $path = ''): string
    {
        return base_path($path !== '' ? 'plugins/' . ltrim($path, '/') : 'plugins');
    }
}

if (! function_exists('themes_path')) {
    /**
     * Resolve a path relative to the themes/ root directory.
     *
     * Usage:
     *   themes_path()                    // /var/www/html/trader/themes
     *   themes_path('trader-mentor')     // /var/www/html/trader/themes/trader-mentor
     */
    function themes_path(string $path = ''): string
    {
        return base_path($path !== '' ? 'themes/' . ltrim($path, '/') : 'themes');
    }
}

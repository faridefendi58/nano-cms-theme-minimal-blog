<?php

namespace App\Core\Contracts;

interface PluginContract
{
    /**
     * Human-readable display name, e.g. "Blog".
     */
    public function name(): string;

    /**
     * Unique snake_case identifier used in the plugins table, e.g. "blog".
     */
    public function slug(): string;

    /**
     * Semantic version string, e.g. "1.0.0".
     */
    public function version(): string;

    /**
     * Called once when the plugin is first installed.
     * Run migrations, seed default data, etc.
     */
    public function install(): void;

    /**
     * Called on every request while the plugin is active.
     * Register routes, view namespaces, policies, event listeners, etc.
     */
    public function boot(): void;

    /**
     * Called when the plugin is deactivated.
     * Reverse any runtime side-effects of boot() if needed.
     */
    public function deactivate(): void;

    /**
     * Slugs of other plugins that must be active before this one can run.
     *
     * @return array<string>
     */
    public function requires(): array;

    /**
     * Minimum Nano CMS version this plugin requires.
     * Use a standard version_compare operator prefix, e.g. ">=1.0.0".
     * Return an empty string to indicate no requirement.
     */
    public function cmsRequires(): string;

    /**
     * Called when the installed plugin code version is newer than the version
     * recorded in the plugins table (i.e. after a code update or git pull).
     * Run any data migrations or transformations between versions here.
     * The target version is always available via version().
     *
     * @param string $fromVersion The version previously stored in the plugins table.
     */
    public function upgrade(string $fromVersion): void;

    /**
     * Admin sidebar menu groups contributed by this plugin.
     *
     * Return an array of groups. Each group has:
     *   'title'     => string — section heading shown in the sidebar
     *   'adminOnly' => bool   — (optional, default false) hide from non-admin roles
     *   'items'     => array  — list of nav items:
     *       'label'   => string — link text
     *       'route'   => string — named route for href
     *       'pattern' => string — routeIs() pattern for active state
     *       'icon'    => string — icon key for <x-admin.nav-item>
     *
     * @return array<int, array{
     *     title: string,
     *     adminOnly?: bool,
     *     items: array<int, array{label: string, route: string, pattern: string, icon: string}>
     * }>
     */
    public function adminMenu(): array;

    /**
     * Frontend navigation items contributed by this plugin.
     *
     * Each item has:
     *   'label'    => string — link text
     *   'route'    => string — named route for href
     *   'pattern'  => string — routeIs() pattern for active state
     *   'authOnly' => bool   — (optional, default false) only show when authenticated
     *
     * @return array<int, array{label: string, route: string, pattern: string, authOnly?: bool}>
     */
    public function navMenu(): array;
}

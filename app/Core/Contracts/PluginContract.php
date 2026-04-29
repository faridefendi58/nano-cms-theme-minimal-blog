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
}

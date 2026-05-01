<?php

namespace App\Core\Contracts;

interface ThemeContract
{
    /**
     * Human-readable display name, e.g. "Trader Mentor".
     */
    public function name(): string;

    /**
     * Unique kebab-case identifier, e.g. "trader-mentor".
     */
    public function slug(): string;

    /**
     * Semantic version string, e.g. "1.0.0".
     */
    public function version(): string;

    /**
     * Absolute filesystem path to the theme's views/ directory.
     */
    public function viewPath(): string;

    /**
     * Absolute filesystem path to the compiled Vite manifest.json.
     * Returns an empty string when the theme has no compiled assets.
     */
    public function assetManifest(): string;

    /**
     * Theme configuration values (colors, fonts, layout options, etc.).
     *
     * @return array<string, mixed>
     */
    public function config(): array;

    /**
     * Static pages this theme provides.
     *
     * Each entry defines a page that the admin can edit:
     *   'slug'    => string — URL-safe identifier, e.g. 'privacy-policy'
     *   'title'   => string — default page title
     *   'content' => string — default Markdown content (used on first sync only)
     *
     * @return array<int, array{slug: string, title: string, content?: string}>
     */
    public function pages(): array;

    /**
     * Called once when the theme is first registered in the themes table.
     * Seed any default settings, create placeholder assets, etc.
     */
    public function install(): void;

    /**
     * Minimum Nano CMS version this theme requires.
     * Use a standard version_compare operator prefix, e.g. ">=1.0.0".
     * Return an empty string to indicate no requirement.
     */
    public function cmsRequires(): string;

    /**
     * Called when the installed theme code version is newer than the version
     * recorded in the themes table (i.e. after a code update or git pull).
     * Run any data migrations or transformations between versions here.
     * The target version is always available via version().
     *
     * @param string $fromVersion The version previously stored in the themes table.
     */
    public function upgrade(string $fromVersion): void;

    /**
     * Plugin slugs this theme depends on.
     *
     * The activation flow will:
     *   - Auto-enable any listed plugin that is installed but currently inactive.
     *   - Block activation if a listed plugin is not installed at all.
     *
     * Return an empty array when the theme has no plugin dependencies.
     *
     * @return array<int, string>  e.g. ['blog', 'membership']
     */
    public function requiredPlugins(): array;
}

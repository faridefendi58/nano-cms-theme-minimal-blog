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
}

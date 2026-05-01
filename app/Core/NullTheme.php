<?php

namespace App\Core;

use App\Core\Contracts\ThemeContract;

/**
 * Fallback theme used when no theme is configured or the configured theme
 * directory / class cannot be found.  Renders only core views.
 */
class NullTheme implements ThemeContract
{
    public function name(): string
    {
        return 'Core (no theme)';
    }

    public function slug(): string
    {
        return '';
    }

    public function version(): string
    {
        return '0.0.0';
    }

    public function viewPath(): string
    {
        return '';
    }

    public function assetManifest(): string
    {
        return '';
    }

    /** @return array<string, mixed> */
    public function config(): array
    {
        return [];
    }

    /** @return array<int, array{slug: string, title: string, content?: string}> */
    public function pages(): array
    {
        return [];
    }

    public function install(): void
    {
    }

    public function cmsRequires(): string
    {
        return '';
    }

    public function upgrade(string $fromVersion): void
    {
    }

    /** @return array<int, string> */
    public function requiredPlugins(): array
    {
        return [];
    }
}

<?php

namespace Themes\MinimalBlog;

use App\Core\Contracts\ThemeContract;

class Theme implements ThemeContract
{
    public function name(): string
    {
        return 'Minimal Blog';
    }

    public function slug(): string
    {
        return 'minimal-blog';
    }

    public function version(): string
    {
        return '1.1.0';
    }

    public function viewPath(): string
    {
        return base_path('themes/MinimalBlog/views');
    }

    public function assetManifest(): string
    {
        return public_path('build/manifest.json');
    }

    /** @return array<string, mixed> */
    public function config(): array
    {
        return [
            'accent'    => 'indigo',
            'font'      => 'Inter',
            'dark_mode' => false,
        ];
    }

    /** @return array<int, array{slug: string, title: string, content?: string}> */
    public function pages(): array
    {
        return [
            [
                'slug'    => 'about',
                'title'   => 'About',
                'content' => "## About\n\nTell your story here.",
            ],
        ];
    }

    public function install(): void
    {
        // Seed any default theme settings or assets on first activation.
    }

    public function cmsRequires(): string
    {
        return '>=1.0.0';
    }

    public function upgrade(string $fromVersion): void
    {
        // Add version-specific upgrade logic here as MinimalBlog evolves.
        // Example: if (version_compare($fromVersion, '1.1.0', '<')) { ... }
    }

    /** @return array<int, string> */
    public function requiredPlugins(): array
    {
        return ['blog'];
    }
}

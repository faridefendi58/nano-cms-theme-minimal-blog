<?php

namespace Themes\TraderMentor;

use App\Core\Contracts\ThemeContract;

class Theme implements ThemeContract
{
    public function name(): string
    {
        return 'Trader Mentor';
    }

    public function slug(): string
    {
        return 'trader-mentor';
    }

    public function version(): string
    {
        return '1.0.0';
    }

    public function viewPath(): string
    {
        return base_path('themes/TraderMentor/views');
    }

    /**
     * Assets are compiled into the default public/build directory by Vite,
     * so we reuse the core manifest rather than a theme-specific one.
     */
    public function assetManifest(): string
    {
        return public_path('build/manifest.json');
    }

    /** @return array<string, mixed> */
    public function config(): array
    {
        return [
            'accent'    => 'amber',
            'font'      => 'Figtree',
            'dark_mode' => true,
        ];
    }

    /** @return array<int, array{slug: string, title: string, content?: string}> */
    public function pages(): array
    {
        return [
            [
                'slug'    => 'about',
                'title'   => 'About Us',
                'content' => "## About Us\n\nTell your story here.",
            ],
            [
                'slug'    => 'contact',
                'title'   => 'Contact',
                'content' => "## Contact\n\nGet in touch with us.\n\n**Email:** hello@example.com",
            ],
            [
                'slug'    => 'privacy-policy',
                'title'   => 'Privacy Policy',
                'content' => "## Privacy Policy\n\nYour privacy policy goes here.",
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
        // Add version-specific upgrade logic here as TraderMentor evolves.
        // Example: if (version_compare($fromVersion, '1.1.0', '<')) { ... }
    }

    /** @return array<int, string> */
    public function requiredPlugins(): array
    {
        return ['blog', 'membership'];
    }
}

<?php

namespace Themes\CompanyProfile;

use App\Core\Contracts\ThemeContract;

class Theme implements ThemeContract
{
    public function name(): string
    {
        return 'Company Profile';
    }

    public function slug(): string
    {
        return 'company-profile';
    }

    public function version(): string
    {
        return '1.0.0';
    }

    public function viewPath(): string
    {
        return base_path('themes/CompanyProfile/views');
    }

    public function assetManifest(): string
    {
        return public_path('build/manifest.json');
    }

    /** @return array<string, mixed> */
    public function config(): array
    {
        return [
            'accent'    => 'blue',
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
                'title'   => 'About Us',
                'content' => "## About Us\n\nTell your company story here.",
            ],
            [
                'slug'    => 'services',
                'title'   => 'Services',
                'content' => "## Our Services\n\nDescribe what your company offers.",
            ],
            [
                'slug'    => 'contact',
                'title'   => 'Contact',
                'content' => "## Contact Us\n\nGet in touch.\n\n**Email:** hello@example.com\n\n**Phone:** +1 (555) 000-0000",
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
        // Add version-specific upgrade logic here as CompanyProfile evolves.
    }

    /** @return array<int, string> */
    public function requiredPlugins(): array
    {
        return [];
    }
}

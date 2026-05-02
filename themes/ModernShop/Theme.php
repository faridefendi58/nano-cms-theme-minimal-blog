<?php

namespace Themes\ModernShop;

use App\Core\Contracts\ThemeContract;

class Theme implements ThemeContract
{
    public function name(): string
    {
        return 'Modern Shop';
    }

    public function slug(): string
    {
        return 'modern-shop';
    }

    public function version(): string
    {
        return '1.0.0';
    }

    public function viewPath(): string
    {
        return base_path('themes/ModernShop/views');
    }

    public function assetManifest(): string
    {
        return public_path('build/manifest.json');
    }

    /** @return array<string, mixed> */
    public function config(): array
    {
        return [
            'accent'    => 'violet',
            'font'      => 'Plus Jakarta Sans',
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
                'content' => "## About Us\n\nWe're a passionate team delivering quality products straight to your door.",
            ],
            [
                'slug'    => 'shipping-policy',
                'title'   => 'Shipping Policy',
                'content' => "## Shipping Policy\n\nFree shipping on orders over a threshold. Standard delivery 3-5 business days.",
            ],
            [
                'slug'    => 'returns',
                'title'   => 'Returns & Refunds',
                'content' => "## Returns & Refunds\n\nNot happy? Return within 30 days for a full refund.",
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
        // Seed any default theme settings on first activation.
    }

    public function cmsRequires(): string
    {
        return '>=1.0.0';
    }

    public function upgrade(string $fromVersion): void
    {
        // Version-specific upgrade logic as ModernShop evolves.
    }

    /** @return array<int, string> */
    public function requiredPlugins(): array
    {
        return ['shop'];
    }
}

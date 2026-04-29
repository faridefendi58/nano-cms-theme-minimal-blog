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
        return '1.0.0';
    }

    public function viewPath(): string
    {
        return base_path('themes/minimal-blog/views');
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
}

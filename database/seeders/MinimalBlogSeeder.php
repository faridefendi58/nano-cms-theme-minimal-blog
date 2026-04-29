<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeds a Blog-only deployment of the platform.
 *
 * Only the Blog plugin is registered as active.
 * The Membership plugin is intentionally omitted — its routes, views, and
 * admin nav items will be absent because the plugin is never booted.
 *
 * Also activates the minimal-blog theme instead of trader-mentor.
 *
 * Usage:
 *   php artisan db:seed --class=MinimalBlogSeeder --force
 */
class MinimalBlogSeeder extends Seeder
{
    public function run(): void
    {
        // ── Plans (Membership-specific — skip entirely) ──────────────────

        // ── Blog plugin ──────────────────────────────────────────────────
        $this->call(\Plugins\Blog\Database\Seeders\BlogPluginSeeder::class);

        // ── Minimal-blog theme ────────────────────────────────────────────
        \Illuminate\Support\Facades\DB::table('themes')->upsert(
            [
                'slug'         => 'minimal-blog',
                'name'         => 'Minimal Blog',
                'version'      => '1.0.0',
                'is_active'    => true,
                'installed_at' => now(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            uniqueBy: ['slug'],
            update: ['name', 'version', 'is_active'],
        );
    }
}

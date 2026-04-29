<?php

namespace Plugins\Blog\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogPluginSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('plugins')->updateOrInsert(
            ['slug' => 'blog'],
            [
                'name'         => 'Blog',
                'version'      => '1.0.0',
                'is_active'    => true,
                'installed_at' => now(),
                'settings'     => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        );
    }
}

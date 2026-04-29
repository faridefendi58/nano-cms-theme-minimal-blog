<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TraderMentorThemeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('themes')->upsert(
            [
                'slug'         => 'trader-mentor',
                'name'         => 'Trader Mentor',
                'version'      => '1.0.0',
                'is_active'    => true,
                'installed_at' => now(),
            ],
            uniqueBy: ['slug'],
            update: ['name', 'version', 'is_active'],
        );
    }
}

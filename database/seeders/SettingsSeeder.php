<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // Determine the current active theme slug from env (developer default).
        $activeTheme = (string) config('platform.active_theme', 'trader-mentor');

        $defaults = [
            'site_name'        => config('app.name', 'TraderMentor'),
            'site_description' => 'Professional trading education and mentorship.',
            'admin_email'      => config('mail.from.address', 'admin@example.com'),
            'contact_email'    => null,
            'items_per_page'   => '12',
            'footer_text'      => null,
            'active_theme'     => $activeTheme,
        ];

        foreach ($defaults as $key => $value) {
            DB::table('settings')->upsert(
                ['key' => $key, 'value' => $value, 'updated_at' => now(), 'created_at' => now()],
                ['key'],
                ['value', 'updated_at'],
            );
        }
    }
}

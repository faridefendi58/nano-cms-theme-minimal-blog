<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(\Plugins\Membership\Database\Seeders\PlanSeeder::class);
        $this->call(\Plugins\Blog\Database\Seeders\BlogPluginSeeder::class);
        $this->call(\Plugins\Membership\Database\Seeders\MembershipPluginSeeder::class);
        $this->call(TraderMentorThemeSeeder::class);
        $this->call(SettingsSeeder::class);
    }
}

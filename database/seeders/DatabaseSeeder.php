<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Plugins\Blog\Database\Seeders\BlogPluginSeeder;
use Plugins\Membership\Database\Seeders\PlanSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PlanSeeder::class);
        $this->call(BlogPluginSeeder::class);
        $this->call(TraderMentorThemeSeeder::class);
        $this->call(SettingsSeeder::class);
    }
}

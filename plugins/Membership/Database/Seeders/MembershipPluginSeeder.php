<?php

namespace Plugins\Membership\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembershipPluginSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('plugins')->updateOrInsert(
            ['slug' => 'membership'],
            [
                'name'         => 'Membership',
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

<?php

namespace Plugins\Membership\Database\Seeders;

use Illuminate\Database\Seeder;
use Plugins\Membership\Enums\PlanFeature;
use Plugins\Membership\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $instructions = implode("\n", [
            'Bank Transfer Details',
            '─────────────────────────────',
            'Bank Name    : TraderMentor Bank',
            'Account Name : TraderMentor Pte Ltd',
            'Account No   : 123-456-7890',
            '',
            'Reference    : Use your invoice number (e.g. TM-20260427-00001)',
            '',
            'Please allow up to 24 hours for payment verification.',
        ]);

        Plan::firstOrCreate(
            ['slug' => 'basic'],
            [
                'name'                 => 'Basic',
                'description'          => 'Access all premium trading articles and market analysis.',
                'price'                => '29.00',
                'duration_days'        => 30,
                'is_active'            => true,
                'sort_order'           => 1,
                'features'             => [
                    PlanFeature::PremiumArticles->value => true,
                    PlanFeature::DownloadFiles->value   => false,
                    PlanFeature::ViewVideos->value      => false,
                ],
                'payment_instructions' => $instructions,
            ]
        );

        Plan::firstOrCreate(
            ['slug' => 'premium'],
            [
                'name'                 => 'Premium',
                'description'          => 'Full access: premium articles, video content, and downloadable resources.',
                'price'                => '79.00',
                'duration_days'        => 30,
                'is_active'            => true,
                'sort_order'           => 2,
                'features'             => [
                    PlanFeature::PremiumArticles->value => true,
                    PlanFeature::DownloadFiles->value   => true,
                    PlanFeature::ViewVideos->value      => true,
                ],
                'payment_instructions' => $instructions,
            ]
        );
    }
}

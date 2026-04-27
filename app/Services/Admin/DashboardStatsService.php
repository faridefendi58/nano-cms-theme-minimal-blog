<?php

namespace App\Services\Admin;

use App\Enums\ArticleStatus;
use App\Enums\PaymentStatus;
use App\Enums\SubscriptionStatus;
use App\Models\Article;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\User;

class DashboardStatsService
{
    /**
     * @return array<string, int>
     */
    public function gather(): array
    {
        return [
            'total_users'        => User::count(),
            'active_members'     => Membership::where('status', SubscriptionStatus::Active)->count(),
            'pending_payments'   => Payment::where('status', PaymentStatus::Pending)->count(),
            'total_articles'     => Article::count(),
            'published_articles' => Article::where('status', ArticleStatus::Published)->count(),
            'premium_articles'   => Article::where('is_premium', true)->count(),
        ];
    }
}

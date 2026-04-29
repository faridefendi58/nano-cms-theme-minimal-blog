<?php

namespace App\Services\Admin;

use App\Models\User;
use Plugins\Blog\Enums\ArticleStatus;
use Plugins\Blog\Models\Article;
use Plugins\Membership\Enums\PaymentStatus;
use Plugins\Membership\Enums\SubscriptionStatus;
use Plugins\Membership\Models\Membership;
use Plugins\Membership\Models\Payment;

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

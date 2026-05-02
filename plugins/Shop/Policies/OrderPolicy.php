<?php

namespace Plugins\Shop\Policies;

use App\Models\User;
use Plugins\Shop\Models\Order;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    public function uploadProof(User $user, Order $order): bool
    {
        return ($user->isAdmin() || $order->user_id === $user->id)
            && $order->canUploadProof();
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->isAdmin() && ! $order->status->isFinal();
    }
}

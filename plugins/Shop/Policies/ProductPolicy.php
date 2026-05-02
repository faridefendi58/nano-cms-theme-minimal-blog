<?php

namespace Plugins\Shop\Policies;

use App\Models\User;
use Plugins\Shop\Models\Product;

class ProductPolicy
{
    public function viewAny(?User $user): bool
    {
        return true; // public storefront
    }

    public function view(?User $user, Product $product): bool
    {
        return $product->is_active || ($user !== null && $user->isAdmin());
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->isAdmin();
    }
}

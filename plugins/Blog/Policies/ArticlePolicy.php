<?php

namespace Plugins\Blog\Policies;

use App\Enums\Role;
use App\Models\User;
use Plugins\Blog\Models\Article;

class ArticlePolicy
{
    /**
     * Admins bypass every policy check.
     */
    public function before(User $user): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Any visitor (including guests via optional auth) may view published articles.
     * Premium articles additionally require an active membership.
     */
    public function view(?User $user, Article $article): bool
    {
        if (! $article->isPublished()) {
            return false;
        }

        if ($article->is_premium) {
            return $user !== null && $user->canAccessPremiumContent();
        }

        return true;
    }

    /**
     * Authors and admins may create articles.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(Role::Author, Role::Admin);
    }

    /**
     * Authors may only update their own articles; admins bypass via before().
     */
    public function update(User $user, Article $article): bool
    {
        return $user->hasRole(Role::Author) && $article->author_id === $user->id;
    }

    /**
     * Authors may only delete their own articles; admins bypass via before().
     */
    public function delete(User $user, Article $article): bool
    {
        return $user->hasRole(Role::Author) && $article->author_id === $user->id;
    }
}

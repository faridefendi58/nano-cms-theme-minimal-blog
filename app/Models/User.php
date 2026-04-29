<?php

namespace App\Models;

use App\Enums\MembershipStatus;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property Role             $role
 * @property MembershipStatus $membership_status
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Plugins\Blog\Models\Article> $articles
 * @property-read \Plugins\Membership\Models\Membership|null $membership
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Plugins\Membership\Models\Membership> $memberships
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Plugins\Membership\Models\Payment> $payments
 * @method \Illuminate\Database\Eloquent\Relations\HasOne<\Plugins\Membership\Models\Membership,$this> membership()
 * @method \Illuminate\Database\Eloquent\Relations\HasMany<\Plugins\Membership\Models\Membership,$this> memberships()
 * @method \Illuminate\Database\Eloquent\Relations\HasMany<\Plugins\Membership\Models\Payment,$this> payments()
 */
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'membership_status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => Role::class,
            'membership_status' => MembershipStatus::class,
        ];
    }

    // ---------------------------------------------------------------------------
    // Role helpers
    // ---------------------------------------------------------------------------

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    public function isAuthor(): bool
    {
        return $this->role === Role::Author;
    }

    public function isMember(): bool
    {
        return $this->role === Role::Member;
    }

    public function hasRole(Role $role): bool
    {
        return $this->role === $role;
    }

    public function hasAnyRole(Role ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    // ---------------------------------------------------------------------------
    // Membership helpers
    // ---------------------------------------------------------------------------

    public function hasActiveMembership(): bool
    {
        return $this->membership_status === MembershipStatus::Active;
    }

    public function canAccessPremiumContent(): bool
    {
        return $this->hasActiveMembership()
            && $this->hasAnyRole(Role::Member, Role::Author, Role::Admin);
    }

    // ---------------------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------------------

    // articles() is dynamically registered by the Blog plugin via
    // User::resolveRelationUsing() in Plugins\Blog\Plugin::boot().

    // membership(), memberships(), and payments() are dynamically registered by
    // the Membership plugin via User::resolveRelationUsing() in
    // Plugins\Membership\Plugin::boot().
}

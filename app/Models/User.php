<?php

namespace App\Models;

use App\Enums\MembershipStatus;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property Role             $role
 * @property MembershipStatus $membership_status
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

    /** @return HasMany<Article, $this> */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    /** Latest membership record (any status). */
    /** @return HasOne<Membership, $this> */
    public function membership(): HasOne
    {
        return $this->hasOne(Membership::class)->latestOfMany();
    }

    /** @return HasMany<Membership, $this> */
    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}

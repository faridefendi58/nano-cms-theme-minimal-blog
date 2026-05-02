<?php

namespace Plugins\Shop\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Plugins\Shop\Enums\CouponType;

/**
 * @property int                                $id
 * @property string                             $code
 * @property CouponType                         $type
 * @property float                              $value
 * @property float|null                         $minimum_order
 * @property int|null                           $max_uses
 * @property int                                $uses_count
 * @property bool                               $is_active
 * @property \Illuminate\Support\Carbon|null    $expires_at
 * @property \Illuminate\Support\Carbon         $created_at
 * @property \Illuminate\Support\Carbon         $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Order> $orders
 */
class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'minimum_order',
        'max_uses',
        'uses_count',
        'is_active',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'type'          => CouponType::class,
            'value'         => 'decimal:2',
            'minimum_order' => 'decimal:2',
            'is_active'     => 'boolean',
            'expires_at'    => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /** @return HasMany<Order, $this> */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * Active, non-expired coupons with remaining uses.
     *
     * @param Builder<self> $query
     */
    public function scopeUsable(Builder $query): void
    {
        $query->where('is_active', true)
              ->where(fn (Builder $q) => $q
                  ->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now()))
              ->where(fn (Builder $q) => $q
                  ->whereNull('max_uses')
                  ->orWhereRaw('uses_count < max_uses'));
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isUsable(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->max_uses !== null && $this->uses_count >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function isApplicableTo(float $subtotal): bool
    {
        if (! $this->isUsable()) {
            return false;
        }

        if ($this->minimum_order !== null && $subtotal < (float) $this->minimum_order) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $subtotal): float
    {
        return $this->type->calculateDiscount((float) $this->value, $subtotal);
    }
}

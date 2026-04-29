<?php

namespace Plugins\Membership\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Plugins\Membership\Enums\PlanFeature;

/**
 * @property int                        $id
 * @property string                     $name
 * @property string                     $slug
 * @property string|null                $description
 * @property float                      $price
 * @property int                        $duration_days
 * @property bool                       $is_active
 * @property int                        $sort_order
 * @property array<string, bool>|null   $features
 * @property string|null                $payment_instructions
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'duration_days',
        'is_active',
        'sort_order',
        'features',
        'payment_instructions',
    ];

    protected function casts(): array
    {
        return [
            'price'     => 'decimal:2',
            'is_active' => 'boolean',
            'features'  => 'array',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /** @return HasMany<Membership, $this> */
    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /** @param Builder<Plan> $query
     *  @return Builder<Plan>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function hasFeature(PlanFeature $feature): bool
    {
        $features = $this->features ?? [];
        return (bool) ($features[$feature->value] ?? false);
    }

    public function isFree(): bool
    {
        return (float) $this->price === 0.0;
    }

    public function formattedPrice(): string
    {
        return $this->isFree() ? 'Free' : '$' . number_format((float) $this->price, 2);
    }
}

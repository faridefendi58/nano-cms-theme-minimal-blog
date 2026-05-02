<?php

namespace Plugins\Shop\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Plugins\Shop\Database\Factories\OrderFactory;
use Plugins\Shop\Enums\OrderStatus;

/**
 * @property int                                $id
 * @property int|null                           $user_id
 * @property string                             $order_number
 * @property OrderStatus                        $status
 * @property float                              $subtotal
 * @property float                              $discount
 * @property float                              $shipping_cost
 * @property float                              $total
 * @property int|null                           $coupon_id
 * @property string|null                        $coupon_code
 * @property string                             $shipping_name
 * @property string                             $shipping_email
 * @property string|null                        $shipping_phone
 * @property string                             $shipping_address
 * @property string                             $shipping_city
 * @property string|null                        $shipping_state
 * @property string|null                        $shipping_postal_code
 * @property string                             $shipping_country
 * @property string|null                        $notes
 * @property string|null                        $payment_proof
 * @property \Illuminate\Support\Carbon|null    $payment_proof_uploaded_at
 * @property \Illuminate\Support\Carbon|null    $shipped_at
 * @property \Illuminate\Support\Carbon|null    $delivered_at
 * @property \Illuminate\Support\Carbon         $created_at
 * @property \Illuminate\Support\Carbon         $updated_at
 * @property-read User|null                     $user
 * @property-read Coupon|null                   $coupon
 * @property-read \Illuminate\Database\Eloquent\Collection<int, OrderItem> $items
 */
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'subtotal',
        'discount',
        'shipping_cost',
        'total',
        'coupon_id',
        'coupon_code',
        'shipping_name',
        'shipping_email',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'shipping_postal_code',
        'shipping_country',
        'notes',
        'payment_proof',
        'payment_proof_uploaded_at',
        'shipped_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'status'                    => OrderStatus::class,
            'subtotal'                  => 'decimal:2',
            'discount'                  => 'decimal:2',
            'shipping_cost'             => 'decimal:2',
            'total'                     => 'decimal:2',
            'payment_proof_uploaded_at' => 'datetime',
            'shipped_at'                => 'datetime',
            'delivered_at'              => 'datetime',
        ];
    }

    protected static function newFactory(): OrderFactory
    {
        return OrderFactory::new();
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Coupon, $this> */
    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    /** @return HasMany<OrderItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * @param Builder<self> $query
     */
    public function scopePendingPayment(Builder $query): void
    {
        $query->where('status', OrderStatus::PendingPayment);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isPendingPayment(): bool
    {
        return $this->status === OrderStatus::PendingPayment;
    }

    public function isProcessing(): bool
    {
        return $this->status === OrderStatus::Processing;
    }

    public function isCancelled(): bool
    {
        return $this->status === OrderStatus::Cancelled;
    }

    public function canUploadProof(): bool
    {
        return $this->status === OrderStatus::PendingPayment
            && $this->payment_proof === null;
    }
}

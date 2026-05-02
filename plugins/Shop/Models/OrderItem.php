<?php

namespace Plugins\Shop\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Plugins\Shop\Enums\ProductType;

/**
 * @property int         $id
 * @property int         $order_id
 * @property int|null    $product_id
 * @property string      $product_name
 * @property string|null $product_sku
 * @property ProductType $product_type
 * @property float       $unit_price
 * @property int         $quantity
 * @property float       $total
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read Order        $order
 * @property-read Product|null $product
 */
class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_sku',
        'product_type',
        'unit_price',
        'quantity',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'product_type' => ProductType::class,
            'unit_price'   => 'decimal:2',
            'total'        => 'decimal:2',
            'quantity'     => 'integer',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /** @return BelongsTo<Order, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

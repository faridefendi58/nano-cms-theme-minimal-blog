<?php

namespace Plugins\Shop\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Plugins\Shop\Database\Factories\ProductFactory;
use Plugins\Shop\Enums\ProductType;

/**
 * @property int                                $id
 * @property int|null                           $category_id
 * @property string                             $name
 * @property string                             $slug
 * @property string                             $description
 * @property string|null                        $short_description
 * @property ProductType                        $type
 * @property float                              $price
 * @property float|null                         $sale_price
 * @property string|null                        $sku
 * @property int|null                           $stock
 * @property float|null                         $weight
 * @property bool                               $is_active
 * @property bool                               $is_featured
 * @property string|null                        $cover_image
 * @property string|null                        $digital_file
 * @property string|null                        $seo_title
 * @property string|null                        $seo_description
 * @property \Illuminate\Support\Carbon         $created_at
 * @property \Illuminate\Support\Carbon         $updated_at
 * @property-read ProductCategory|null          $category
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ProductImage> $images
 */
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'type',
        'price',
        'sale_price',
        'sku',
        'stock',
        'weight',
        'is_active',
        'is_featured',
        'cover_image',
        'digital_file',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'type'       => ProductType::class,
            'price'      => 'decimal:2',
            'sale_price' => 'decimal:2',
            'weight'     => 'decimal:2',
            'is_active'  => 'boolean',
            'is_featured'=> 'boolean',
        ];
    }

    protected static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /** @return BelongsTo<ProductCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    /** @return HasMany<ProductImage, $this> */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    /**
     * Only active, publicly-visible products.
     *
     * @param Builder<self> $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Only featured products.
     *
     * @param Builder<self> $query
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /** Effective selling price (sale price if set, otherwise regular price). */
    public function effectivePrice(): float
    {
        return (float) ($this->sale_price ?? $this->price);
    }

    public function isOnSale(): bool
    {
        return $this->sale_price !== null && (float) $this->sale_price < (float) $this->price;
    }

    public function isInStock(): bool
    {
        return $this->stock === null || $this->stock > 0;
    }

    public function isPhysical(): bool
    {
        return $this->type === ProductType::Physical;
    }

    public function isDigital(): bool
    {
        return $this->type === ProductType::Digital;
    }
}

<?php

namespace Plugins\Shop\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Plugins\Shop\Enums\ProductType;
use Plugins\Shop\Models\Product;
use Plugins\Shop\Models\ProductCategory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);
        $price = $this->faker->randomFloat(2, 5, 500);

        return [
            'category_id'       => ProductCategory::factory(),
            'name'              => ucwords($name),
            'slug'              => Str::slug($name),
            'description'       => $this->faker->paragraphs(3, true),
            'short_description' => $this->faker->sentence(15),
            'type'              => ProductType::Physical,
            'price'             => $price,
            'sale_price'        => $this->faker->optional(0.3)->randomFloat(2, 1, $price - 1),
            'sku'               => strtoupper(Str::random(8)),
            'stock'             => $this->faker->optional(0.8)->numberBetween(0, 200),
            'weight'            => $this->faker->optional()->randomFloat(2, 0.1, 10),
            'is_active'         => $this->faker->boolean(80),
            'is_featured'       => $this->faker->boolean(20),
            'cover_image'       => null,
            'digital_file'      => null,
            'seo_title'         => null,
            'seo_description'   => null,
        ];
    }

    public function active(): static
    {
        return $this->state(['is_active' => true]);
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true, 'is_active' => true]);
    }

    public function digital(): static
    {
        return $this->state(['type' => ProductType::Digital, 'stock' => null, 'weight' => null]);
    }
}

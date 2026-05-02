<?php

namespace Plugins\Shop\Database\Seeders;

use Illuminate\Database\Seeder;
use Plugins\Shop\Models\Order;
use Plugins\Shop\Models\OrderItem;
use Plugins\Shop\Models\Product;
use Plugins\Shop\Models\ProductCategory;

class ShopPluginSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $categories = ProductCategory::factory(6)
            ->create();

        // Create products spread across categories
        foreach ($categories as $category) {
            Product::factory(5)
                ->active()
                ->create(['category_id' => $category->id]);
        }

        // A few featured products
        Product::factory(3)->featured()->create([
            'category_id' => $categories->random()->id,
        ]);

        // Sample orders
        Order::factory(20)->create()->each(function (Order $order) {
            $products = Product::active()->inRandomOrder()->take(rand(1, 4))->get();

            foreach ($products as $product) {
                $qty = rand(1, 3);
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'product_sku'  => $product->sku,
                    'product_type' => $product->type->value,
                    'unit_price'   => $product->effectivePrice(),
                    'quantity'     => $qty,
                    'total'        => $product->effectivePrice() * $qty,
                ]);
            }
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('product_categories')
                  ->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->string('short_description', 500)->nullable();
            $table->enum('type', ['physical', 'digital'])->default('physical');
            $table->decimal('price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->string('sku', 100)->nullable()->unique();
            $table->unsignedInteger('stock')->nullable()->comment('null = unlimited');
            $table->decimal('weight', 8, 2)->nullable()->comment('kg, physical only');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->string('cover_image')->nullable();
            $table->string('digital_file')->nullable()->comment('storage path, digital only');
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->timestamps();

            $table->index(['is_active', 'is_featured']);
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

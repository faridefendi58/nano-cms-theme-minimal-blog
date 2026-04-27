<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('cover_image')->nullable()->after('excerpt');
            $table->string('seo_title', 70)->nullable()->after('cover_image');
            $table->string('seo_description', 160)->nullable()->after('seo_title');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['cover_image', 'seo_title', 'seo_description']);
        });
    }
};

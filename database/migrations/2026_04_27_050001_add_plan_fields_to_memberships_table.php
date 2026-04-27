<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memberships', function (Blueprint $table) {
            $table->foreignId('plan_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('plans')
                  ->nullOnDelete();
            $table->string('invoice_number')->nullable()->unique()->after('plan_id');
        });
    }

    public function down(): void
    {
        Schema::table('memberships', function (Blueprint $table) {
            $table->dropForeign(['plan_id']);
            $table->dropColumn(['plan_id', 'invoice_number']);
        });
    }
};

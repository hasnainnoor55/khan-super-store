<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // category pages, filters, counts: "active products of a category"
            $table->index(['category_id', 'is_active'], 'products_category_active_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            // admin order lists and the dashboard: "orders by status, newest first"
            $table->index(['status', 'created_at'], 'orders_status_created_index');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_category_active_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_status_created_index');
        });
    }
};
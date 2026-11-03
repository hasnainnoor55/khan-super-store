<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('rating_avg', 3, 2)->default(0)->after('sold_count');   // e.g. 4.50
            $table->unsignedInteger('reviews_count')->default(0)->after('rating_avg');
            $table->index('rating_avg');
        });

        // Fill the numbers for any reviews that already exist
        DB::statement("
            UPDATE products p SET
                reviews_count = (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1),
                rating_avg = COALESCE((SELECT ROUND(AVG(r.rating), 2) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1), 0)
        ");
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['rating_avg']);
            $table->dropColumn(['rating_avg', 'reviews_count']);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kos_listings', function (Blueprint $table) {
            $table->index(['is_available', 'gender_type', 'price_per_month']);
            $table->index(['is_available', 'gender_type']);
        });

        Schema::table('thrift_products', function (Blueprint $table) {
            $table->index(['is_sold', 'category_id']);
            $table->index(['is_sold', 'price']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::table('kos_listings', function (Blueprint $table) {
            $table->dropIndex(['is_available', 'gender_type', 'price_per_month']);
            $table->dropIndex(['is_available', 'gender_type']);
        });

        Schema::table('thrift_products', function (Blueprint $table) {
            $table->dropIndex(['is_sold', 'category_id']);
            $table->dropIndex(['is_sold', 'price']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['name']);
        });
    }
};

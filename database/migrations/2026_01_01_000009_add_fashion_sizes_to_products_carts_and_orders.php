<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('size_chart_image')->nullable()->after('image');
            $table->string('fashion_type', 30)->nullable()->after('size_chart_image');
            $table->json('size_stocks')->nullable()->after('fashion_type');
        });

        Schema::table('carts', function (Blueprint $table): void {
            $table->string('size', 30)->nullable()->after('product_id');
            $table->index('user_id', 'carts_user_id_idx');
            $table->dropUnique(['user_id', 'product_id']);
            $table->unique(['user_id', 'product_id', 'size'], 'carts_user_product_size_unique');
        });

        Schema::table('order_details', function (Blueprint $table): void {
            $table->string('size', 30)->nullable()->after('product_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table): void {
            $table->dropColumn('size');
        });

        Schema::table('carts', function (Blueprint $table): void {
            $table->dropUnique('carts_user_product_size_unique');
            $table->unique(['user_id', 'product_id']);
            $table->dropIndex('carts_user_id_idx');
            $table->dropColumn('size');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['size_chart_image', 'fashion_type', 'size_stocks']);
        });
    }
};

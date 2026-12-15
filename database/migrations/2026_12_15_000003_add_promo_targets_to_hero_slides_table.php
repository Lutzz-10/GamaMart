<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->string('promo_target_type', 20)->default('product')->after('product_id');
            $table->foreignId('promo_category_id')->nullable()->after('promo_target_type')->constrained('categories')->nullOnDelete();
            $table->json('promo_product_ids')->nullable()->after('promo_category_id');
        });
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropConstrainedForeignId('promo_category_id');
            $table->dropColumn(['promo_target_type', 'promo_product_ids']);
        });
    }
};

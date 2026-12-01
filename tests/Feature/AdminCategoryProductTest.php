<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_category_and_own_and_affiliate_products(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Elektronik',
            'description' => 'Produk elektronik',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('slug', 'elektronik')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Mouse Wireless',
            'description' => 'Mouse ergonomis',
            'price' => 150000,
            'type' => Product::TYPE_OWN,
            'stock' => 12,
            'status' => Product::STATUS_ACTIVE,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Mouse Wireless',
            'type' => Product::TYPE_OWN,
            'stock' => 12,
            'affiliate_url' => null,
        ]);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Monitor 24 Inch',
            'description' => 'Monitor IPS Full HD',
            'price' => 1850000,
            'type' => Product::TYPE_AFFILIATE,
            'affiliate_store' => 'Tokopedia',
            'affiliate_url' => 'https://www.tokopedia.com/example',
            'status' => Product::STATUS_ACTIVE,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Monitor 24 Inch',
            'type' => Product::TYPE_AFFILIATE,
            'stock' => 0,
            'affiliate_store' => 'Tokopedia',
        ]);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::query()->create([
            'name' => 'Fashion',
            'slug' => 'fashion',
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Kaos Polos',
            'slug' => 'kaos-polos',
            'description' => 'Kaos katun',
            'price' => 75000,
            'stock' => 10,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}

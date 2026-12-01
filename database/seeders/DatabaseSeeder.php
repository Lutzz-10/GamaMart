<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@gamamart.test'],
            [
                'name' => 'Admin Gama Mart',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'customer@gamamart.test'],
            [
                'name' => 'Pelanggan Gama Mart',
                'password' => 'password',
                'role' => User::ROLE_CUSTOMER,
            ],
        );

        $categories = [
            ['name' => 'Elektronik', 'description' => 'Perangkat elektronik, gadget, dan aksesoris harian.'],
            ['name' => 'Fashion', 'description' => 'Pakaian, tas, dan perlengkapan gaya hidup.'],
            ['name' => 'Rumah Tangga', 'description' => 'Kebutuhan rumah tangga dan peralatan dapur.'],
            ['name' => 'Alat Tulis & Kantor', 'description' => 'Perlengkapan belajar, kerja, dan alat tulis.'],
        ];

        $categoryMap = [];
        foreach ($categories as $item) {
            $slug = Str::slug($item['name']);
            $categoryMap[$slug] = Category::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ],
            );
        }

        $products = [
            [
                'category' => 'elektronik',
                'name' => 'Earbuds Wireless GAMA Audio X1',
                'description' => 'Earbuds nirkabel dengan kualitas suara jernih dan baterai tahan hingga 24 jam.',
                'price' => 249000,
                'stock' => 25,
                'type' => Product::TYPE_OWN,
                'affiliate_url' => null,
                'affiliate_store' => null,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category' => 'fashion',
                'name' => 'Tote Bag Kanvas Minimalis GAMA',
                'description' => 'Tas kanvas tebal dengan kompartemen laptop 14 inci, cocok untuk kuliah dan kerja.',
                'price' => 115000,
                'stock' => 40,
                'type' => Product::TYPE_OWN,
                'affiliate_url' => null,
                'affiliate_store' => null,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category' => 'rumah-tangga',
                'name' => 'Tumbler Stainless Vacuum 500ml',
                'description' => 'Menjaga suhu minuman panas atau dingin hingga 12 jam dengan desain elegan.',
                'price' => 89000,
                'stock' => 50,
                'type' => Product::TYPE_OWN,
                'affiliate_url' => null,
                'affiliate_store' => null,
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category' => 'elektronik',
                'name' => 'Keyboard Mechanical Compact 65%',
                'description' => 'Keyboard mechanical wireless dual-mode dengan switch tactile yang nyaman.',
                'price' => 475000,
                'stock' => 0,
                'type' => Product::TYPE_AFFILIATE,
                'affiliate_url' => 'https://shopee.co.id',
                'affiliate_store' => 'Shopee',
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category' => 'alat-tulis-kantor',
                'name' => 'Lampu Meja Belajar LED Fleksibel',
                'description' => 'Lampu meja 3 mode cahaya ramah mata dengan pengisian USB Type-C.',
                'price' => 135000,
                'stock' => 0,
                'type' => Product::TYPE_AFFILIATE,
                'affiliate_url' => 'https://www.tokopedia.com',
                'affiliate_store' => 'Tokopedia',
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category' => 'fashion',
                'name' => 'Jaket Windbreaker Ringan Unisex',
                'description' => 'Jaket anti-angin ringan dan cepat kering untuk aktivitas luar ruangan.',
                'price' => 199000,
                'stock' => 0,
                'type' => Product::TYPE_AFFILIATE,
                'affiliate_url' => 'https://www.lazada.co.id',
                'affiliate_store' => 'Lazada',
                'status' => Product::STATUS_ACTIVE,
            ],
        ];

        foreach ($products as $item) {
            $slug = Str::slug($item['name']);
            Product::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryMap[$item['category']]->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'type' => $item['type'],
                    'affiliate_url' => $item['affiliate_url'],
                    'affiliate_store' => $item['affiliate_store'],
                    'status' => $item['status'],
                ],
            );
        }
    }
}

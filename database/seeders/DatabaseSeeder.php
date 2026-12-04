<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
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
        $admin = User::query()->updateOrCreate(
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

        $posts = [
            [
                'title' => 'Tips Memilih Earbuds Wireless yang Nyaman untuk Aktivitas Harian',
                'category_label' => 'Tips Belanja',
                'excerpt' => 'Perhatikan daya tahan baterai, ukuran eartips, serta koneksi Bluetooth sebelum membeli earbuds baru.',
                'content' => "Earbuds wireless kini menjadi perangkat wajib untuk belajar, bekerja, maupun olahraga ringan.\n\nSebelum memilih, pastikan kapasitas baterai case cukup untuk pemakaian seharian, pilih eartips yang pas di telinga agar isolasi suara optimal, dan cek dukungan Bluetooth terbaru agar koneksi tetap stabil.\n\nDi GAMA MART, Anda dapat membandingkan langsung produk audio pilihan beserta spesifikasi lengkapnya sebelum checkout.",
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Cara Belanja Produk Affiliate Terkurasi dengan Aman di GAMA MART',
                'category_label' => 'Panduan',
                'excerpt' => 'Ketahui cara kerja tautan produk affiliate pilihan GAMA MART agar Anda langsung menuju toko resmi marketplace.',
                'content' => "Selain menjual produk eksklusif sendiri, GAMA MART juga mengkurasi produk pilihan dari berbagai marketplace terpercaya.\n\nSetiap produk berlabel Affiliate memiliki tombol Beli Sekarang yang mengarahkan Anda langsung ke halaman resmi penjual tujuan. Pastikan Anda memeriksa ulasan, varian, serta estimasi ongkos kirim di halaman marketplace tersebut sebelum menyelesaikan pembayaran.",
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Panduan Pembayaran Transfer Manual & Verifikasi Pesanan Cepat',
                'category_label' => 'Info Toko',
                'excerpt' => 'Ikuti langkah unggah bukti transfer agar pesanan produk GAMA MART Anda segera diproses admin.',
                'content' => "Untuk pembelian produk milik GAMA MART, Anda dapat melakukan pembayaran melalui metode transfer manual yang tersedia di halaman checkout.\n\nSetelah mentransfer sesuai total tagihan, unggah foto atau PDF bukti pembayaran yang jelas. Tim admin akan segera memverifikasi pembayaran Anda dan memperbarui status pesanan dari Menunggu Verifikasi menjadi Diproses hingga Selesai.",
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($posts as $item) {
            $slug = Str::slug($item['title']);
            Post::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $admin->id,
                    'title' => $item['title'],
                    'category_label' => $item['category_label'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => $item['published_at'],
                ],
            );
        }
    }
}

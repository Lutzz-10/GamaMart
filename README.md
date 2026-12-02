# GAMA MART

Website e-commerce hybrid yang menggabungkan penjualan **produk sendiri (`own`)** dengan promosi **produk affiliate (`affiliate`)**, dibangun menggunakan **Laravel 13**, **PHP 8.3+**, **Blade**, **MySQL**, **Tailwind CSS v4**, dan **Vite 8**.

---

## Akun Default (Hasil Seeder)

Pastikan seeder sudah dijalankan (`php artisan migrate:fresh --seed` atau `php artisan db:seed`), lalu login melalui halaman `/login`:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gamamart.test` | `password` |
| **Pelanggan** | `customer@gamamart.test` | `password` |

- Login sebagai **Admin** otomatis diarahkan ke `/admin/dashboard`.
- Login sebagai **Pelanggan** otomatis diarahkan ke beranda `/`.

---

## Cara Menjalankan di Lokal (Laragon)

1. **Siapkan database MySQL**
   Buat database kosong bernama `db_gamamart` di MySQL/phpMyAdmin/HeidiSQL, lalu pastikan konfigurasi di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_gamamart
   DB_USERNAME=root
   DB_PASSWORD=
   ```
2. **Instal dependensi & build asset**
   ```bash
   composer install
   npm install
   npm run build
   ```
3. **Migrasi, seeder, dan storage link**
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate:fresh --seed
   ```
4. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` (atau domain virtual host Laragon Anda).

---

## Cara Menggunakan Website

### 1. Pelanggan (Frontend)
- **Beranda (`/`) & Katalog (`/products`)**: mencari produk berdasarkan nama, memfilter berdasarkan kategori atau jenis (`Produk Sendiri` / `Produk Affiliate`), dan mengurutkan harga.
- **Membeli Produk Sendiri (`own`)**:
  1. Login atau daftar akun baru di `/register`.
  2. Buka detail produk (`/products/{slug}`), lalu klik **Tambah ke Keranjang**.
  3. Atur jumlah barang di `/cart`, kemudian lanjut ke `/checkout`.
  4. Isi alamat pengiriman, pilih rekening transfer bank manual, unggah bukti pembayaran (`jpg`, `jpeg`, `png`, atau `pdf` maks. 2 MB), dan klik **Buat Pesanan**.
  5. Pantau status pesanan di **Akun Saya → Riwayat Pesanan** (`/account/orders`).
- **Membeli Produk Affiliate (`affiliate`)**:
  1. Buka produk affiliate, lalu klik **Beli Sekarang** (mengarah ke `/affiliate/{slug}`).
  2. Sistem otomatis mencatat klik ke tabel `affiliate_clicks` dan mengarahkan Anda ke halaman marketplace tujuan.

### 2. Admin (Backend `/admin/dashboard`)
- **Dashboard (`/admin/dashboard`)**: melihat ringkasan total penjualan aktif, jumlah produk, pesanan, pelanggan, pesanan terbaru, dan top produk affiliate.
- **Kategori (`/admin/categories`)**: tambah, edit, dan hapus kategori (kategori yang masih memiliki produk tidak dapat dihapus).
- **Data Produk (`/admin/products`)**: kelola produk sendiri (wajib isi stok) dan produk affiliate (wajib isi nama marketplace & URL affiliate), unggah foto produk, serta aktif/nonaktifkan produk.
- **Pesanan (`/admin/orders`)**: lihat detail pesanan & bukti transfer pelanggan, lalu perbarui status (`Menunggu Pembayaran`, `Diproses`, `Dikirim`, `Selesai`, `Dibatalkan`). Mengubah status ke `Dibatalkan` otomatis mengembalikan stok produk.
- **Pelanggan (`/admin/customers`)**: melihat daftar pelanggan terdaftar beserta total pesanannya.
- **Affiliate & Klik (`/admin/affiliate`)**: memantau jumlah klik setiap produk affiliate.
- **Laporan Penjualan (`/admin/reports`)**: melihat ringkasan omzet produk sendiri dengan filter rentang tanggal.
- **Profil Admin (`/admin/profile`)**: mengubah nama, email, dan password admin.

---

## Menjalankan Pengujian

```bash
php artisan test
```

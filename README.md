# UMKM Food - Website Pemesanan Makanan Online

## Deskripsi Proyek
UMKM Food adalah website pemesanan makanan online sederhana untuk bisnis UMKM kuliner. Sistem menampilkan menu, menerima pesanan melalui keranjang belanja, dan menyimpan data pelanggan secara terstruktur.

## Fitur Utama
- Halaman beranda yang menampilkan daftar menu dengan gambar menarik.
- Halaman keranjang belanja berbasis session.
- Halaman checkout dengan form data pelanggan dan validasi input.
- Model data: `Menu`, `Order`, `OrderItem`.
- Penyimpanan pesanan dan item pesanan ke database.
- Bootstrap dan Font Awesome digunakan untuk antarmuka responsif.

## Struktur Data
- `Menu`: menyimpan informasi nama, harga, dan kategori makanan.
- `Order`: menyimpan data pelanggan seperti nama, telepon, alamat, catatan, dan total harga.
- `OrderItem`: menyimpan relasi antara order dan menu, beserta jumlah item.
- Keranjang disimpan di `session('cart')` sebagai array objek.

## Modul dan Fungsi
- `app/Http/Controllers/MenuController.php`
  - Memuat daftar menu dari database.
  - Mengirim data ke view `home.blade.php`.

- `app/Http/Controllers/CartController.php`
  - Menambahkan item ke keranjang session.
  - Menampilkan halaman keranjang.

- `app/Http/Controllers/CheckoutController.php`
  - Menampilkan form checkout.
  - Memvalidasi data pengguna.
  - Menyimpan `Order` dan `OrderItem` ke database.
  - Menghapus keranjang setelah pesanan dibuat.

- `resources/views/home.blade.php`
  - Menampilkan katalog menu dengan gambar dari Unsplash.
  - Menyediakan tombol tambah ke keranjang.

- `resources/views/cart.blade.php`
  - Menampilkan daftar item di keranjang.
  - Menunjukkan subtotal dan total pesanan.
  - Menyediakan tombol lanjut ke checkout.

- `resources/views/checkout.blade.php`
  - Menampilkan form data pelanggan.
  - Menyajikan ringkasan pesanan di sidebar.

## Panduan Instalasi
### Prasyarat
- Install code editor (misalnya VS Code).
- Install PHP 8.x.
- Install Composer.
- Install MySQL / MariaDB.
- Install XAMPP atau web server lokal lain.
- Browser dengan developer tools.
- Git untuk version control.

### Setup Proyek
1. Kloning atau salin proyek ke folder web server, misalnya `C:\Xampp\htdocs\umkm-food`.
2. Buka terminal pada folder proyek.
3. Jalankan:
   ```bash
   composer install
   ```
4. Salin `.env.example` menjadi `.env` dan sesuaikan:
   - `DB_DATABASE=umkm_food`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=`
   - `APP_URL=http://127.0.0.1:8000`
5. Generate app key:
   ```bash
   php artisan key:generate
   ```
6. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
7. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
8. Buka browser: `http://127.0.0.1:8000`

## Catatan Pengembangan
- Gunakan struktur terpisah untuk HTML/CSS/JS dalam folder `resources/views`.
- Gunakan penamaan variabel konsisten di controller dan view.
- Validasi input form disediakan di `CheckoutController`.
- Komentar kode ditambahkan untuk menjelaskan fungsi setiap modul.

## Perbaikan Kode
- `app/Models/Order.php` sudah memiliki atribut fillable untuk mass assignment.
- `database/migrations/2026_04_25_030507_create_orders_table.php` menambahkan kolom `telepon` dan `catatan`.
- `app/Http/Controllers/CheckoutController.php` menambahkan validasi dan cek keranjang kosong.

## Tips Debugging
- Bila muncul `419 Page Expired`, refresh halaman checkout dan pastikan cookies aktif.
- Bila terjadi error migrasi, jalankan `php artisan migrate:fresh --seed`.
- Untuk lihat error PHP, periksa `storage/logs/laravel.log`.

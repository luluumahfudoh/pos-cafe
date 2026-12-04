# Alonica Café — Point of Sale (POS)

Aplikasi web Point of Sale (POS) untuk **Alonica Café** yang dibangun menggunakan **Laravel 12** sebagai proyek UAS mata kuliah Framework.

## Tech Stack
- **Backend & Framework:** Laravel 12, Laravel Breeze
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Vite
- **Database:** SQLite

## Struktur Database
- **Tabel Master:** `users`, `categories`, `products`
- **Tabel Transaksi & Detail:** `orders`, `order_items`

## Fitur Utama
- Autentikasi pengguna (Laravel Breeze)
- Manajemen kategori dan menu/produk
- Transaksi kasir (POS), pengurangan stok otomatis, dan cetak struk
- Endpoint API produk (`/api/products`)

## Menjalankan di Lokal
1. Pastikan PHP, Composer, dan Node.js/NPM sudah terpasang (atau gunakan Laragon).
2. Salin `.env.example` menjadi `.env` (jika belum ada) dan pastikan konfigurasi database mengarah ke SQLite (`database/database.sqlite`).
3. Jalankan perintah setup awal (hanya saat setup pertama):
   ```bash
   composer install
   npm install && npm run build
   php artisan key:generate
   php artisan migrate --seed
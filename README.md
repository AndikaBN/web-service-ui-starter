# Toko Nusa

Template tampilan antarmuka (Blade + Tailwind CSS v4) untuk project praktikum Pemrograman Web Service menggunakan Laravel 13.

## Menjalankan Project

Pastikan PHP 8.3+, Composer, dan Node.js sudah terpasang, lalu jalankan perintah berikut di terminal:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
npm run build
```

Jalankan server di dua tab terminal:

```bash
php artisan serve
```

```bash
npm run dev
```

Buka `http://127.0.0.1:8000` di browser.

## Memindahkan Tampilan ke Project Baru

Saat membuat project Laravel 13 baru masing-masing:

1. Salin folder dan file berikut dari repositori ini ke project barumu:
   - `resources/views/`
   - `resources/css/app.css`
   - `resources/js/app.js`
2. Jalankan `npm install` dan `npm run dev`.
3. Lanjutkan integrasi autentikasi, middleware, database MySQL, CRUD produk dan upload gambar, keranjang belanja, hingga pembayaran Midtrans sesuai modul praktikum.

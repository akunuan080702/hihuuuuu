# Dashboard Monitoring Kinerja & Spasial — Bidang INFRASWIL BAPPERIDA Kab. Jombang

Aplikasi Portal Monitoring Kinerja (SMART, IKPA, Pagu & Penyerapan), Peta GIS 21 Kecamatan Kabupaten Jombang, Bank Sampah Internal Kantor, dan Kelola Data / Import Excel berbasis **Laravel** + **Bootstrap 5** + **ApexCharts** + **Leaflet**.

## Struktur Direktori

- `dashboard-kinerja/` — DocumentRoot web publik (`index.php`, `.htaccess`, aset CSS/JS/gambar/vendor offline).
- `dashboard-kinerja-laravel/` — Kode inti Laravel (`app/`, `resources/views/`, `routes/`, `database/`).

## Panduan Menjalankan Secara Lokal (XAMPP)

1. Salin `dashboard-kinerja` dan `dashboard-kinerja-laravel` secara berdampingan di `htdocs/` (`c:\xampp\htdocs\`).
2. Masuk ke `dashboard-kinerja-laravel`, jalankan:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
3. Sesuaikan koneksi database MySQL (`DB_DATABASE=dashboard_kinerja`) pada `.env`, lalu impor skema/seed awal dari `dashboard-kinerja/database/schema_and_seed.sql` atau jalankan migrasi Laravel:
   ```bash
   php artisan migrate
   ```
4. Untuk deploy produksi/online, gunakan template `.env.production.example` dan ubah seluruh password akun bawaan.

# Sistem Penilaian Kinerja Karyawan - PT Sidomulyo Selaras TBK

Aplikasi ini adalah sistem penilaian kinerja karyawan berbasis KPI menggunakan metode Analytical Hierarchy Process (AHP).

## Persyaratan
- PHP >= 8.2
- Composer
- MySQL/MariaDB

## Langkah Instalasi

1. Clone atau download repository.
2. Jalankan perintah instalasi dependensi:
   ```bash
   composer install
   ```
3. Copy file konfigurasi environment:
   ```bash
   cp .env.example .env
   ```
4. Generate application key:
   ```bash
   php artisan key:generate
   ```
5. Sesuaikan konfigurasi database (MySQL) di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dss_ahp
   DB_USERNAME=root
   DB_PASSWORD=password_db_anda
   ```
6. Buat database `dss_ahp` di MySQL.
7. Jalankan migrasi database beserta seeder data awal:
   ```bash
   php artisan migrate --seed
   ```
8. Jalankan local development server:
   ```bash
   php artisan serve
   ```

## Kredensial Akun Default
- **Direktur Utama**: `direktur@sidomulyo.com` / `password`
- **Admin HRD**: `hrd@sidomulyo.com` / `password`

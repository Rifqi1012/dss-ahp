# Sistem Penilaian Kinerja Karyawan (SPKK) - Metode AHP
**PT Sidomulyo Selaras TBK**

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)

Sistem Penilaian Kinerja Karyawan (SPKK) adalah platform aplikasi berbasis web untuk mengevaluasi kinerja karyawan secara objektif, dinamis, dan terstruktur. Sistem ini menggunakan **Metode Analytical Hierarchy Process (AHP)** untuk pembobotan Key Performance Indicators (KPI) dan mengalkulasikan skor akhir secara akurat.

---

## 🎯 Fitur Utama

- **AHP Builder / Setup KPI Dinamis**: Administrator HRD dapat menentukan kriteria, sub-kriteria, dan bobot AHP setiap periode penilaian. Sistem akan melakukan otomatisasi matriks perbandingan AHP untuk menentukan prioritas indikator kinerja.
- **Hierarki Multi-Level Berbasis Cabang**: Memiliki struktur organisasi kompleks mulai dari Kantor Pusat hingga entitas Cabang.
- **Role-Based Access Control (RBAC) Lanjut**: Akses ke dalam sistem diatur dengan ketat berdasarkan hierarki wewenang (Super Admin, Direktur, HRD, Kepala Cabang, Kepala Divisi, dan Karyawan).
- **Dashboard Analitik**: Representasi visual mengenai data kinerja yang memungkinkan para eksekutif mengambil keputusan cepat.
- **Desain UI/UX Estetik**: Interface bersih yang dibangun di atas standar desain komponen kustom Tailwind CSS dan dianimasikan menggunakan Alpine.js.

---

## 🏗️ Struktur Hak Akses (Role)

Sistem dikunci dengan hierarki peran berikut:
1. **Super Admin**: Akses tidak terbatas ke seluruh modul fungsional di dalam sistem.
2. **Direktur (Eksekutif)**: Berfokus di kantor pusat, memiliki akses _read-only_ ke laporan analitik kinerja secara komprehensif.
3. **HRD**: Berpusat di kantor pusat, bertanggung jawab mengelola struktur organisasi (Cabang, Departemen, Karyawan, Jabatan), pembobotan KPI AHP, serta menilai _Kepala Cabang_ & _Kepala Divisi Pusat_.
4. **Kepala Cabang**: Bertanggung jawab secara operasional di tingkat cabang; berkewajiban mengevaluasi kinerja _Kepala Divisi Cabang_.
5. **Kepala Divisi**: Dapat berada di Pusat maupun Cabang; berkewajiban melakukan penilaian teknis terhadap _Karyawan_ operasional di wilayah divisinya masing-masing.
6. **Karyawan**: Pengguna standar, hanya dapat melihat hasil nilai diri sendiri.

---

## 🛠️ Stack Teknologi Terkini

- **Backend Architecture**: Laravel 12.x (PHP 8.2+)
- **Frontend Stack**: Laravel Blade, Alpine.js, Tailwind CSS
- **Database Management**: MySQL / MariaDB
- **Authentication**: Laravel Sanctum / Session-based (Stateful)

---

## 🚀 Panduan Instalasi (Development)

Pastikan lingkungan lokal Anda memenuhi persyaratan minimum (PHP 8.2, Composer, dan MySQL). Ikuti langkah berikut untuk menginisialisasi sistem:

1. **Kloning Repositori**
   ```bash
   git clone https://github.com/Rifqi1012/dss-ahp.git
   cd dss-ahp
   ```

2. **Instalasi Dependensi**
   Instalasi _library_ pendukung di lingkup backend dan frontend.
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi Environment (`.env`)**
   Salin file variabel environment dan sesuaikan _database string_.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   **Catatan:** Buka file `.env` dan pastikan bagian kredensial *database* Anda sesuai dengan konfigurasi lokal. Contoh:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dss_ahp
   DB_USERNAME=root
   DB_PASSWORD=secret
   ```

4. **Koneksi Storage**
   Wajib dijalankan agar gambar profil atau file sistem lainnya memiliki _symlink_ yang tepat.
   ```bash
   php artisan storage:link
   ```

---

## 🎲 Migrasi & Seeding Database

Terdapat **dua pilihan skenario** seeding data, tergantung pada apakah Anda ingin menyiapkan lingkungan presentasi _(Dummy Data)_ yang kompleks atau sekadar data awal konfigurasi untuk siap diisi (Produksi).

### A. Opsi Pertama: Konfigurasi Dasar Sistem (Fresh Start)
Jalankan perintah di bawah ini jika Anda ingin sistem bersih. Ini hanya akan membuat *role* dan beberapa akun konfigurasi bawaan.

```bash
php artisan migrate:fresh --seed
```

**Kredensial Default:**
- Super Admin: `superadmin@sidomulyo.com` / `password`
- Direktur: `direktur@sidomulyo.com` / `password`

### B. Opsi Kedua: Skema Demonstrasi (Data Kaya)
Sangat direkomendasikan jika Anda ingin mempresentasikan aplikasi ini. Skrip ini akan membuat puluhan akun _dummy_, mendistribusikan penempatan cabang/divisi, dan mengisi simulasi nilai (*draft*, *submitted*, dsb).

Jalankan rangkaian *command* ini secara berurutan:
```bash
php artisan migrate:fresh --seed
php artisan app:demo
```
*(Ikuti prompt terminal dan ketik 'yes' untuk menyuntikkan data demonstrasi ke sistem).*

---

## 🌍 Cara Menjalankan Aplikasi

Jalankan _development server_ internal laravel:

```bash
php artisan serve
```

Kemudian, buka di peramban web (browser) ke: **`http://localhost:8000`**.

Jika Anda juga melakukan perubahan pada gaya _Tailwind CSS_ atau _script Javascript_, pastikan untuk menjalankan proses sinkronisasi _build_ frontend:
```bash
npm run dev
```

---

## 📦 Panduan Deployment (Produksi)

Untuk di-deploy ke peladen (*server*) produksi, perhatikan prasyarat keamanan dan optimalisasi *cache*:

1. **Konfigurasi Lingkungan Produksi**
   Ganti variabel di dalam `.env`:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```
   *Atau Anda dapat menyalin file `.env.production.example` yang telah disediakan sebagai referensi.*

2. **Automasi Build & Permission**
   Jalankan file `.sh` otomatisasi bawaan atau ketik rentetan *command* ini di terminal server Anda untuk mengoptimalkan rute, tampilan dan cache, serta memastikan *permissions* folder sudah tepat:
   ```bash
   bash deploy.sh
   ```

   _Atau jika dijalankan manual:_
   ```bash
   composer install --optimize-autoloader --no-dev
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan storage:link
   chmod -R 775 storage bootstrap/cache
   ```

---
*Dikembangkan secara privat untuk keperluan internal operasional PT Sidomulyo Selaras TBK.*

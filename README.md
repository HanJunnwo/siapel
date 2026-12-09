# SIAPEL — Sistem Informasi Absensi & Presensi Elektronik

Aplikasi presensi berbasis web (Laravel 11 + Tailwind CSS + Alpine.js + Leaflet) untuk lingkungan Dinas Komunikasi dan Informatika Provinsi Sumatera Utara, mendukung validasi geofence GPS dan verifikasi wajah biometrik untuk ASN, Pemagang, dan Ahli Bidang.

## Persyaratan Sistem

- PHP >= 8.2 (ekstensi standar Laravel + GD/Zip untuk ekspor Excel)
- Composer
- Node.js & NPM
- MySQL / MariaDB

## Cara Instalasi (Untuk Clone Pertama Kali)

1. **Clone repository**
   ```bash
   git clone https://github.com/HanJunnwo/siapel.git
   cd siapel
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Konfigurasi file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=siapel_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Buat database & jalankan migrasi + seeder**
   Pastikan database `siapel_db` sudah dibuat di MySQL, lalu jalankan:
   ```bash
   php artisan migrate --seed
   ```

5. **Buat symbolic link storage** (agar foto wajah & presensi tampil)
   ```bash
   php artisan storage:link
   ```

6. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`

## Akun & Kode Akses Default (Hasil Seeder)

- **Admin Login**:
  - Email: `admin@kominfo.go.id`
  - Password: `password`
- **Kode Akses Registrasi ASN / Ahli Bidang**: `KOMINFO2026`

> Catatan: Fitur kamera dan GPS di browser mobile/HP memerlukan koneksi **HTTPS** (kecuali akses via `localhost` di laptop/PC). Jika ingin uji coba di HP menggunakan Cloudflare Tunnel, unduh `cloudflared` secara terpisah dan letakkan di root folder proyek.

# SIAKAD - Sistem Informasi Akademik

Aplikasi Sistem Informasi Akademik (SIAKAD) berbasis web yang dikembangkan menggunakan Laravel untuk membantu pengelolaan data akademik perguruan tinggi.

## Deskripsi Project

SIAKAD merupakan aplikasi yang digunakan untuk mengelola berbagai aktivitas akademik, mulai dari data mahasiswa, dosen, mata kuliah, jadwal perkuliahan, Kartu Rencana Studi (KRS), nilai, absensi, hingga pengumuman akademik.

Aplikasi ini dilengkapi dengan dashboard statistik dan sistem hak akses berdasarkan role pengguna.

## Fitur Aplikasi

- **Dashboard:** Menampilkan statistik dan informasi akademik.
- **Data Mahasiswa:** Mengelola data mahasiswa.
- **Data Dosen:** Mengelola data dosen.
- **Mata Kuliah:** Mengelola data mata kuliah.
- **Jadwal Kuliah:** Mengelola jadwal dan ruangan perkuliahan.
- **KRS:** Mengelola Kartu Rencana Studi.
- **Nilai Mahasiswa:** Mengelola nilai tugas, UTS, UAS, dan nilai akhir.
- **Absensi:** Mengelola kehadiran mahasiswa.
- **Pengumuman:** Mengelola informasi akademik.
- **Transkrip Nilai:** Menampilkan hasil akademik mahasiswa.
- **Manajemen Pengguna:** Mengelola akun dan hak akses pengguna.

## Hak Akses Pengguna

Aplikasi memiliki tiga role pengguna:

| Role | Hak Akses |
|---|---|
| Admin | Mengelola seluruh data dan pengguna |
| Dosen | Mengakses data akademik dan mengelola nilai serta absensi |
| Mahasiswa | Mengakses informasi akademik, KRS, dan transkrip nilai |

## Teknologi yang Digunakan

- Laravel 13
- PHP 8.5
- MySQL
- HTML
- CSS
- JavaScript
- Tailwind CSS
- Vite
- Blade Template

## Persyaratan Sistem

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan NPM
- MySQL
- Laragon atau XAMPP
- Git

## Cara Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/MichaeL-PanjaitaN/siakad-laravel.git
   ```

2. Masuk ke folder project:

   ```bash
   cd siakad-laravel
   ```

3. Install dependency Laravel:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Pada Windows, file `.env.example` juga bisa disalin secara manual menjadi `.env`.

5. Buat database MySQL dengan nama:

   ```text
   siakad_laravel
   ```

6. Atur konfigurasi database pada `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=siakad_laravel
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Generate application key:

   ```bash
   php artisan key:generate
   ```

8. Jalankan migration:

   ```bash
   php artisan migrate
   ```

9. Install dependency frontend:

   ```bash
   npm install
   ```

10. Build frontend:

    ```bash
    npm run build
    ```

11. Jalankan aplikasi:

    ```bash
    php artisan serve
    ```

12. Buka aplikasi melalui browser:

    ```text
    http://127.0.0.1:8000
    ```

## Pengembang

Project ini dikembangkan sebagai proyek akademik untuk memenuhi kebutuhan pembelajaran dan penerapan pengembangan aplikasi berbasis web menggunakan Laravel.

**Repository:**  
https://github.com/MichaeL-PanjaitaN/siakad-laravel


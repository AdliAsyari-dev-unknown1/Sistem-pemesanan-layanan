# Sistem Pemesanan Layanan

Aplikasi web untuk membantu pengelola usaha jasa dalam mengelola layanan, pelanggan, dan pemesanan secara terstruktur.

Project ini dibuat sebagai implementasi studi kasus **Sistem Pemesanan Layanan** menggunakan Laravel, MySQL, Blade, dan Tailwind CSS.

---

## Deskripsi Project

Sebelum menggunakan sistem, proses pemesanan layanan dilakukan secara manual sehingga pengelola mengalami kesulitan dalam mencatat data pelanggan, mengelola layanan, memantau pesanan, dan mengetahui status pekerjaan.

Sistem Pemesanan Layanan dibuat untuk membantu proses tersebut secara digital melalui sebuah aplikasi web yang memiliki fitur pengelolaan layanan, pelanggan, dan pemesanan.

---

## Tujuan

Aplikasi ini bertujuan untuk:

* Mengelola data layanan.
* Mengelola data pelanggan.
* Mencatat pemesanan layanan.
* Memantau status pemesanan.
* Menampilkan informasi pemesanan secara terstruktur.
* Menyediakan ringkasan informasi melalui dashboard.

---

## Fitur

### Authentication

* Login administrator.
* Logout.
* Profil administrator.
* Perubahan informasi akun.

### Dashboard

* Total layanan.
* Total pelanggan.
* Total pesanan.
* Ringkasan status pesanan.
* Daftar pesanan terbaru.

### Manajemen Layanan

* Melihat daftar layanan.
* Menambahkan layanan.
* Mengubah layanan.
* Menghapus layanan.
* Menampilkan status layanan.

### Manajemen Pelanggan

* Melihat daftar pelanggan.
* Menambahkan pelanggan.
* Mengubah pelanggan.
* Menghapus pelanggan.
* Melihat detail pelanggan.

### Manajemen Pemesanan

* Melihat daftar pemesanan.
* Membuat pemesanan.
* Mengubah pemesanan.
* Menghapus pemesanan.
* Melihat detail pemesanan.
* Mengubah status pemesanan.
* Pencarian pemesanan.
* Filter berdasarkan status.

### Validasi

* Validasi input form.
* Penanganan kesalahan input.
* Relasi data antar tabel.

---

## Tech Stack

| Teknologi    | Penggunaan                    |
| ------------ | ----------------------------- |
| Laravel      | Framework aplikasi web        |
| PHP          | Bahasa pemrograman            |
| MySQL        | Database                      |
| Blade        | Template engine               |
| Tailwind CSS | Styling dan antarmuka         |
| Vite         | Asset bundling                |
| Git          | Version control               |
| GitHub       | Repository source code        |
| Laragon      | Local development environment |

---

## Struktur Data

Sistem menggunakan tiga tabel utama:

```text
pelanggans
     │
     │ 1:N
     ↓
pemesanans
     ↑
     │ N:1
     │
layanans
```

### Pelanggan

Menyimpan informasi pelanggan seperti:

* Nama
* Email
* Nomor telepon
* Alamat

### Layanan

Menyimpan informasi layanan seperti:

* Nama layanan
* Deskripsi
* Harga
* Status

### Pemesanan

Menyimpan informasi:

* Pelanggan
* Layanan
* Tanggal
* Status
* Catatan

Relasi utama:

```text
Pelanggan → memiliki banyak Pemesanan
Layanan   → memiliki banyak Pemesanan
Pemesanan → dimiliki satu Pelanggan
Pemesanan → dimiliki satu Layanan
```

---

## Requirements

Sebelum menjalankan project, pastikan perangkat telah memiliki:

* PHP 8.3 atau versi yang kompatibel.
* Composer.
* Node.js dan NPM.
* MySQL.
* Web server/local development environment seperti Laragon.

---

## Instalasi

Clone repository:

```bash
git clone https://github.com/muhammadadliasyari00-crypto/Sistem-pemesanan-layanan.git
```

Masuk ke folder project:

```bash
cd Sistem-pemesanan-layanan
```

Install dependency PHP:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

---

## Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
copy .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`.

Contoh:

```env
DB_CONNECTION=mysql
DB_DATABASE=pemesanan_layanan
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama:

```text
pemesanan_layanan
```

---

## Database

Jalankan migration:

```bash
php artisan migrate
```

Jika project memiliki data awal melalui seeder, jalankan:

```bash
php artisan db:seed
```

---

## Menjalankan Project

Jalankan server Laravel:

```bash
php artisan serve
```

Kemudian buka alamat yang diberikan oleh Laravel pada browser.

Untuk menjalankan asset frontend:

```bash
npm run dev
```

---

## Struktur Project Utama

```text
app/
├── Http/
│   └── Controllers/
├── Models/
└── Providers/

database/
├── migrations/
├── factories/
└── seeders/

resources/
├── css/
├── js/
└── views/

routes/
└── web.php

public/
storage/
tests/
```

---

## Dokumentasi

Dokumentasi perencanaan project meliputi:

1. Analisis Kebutuhan
2. Flow System
3. ERD / Database Design
4. Arsitektur / Struktur Project
5. Time Schedule
6. UI Design
7. Review & Finalisasi

Dokumentasi tersebut digunakan sebagai dasar perancangan dan pengembangan Sistem Pemesanan Layanan.

---

## Repository

Source code project tersedia di GitHub:

https://github.com/muhammadadliasyari00-crypto/Sistem-pemesanan-layanan

---

## Status Project

**Status:** Development / Finalisasi

Fitur utama Sistem Pemesanan Layanan telah diimplementasikan dan sedang melalui tahap finalisasi, dokumentasi, testing, dan persiapan publikasi.

---

## Author

**Muhammad Adli Asy'ari**

Project: **Sistem Pemesanan Layanan**

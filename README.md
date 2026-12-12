# NexaTech Solutions — Company Profile

Aplikasi web **Company Profile NexaTech Solutions** berbasis Laravel yang memiliki halaman publik (beranda, tentang kami, katalog layanan, artikel, galeri, dan kontak) serta panel administrator untuk pengelolaan konten produk/layanan, artikel/berita, galeri, profil perusahaan, dan cetak laporan PDF.

---

## Identitas Mahasiswa

| Keterangan | Detail |
| :--- | :--- |
| **Nama Lengkap** | Vigar Rivai Putra |
| **NIM** | 251011700088 |
| **Kode Kelas** | 03SIFE003 |
| **Program Studi** | Sistem Informasi S-1, Fakultas Ilmu Komputer, Universitas Pamulang |
| **Dosen Pengampu** | Afif Efendi, M.Kom. |
| **Judul Project** | NexaTech Solutions — Company Profile |

---

## Tech Stack

- **Backend:** Laravel 13, PHP 8.3+ (Sail menggunakan PHP 8.5)
- **Database:** MySQL 8 (`db_company_profile`)
- **Frontend:** Laravel Blade, Bootstrap 5.3, Tailwind CSS v4, Bootstrap Icons, Vite 8
- **Laporan PDF:** `barryvdh/laravel-dompdf`
- **Dev & Testing:** Laravel Sail (Docker), PHPUnit 12, Laravel Pint

---

## Fitur Project

### 1. Menu & Halaman Publik
- **Beranda (`/`):** Menampilkan highlight perusahaan dan daftar layanan unggulan yang berstatus aktif.
- **Tentang Kami (`/tentang-kami` & `/about`):** Menampilkan profil perusahaan dinamis dari database (nama, tagline, tentang, visi, misi, alamat, telepon, email, dan gambar profil).
- **Katalog & Detail Layanan (`/layanan` & `/layanan/{slug}`):** Menampilkan daftar produk/layanan aktif dengan pagination (6 item per halaman) beserta halaman detail spesifikasi, teknologi, dan fitur utama.
- **Artikel & Berita (`/artikel` & `/artikel/{slug}`):** Menampilkan daftar dan detail artikel yang berstatus `Terbit`.
- **Galeri (`/galeri`):** Menampilkan dokumentasi foto kegiatan dan portofolio perusahaan.
- **Kontak (`/kontak`):** Form hubungi kami dengan validasi server-side Laravel.

### 2. Menu & Dashboard Admin (`/admin`)
- **Dashboard (`/admin`):** Ringkasan total Produk & Layanan, Artikel & Berita, Foto Galeri, tabel 5 layanan terbaru, serta menu cepat pengelolaan sistem.
- **Produk & Layanan (`/admin/services`):** CRUD layanan, pemilihan kategori melalui dropdown, manajemen daftar fitur, status aktif/tersedia, upload gambar, serta **Cetak Laporan PDF** (`/admin/services/pdf`, A4 landscape).
- **Artikel & Berita (`/admin/articles`):** CRUD artikel dengan status `Terbit` / `Draft` dan upload gambar sampul opsional.
- **Galeri (`/admin/galleries`):** CRUD foto galeri dengan judul, deskripsi, dan upload gambar.
- **Profil Perusahaan (`/admin/profile`):** Pengelolaan data profil perusahaan (satu record utama yang langsung tampil di halaman Tentang Kami).

### 3. Autentikasi & Keamanan
- **Login Admin Manual berbasis Session** (`/admin/login`, `/admin/logout`) menggunakan `Auth::attempt()` dengan regenerasi session dan CSRF token (tanpa package autentikasi seperti Breeze/UI/Jetstream/Fortify).
- **Proteksi Route:** Seluruh route `/admin/*` dilindungi middleware `auth`; pengunjung yang belum login otomatis diarahkan ke `/admin/login`.
- **Password Hashing:** Password akun admin disimpan menggunakan `Hash` (`password => 'hashed'`).

### 4. Validasi Form & Upload Gambar
- Validasi server-side Laravel diterapkan pada seluruh form CRUD dan form kontak (field wajib, batas panjang karakter, validasi kategori dropdown via `Rule::in`, status, dan format email).
- Upload gambar terpusat melalui trait `HandlesImageUpload` ke `public/images/uploads/` dengan validasi format `png, jpg, jpeg, webp, svg` (maks. 2 MB) dan penghapusan otomatis file lama hasil upload saat edit/hapus data.

---

## Struktur Database

Skema database (`db_company_profile`) terdiri dari 5 tabel utama yang berdiri independen sesuai domain masing-masing (ditambah tabel bawaan Laravel seperti `migrations`, `sessions`, `cache`, dan `jobs`):

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        timestamps created_at_updated_at
    }

    services {
        bigint id PK
        string title
        string slug UK
        string category
        text description
        string technologies
        string status
        string image
        json features
        boolean is_active
        timestamps created_at_updated_at
    }

    articles {
        bigint id PK
        string title
        string slug UK
        string author
        text content
        string image
        string status
        timestamps created_at_updated_at
    }

    galleries {
        bigint id PK
        string title
        text description
        string image
        timestamps created_at_updated_at
    }

    company_profiles {
        bigint id PK
        string name
        string tagline
        text about
        text vision
        text mission
        string address
        string phone
        string email
        string image
        timestamps created_at_updated_at
    }
```

---

## Panduan Instalasi

### Opsi 1: Native (PHP, Composer, Node.js & MySQL Lokal / Laragon / XAMPP)

1. **Clone repository & masuk ke folder project:**
   ```bash
   git clone <URL_REPOSITORY>
   cd company-profile
   ```
2. **Salin file `.env` dan install dependensi:**
   ```bash
   cp .env.example .env
   composer install
   npm install
   npm run build
   php artisan key:generate
   ```
3. **Buat database MySQL** (misalnya `db_company_profile`) lalu sesuaikan konfigurasi di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_company_profile
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Siapkan tabel & data awal** (pilih salah satu):
   - Via migrasi & seeder:
     ```bash
     php artisan migrate --seed
     ```
   - Atau import langsung file SQL [`database/db_company_profile.sql`](database/db_company_profile.sql) ke database MySQL Anda.
5. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

### Opsi 2: Menggunakan Laravel Sail (Docker)

1. **Salin `.env` dan sesuaikan konfigurasi database serta port di `.env`** (misalnya `APP_PORT=8001`, `VITE_PORT=5174`).
2. **Install dependensi Composer (jika folder `vendor/` belum ada):**
   ```bash
   docker run --rm --entrypoint "" -u "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp/composer -v "$(pwd):/var/www/html" -w /var/www/html sail-8.5/app:latest composer install
   ```
3. **Jalankan container Sail:**
   ```bash
   ./vendor/bin/sail up -d
   ```
4. **Install & build aset frontend, generate key, migrasi, dan seeder:**
   ```bash
   ./vendor/bin/sail npm install
   ./vendor/bin/sail npm run build
   ./vendor/bin/sail artisan key:generate
   ./vendor/bin/sail artisan migrate --seed
   ```
5. **Akses aplikasi** melalui `http://localhost:8001` (atau sesuai `APP_PORT` di `.env`).

---

## Akun Admin Default (Hasil Seeder)

- **URL Login:** `/admin/login`
- **Email:** `admin@nexatech.id`
- **Password:** `password`

---

## Pengujian

Jalankan test suite dengan PHPUnit:

```bash
# Native
php artisan test

# Laravel Sail
./vendor/bin/sail artisan test
```

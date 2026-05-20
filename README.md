# Booking Room Master 🏢

[![Laravel Version](https://img.shields.io/badge/Laravel-v13.0-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-v8.3+-777BB4?logo=php&logoColor=white)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-v4.0-38BDF8?logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Vite](https://img.shields.io/badge/Vite-v8.0-646CFF?logo=vite&logoColor=white)](https://vite.dev)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

**Booking Room Master** adalah sistem manajemen pemesanan ruangan (booking room) berbasis web yang dirancang secara interaktif, responsif, dan premium. Dibangun menggunakan **Laravel 13**, **Tailwind CSS v4 (melalui Vite)**, dan **PHP 8.3**. Aplikasi ini dirancang untuk memfasilitasi peminjaman ruang rapat, ruang diskusi, studio, atau auditorium di dalam lingkungan organisasi secara terintegrasi dan efisien.

---

## 🌟 Fitur Utama

- 🔐 **Sistem Autentikasi & Multi-role**: Hak akses yang terbagi menjadi Admin (Pengelola) dan User (Peminjam).
- 📊 **User Dashboard**: Menampilkan statistik booking (pending, approved, rejected), riwayat pemesanan aktif, dan akses cepat ke daftar ruangan.
- ⚙️ **Admin Dashboard**: Panel kendali utama untuk menyetujui/menolak pengajuan pemesanan, melihat total pengguna, dan memantau status ruangan.
- 🏢 **Manajemen Ruangan (CRUD)**: Pengelolaan penuh data ruangan oleh Admin termasuk nama ruangan, lokasi lantai, kapasitas tampung, deskripsi, dan status ketersediaan.
- 🛠️ **Manajemen Fasilitas**: Kustomisasi fasilitas yang dimiliki oleh setiap ruangan (AC, WiFi, Proyektor, Smart TV, Kamera, Sound System, dll.) dengan relasi database *Many-to-Many*.
- 📅 **Sistem Pemesanan Interaktif**: Form peminjaman ruangan dengan validasi tanggal, jam mulai, jam selesai, tujuan pemakaian, serta catatan khusus.
- 🛑 **Sistem Persetujuan & Penolakan**: Admin dapat menyetujui pengajuan peminjaman atau menolaknya dengan menyertakan alasan penolakan yang langsung tampil di dashboard pemohon.
- 👥 **Manajemen Pengguna**: Admin dapat memantau data pengguna serta mengaktifkan atau menonaktifkan akun mereka demi alasan keamanan.
- ⏳ **Background Queue Worker**: Menjalankan proses latar belakang secara asinkron untuk performa yang optimal.

---

## 📋 Persyaratan Sistem (System Requirements)

Sebelum menjalankan project ini, pastikan mesin Anda telah memenuhi spesifikasi berikut:

### 1. Perangkat Lunak Utama
- **PHP**: `^8.3` (Sangat disarankan PHP 8.3.x)
- **Composer**: `^2.2` atau lebih baru
- **Node.js**: `^18.0` atau `^20.0` (LTS)
- **NPM**: `^10.0` atau lebih baru
- **Database Engine**:
  - **MySQL**: `^8.0`
  - **MariaDB**: `^10.4`
  - **SQLite**: Didukung untuk lingkungan *local development* / testing.

### 2. Ekstensi PHP yang Wajib Aktif (Required Extensions)
Pastikan ekstensi PHP berikut telah diaktifkan di file `php.ini` Anda:
- `bcmath`
- `ctype`
- `curl`
- `dom`
- `fileinfo`
- `filter`
- `hash`
- `mbstring`
- `openssl`
- `pcre`
- `pdo`
- `pdo_mysql` (jika menggunakan MySQL/MariaDB)
- `pdo_sqlite` (jika menggunakan SQLite)
- `session`
- `tokenizer`
- `xml`

---

## ⚡ Quick Start (Instalasi Cepat)

Jika Anda ingin menjalankan aplikasi secara instan, salin dan jalankan rangkaian perintah berikut di terminal Anda (mendukung Windows PowerShell/CMD dan Linux/macOS Terminal):

```bash
# 1. Clone Repositori
git clone https://github.com/MHaikalDwikiA/Booking-Room-Master.git booking-room
cd booking-room

# 2. Jalankan Script Setup Otomatis (Instalasi, Env, Key, Migrasi Database, & Build Assets)
composer run setup

# 3. Jalankan Aplikasi Secara Bersamaan (Web Server, Queue Listener, & Vite Dev Server)
composer run dev
```

> **Catatan**: 
> - Perintah `composer run setup` akan mendeteksi apakah file `.env` sudah ada. Jika belum, ia akan menduplikasi file `.env.example`, mengunduh seluruh dependensi PHP & NPM, membuat kunci enkripsi aplikasi, menjalankan migrasi database, dan mem-build asset frontend.
> - Perintah `composer run dev` menggunakan library `concurrently` untuk menjalankan web server Laravel (`php artisan serve`), queue listener (`php artisan queue:listen`), dan Vite bundler secara simultan dalam satu jendela terminal.

---

## 🛠️ Langkah Instalasi Detail (Step-by-Step Installation)

Berikut adalah panduan instalasi manual secara rinci untuk memastikan aplikasi berjalan tanpa kendala di sistem Anda:

### Langkah 1: Clone Project
Download source code project ini ke komputer lokal Anda:
```bash
git clone https://github.com/MHaikalDwikiA/Booking-Room-Master.git
cd Booking-Room-Master
```

### Langkah 2: Instalasi Dependensi PHP (Composer)
Unduh seluruh pustaka backend yang digunakan oleh aplikasi:
```bash
composer install
```

### Langkah 3: Setup File Environment (`.env`)
Salin file konfigurasi environment default:
* **Windows (CMD / PowerShell):**
  ```powershell
  copy .env.example .env
  ```
* **Linux / macOS:**
  ```bash
  cp .env.example .env
  ```

Buka file `.env` baru tersebut menggunakan text editor, lalu sesuaikan konfigurasi koneksi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=booking_room_master
DB_USERNAME=root
DB_PASSWORD=
```

> **Tips SQLite**: Jika Anda ingin mencoba aplikasi dengan cepat menggunakan **SQLite**, ubah variabel berikut di `.env`:
> ```env
> DB_CONNECTION=sqlite
> # DB_DATABASE tidak perlu diisi secara manual, Laravel akan menggunakan database/database.sqlite
> ```
> Pastikan file SQLite kosong telah dibuat di direktori database:
> ```bash
> # Di Windows PowerShell / Linux
> touch database/database.sqlite
> ```

### Langkah 4: Generate Application Key
Buat kunci enkripsi keamanan unik untuk aplikasi Anda:
```bash
php artisan key:generate
```

### Langkah 5: Migrasi Database & Seeding
Jalankan migrasi untuk membuat tabel-tabel di database dan isi dengan data demo awal (seeders):
```bash
php artisan migrate --seed
```

### Langkah 6: Instalasi Dependensi NPM & Build Assets
Unduh pustaka frontend (Vite & Tailwind CSS v4) kemudian compile asset-nya:
```bash
# Pasang paket NPM
npm install

# Compile asset untuk mode development (dengan Hot Module Replacement)
npm run dev

# ATAU build asset untuk production secara static
npm run build
```

### Langkah 7: Menjalankan Server Lokal
Jalankan web server bawaan PHP Artisan:
```bash
php artisan serve
```
Aplikasi kini dapat diakses melalui browser Anda di alamat: [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## 🔑 Akun Demo Login

Untuk memudahkan pengujian dan review aplikasi, gunakan akun dummy berikut yang telah disediakan oleh database seeder:

| No | Nama | Role / Akses | Username / Email | Password | Kegunaan |
|---|---|---|---|---|---|
| 1 | **Administrator** | `admin` | `admin@roombook.id` | `password` | Panel Admin (CRUD Ruangan, User, Persetujuan Booking). |
| 2 | **Budi Santoso** | `user` | `budi@roombook.id` | `password` | Membuat pengajuan booking, melihat riwayat booking. |
| 3 | **Siti Aminah** | `user` | `siti@roombook.id` | `password` | Membuat pengajuan booking, melihat riwayat booking. |

---

## 📁 Struktur Folder Penting (Key Directories)

Berikut adalah struktur folder utama dari project ini yang perlu Anda ketahui sebelum melakukan pengembangan:

```text
Booking-Room-Master/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              # Logic Controller khusus Admin (Room, Booking, User, Dashboard)
│   │   │   ├── Auth/               # Controller Autentikasi (Login/Logout)
│   │   │   └── User/               # Logic Controller khusus User (Dashboard, Room, Booking)
│   │   └── Middleware/
│   │       ├── CheckRole.php       # Middleware pembatas akses berdasarkan role (admin/user)
│   │       └── RedirectIfAuthenticated.php # Middleware pengalihan jika sudah login
│   └── Models/
│       ├── User.php                # Model Pengguna
│       ├── Room.php                # Model Ruangan
│       ├── Facility.php            # Model Fasilitas Ruangan
│       └── Booking.php             # Model Data Transaksi Pemesanan Ruangan
├── bootstrap/
│   └── app.php                     # Konfigurasi middleware kustom dan bootstrap aplikasi
├── config/
│   └── database.php                # Pengaturan detail database (default: SQLite/MySQL)
├── database/
│   ├── migrations/                 # File migrasi skema tabel database
│   └── seeders/
│       └── DatabaseSeeder.php      # File seeder utama untuk mengisi data demo awal
├── resources/
│   ├── css/
│   │   └── app.css                 # File style utama dengan framework Tailwind CSS v4
│   └── views/                      # Folder file tampilan Blade template
└── routes/
    └── web.php                     # Route web utama (auth, admin, user)
```

---

## 🚀 Deploy ke Production

Ketika Anda siap untuk mempublikasikan aplikasi ini ke server production, ikuti langkah optimasi berikut:

### 1. Optimasi Dependensi & Composer
Instal library tanpa paket development untuk menghemat ruang memori:
```bash
composer install --no-dev --optimize-autoloader
```

### 2. Optimasi Caching Laravel
Jalankan kompilasi cache konfigurasi, routing, dan blade views untuk respons aplikasi yang lebih cepat:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Build Assets Production
Jalankan kompilasi file aset JavaScript dan CSS untuk production:
```bash
npm run build
```

### 4. Pengaturan File Environment (`.env`)
Ubah baris konfigurasi berikut di file `.env` server Anda:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domainanda.com
```

---

## ❌ Common Errors & Fixes (Troubleshooting)

Berikut adalah ringkasan error yang sering ditemui selama setup project Laravel 13 & Vite beserta solusi konkretnya:

### 1. Vite Manifest Exception (`Unable to locate file in Vite manifest`)
*   **Penyebab**: File manifest yang dihasilkan oleh Vite belum terbentuk karena proses bundling belum dilakukan, atau server local Vite terhenti.
*   **Solusi**: Jalankan kompilasi ulang dengan menjalankan salah satu perintah berikut:
    ```bash
    # Untuk mode pengembangan (terus berjalan di background)
    npm run dev
    
    # Untuk mode production (membuat file static permanen)
    npm run build
    ```

### 2. Database Session Table Not Found / Session Error
*   **Penyebab**: Variabel `SESSION_DRIVER` di `.env` diset ke `database`, namun migrasi belum dijalankan atau gagal dimuat.
*   **Solusi**: Jalankan migrasi ulang secara bersih:
    ```bash
    php artisan migrate
    ```

### 3. Permission / Write Storage Access Error
*   **Penyebab**: Web server tidak memiliki hak akses tulis pada direktori `storage` dan `bootstrap/cache`.
*   **Solusi (Linux / macOS)**:
    ```bash
    chmod -R 775 storage bootstrap/cache
    chown -R www-data:www-data storage bootstrap/cache
    ```
*   **Solusi (Windows)**:
    Pastikan folder project tidak berstatus *Read-Only* dan user PC Anda memiliki akses penuh ke folder `storage`.

### 4. Class Not Found / Autoload Issue
*   **Penyebab**: Class controller baru atau middleware baru belum didaftarkan di manifest autoload Composer.
*   **Solusi**: Segarkan autoload class dengan perintah:
    ```bash
    composer dump-autoload
    ```

### 5. Konfigurasi Tidak Berubah Setelah Edit `.env`
*   **Penyebab**: Laravel masih membaca konfigurasi dari cache lama.
*   **Solusi**: Bersihkan cache konfigurasi Anda dengan menjalankan perintah:
    ```bash
    php artisan config:clear
    # atau bersihkan semua cache
    php artisan optimize:clear
    ```

---

## 🛠️ Command Artisan yang Sering Digunakan

Berikut daftar perintah PHP Artisan penting untuk pengelolaan aplikasi harian:

- **Menjalankan Server**: `php artisan serve`
- **Melihat Jalur Route**: `php artisan route:list`
- **Reset Database & Seed Ulang**: `php artisan migrate:fresh --seed`
- **Menjalankan Antrean (Queue)**: `php artisan queue:work` atau `php artisan queue:listen`
- **Membuka Laravel Tinker (Console)**: `php artisan tinker`
- **Membersihkan Semua Cache**: `php artisan optimize:clear`

---

## ❓ FAQ (Frequently Asked Questions)

**Q: Apakah saya bisa menggunakan database PostgreSQL atau SQL Server?**  
*A: Ya, Laravel 13 mendukung database PostgreSQL dan SQL Server secara langsung. Anda hanya perlu mengubah variabel `DB_CONNECTION` di file `.env` (misalnya `DB_CONNECTION=pgsql`) dan melengkapi detail kredensial koneksi port yang sesuai.*

**Q: Bagaimana cara memproses antrean booking (Queue) yang masuk?**  
*A: Jalankan perintah `php artisan queue:listen` di terminal terpisah agar sistem dapat memproses background jobs secara real-time.*

**Q: Apakah aplikasi ini aman dari serangan CSRF dan SQL Injection?**  
*A: Ya, aplikasi ini menggunakan proteksi built-in Laravel seperti Middleware CSRF untuk form request, dan PDO binding di Query Builder/Eloquent untuk mencegah SQL Injection.*

---

## 📄 Lisensi

Project ini dilisensikan di bawah lisensi **MIT**. Silakan gunakan dan modifikasi sesuai kebutuhan Anda.

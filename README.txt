========================================================================
                      BOOKING ROOM MASTER README
========================================================================

Booking Room Master adalah sistem manajemen pemesanan ruangan (booking room) 
berbasis web yang dirancang secara interaktif, responsif, dan premium. 
Dibangun menggunakan Laravel 13, Tailwind CSS v4 (melalui Vite), dan PHP 8.3. 
Aplikasi ini dirancang untuk memfasilitasi peminjaman ruang rapat, ruang 
diskusi, studio, atau auditorium di dalam lingkungan organisasi secara 
terintegrasi dan efisien.

------------------------------------------------------------------------
1. FITUR UTAMA
------------------------------------------------------------------------
* Sistem Autentikasi & Multi-role: Hak akses terbagi menjadi Admin 
  (Pengelola) dan User (Peminjam).
* User Dashboard: Menampilkan statistik booking (pending, approved, 
  rejected), riwayat pemesanan aktif, dan akses cepat ke daftar ruangan.
* Admin Dashboard: Panel kendali utama untuk menyetujui/menolak pengajuan 
  pemesanan, melihat total pengguna, dan memantau status ruangan.
* Manajemen Ruangan (CRUD): Pengelolaan penuh data ruangan oleh Admin 
  termasuk nama ruangan, lokasi lantai, kapasitas, deskripsi, dan status.
* Manajemen Fasilitas: Kustomisasi fasilitas yang dimiliki oleh setiap 
  ruangan (AC, WiFi, Proyektor, Smart TV, dll.) dengan relasi database 
  Many-to-Many.
* Sistem Pemesanan Interaktif: Form peminjaman ruangan dengan tanggal, 
  jam mulai, jam selesai, tujuan pemakaian, serta catatan khusus.
* Sistem Persetujuan & Penolakan: Admin dapat menyetujui atau menolak 
  pengajuan peminjaman dengan memberikan alasan penolakan.
* Manajemen Pengguna: Admin dapat memantau data pengguna serta 
  mengaktifkan atau menonaktifkan akun mereka.
* Background Queue Worker: Menjalankan proses latar belakang secara 
  asinkron untuk performa optimal.

------------------------------------------------------------------------
2. PERSYARATAN SISTEM (SYSTEM REQUIREMENTS)
------------------------------------------------------------------------
Perangkat Lunak Utama:
- PHP: ^8.3 (Sangat disarankan PHP 8.3.x)
- Composer: ^2.2 atau lebih baru
- Node.js: ^18.0 atau ^20.0 (LTS)
- NPM: ^10.0 atau lebih baru
- Database Engine: MySQL ^8.0 / MariaDB ^10.4 / SQLite (untuk local dev)

Ekstensi PHP yang Wajib Aktif (Required Extensions):
Pastikan ekstensi PHP berikut telah diaktifkan di file php.ini:
- bcmath, ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, 
  pcre, pdo, pdo_mysql, pdo_sqlite, session, tokenizer, xml.

------------------------------------------------------------------------
3. QUICK START (INSTALASI CEPAT)
------------------------------------------------------------------------
Jika ingin menjalankan aplikasi secara instan, jalankan perintah berikut:

  git clone https://github.com/MHaikalDwikiA/Booking-Room-Master.git booking-room
  cd booking-room
  composer run setup
  composer run dev

Keterangan:
- "composer run setup" akan mendeteksi/membuat file .env, mengunduh seluruh
  dependensi PHP & NPM, membuat app key, menjalankan migrasi database, dan
  mem-build asset frontend.
- "composer run dev" akan menjalankan server Laravel, queue listener, dan
  Vite bundler secara simultan dalam satu jendela terminal.

------------------------------------------------------------------------
4. LANGKAH INSTALASI DETAIL (STEP-BY-STEP INSTALLATION)
------------------------------------------------------------------------
Langkah 1: Clone Project
  git clone https://github.com/MHaikalDwikiA/Booking-Room-Master.git
  cd Booking-Room-Master

Langkah 2: Instalasi Dependensi PHP (Composer)
  composer install

Langkah 3: Setup File Environment (.env)
  Salin .env.example menjadi .env:
  - Di Windows (CMD / PowerShell): copy .env.example .env
  - Di Linux / macOS: cp .env.example .env

  Buka file .env dan sesuaikan konfigurasi koneksi database Anda:
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=booking_room_master
  DB_USERNAME=root
  DB_PASSWORD=

  *Tips SQLite: Jika ingin menggunakan SQLite, ubah variabel di .env:
  DB_CONNECTION=sqlite
  Dan buat file kosong: touch database/database.sqlite

Langkah 4: Generate Application Key
  php artisan key:generate

Langkah 5: Migrasi Database & Seeding
  php artisan migrate --seed

Langkah 6: Instalasi Dependensi NPM & Build Assets
  npm install
  npm run dev   (untuk mode development)
  Atau:
  npm run build (untuk compile production secara static)

Langkah 7: Menjalankan Server Lokal
  php artisan serve
  Akses di browser: http://127.0.0.1:8000

------------------------------------------------------------------------
5. AKUN DEMO LOGIN
------------------------------------------------------------------------
Berikut akun dummy yang disediakan oleh database seeder:

1. Akun Admin (Administrator)
   - Username: admin@roombook.id
   - Password: password
   - Hak Akses: Panel Admin (CRUD Ruangan, User, Persetujuan Booking)

2. Akun User 1 (Budi Santoso)
   - Username: budi@roombook.id
   - Password: password
   - Hak Akses: Dashboard User (Melakukan & melihat booking)

3. Akun User 2 (Siti Aminah)
   - Username: siti@roombook.id
   - Password: password
   - Hak Akses: Dashboard User (Melakukan & melihat booking)

------------------------------------------------------------------------
6. STRUKTUR FOLDER PENTING
------------------------------------------------------------------------
- app/Http/Controllers/ Admin/   -> Controller khusus Admin.
- app/Http/Controllers/ Auth/    -> Controller login/logout.
- app/Http/Controllers/ User/    -> Controller khusus User.
- app/Http/Middleware/CheckRole.php -> Middleware pembatas role.
- app/Models/                    -> Model (User, Room, Facility, Booking).
- database/migrations/           -> Skema tabel database.
- database/seeders/              -> Pengisi data demo awal.
- resources/views/               # File tampilan Blade template.
- routes/web.php                 # Route web utama.

------------------------------------------------------------------------
7. DEPLOY KE PRODUCTION
------------------------------------------------------------------------
1. Jalankan instalasi tanpa paket dev:
   composer install --no-dev --optimize-autoloader
2. Caching Laravel Config, Route, & View:
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
3. Build Assets Production:
   npm run build
4. Set .env di Server:
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domainanda.com

------------------------------------------------------------------------
8. COMMON ERRORS & FIXES (TROUBLESHOOTING)
------------------------------------------------------------------------
1. Vite Manifest Exception ("Unable to locate file in Vite manifest")
   * Penyebab: File manifest Vite belum terbentuk.
   * Solusi: Jalankan "npm run dev" atau "npm run build".

2. Database Session Table Not Found
   * Penyebab: Session driver diset ke database tapi tabel session belum 
     dibuat/dimigrasi.
   * Solusi: Jalankan "php artisan migrate".

3. Permission / Write Storage Access Error
   * Penyebab: Server tidak memiliki hak akses tulis ke folder storage.
   * Solusi (Linux/macOS):
     chmod -R 775 storage bootstrap/cache
     chown -R www-data:www-data storage bootstrap/cache

4. Class Not Found / Autoload Issue
   * Penyebab: Class baru belum terdaftar di autoload Composer.
   * Solusi: Jalankan "composer dump-autoload".

5. Perubahan .env Tidak Terbaca
   * Penyebab: Cache konfigurasi Laravel masih menyimpan data lama.
   * Solusi: Jalankan "php artisan optimize:clear".

------------------------------------------------------------------------
9. COMMAND ARTISAN PENTING
------------------------------------------------------------------------
- Jalankan Server: php artisan serve
- Jalankan Antrean (Queue): php artisan queue:listen
- Reset Database & Seed: php artisan migrate:fresh --seed
- Lihat Daftar Route: php artisan route:list
- Bersihkan Cache: php artisan optimize:clear

------------------------------------------------------------------------
10. FAQ (FREQUENTLY ASKED QUESTIONS)
------------------------------------------------------------------------
Q: Apakah saya bisa menggunakan database PostgreSQL atau SQL Server?
A: Ya. Cukup ganti variabel DB_CONNECTION di file .env Anda (misalnya
   DB_CONNECTION=pgsql) dan sesuaikan port serta kredensial database.

Q: Bagaimana cara memproses antrean booking (Queue) secara real-time?
A: Pastikan untuk menjalankan "php artisan queue:listen" di terminal
   terpisah selama sistem berjalan.

========================================================================
                 Dibuat Profesional untuk Developers
========================================================================

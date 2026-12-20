# PortaBKN — Portal Kegiatan & Webinar Kepegawaian

> **Catatan:** Aplikasi ini dibuat sebagai proyek tugas akhir mata kuliah **COMP6821001 – Web Programming (BINUS University)** menggunakan **Laravel 12**, **XAMPP MySQL**, **Bootstrap 5.3.3 CDN**, **Livewire 3**, dan **DomPDF**. Seluruh data akun, narasumber, dan kegiatan bersifat fiktif untuk demonstrasi.

---

## Fitur Utama

1. **Katalog Kegiatan & Pendaftaran dengan Enkripsi NIK (PII)**
   - Pencarian berdasarkan judul/lokasi/narasumber, filter tab kategori, dan paginasi Bootstrap 5.
   - Saat peserta mendaftar kegiatan, **NIK 16 digit** langsung dienkripsi AES-256 di tingkat database (`'nik' => 'encrypted'` pada `App\Models\Registration` & `App\Models\User`). Di database tersimpan sebagai *ciphertext*, sedangkan di antarmuka ditampilkan tersamar (`3174********0001`).
2. **Presensi Hybrid (Live Token O(1) + Manual)**
   - **Online (Peserta):** Memasukkan **Live Token 6 karakter** yang berganti otomatis setiap 5 menit menggunakan HMAC-SHA256 berbasis slot waktu (`Event::currentLiveToken()` & `Event::verifyLiveToken()`, kompleksitas **O(1)** dengan toleransi 1 slot sebelumnya dan tanpa CRON).
   - **Manual / Offline (Narasumber & Admin):** Menandai atau membatalkan status hadir peserta secara langsung di halaman Daftar Peserta.
3. **e-Certificate PDF Asinkron (Laravel Queue + DomPDF)**
   - Setelah kehadiran terverifikasi, `App\Jobs\GenerateCertificatePdfJob` dikirim ke antrean (`jobs` table) untuk membuat file PDF sertifikat (A4 landscape) di latar belakang.
   - Tersedia tombol unduh PDF serta halaman pratinjau HTML siap cetak (`window.print()`).
4. **Ruang Webinar Interaktif (YouTube Live + Livewire Q&A)**
   - Terbuka otomatis setelah peserta terdaftar (serta untuk narasumber & admin), berisi video embed YouTube Live 16:9, tautan webinar/materi paparan, form presensi Live Token, dan ruang Tanya Jawab yang auto-refresh tiap 5 detik tanpa reload halaman.
5. **Manajemen Dinamis (CRUD Kegiatan, Kategori, Narasumber + Upload Poster)**
   - Admin dapat menambah, mengubah, dan menghapus Kegiatan, Kategori, serta Narasumber secara dinamis.
   - Form Tambah/Edit Kegiatan mendukung **upload gambar poster langsung** (`JPG`/`PNG`/`WEBP`, maks. 2 MB) ke `public/images/uploads/` dengan pembersihan file lama otomatis, atau memakai gambar bawaan lokal di `public/images/` sesuai kategori via `asset(...)`.
6. **Bilingual (Bahasa Indonesia & English)**
   - Pergantian bahasa antarmuka, paginasi, dan pesan validasi langsung lewat tombol **ID / EN** di navbar.

---

## Persyaratan Sistem

- **PHP** 8.2 atau lebih baru (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `gd`)
- **Composer** 2.x
- **XAMPP** (MySQL / MariaDB)
- **Koneksi internet** (untuk memuat Bootstrap 5 CDN, Bootstrap Icons, dan Google Fonts; gambar cover sudah tersimpan lokal di `public/images/`)
- *(Tidak perlu Node.js / Vite / `npm run dev` karena frontend memakai Bootstrap 5 CDN dan CSS minimal 81 baris di `public/css/portabkn.css`)*

---

## Panduan Instalasi (Dari GitHub hingga Berjalan di XAMPP)

### 1. Clone Repository & Instal Dependensi
```powershell
git clone https://github.com/LionelSaputra/portabkn-webprog-final.git
cd portabkn-webprog-final
composer install
```

### 2. Siapkan File Konfigurasi `.env`
Salin `.env.example` menjadi `.env`, lalu buat `APP_KEY`:
```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Buka `.env` dan pastikan pengaturan database XAMPP MySQL serta Queue sesuai:
```env
APP_LOCALE=id
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portabkn_db
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
```

### 3. Nyalakan MySQL XAMPP & Buat Database
1. Buka **XAMPP Control Panel** lalu klik **Start** pada layanan **MySQL** *(Apache tidak wajib jika memakai `php artisan serve`)*.
2. Buat database bernama `portabkn_db` melalui phpMyAdmin (`http://localhost/phpmyadmin`) atau lewat PowerShell:
   ```powershell
   & "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS portabkn_db;"
   ```

### 4. Migrasi Tabel & Isi Data Awal (Seeder)
```powershell
php artisan migrate:fresh --seed
```
Perintah ini otomatis membuat seluruh tabel dan mengisi 4 kategori, 9 akun (Admin, Narasumber, Peserta), 12 kegiatan, 4 pertanyaan Q&A, serta 1 e-Certificate PDF contoh (`PBKN-2026-0001`).

### 5. Jalankan Aplikasi
Buka terminal di folder proyek dan jalankan server Laravel:
```powershell
php artisan serve
```
Buka browser di **`http://127.0.0.1:8000`**.

> **Opsional (untuk memproses PDF sertifikat baru di background):** buka terminal kedua dan jalankan:
> ```powershell
> php artisan queue:work
> ```

---

## Akun Demo Siap Pakai

| Peran | Email | Password | Ringkasan Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@portabkn.id` | `password` | Dashboard statistik, CRUD penuh Kegiatan (termasuk upload poster), Kategori & Narasumber, Daftar Peserta & Presensi |
| **Narasumber** | `bambang@portabkn.id` | `password` | Dashboard Jadwal Saya, Live Token aktif, Presensi Peserta, Jawab & Moderasi Q&A |
| **Peserta** | `peserta@portabkn.id` | `password` | Daftar Kegiatan (NIK terenkripsi), Ruang Webinar & Q&A, Presensi Live Token, Unduh e-Certificate |

---

## Panduan Penggunaan (User Guide)

### 1. Pengunjung (Tanpa Login)
- **Cari & Filter Kegiatan:** Gunakan kotak pencarian di bagian kiri hero (berdasarkan judul, lokasi, atau narasumber) atau klik tab kategori di bawah hero (`Semua Kategori`, `Bimbingan Teknis`, `Pelatihan`, `Sosialisasi`, `Webinar`).
- **Lihat Detail Kegiatan:** Klik kartu **Kegiatan Pilihan** atau tombol **Lihat Detail** pada kartu mana pun untuk melihat deskripsi, jadwal, kuota, dan profil narasumber. *(Ruang webinar masih terkunci sebelum mendaftar).*
- **Ganti Bahasa:** Klik tombol **ID** atau **EN** di pojok kanan atas navbar.
- **Buat Akun Baru:** Klik **Daftar Akun** di navbar. Akun baru otomatis terdaftar sebagai **Peserta**.

### 2. Peserta (`peserta@portabkn.id` atau akun baru)
1. Klik **Masuk** di navbar dan login dengan akun Peserta.
2. Pilih kegiatan yang berstatus **Dibuka**, lalu klik **Lihat Detail**.
3. Pada kartu **Pendaftaran Peserta** di sebelah kanan, masukkan **NIK 16 digit** lalu klik **Daftar Kegiatan**.
4. Setelah terdaftar, **Ruang Webinar Interaktif & Materi** langsung terbuka:
   - Tonton siaran **YouTube Live** langsung di halaman detail atau buka tautan webinar/materi paparan.
   - Kirim pertanyaan pada bagian **Tanya Jawab Langsung** (pertanyaan dan jawaban tampil otomatis tiap 5 detik).
   - Masukkan **Live Token 6 karakter** yang dibagikan narasumber pada form **Presensi Online (Live Token)** lalu klik **Verifikasi Kehadiran**.
5. Buka menu **Kegiatan Saya** di navbar untuk memantau seluruh kegiatan yang diikuti, membatalkan pendaftaran *(selama belum presensi)*, mengunduh **e-Certificate (PDF)**, atau membuka **Pratinjau / Cetak HTML**.

### 3. Narasumber (`bambang@portabkn.id`)
1. Login sebagai Narasumber lalu buka menu **Jadwal Saya**.
2. Lihat daftar kegiatan yang ditugaskan beserta kode **Live Token** yang sedang aktif.
3. Klik **Peserta** pada salah satu kegiatan untuk:
   - Menampilkan **Live Token** berukuran besar beserta hitung mundur rotasi 5 menit agar bisa dibagikan ke peserta online.
   - Menandai kehadiran secara manual (**Tandai Hadir** / **Batalkan Hadir**) bagi peserta offline.
4. Klik tombol **Ruang Webinar Interaktif & Materi** untuk menjawab atau menghapus pertanyaan peserta pada modul Q&A.

### 4. Admin (`admin@portabkn.id`)
1. Login sebagai Admin lalu buka menu **Kelola Kegiatan** di navbar.
2. Pantau 4 kartu statistik utama (*Total Kegiatan*, *Pendaftaran Dibuka*, *Total Kuota*, *Total Pendaftar*) serta distribusi jumlah kegiatan per kategori.
3. Gunakan sidebar Admin di sebelah kiri untuk mengelola data secara dinamis:
   - **Kelola Kegiatan:** Tambah (`+ Tambah Kegiatan`), upload poster kegiatan (opsional), edit, hapus kegiatan, serta kelola daftar peserta dan presensinya.
   - **Kelola Kategori:** Tambah, ubah nama/warna badge, atau hapus kategori *(kategori yang masih dipakai kegiatan otomatis dilindungi dari penghapusan)*.
   - **Kelola Narasumber:** Tambah akun narasumber baru, ubah profil/kata sandi, atau hapus narasumber *(narasumber yang masih memiliki jadwal aktif tidak bisa dihapus)*.

---

## Struktur Proyek Ringkas

```text
app/
├── Http/Controllers/       # Event, Registration, Speaker, Locale, Auth, Admin (Events/Categories/Speakers)
├── Http/Middleware/        # SetLocaleMiddleware, RoleMiddleware
├── Jobs/                   # GenerateCertificatePdfJob (Async Queue DomPDF)
├── Livewire/               # EventQa (Livewire 3 Q&A real-time)
└── Models/                 # User, Category, Event, Registration, Question
database/
├── migrations/             # 5 migrasi kustom + tabel bawaan users, cache, jobs
└── seeders/                # CategorySeeder, UserSeeder, EventSeeder, DatabaseSeeder
lang/
├── id/ & id.json           # Bahasa Indonesia (app, auth, validation, pagination)
└── en/                     # English (app, auth, validation)
public/
├── css/portabkn.css        # 81 baris CSS override Bootstrap 5.3.3
└── images/                 # Gambar lokal bawaan + folder uploads/
resources/views/
├── layout/                 # master.blade.php, header.blade.php, footer.blade.php
├── events/                 # index, show, participants, certificate, certificate_pdf
├── registrations/          # index (Kegiatan Saya)
├── speaker/                # dashboard (Jadwal Saya)
├── admin/                  # events/, categories/, speakers/, partials/sidebar
├── auth/                   # login, register
└── livewire/               # event-qa
```

---

## Menjalankan Pengujian Otomatis (PHPUnit)

Pengujian fitur berjalan di database SQLite in-memory (dikonfigurasi di `phpunit.xml`) sehingga tidak mengganggu data MySQL lokal:
```powershell
php artisan test
```
Semua **12 pengujian (162 assertions)** mencakup katalog & filter, pergantian bahasa ID/EN, middleware & proteksi role, CRUD penuh Kegiatan/Kategori/Narasumber, upload & pembersihan poster, enkripsi NIK & batas kuota, Live Token O(1), antrean PDF DomPDF, dan Livewire Q&A.

---

## Troubleshooting Umum

- **Error `SQLSTATE[HY000] [2002] Connection refused`:** Layanan **MySQL** di XAMPP Control Panel belum dinyalakan. Klik **Start** pada MySQL lalu muat ulang halaman.
- **Sertifikat PDF berstatus *sedang diproses* saat diunduh:** Jalankan `php artisan queue:work` di terminal terpisah agar antrean pembuatan PDF diproses, lalu muat ulang halaman. *(Alternatif cepat saat demo: klik **Pratinjau / Cetak HTML**).*
- **Error `No application encryption key has been specified`:** Jalankan `php artisan key:generate`.
- **Upload gambar gagal untuk file mendekati 2 MB:** Cek `upload_max_filesize` dan `post_max_size` di `php.ini` XAMPP (pastikan minimal `8M`).
- **Tampilan kehilangan style:** Pastikan perangkat terhubung ke internet karena Bootstrap 5.3.3, Bootstrap Icons, dan Google Fonts (`DM Sans` & `JetBrains Mono`) dimuat dari CDN. Gambar cover kegiatan sudah tersimpan lokal di `public/images/` menggunakan `{{ asset(...) }}`.

---

## Pemetaan Materi Kuliah COMP6821001 (Sesi 7–12)

| Materi Kuliah | Implementasi di Proyek Ini |
| :--- | :--- |
| **Sesi 7 – Eloquent, Relasi, Seeder, Pagination, Blade Layout** | `app/Models/{User,Category,Event,Registration,Question}.php`, Seeder Faker `id_ID` (`database/seeders/*`), `Paginator::useBootstrapFive()` di `AppServiceProvider.php`, `resources/views/layout/{master,header,footer}.blade.php` (`@extends('layout.master')`, `@section('konten')`) |
| **Sesi 8 – Form, Validasi, CSRF, CRUD Penuh & Upload File** | `AdminEventController.php` (termasuk upload poster `multipart/form-data`), `AdminCategoryController.php`, `AdminSpeakerController.php`, dan view `resources/views/admin/*` (`@csrf`, `@method('PUT'/'DELETE')`, `old()`, `@error`) |
| **Sesi 9 – Laravel Collection** | Statistik KPI (`count`, `sum`, `where`) & distribusi kategori (`groupBy`, `map`, `sortDesc`) di `AdminEventController.php`, `EventController.php`, dan `SpeakerController.php` |
| **Sesi 10 – Localization (ID & EN)** | `lang/id/{app,validation,auth,pagination}.php`, `lang/id.json`, `lang/en/{app,validation,auth}.php`, route `/lang/{locale}` (`LocaleController.php`), fungsi `__('app.xxx')` |
| **Sesi 11 – Session & Middleware** | `session(['locale' => ...])`, flash messages `->with('success'/'error')`, `SetLocaleMiddleware.php`, `RoleMiddleware.php` (terdaftar di `bootstrap/app.php`) |
| **Sesi 12 – Authentication (`laravel/ui` Bootstrap)** | `Auth::routes()`, `app/Http/Controllers/Auth/{LoginController,RegisterController}.php`, `resources/views/auth/{login,register}.blade.php` |

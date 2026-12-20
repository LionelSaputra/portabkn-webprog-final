# PortaBKN — Portal Kegiatan & Webinar Kepegawaian (Versi Tugas Akhir Web Programming)

> **Disclaimer:** Proyek akademik mata kuliah **COMP6821001 – Web Programming (BINUS University)** menggunakan **Laravel 12**, **XAMPP MySQL**, dan **Bootstrap 5**. Seluruh data bersifat fiktif untuk demonstrasi.

---

## Fitur Utama

1. **Katalog & Pendaftaran Kegiatan dengan Proteksi PII (NIK Terenkripsi)**
   - Filter kategori, pencarian, dan pagination Bootstrap 5.
   - Saat peserta mendaftar kegiatan, **NIK 16 digit** langsung dienkripsi pada level database (AES-256) menggunakan Eloquent cast `'nik' => 'encrypted'` di `App\Models\Registration` & `App\Models\User`. Di phpMyAdmin, kolom `nik` tersimpan sebagai *ciphertext*, dan di UI ditampilkan dalam bentuk *masked* (`3174********0001`).
2. **Sistem Presensi Hybrid (Live Token O(1) + Manual Offline)**
   - **Online (Peserta):** Memasukkan **Live Token 6 karakter** yang otomatis berganti setiap 5 menit melalui perhitungan HMAC-SHA256 berbasis slot waktu (`Event::currentLiveToken()` & `Event::verifyLiveToken()` — kompleksitas **O(1)** tanpa CRON dan tanpa scan riwayat token).
   - **Offline / Manual (Narasumber & Admin):** Dapat menandai kehadiran peserta langsung pada halaman Daftar Peserta.
3. **Asynchronous PDF Generator (e-Certificate via Laravel Queue + DomPDF)**
   - Begitu kehadiran peserta terverifikasi, `App\Jobs\GenerateCertificatePdfJob` langsung dikirim ke antrean (`jobs` table) untuk merender e-Certificate A4 landscape PDF di *background* tanpa memperlambat request pengguna.
   - Tersedia juga pratinjau HTML siap cetak (`window.print()`).
4. **Modul Interaktif (YouTube Live Embed + Livewire 3 Q&A)**
   - Peserta terdaftar, narasumber, dan admin dapat membuka ruang webinar berisi **embedded YouTube Live 16:9**, tautan materi paparan, dan **Tanya Jawab real-time berbasis Livewire 3** (`wire:poll.5s`) tanpa reload halaman.

---

## Cara Menjalankan di XAMPP (Windows)

1. Buka **XAMPP Control Panel** dan klik **Start** pada **MySQL** (Apache tidak wajib jika memakai `php artisan serve`).
2. Buat database `portabkn_db` lewat phpMyAdmin (`http://localhost/phpmyadmin`) atau jalankan di PowerShell:
   ```powershell
   & "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS portabkn_db;"
   ```
3. Jalankan migrasi & seeder data awal:
   ```powershell
   php artisan migrate:fresh --seed
   ```
4. Jalankan server Laravel (tidak perlu `npm run dev` karena Bootstrap 5 & Livewire sudah siap pakai):
   ```powershell
   php artisan serve
   ```
5. *(Opsional untuk demo Async Queue PDF)* Buka terminal kedua dan jalankan Queue Worker agar sertifikat PDF baru otomatis dibuat di background setelah presensi:
   ```powershell
   php artisan queue:work
   ```
6. Buka browser di `http://localhost:8000`.

---

## Akun Demo Siap Pakai

| Peran | Email | Password | Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@portabkn.id` | `password` | Dashboard Collection, CRUD Kegiatan, Kategori & Narasumber (dinamis), Daftar Peserta & Presensi |
| **Narasumber** | `bambang@portabkn.id` | `password` | Dashboard Jadwal Saya, Live Token O(1), Presensi & Jawab Q&A |
| **Peserta** | `peserta@portabkn.id` | `password` | Katalog, Daftar Kegiatan (NIK terenkripsi), Ruang Webinar, Live Token, Q&A, Unduh Sertifikat |

---

## Pemetaan Materi Kuliah COMP6821001 (Sesi 7–12)

| Materi Kuliah | Implementasi di Proyek Ini |
| :--- | :--- |
| **Sesi 7 – Eloquent, Relasi, Seeder, Pagination, Blade Layout** | `app/Models/{User,Category,Event,Registration,Question}.php`, Seeder Faker `id_ID` (`database/seeders/*`), `Paginator::useBootstrapFive()` di `AppServiceProvider.php`, `resources/views/layout/{master,header,footer}.blade.php` (`@extends('layout.master')`, `@section('konten')`) |
| **Sesi 8 – Form, Validasi, CSRF, CRUD Penuh** | `AdminEventController.php`, `AdminCategoryController.php`, `AdminSpeakerController.php`, dan view `resources/views/admin/*` (`@csrf`, `@method('PUT'/'DELETE')`, `old()`, `@error`) |
| **Sesi 9 – Laravel Collection** | Statistik KPI (`count`, `sum`, `where`) & distribusi kategori (`groupBy`, `map`, `sortDesc`) di `AdminEventController.php`, `EventController.php`, dan `SpeakerController.php` |
| **Sesi 10 – Localization (ID & EN)** | `lang/id/{app,validation,auth}.php`, `lang/en/{app,validation,auth}.php`, route `/lang/{locale}` (`LocaleController.php`), fungsi `__('app.xxx')` |
| **Sesi 11 – Session & Middleware** | `session(['locale' => ...])`, flash messages `->with('success'/'error')`, `SetLocaleMiddleware.php`, `RoleMiddleware.php` (terdaftar di `bootstrap/app.php`) |
| **Sesi 12 – Authentication (`laravel/ui` Bootstrap)** | `Auth::routes()`, `app/Http/Controllers/Auth/{LoginController,RegisterController}.php`, `resources/views/auth/{login,register}.blade.php` |

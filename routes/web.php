<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminSpeakerController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SpeakerController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Publik & Ganti Bahasa (Sesi 10 Localization + Route Parameter)
Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');

// Autentikasi Bootstrap (Sesi 12 laravel/ui: hanya Login, Register, Logout)
Auth::routes(['reset' => false, 'confirm' => false, 'verify' => false]);
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Rute Khusus Peserta (Sesi 11 Role Middleware)
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/my-events', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');
    Route::delete('/events/{event}/register', [RegistrationController::class, 'destroy'])->name('events.unregister');
    Route::post('/events/{event}/attend', [RegistrationController::class, 'submitLiveToken'])->name('events.attend');
    Route::get('/events/{event}/certificate', [RegistrationController::class, 'certificate'])->name('events.certificate');
    Route::get('/events/{event}/certificate/pdf', [RegistrationController::class, 'downloadCertificate'])->name('events.certificate.pdf');
});

// Rute Khusus Narasumber
Route::middleware(['auth', 'role:narasumber'])->prefix('speaker')->name('speaker.')->group(function () {
    Route::get('/dashboard', [SpeakerController::class, 'index'])->name('dashboard');
    Route::get('/events/{event}/participants', [SpeakerController::class, 'participants'])->name('events.participants');
    Route::patch('/events/{event}/registrations/{registration}/attendance', [SpeakerController::class, 'toggleAttendance'])->name('attendance.toggle');
});

// Rute Khusus Admin (Sesi 8 CRUD Penuh Kegiatan, Kategori & Narasumber + Sesi 9 Collection Dashboard)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // CRUD Kegiatan
    Route::get('/events', [AdminEventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [AdminEventController::class, 'create'])->name('events.create');
    Route::post('/events', [AdminEventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [AdminEventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [AdminEventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [AdminEventController::class, 'destroy'])->name('events.destroy');
    Route::get('/events/{event}/participants', [AdminEventController::class, 'participants'])->name('events.participants');
    Route::patch('/events/{event}/registrations/{registration}/attendance', [AdminEventController::class, 'toggleAttendance'])->name('attendance.toggle');

    // CRUD Kategori (Dinamis)
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // CRUD Narasumber (Dinamis)
    Route::get('/speakers', [AdminSpeakerController::class, 'index'])->name('speakers.index');
    Route::post('/speakers', [AdminSpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/speakers/{speaker}/edit', [AdminSpeakerController::class, 'edit'])->name('speakers.edit');
    Route::put('/speakers/{speaker}', [AdminSpeakerController::class, 'update'])->name('speakers.update');
    Route::delete('/speakers/{speaker}', [AdminSpeakerController::class, 'destroy'])->name('speakers.destroy');
});

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PesertaController;

// 1. Rute Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// 2. Rute Wajib Login (Bisa diakses Admin maupun User)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman awal (Daftar Narasumber)
    Route::get('/', [SpeakerController::class, 'index'])->name('speakers.index');

    // Daftar Event & Tiket untuk pengguna yang sudah login
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');

    // 3. Rute Khusus Admin (Tambah, Edit, Update, Hapus)
    Route::middleware('role:admin')->group(function () {
        // buat narsum
        Route::get('/speakers/tambah', [SpeakerController::class, 'create']);
        Route::post('/speakers/tambah', [SpeakerController::class, 'store']);

        // edit update narsum
        Route::get('/speakers/{id}/edit', [SpeakerController::class, 'edit']);
        Route::put('/speakers/{id}', [SpeakerController::class, 'update']);

        // hapus narsum
        Route::delete('/speakers/{id}', [SpeakerController::class, 'destroy']);

        // CRUD Tickets (kecuali index karena sudah ada di atas)
        Route::resource('tickets', TicketController::class)->except(['index']);

        // CRUD Events (kecuali index karena sudah ada di atas)
        Route::resource('events', EventController::class)->except(['index']);

        // CRUD Peserta
        Route::resource('peserta', PesertaController::class);
    });
});
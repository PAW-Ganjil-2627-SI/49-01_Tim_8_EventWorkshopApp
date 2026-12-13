<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\TicketController;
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

// 2. Rute Wajib Login (Admin & User - Read Only untuk User)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman awal & Modul Speaker
    Route::get('/', [SpeakerController::class, 'index']);
    Route::get('/speakers', [SpeakerController::class, 'index'])->name('speakers.index');

    // Modul Master Event (Daftar)
    Route::get('/events', [EventController::class, 'index'])->name('events.index');

    // Modul Tiket & Kategori (Daftar)
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');

    // 3. Rute Khusus Admin (Semua CRUD + Semua Akses Peserta)
    Route::middleware('role:admin')->group(function () {
        // Kelola Speaker
        Route::get('/speakers/tambah', [SpeakerController::class, 'create'])->name('speakers.create');
        Route::post('/speakers/tambah', [SpeakerController::class, 'store'])->name('speakers.store');
        Route::get('/speakers/{id}/edit', [SpeakerController::class, 'edit'])->name('speakers.edit');
        Route::put('/speakers/{id}', [SpeakerController::class, 'update'])->name('speakers.update');
        Route::delete('/speakers/{id}', [SpeakerController::class, 'destroy'])->name('speakers.destroy');

        // Kelola Event (Create, Store, Edit, Update, Destroy)
        Route::resource('events', EventController::class)->except(['index', 'show']);

        // Kelola Tiket (Create, Store, Edit, Update, Destroy)
        Route::resource('tickets', TicketController::class)->except(['index', 'show']);

        // Kelola Peserta (Full CRUD termasuk Index & Show khusus Admin)
        Route::resource('peserta', PesertaController::class);
    });

    // Detail Event & Tiket (Ditaruh setelah grup admin agar tidak bentrok dengan /create)
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
});
// Endpoint API publik untuk data event
Route::get('/api/events-json', function () {
    return response()->json(
        \App\Models\Event::all()
    );
});
// Endpoint API untuk praktikum deployment
Route::get('/api/speakers', function () {
    return \App\Models\Speaker::all();
});

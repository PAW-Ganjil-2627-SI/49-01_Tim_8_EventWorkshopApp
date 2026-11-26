<?php
use App\Http\Controllers\PesertaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\TicketController;

// 1 Rute Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// 2 Rute Wajib Login (Bisa diakses Admin maupun User)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // halaman awal (Daftar Narasumber)
    Route::get('/', [SpeakerController::class, 'index'])->name('speakers.index');
    // Daftar Event untuk pengguna yang sudah login
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    

<<<<<<< Updated upstream

    Route::get('/tickets', [EventController::class, 'index'])->name('tickets.index');
    
    // 3. Rute Khusus Admin (Tambah, Edit, Update, Hapus)
=======
    // 3 Khusus Admin (Tambah, Edit, Update, Hapus)
>>>>>>> Stashed changes
    Route::middleware('role:admin')->group(function () {
        // buat narsum
        Route::get('/speakers/tambah', [SpeakerController::class, 'create']);
        Route::post('/speakers/tambah', [SpeakerController::class, 'store']);

        // edit update narsum
        Route::get('/speakers/{id}/edit', [SpeakerController::class, 'edit']);
        Route::put('/speakers/{id}', [SpeakerController::class, 'update']);

        // hapus narsum
        Route::delete('/speakers/{id}', [SpeakerController::class, 'destroy']);
        // Kelola Event khusus Admin
        Route::resource('events', EventController::class)->except(['index', 'show']);
    });
    Route::resource('tickets', TicketController::class)->except(['index', 'show']);
});


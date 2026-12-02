<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

// Landing page (desain Neo-brutalism Si MIA, konteks Kelompok 3).
Route::get('/', [HomeController::class, 'index'])->name('home');

// Login & daftar (hanya untuk tamu).
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:6,1')
        ->name('register.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Area aplikasi: wajib login.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    // Hanya admin yang boleh menambah, mengubah, atau menghapus alat.
    // Didaftarkan lebih dulu agar /tools/create tidak tertangkap /tools/{tool}.
    Route::resource('tools', ToolController::class)
        ->except(['index', 'show'])
        ->middleware('role:admin');

    // Semua user login boleh melihat inventaris.
    Route::resource('tools', ToolController::class)->only(['index', 'show']);

    // Alur peminjaman / pengembalian.
    Route::prefix('borrowings')->name('borrowings.')->group(function () {
        Route::get('/', [BorrowingController::class, 'index'])->name('index');
        Route::get('/create', [BorrowingController::class, 'create'])->name('create');
        Route::post('/', [BorrowingController::class, 'store'])->name('store');

        // Aksi pengelolaan hanya untuk admin.
        Route::middleware('role:admin')->group(function () {
            Route::patch('/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('approve');
            Route::patch('/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('reject');
            Route::patch('/{borrowing}/return', [BorrowingController::class, 'returnTool'])->name('return');
            Route::delete('/{borrowing}', [BorrowingController::class, 'destroy'])->name('destroy');
        });
    });
});

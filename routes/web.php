<?php

use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

// Landing page (desain Neo-brutalism NeoBolt, konteks Kelompok 3).
Route::get('/', [HomeController::class, 'index'])->name('home');

// Dashboard.
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// CRUD inventaris alat.
Route::resource('tools', ToolController::class);

// Alur peminjaman / pengembalian.
Route::prefix('borrowings')->name('borrowings.')->group(function () {
    Route::get('/', [BorrowingController::class, 'index'])->name('index');
    Route::get('/create', [BorrowingController::class, 'create'])->name('create');
    Route::post('/', [BorrowingController::class, 'store'])->name('store');
    Route::patch('/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('approve');
    Route::patch('/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('reject');
    Route::patch('/{borrowing}/return', [BorrowingController::class, 'returnTool'])->name('return');
    Route::delete('/{borrowing}', [BorrowingController::class, 'destroy'])->name('destroy');
});

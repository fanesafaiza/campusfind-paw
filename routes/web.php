<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

// Halaman Katalog Publik
Route::get('/', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show')->whereNumber('item');

// Halaman Wajib Login (Middleware auth)
Route::middleware(['auth'])->group(function () {
    // CRUD Laporan Barang (Anggota 2)
    Route::get('/my-items', [ItemController::class, 'myItems'])->name('items.my');
    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit')->whereNumber('item');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update')->whereNumber('item');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy')->whereNumber('item');

    // Unduh File Storage
    Route::get('/items/{item}/download-image', [ItemController::class, 'downloadImage'])->name('items.download')->whereNumber('item');
    Route::get('/claims/{claim}/download-proof', [ClaimController::class, 'downloadProof'])->name('claims.downloadProof')->whereNumber('claim');

    // Modul Klaim Mahasiswa (Anggota 3)
    Route::post('/items/{item}/claim', [ClaimController::class, 'store'])->name('claims.store')->whereNumber('item');
    Route::get('/my-claims', [ClaimController::class, 'myClaims'])->name('claims.my');

    // Cetak PDF Bukti Serah Terima (Anggota 4)
    Route::get('/claims/{claim}/receipt-pdf', [AdminController::class, 'exportPdf'])->name('claims.pdf')->whereNumber('claim');
});

// Halaman Khusus Admin (Middleware auth + admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/items-data', [AdminController::class, 'itemsData'])->name('items.data');
    Route::patch('/items/{item}/archive', [ItemController::class, 'archive'])->name('items.archive')->whereNumber('item');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::patch('/claims/{claim}/approve', [AdminController::class, 'approveClaim'])->name('claims.approve')->whereNumber('claim');
    Route::patch('/claims/{claim}/reject', [AdminController::class, 'rejectClaim'])->name('claims.reject')->whereNumber('claim');
});

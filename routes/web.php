<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard & Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'RoleCheck:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ==========================
    // 🧩 Product CRUD Routes
    // ==========================
    Route::get('/product', [ProductController::class, 'index'])->name('product-index');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product-create');
    Route::post('/product', [ProductController::class, 'store'])->name('product-store');
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product-show');
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product-edit');
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('product-update');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product-destroy');

    // ==========================
    // 📤 Export Routes
    // ==========================
    Route::get('/product/export/excel', [ProductController::class, 'export'])->name('product-export');
    Route::get('/product/export/pdf', [ProductController::class, 'exportPdf'])->name('product-export-pdf');
    Route::get('/product/export/jpg', [ProductController::class, 'exportJpg'])->name('product-export-jpg');



    // ==========================
    // 🔍 Detail Produk (Bab 10)
    // ==========================
    Route::get('/product/detail/{id}', [ProductController::class, 'detail'])->name('product-detail');
});

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

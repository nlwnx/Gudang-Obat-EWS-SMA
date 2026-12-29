<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ResepController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // 🔓 Route for both Admin and Dokter.
    Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
    Route::post('/obat-keluar', [ObatController::class, 'storeKeluar'])
        ->name('obat-keluar.store')
        ->middleware('auth');
    Route::get('/resep/buat', [ResepController::class, 'create'])->name('resep.create');
    Route::post('/resep', [ResepController::class, 'store'])->name('resep.store');
    Route::get('/resep/riwayat', [ResepController::class, 'history'])->name('resep.history');

    // 🔒 NOT SAFE, NFSW!! Only for admin.
    Route::group(['middleware' => function ($request, $next) {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses ke fitur ini.');
        }
        return $next($request);
    }], function () {
        Route::post('/obat', [ObatController::class, 'store'])->name('obat.store');
        Route::post('/obat-batch', [ObatController::class, 'storeBatch'])->name('obat-batch.store');
        Route::post('/obat/masuk', [ObatController::class, 'storeMasuk'])->name('obat-masuk.store');
        Route::put('/obat/batch/{id}', [ObatController::class, 'updateBatch'])->name('obat-batch.update');
        Route::delete('/obat/batch/{id}', [ObatController::class, 'destroyBatch'])->name('obat-batch.destroy');

        Route::get('/staff', [UserController::class, 'index'])->name('staff.index');
        Route::post('/staff', [UserController::class, 'store'])->name('staff.store');
        Route::delete('/staff/{id}', [UserController::class, 'destroy'])->name('staff.destroy');
    });
});

require __DIR__.'/settings.php';
<?php

use App\Http\Controllers\BerandaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
// Rute tambahan hasil Kreasi Mandiri (jika ada)
if (file_exists(__DIR__ . '/kreasi.php')) {
    require __DIR__ . '/kreasi.php';
}

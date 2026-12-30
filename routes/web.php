<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisLayananController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PengajuanWargaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
// ===== TAMU (belum login) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
// ===== WAJIB LOGIN =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
        ->name('profil.password');
    // Berkas dan bukti pengajuan (hak akses diperiksa di controller)
    Route::get('/pengajuan/{pengajuan}/berkas', [PengajuanController::class, 'berkas'])
        ->name('pengajuan.berkas');
    Route::get('/pengajuan/{pengajuan}/bukti', [LaporanController::class, 'bukti'])
        ->name('pengajuan.bukti');
    Route::get('/pengajuan/{pengajuan}/surat', [LaporanController::class, 'surat'])
        ->name('pengajuan.surat');
    // ----- ADMIN -----
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::resource('jenis-layanan', JenisLayananController::class)
            ->except('show')
            ->parameters(['jenis-layanan' => 'jenisLayanan']);
        Route::delete('/pengajuan/{pengajuan}', [PengajuanController::class, 'destroy'])
            ->name('pengajuan.destroy');
    });
    // ----- ADMIN, PETUGAS, KEPALA -----
    Route::middleware('role:admin,petugas,kepala')->group(function () {
        Route::get('/pengajuan', [PengajuanController::class, 'index'])
            ->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [PengajuanController::class, 'show'])
            ->name('pengajuan.show');
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/cetak', [LaporanController::class, 'cetak'])->name('cetak');
            Route::get('/pdf', [LaporanController::class, 'pdf'])->name('pdf');
            Route::get('/excel', [LaporanController::class, 'excel'])->name('excel');
        });
    });
    // ----- ADMIN, PETUGAS -----
    Route::middleware('role:admin,petugas')->group(function () {
        Route::patch(
            '/pengajuan/{pengajuan}/status',
            [PengajuanController::class, 'updateStatus']
        )
            ->name('pengajuan.status');
    });
    // ----- WARGA -----
    Route::middleware('role:warga')
        ->prefix('pengajuan-saya')
        ->name('warga.pengajuan.')
        ->group(function () {
            Route::get('/', [PengajuanWargaController::class, 'index'])->name('index');
            Route::get('/buat', [PengajuanWargaController::class, 'create'])->name('create');
            Route::post('/', [PengajuanWargaController::class, 'store'])->name('store');
            Route::get('/{pengajuan}', [PengajuanWargaController::class, 'show'])
                ->name('show');
            Route::delete('/{pengajuan}', [PengajuanWargaController::class, 'destroy'])
                ->name('destroy');
        });
});
// Rute tambahan hasil Kreasi Mandiri (jika ada)
if (file_exists(__DIR__ . '/kreasi.php')) {
    require __DIR__ . '/kreasi.php';
}

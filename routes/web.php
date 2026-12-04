
<?php

use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\JadwalKuliahController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TranskripController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    // Dashboard dan profil
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('verified')
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // HALAMAN YANG BISA DILIHAT SEMUA ROLE
    Route::middleware('role:admin,dosen,mahasiswa')->group(function () {
        Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])->name('mata-kuliah.index');
        Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
        Route::get('/jadwal-kuliah', [JadwalKuliahController::class, 'index'])->name('jadwal-kuliah.index');
        Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    });


    // ADMIN
    Route::middleware('role:admin')->group(function () {

        Route::resource('mata-kuliah', MataKuliahController::class)->except(['index', 'show']);
        Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);
        Route::resource('dosen', DosenController::class)->except(['index', 'show']);
        Route::resource('jadwal-kuliah', JadwalKuliahController::class)->except(['index', 'show']);
        Route::resource('nilai', NilaiController::class)->except(['show']);
        Route::resource('absensi', AbsensiController::class)->except(['show']);
        Route::resource('pengumuman', PengumumanController::class)->except(['index', 'show']);

        // KRS
        Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
        Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
        Route::delete('/krs/{kr}', [KrsController::class, 'destroy'])->name('krs.destroy');

        // Transkrip
        Route::get('/transkrip', [TranskripController::class, 'index'])->name('transkrip.index');

        // Manajemen pengguna
        Route::get('/manajemen-pengguna', [UserManagementController::class, 'index'])->name('manajemen-pengguna.index');
        Route::get('/manajemen-pengguna/create', [UserManagementController::class, 'create'])->name('manajemen-pengguna.create');
        Route::post('/manajemen-pengguna', [UserManagementController::class, 'store'])->name('manajemen-pengguna.store');
        Route::patch('/manajemen-pengguna/{user}/role', [UserManagementController::class, 'updateRole'])->name('manajemen-pengguna.update-role');
        Route::delete('/manajemen-pengguna/{user}', [UserManagementController::class, 'destroy'])->name('manajemen-pengguna.destroy');
    });


    // DOSEN
    Route::middleware('role:dosen')->group(function () {

        Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');

        Route::resource('nilai', NilaiController::class)
            ->only(['index', 'create', 'store', 'edit', 'update']);

        Route::resource('absensi', AbsensiController::class)
            ->only(['index', 'create', 'store', 'edit', 'update']);
    });


    // MAHASISWA
    Route::middleware('role:mahasiswa')->group(function () {

        Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
        Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
        Route::delete('/krs/{kr}', [KrsController::class, 'destroy'])->name('krs.destroy');

        Route::get('/transkrip', [TranskripController::class, 'index'])->name('transkrip.index');
    });

});

require __DIR__.'/auth.php';

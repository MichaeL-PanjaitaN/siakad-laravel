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
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TranskripController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('mata-kuliah', MataKuliahController::class)
    ->except(['show']);
    Route::resource('mahasiswa', MahasiswaController::class)
    ->except(['show']);
    Route::get('/krs', [KrsController::class, 'index'])->name('krs.index');
Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
Route::delete('/krs/{kr}', [KrsController::class, 'destroy'])->name('krs.destroy');
Route::resource('jadwal-kuliah', JadwalKuliahController::class)
    ->except(['show']);
    Route::resource('dosen', DosenController::class)->except(['show']);
    Route::resource('nilai', NilaiController::class)->except(['show']);
    Route::resource('absensi', AbsensiController::class)->except(['show']);
    Route::resource('pengumuman', PengumumanController::class)->except(['show']);
    Route::get('/transkrip', [TranskripController::class, 'index'])
    ->name('transkrip.index');
});

require __DIR__.'/auth.php';

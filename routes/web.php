<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjaman;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduan;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\PeminjamanController as SiswaPeminjaman;
use App\Http\Controllers\Siswa\PengaduanController as SiswaPengaduan;

// Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Barang Management
    Route::resource('barang', BarangController::class);
    
    // Peminjaman Management
    Route::get('/peminjaman', [AdminPeminjaman::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}', [AdminPeminjaman::class, 'show'])->name('peminjaman.show');
    Route::post('/peminjaman/{peminjaman}/approve', [AdminPeminjaman::class, 'approve'])->name('peminjaman.approve');
    Route::post('/peminjaman/{peminjaman}/reject', [AdminPeminjaman::class, 'reject'])->name('peminjaman.reject');
    Route::post('/peminjaman/{peminjaman}/return', [AdminPeminjaman::class, 'return'])->name('peminjaman.return');
    Route::post('/peminjaman/{peminjaman}/borrowed', [AdminPeminjaman::class, 'markBorrowed'])->name('peminjaman.borrowed');
    
    // Pengaduan Management
    Route::get('/pengaduan', [AdminPengaduan::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [AdminPengaduan::class, 'show'])->name('pengaduan.show');
    Route::post('/pengaduan/{pengaduan}/status', [AdminPengaduan::class, 'updateStatus'])->name('pengaduan.status');
});

// Siswa Routes
Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'siswa'])->group(function () {
    Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');
    
    // Peminjaman
    Route::get('/peminjaman', [SiswaPeminjaman::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [SiswaPeminjaman::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [SiswaPeminjaman::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}', [SiswaPeminjaman::class, 'show'])->name('peminjaman.show');
    Route::delete('/peminjaman/{peminjaman}', [SiswaPeminjaman::class, 'cancel'])->name('peminjaman.cancel');
    
    // Pengaduan
    Route::get('/pengaduan', [SiswaPengaduan::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/create', [SiswaPengaduan::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [SiswaPengaduan::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [SiswaPengaduan::class, 'show'])->name('pengaduan.show');
});

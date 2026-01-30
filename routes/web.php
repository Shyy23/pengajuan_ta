<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PimpinanController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES - PENGAJUAN TUGAS AKHIR (TA)
|--------------------------------------------------------------------------
|
| Semua route utama aplikasi pengajuan surat TA.
| Sudah termasuk login, register, admin, mahasiswa, dan pimpinan.
|
*/

// ========================= AUTH =========================
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ========================= ADMIN =========================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // ---------- Mahasiswa ----------
    Route::get('/mahasiswa', [AdminController::class, 'daftarMahasiswa'])->name('mahasiswa');
    Route::get('/mahasiswa/edit/{id}', [AdminController::class, 'editMahasiswa'])->name('mahasiswa.edit');
    Route::post('/mahasiswa/update/{id}', [AdminController::class, 'updateMahasiswa'])->name('mahasiswa.update');
    Route::delete('/mahasiswa/delete/{id}', [AdminController::class, 'hapusMahasiswa'])->name('mahasiswa.delete');

    // ---------- Pengajuan ----------
    Route::get('/pengajuan', [AdminController::class, 'kelolaPengajuan'])->name('pengajuan');
    Route::get('/pengajuan/{id}', [AdminController::class, 'detailPengajuan'])->name('pengajuan.detail');
    Route::get('/pengajuan/{id}/edit', [AdminController::class, 'editPengajuan'])->name('pengajuan.edit');

    // 🔹 Preview otomatis generate surat TA
    Route::get('/pengajuan/{id}/preview', [AdminController::class, 'previewPengajuan'])->name('pengajuan.preview');

    // 🔹 Update status (disetujui, revisi, ditolak, selesai)
    Route::post('/pengajuan/{id}/update', [AdminController::class, 'updateStatus'])->name('pengajuan.update');

    // 🔹 Hapus pengajuan (opsional)
    Route::delete('/pengajuan/{id}', [AdminController::class, 'delete'])->name('pengajuan.delete');

    // ---------- Profil Admin ----------
    Route::get('/profil', [AdminController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [AdminController::class, 'updateProfil'])->name('profil.update');
});


// ======================= MAHASISWA =======================
Route::middleware(['auth'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {

    // Dashboard Mahasiswa
    Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');

    // Pengajuan Surat TA
    Route::get('/pengajuan', [MahasiswaController::class, 'form'])->name('form');
    Route::post('/pengajuan', [MahasiswaController::class, 'submit'])->name('submit');

    // Riwayat & Tracking
    Route::get('/riwayat', [MahasiswaController::class, 'riwayat'])->name('riwayat');
    Route::get('/tracking', [MahasiswaController::class, 'tracking'])->name('tracking');

    // Profil Mahasiswa
    Route::get('/profil', [MahasiswaController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [MahasiswaController::class, 'updateProfil'])->name('profil.update');

    // Hapus Pengajuan
    Route::delete('/pengajuan/{id}', [MahasiswaController::class, 'delete'])->name('pengajuan.delete');
});


// ======================= PIMPINAN =======================
Route::middleware(['auth'])->prefix('pimpinan')->name('pimpinan.')->group(function () {

    // Dashboard Pimpinan
    Route::get('/dashboard', [PimpinanController::class, 'index'])->name('dashboard');

    // Data Pengajuan TA
    Route::get('/pengajuan', [PimpinanController::class, 'pengajuan'])->name('pengajuan');
    Route::get('/pengajuan/{id}/detail', [PimpinanController::class, 'detail'])->name('pengajuan.detail');

    // Verifikasi atau Tolak
    Route::post('/pengajuan/{id}/verifikasi', [PimpinanController::class, 'verifikasi'])->name('pengajuan.verifikasi');
    Route::post('/pengajuan/{id}/tolak', [PimpinanController::class, 'tolak'])->name('pengajuan.tolak');
});

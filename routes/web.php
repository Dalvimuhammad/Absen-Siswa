<?php

use App\Http\Controllers\AbsenController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return view('layout.index');
})->name('dashboard');

// admin
Route::get('admin/login', [LoginController::class, 'loginAdminShow'])->name('admin.show');
Route::post('admin/login', [LoginController::class,'loginAdmin'])->name('login.admin');
Route::get('/admin/dashboard', [AbsenController::class, 'dashboard'])->name('dashboard.admin');
Route::get('admin/siswa', [SiswaController::class, 'show'])->name('siswa.show');
Route::get('/admin//siswa/{id}', [SiswaController::class,'edit'])->name('siswa.edit');
Route::put('/admin/{id}/siswa', [SiswaController::class,'update'])->name('siswa.update');
Route::delete('/admin/{id}/siswa', [SiswaController::class, 'destroy'])->name('siswa.destroy');
Route::get('/admin/rekap', [AbsenController::class, 'showRekapAdmin'])->name('rekap.admin');
Route::get('/admin/alfa', [AbsenController::class, 'noAbsen'])->name('alfa.admin');


// Siswa

Route::get('/login', [LoginController::class,'login'])->name('login');
Route::post('/login', [LoginController::class, 'loginSiswa'])->name('login.siswa');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'registerShow']);
Route::post('/register', [RegisterController::class,'register'])->name('register.store');
Route::get('/dashboard', [SiswaController::class,'dashboardSiswa'])->name('dashboard');
Route::get('/dashboard/siswa', [SiswaController::class, 'absen'])->name('absen')->middleware('auth');
Route::post('/dashboard/siswa/absen', [SiswaController::class,'absenSiswa'])->name('absen.siswa');
Route::middleware(['auth'])->group(function () {
    Route::get('/rekap', [AbsenController::class, 'showRekap'])->name('rekap.absen');
});
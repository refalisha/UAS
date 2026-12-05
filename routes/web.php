<?php

// bawaan breeze
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
// bukan bawaan 
use App\Http\Controllers\Admin\DashboardController; // adar DashboardController bisa diakses di route web.php
use App\Http\Controllers\HomeController; // agar HomeController bisa diakses di route web.php
use Illuminate\Support\Facades\Auth; // agar bisa memakai Auth::user() di file ini
use App\Http\Controllers\Admin\KunjunganController; // agar KunjunganController bisa diakses di web.php
use App\Http\Controllers\Admin\ReservasiController; // agar ReservasiController bisa diakses di web.php

// Pengunjung
Route::get('/', [HomeController::class,'landing'])->name ('landing');

// Pengarah setelah login/register: admin ke dashboard admin, member ke beranda member
Route::get('/dashboard', function () {
if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

//bawaan breeze

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// member wajib login dan role member 
Route::middleware(['auth', 'role:user'])->name('user.')->group(function () {
    Route::get('/beranda', [HomeController::class, 'beranda'])->name('beranda');
    Route::post('/reservasi', [HomeController::class, 'simpanReservasi'])->name('reservasi.store');
});

//Admin wajib login dan role admin
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kunjungan', KunjunganController::class)->except('show');
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
});

require __DIR__.'/auth.php';

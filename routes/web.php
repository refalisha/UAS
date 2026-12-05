<?php

// bawaan breeze
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
// bukan bawaan 
use App\Http\Controllers\Admin\DashboardController; // adar DashboardController bisa diakses di route web.php
use App\Http\Controllers\HomeController; // agar HomeController bisa diakses di route web.php

// Pengunjung
Route::get('/', [HomeController::class,'landing'])->name ('landing');

//bawaan breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// member wajib login dan role member 
Route::middleware(['auth', 'role:user'])->name('user.')->group(function () {
    Route::get('/beranda', [HomeController::class, 'beranda'])->name('beranda');
});
//Admin wajib login dan role admin
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';

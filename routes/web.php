<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // agar HomeController bisa di pake di file ini 
use App\Http\Controllers\Admin\DashboardController; // agar DashboardController bisa di pake di file ini

//juka membuka halaman depan, HomeController di perintahkan menjalankan method landing
Route::get('/', [HomeController::class, 'landing'])->name ('landing');

// jika membuka halaman /admin, DashboardController di perintahkan menjalankan method index
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
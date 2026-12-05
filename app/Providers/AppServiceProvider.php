<?php

namespace App\Providers;
use Illuminate\Pagination\Paginator; // agar bisa mengatur gaya tombol halaman

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive(); // tombol halaman (1, 2, 3) memakai gaya Bootstrap 5
    }
}

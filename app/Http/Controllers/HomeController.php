<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // menampilkan halaman landing page untuk pengunjung
    public function landing() 
    {
        return view('landing'); // perintah untuk membuka resources/views/landing.blade.php 
    }
}

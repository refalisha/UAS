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

    //menampilkan halaman beranda untuk member
    public function beranda()
    {
        return view('user.beranda'); // buka resources/views/user/beranda.blade.php
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // agar bisa mengambil member yang sedang login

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
       $kunjungan = Auth::user()->kunjungan()->latest('tanggal')->get(); // kunjungan milik member yang login, terbaru di atas
       $jumlah = $kunjungan->count(); // berapa kali sudah datang ke bengkel

        return view('user.beranda', compact('kunjungan', 'jumlah')); // buka resources/views/user/beranda.blade.php
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\User;

class DashboardController extends Controller
{
    // menampilkan halaman dashboard admin
    public function index()
    {
        $jumlahMember    = User::where('role', 'user')->count(); // banyaknya akun member (admin tidak dihitung)
        $jumlahKunjungan = Kunjungan::count(); // banyaknya catatan servis
        return view('admin.dashboard', compact('jumlahMember', 'jumlahKunjungan')); // perintah untuk membuka resources/views/admin/dashboard.blade.php 
    }
}

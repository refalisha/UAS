<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;

class ReservasiController extends Controller
{
    // Menampilkan semua reservasi dari member terbaru di atas
    public function index()
    {
        $reservasi = Reservasi::with('user')->latest('tanggal')->get();

        return view('admin.reservasi.index', compact('reservasi'));
    }
}
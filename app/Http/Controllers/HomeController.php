<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // agar bisa mengambil member yang sedang login
use App\Models\Reservasi; // agar bisa menyimpan data reservasi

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
       $reservasi = Auth::user()->reservasi()->latest('tanggal')->get(); // reservasi milik member yang login

        return view('user.beranda', compact('kunjungan', 'jumlah', 'reservasi')); // buka resources/views/user/beranda.blade.php
    }

    // Member mengirim reservasi
    public function simpanReservasi(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date|after_or_equal:today', // tidak boleh tanggal yang sudah lewat
            'layanan' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ], [
            'required' => ':attribute wajib diisi.',
            'date' => ':attribute harus berupa tanggal.',
            'after_or_equal' => ':attribute tidak boleh tanggal yang sudah lewat.',
            'max' => ':attribute melebihi batas yang diizinkan.',
        ], [
            'tanggal' => 'Tanggal',
            'layanan' => 'Layanan',
            'catatan' => 'Catatan',
        ]);

        $data['user_id'] = Auth::id(); // pemilik reservasi adalah member yang sedang login, bukan dari form

        Reservasi::create($data); // status otomatis "menunggu" (dari default di migration)

        return redirect()->route('user.beranda')
            ->with('success', 'Reservasi terkirim. Tunggu konfirmasi dari bengkel.');
    }

}

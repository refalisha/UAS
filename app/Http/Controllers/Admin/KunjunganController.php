<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kunjungan;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
     // Menampilkan daftar kunjungan (terbaru di atas)
    public function index()
    {
        $kunjungan = Kunjungan::with('user')->latest('tanggal')->get();

        return view('admin.kunjungan.index', compact('kunjungan'));
    }

    // Menampilkan form tambah
    public function create()
    {
        // diisi nanti
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        // diisi nanti
    }

    // Menampilkan form ubah
    public function edit(Kunjungan $kunjungan)
    {
        // diisi nanti
    }

    // Menyimpan perubahan
    public function update(Request $request, Kunjungan $kunjungan)
    {
        // diisi nanti
    }

    // Menghapus data
    public function destroy(Kunjungan $kunjungan)
    {
        // diisi nanti
    }
}

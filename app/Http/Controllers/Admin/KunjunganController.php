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
        $member = User::where('role', 'user')->orderBy('name')->get(); // daftar member untuk pilihan
        $kunjungan = new Kunjungan(); // objek kosong, supaya _form bisa dipakai bersama create dan edit
        return view('admin.kunjungan.create', compact('member', 'kunjungan'));
    }

    // Menyimpan data baru yang di input
    public function store(Request $request)
    {
        $data = $this->validasi($request); // cek isian dulu, kalau salah otomatis kembali ke form

        Kunjungan::create($data); // simpan ke tabel kunjungan

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil ditambahkan.'); // pesan hijau di halaman daftar
    }

    // Menampilkan form ubah
    public function edit(Kunjungan $kunjungan)
    {
        $member = User::where('role', 'user')->orderBy('name')->get(); // daftar member untuk pilihan
        return view('admin.kunjungan.edit', compact('member', 'kunjungan'));
    }

    // Menyimpan perubahan
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $this->validasi($request); // pakai ulang aturan validasi yang sama
        $kunjungan->update($data); // ubah data di tabel
        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    // Menghapus data
    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete(); // hapus dari tabel
        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }

        // Aturan validasi, dipakai bersama oleh store() dan update()
    private function validasi(Request $request): array
    {
        return $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'layanan' => 'required|string|max:255',
            'biaya' => 'required|integer|min:0',
            'catatan' => 'nullable|string',
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka.',
            'date' => ':attribute harus berupa tanggal.',
            'max' => ':attribute melebihi batas yang diizinkan.',
            'min' => ':attribute tidak boleh kurang dari 0.',
            'exists' => 'Member yang dipilih tidak valid.',
        ], [
            'user_id' => 'Member',
            'tanggal' => 'Tanggal',
            'layanan' => 'Layanan',
            'biaya' => 'Biaya',
            'catatan' => 'Catatan',
        ]);
    }
}

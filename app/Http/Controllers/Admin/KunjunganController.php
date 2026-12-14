<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kunjungan;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KunjunganController extends Controller
{
    // Menampilkan daftar kunjungan terbaru di atas bisa dicari berdasarkan nama member
    public function index(Request $request)
    {
        $kunjungan = Kunjungan::with('user')
            ->when($request->q, fn ($query, $cari) => $query->whereHas(
                'user', fn ($member) => $member->where('name', 'like', "%{$cari}%") // kalau ada kata cari, ambil kunjungan yang nama membernya mengandung kata itu
            )) 
            ->latest('tanggal') // terbaru di atas
            ->paginate(5) // 5 data per halaman
            ->withQueryString(); // kata cari tetap terbawa saat pindah halaman

        $jumlahMember    = User::where('role', 'user')->count(); // banyaknya akun member (admin tidak dihitung)
        $jumlahKunjungan = Kunjungan::count(); // banyaknya catatan servis

        return view('admin.kunjungan.index', compact('kunjungan', 'jumlahMember', 'jumlahKunjungan'));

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

        if ($request->hasFile('foto')) { // kalau admin memilih foto
            $data['foto'] = $request->file('foto')->store('kunjungan', 'public'); // simpan ke storage/app/public/kunjungan
        }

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
        if ($request->hasFile('foto')) { // kalau admin memilih foto baru
            $this->hapusFoto($kunjungan); // buang foto lama dulu
            $data['foto'] = $request->file('foto')->store('kunjungan', 'public'); // simpan foto baru
        }

        $kunjungan->update($data); // ubah data di tabel
        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    // Menghapus data
    public function destroy(Kunjungan $kunjungan)
    {
        $this->hapusFoto($kunjungan); // hapus file fotonya juga
        $kunjungan->delete(); // hapus dari tabel
        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }

        // Aturan validasi, dipakai bersama oleh store() dan update()
    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'layanan' => 'required|string|max:255',
            'biaya' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // boleh kosong, harus gambar JPG/PNG, maks 2 MB
            'catatan' => 'nullable|string',
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka.',
            'date' => ':attribute harus berupa tanggal.',
            'max' => ':attribute melebihi batas yang diizinkan.',
            'min' => ':attribute tidak boleh kurang dari 0.',
            'exists' => 'Member yang dipilih tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG atau PNG.',
        ], [
            'user_id' => 'Member',
            'tanggal' => 'Tanggal',
            'layanan' => 'Layanan',
            'biaya' => 'Biaya',
            'foto' => 'Foto mobil',
            'catatan' => 'Catatan',
        ]);

        unset($data['foto']); // file foto diproses terpisah di store() dan update()
        return $data;
    }

    // menghapus file foto dari storage kalau ada
    private function hapusFoto(Kunjungan $kunjungan): void
    {
        if ($kunjungan->foto) {
            Storage::disk('public')->delete($kunjungan->foto);
        }
    }

}

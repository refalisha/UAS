<?php

namespace Database\Seeders;

use App\Models\Kunjungan; // agar bisa membuat data kunjungan
use App\Models\User; // agar bisa mencari akun Marchel
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1) Data manual kunjungan milik Marchel
        $marchel = User::where('name', 'Marchel')->first();

        Kunjungan::create([
            'user_id' => $marchel->id,
            'tanggal' => '2026-09-14',
            'layanan' => 'Ganti Oli, Servis Rem',
            'biaya' => 350000,
            'catatan' => 'Kampas rem depan sudah tipis, sudah diganti',
        ]);

        Kunjungan::create([
            'user_id' => $marchel->id,
            'tanggal' => '2026-10-20',
            'layanan' => 'Tune Up',
            'biaya' => 250000,
        ]);

        Kunjungan::create([
            'user_id' => $marchel->id,
            'tanggal' => '2026-11-28',
            'layanan' => 'Spooring Balancing, Cuci Mobil',
            'biaya' => 200000,
        ]);

        // 2) Data acak 7 kunjungan dibuat oleh KunjunganFactory
        Kunjungan::factory()->count(7)->create();
    }
}

<?php

namespace Database\Factories;

use App\Models\User; // agar factory bisa mengambil akun member dari tabel users
use App\Models\Kunjungan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kunjungan>
 */
// Factory = cetakan untuk membuat data kunjungan contoh secara acak.
// Bentuk datanya sama dengan data asli yang nanti diisi admin lewat form.
// Dipanggil di KunjunganSeeder dengan Kunjungan::factory()->count(7)->create();
class KunjunganFactory extends Factory // factory contoh bentukan data asli nanti 
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::where('role','user')->inRandomOrder()->value('id'), // 1 member acak
            'tanggal' => fake()->dateTimeBetween('-6 months'), // tanggal servis acak dalam 6 bulan terakhir
            'layanan' => fake()->randomElement(['Ganti Oli','Tune Up','Servis Rem','Spooring Balancing','Ganti Ban','Cuci Mobil']), // 1 layanan acak dari daftar bengkel
            'biaya' => fake()->numberBetween(50000, 500000), // biaya acak 50 ribu - 500 ribu
        ];
    }
}

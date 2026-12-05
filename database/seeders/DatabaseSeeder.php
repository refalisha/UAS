<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // memanggil UserSeeder untuk membuat akun admin dan member
        // nanti KunjunganSeeder ditaruh di bawahnya, karena kunjungan butuh akun member yang sudah ada
        $this->call([
            UserSeeder::class,
            KunjunganSeeder::class,
        ]);

    }
}

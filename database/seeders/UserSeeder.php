<?php

namespace Database\Seeders;

use App\Models\User; // tambahan agar model User bisa dipakai di seeder ini
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // tambahan membuat akun 
        // akun admin 
        User::create([
            'name' => 'Admin Bengkel',
            'email' => 'admin@bengkel.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // akun user
        User::create([
            'name' => 'Marchel',
            'email' => 'Marchel@gmail.com',
            'password' => 'password',
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Rajendra',
            'email' => 'rajendra@gmail.com',
            'password' => 'password',
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Rere',
            'email' => 'rere@gmail.com',
            'password' => 'password',
            'role' => 'user',
        ]);

    }
}

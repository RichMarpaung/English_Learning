<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Guru',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Siswa 1
        User::create([
            'name' => 'Siswa Budi',
            'email' => 'budi@siswa.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // 3. Akun Siswa 2 (Tambahan)
        User::create([
            'name' => 'Siswa Siti',
            'email' => 'siti@siswa.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}

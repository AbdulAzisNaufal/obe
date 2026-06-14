<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin OBE',
            'email' => 'admin@obe.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun Tim Kurikulum (Baru)
        User::create([
            'name' => 'Tim Kurikulum',
            'email' => 'kurikulum@obe.test',
            'password' => Hash::make('password123'),
            'role' => 'curriculum_team',
        ]);

        // 3. Akun Dosen
        User::create([
            'name' => 'Dosen Pengampu',
            'email' => 'dosen@obe.test',
            'password' => Hash::make('password123'),
            'role' => 'lecturer',
        ]);

        // 4. Akun Mahasiswa
        User::create([
            'name' => 'Mahasiswa Aktif',
            'email' => 'mahasiswa@obe.test',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);
    }
}
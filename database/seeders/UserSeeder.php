<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin Sistem',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'wanda septiani',
            'email' => 'wanda@gmail.com',
            'password' => Hash::make('wanda123'),
            'role' => 'mahasiswa',
        ]);

        User::create([
            'nama' => 'Pimpinan Jurusan',
            'email' => 'pimpinan@gmail.com',
            'password' => Hash::make('pimpinan123'),
            'role' => 'pimpinan',
        ]);
    }
}

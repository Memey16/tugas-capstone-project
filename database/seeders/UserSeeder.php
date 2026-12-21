<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Master Admin PTIP
        User::create([
            'name' => 'Administrator PTIP',
            'email' => 'admin@ptip.com',
            'password' => Hash::make('password123'), // Ganti password sesuai keinginan
            'role' => 'admin_ptip',
        ]);

        // 2. Membuat Akun Master Bagian Umum & Keuangan
        User::create([
            'name' => 'Petugas Umum & Keuangan',
            'email' => 'umku@eladilmil.com',
            'password' => Hash::make('password123'),
            'role' => 'umum_keuangan',
        ]);
    }
}
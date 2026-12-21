<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memanggil UserSeeder yang sudah kamu buat
        $this->call([
            UserSeeder::class,
        ]);
    }
}
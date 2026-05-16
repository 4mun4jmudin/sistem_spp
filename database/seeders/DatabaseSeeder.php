<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data awal untuk Sistem SPP Al-Hikmah.
     *
     * Urutan eksekusi penting: Admin harus ada sebelum data sample.
     */
    public function run(): void
    {
        // 1. Buat akun Admin default
        $this->call(AdminSeeder::class);

        // 2. Buat data sample untuk development (siswa & orang tua)
        $this->call(SampleDataSeeder::class);
    }
}

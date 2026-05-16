<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;

class SampleDataSeeder extends Seeder
{
    /**
     * Seed data contoh: akun orang tua + data siswa.
     * Digunakan untuk keperluan development dan demo.
     * JANGAN jalankan di production!
     */
    public function run(): void
    {
        // ---- Data Orang Tua & Siswa Sample ----
        $sampleData = [
            [
                'orangtua' => [
                    'username' => 'orangtua_budi',
                    'password' => Hash::make('password123'),
                    'role'     => 'orang_tua',
                ],
                'siswa' => [
                    'nis'        => '2024001',
                    'nama_siswa' => 'Ahmad Budi Santoso',
                    'kelas'      => 'X-A',
                    'status'     => 'Aktif',
                ],
            ],
            [
                'orangtua' => [
                    'username' => 'orangtua_sari',
                    'password' => Hash::make('password123'),
                    'role'     => 'orang_tua',
                ],
                'siswa' => [
                    'nis'        => '2024002',
                    'nama_siswa' => 'Dewi Sari Rahayu',
                    'kelas'      => 'X-B',
                    'status'     => 'Aktif',
                ],
            ],
            [
                'orangtua' => [
                    'username' => 'orangtua_andi',
                    'password' => Hash::make('password123'),
                    'role'     => 'orang_tua',
                ],
                'siswa' => [
                    'nis'        => '2024003',
                    'nama_siswa' => 'Muhammad Andi Pratama',
                    'kelas'      => 'XI-IPA1',
                    'status'     => 'Aktif',
                ],
            ],
            [
                'orangtua' => [
                    'username' => 'orangtua_nina',
                    'password' => Hash::make('password123'),
                    'role'     => 'orang_tua',
                ],
                'siswa' => [
                    'nis'        => '2024004',
                    'nama_siswa' => 'Nina Wulandari',
                    'kelas'      => 'XI-IPS1',
                    'status'     => 'Aktif',
                ],
            ],
            [
                'orangtua' => [
                    'username' => 'orangtua_rizki',
                    'password' => Hash::make('password123'),
                    'role'     => 'orang_tua',
                ],
                'siswa' => [
                    'nis'        => '2024005',
                    'nama_siswa' => 'Rizki Firmansyah',
                    'kelas'      => 'XII-IPA2',
                    'status'     => 'Aktif',
                ],
            ],
        ];

        $count = 0;

        foreach ($sampleData as $data) {
            // Buat akun orang tua jika belum ada
            if (!User::where('username', $data['orangtua']['username'])->exists()) {
                $userOrangtua = User::create($data['orangtua']);

                // Buat data siswa terhubung ke akun orang tua
                if (!Siswa::where('nis', $data['siswa']['nis'])->exists()) {
                    Siswa::create(array_merge($data['siswa'], [
                        'id_orangtua' => $userOrangtua->id,
                    ]));
                    $count++;
                }
            }
        }

        $this->command->info("✅ Sample data berhasil dibuat: {$count} siswa + orang tua.");
        $this->command->line('   Password semua akun orang tua: password123');
    }
}

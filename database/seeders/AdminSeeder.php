<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Seed akun Admin default untuk sistem SPP Al-Hikmah.
     *
     * Akun ini digunakan pertama kali untuk masuk ke sistem.
     * PENTING: Ganti password default setelah pertama kali login!
     *
     * Credentials default:
     *   Username : admin
     *   Password : admin123
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada (idempotent seeder)
        if (!User::where('username', 'admin')->exists()) {
            User::create([
                'username' => 'admin',
                'password' => Hash::make('admin123'),   // Hash bcrypt
                'role'     => 'admin',
            ]);

            $this->command->info('✅ Akun Admin berhasil dibuat!');
            $this->command->line('   Username : admin');
            $this->command->line('   Password : admin123');
            $this->command->warn('   ⚠️  Segera ganti password setelah login pertama!');
        } else {
            $this->command->warn('⚠️  Akun admin sudah ada, seeder dilewati.');
        }
    }
}

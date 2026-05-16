<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel 'siswa' menyimpan data induk siswa SMA Al-Hikmah Cibatu.
     * Berelasi ke tabel 'users' via id_orangtua (akun orang tua siswa).
     */
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();                                              // Primary Key
            $table->string('nis', 20)->unique();                       // Nomor Induk Siswa (unik)
            $table->string('nama_siswa', 100);                         // Nama lengkap siswa
            $table->string('kelas', 10);                               // Kelas (contoh: X-A, XI-IPA1)
            $table->unsignedBigInteger('id_orangtua')->nullable();     // FK ke tabel users (akun orang tua)
            $table->enum('status', ['Aktif', 'Nonaktif'])              // Status keaktifan siswa
                  ->default('Aktif');
            $table->timestamps();

            // Foreign Key: siswa.id_orangtua -> users.id
            // onDelete SET NULL: jika akun orang tua dihapus, data siswa tetap ada
            $table->foreign('id_orangtua')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');

            // Index untuk mempercepat query pencarian berdasarkan kelas
            $table->index('kelas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['id_orangtua']);
        });
        Schema::dropIfExists('siswa');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel 'tagihan_spp' digunakan admin untuk men-generate tagihan bulanan.
     * Satu siswa bisa memiliki banyak tagihan (satu per bulan per tahun).
     * Constraint UNIQUE (id_siswa, bulan, tahun) mencegah duplikasi tagihan.
     */
    public function up(): void
    {
        Schema::create('tagihan_spp', function (Blueprint $table) {
            $table->id();                                              // Primary Key
            $table->unsignedBigInteger('id_siswa');                    // FK ke tabel siswa
            $table->string('bulan', 15);                               // Bulan tagihan (contoh: Januari)
            $table->year('tahun');                                     // Tahun tagihan (contoh: 2026)
            $table->decimal('nominal', 10, 2);                         // Nominal SPP (contoh: 150000.00)
            $table->enum('status', ['Belum Bayar', 'Menunggu Verifikasi', 'Lunas'])
                  ->default('Belum Bayar');                            // Status tagihan
            $table->timestamps();

            // Foreign Key: tagihan_spp.id_siswa -> siswa.id
            // onDelete CASCADE: jika siswa dihapus, tagihannya ikut terhapus
            $table->foreign('id_siswa')
                  ->references('id')
                  ->on('siswa')
                  ->onDelete('cascade');

            // Constraint UNIQUE: satu siswa hanya boleh punya satu tagihan per bulan per tahun
            $table->unique(['id_siswa', 'bulan', 'tahun'], 'unique_tagihan_per_bulan');

            // Index untuk filter berdasarkan status dan periode
            $table->index(['status']);
            $table->index(['bulan', 'tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tagihan_spp', function (Blueprint $table) {
            $table->dropForeign(['id_siswa']);
        });
        Schema::dropIfExists('tagihan_spp');
    }
};

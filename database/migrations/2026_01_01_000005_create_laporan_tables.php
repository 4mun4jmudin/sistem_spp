<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel 'laporan_pembayaran' menyimpan rekap bulanan yang dibuat admin.
     * Tabel 'cetak_laporan' adalah log aktivitas pencetakan laporan (audit trail cetak).
     */
    public function up(): void
    {
        // ---- Tabel Laporan Pembayaran ----
        Schema::create('laporan_pembayaran', function (Blueprint $table) {
            $table->id();                                              // Primary Key
            $table->string('periode', 20);                             // Format: "Januari 2026"
            $table->decimal('total_pembayaran', 15, 2)                 // Total pemasukan pada periode ini
                  ->default(0);
            $table->integer('total_siswa_lunas')->default(0);          // Jumlah siswa yang sudah lunas
            $table->integer('total_siswa_belum_bayar')->default(0);    // Jumlah siswa yang belum bayar
            $table->date('tanggal_rekap');                             // Tanggal admin membuat rekap
            $table->unsignedBigInteger('id_admin');                    // FK ke users (admin yang membuat)
            $table->timestamps();

            // Foreign Key: laporan_pembayaran.id_admin -> users.id
            $table->foreign('id_admin')
                  ->references('id')
                  ->on('users')
                  ->onDelete('restrict');

            // Index untuk query laporan per periode
            $table->index('periode');
            $table->index('tanggal_rekap');
        });

        // ---- Tabel Cetak Laporan (Log Pencetakan) ----
        Schema::create('cetak_laporan', function (Blueprint $table) {
            $table->id();                                              // Primary Key
            $table->unsignedBigInteger('id_laporan');                  // FK ke laporan_pembayaran
            $table->date('tanggal_cetak');                             // Tanggal file dicetak/diunduh
            $table->enum('format_file', ['PDF', 'Excel']);             // Format output
            $table->text('keterangan')->nullable();                    // Catatan tambahan
            $table->timestamps();

            // Foreign Key: cetak_laporan.id_laporan -> laporan_pembayaran.id
            $table->foreign('id_laporan')
                  ->references('id')
                  ->on('laporan_pembayaran')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cetak_laporan', function (Blueprint $table) {
            $table->dropForeign(['id_laporan']);
        });
        Schema::dropIfExists('cetak_laporan');

        Schema::table('laporan_pembayaran', function (Blueprint $table) {
            $table->dropForeign(['id_admin']);
        });
        Schema::dropIfExists('laporan_pembayaran');
    }
};

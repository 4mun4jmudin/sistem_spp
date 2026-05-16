<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel 'pembayaran' mencatat setiap transaksi pembayaran yang diinput orang tua.
     * Menyimpan bukti transfer (path file) untuk diverifikasi admin.
     * Berelasi ONE-TO-ONE dengan tagihan_spp (satu tagihan = satu pembayaran).
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();                                               // Primary Key
            $table->unsignedBigInteger('id_tagihan');                   // FK ke tagihan_spp
            $table->date('tanggal_bayar');                              // Tanggal orang tua input pembayaran
            $table->string('metode_pembayaran', 50);                    // Transfer / Tunai / dll
            $table->decimal('jumlah_bayar', 10, 2);                    // Nominal yang dibayarkan
            $table->string('bukti_pembayaran')->nullable();             // Path file foto bukti transfer
            $table->enum('status_pembayaran', ['Pending', 'Berhasil', 'Ditolak'])
                  ->default('Pending');                                  // Status verifikasi admin
            $table->text('catatan_admin')->nullable();                  // Catatan jika ditolak admin
            $table->timestamps();

            // Foreign Key: pembayaran.id_tagihan -> tagihan_spp.id
            // onDelete CASCADE: jika tagihan dihapus, pembayarannya ikut terhapus
            $table->foreign('id_tagihan')
                  ->references('id')
                  ->on('tagihan_spp')
                  ->onDelete('cascade');

            // Index untuk filter berdasarkan status pembayaran
            $table->index('status_pembayaran');
            $table->index('tanggal_bayar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropForeign(['id_tagihan']);
        });
        Schema::dropIfExists('pembayaran');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel 'riwayat_pembayaran' berfungsi sebagai AUDIT TRAIL (log kronologis).
     * Setiap perubahan status pembayaran (approve/reject) akan dicatat di sini.
     * Data di tabel ini bersifat TIDAK DAPAT DIHAPUS untuk menjaga integritas audit.
     */
    public function up(): void
    {
        Schema::create('riwayat_pembayaran', function (Blueprint $table) {
            $table->id();                                              // Primary Key
            $table->unsignedBigInteger('id_pembayaran');               // FK ke tabel pembayaran
            $table->unsignedBigInteger('id_siswa');                    // FK ke tabel siswa (denormalisasi untuk query cepat)
            $table->date('tanggal_pembayaran');                        // Tanggal transaksi
            $table->decimal('jumlah_pembayaran', 10, 2);               // Jumlah yang dibayarkan
            $table->string('status_pembayaran', 20);                   // Status: Berhasil / Ditolak
            $table->text('keterangan')->nullable();                    // Catatan/keterangan pembayaran
            $table->timestamps();

            // FK ke pembayaran (restrict delete karena ini log audit)
            $table->foreign('id_pembayaran')
                  ->references('id')
                  ->on('pembayaran')
                  ->onDelete('restrict');

            // FK ke siswa
            $table->foreign('id_siswa')
                  ->references('id')
                  ->on('siswa')
                  ->onDelete('cascade');

            // Index untuk query riwayat per siswa dan per tanggal
            $table->index('id_siswa');
            $table->index('tanggal_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_pembayaran', function (Blueprint $table) {
            $table->dropForeign(['id_pembayaran']);
            $table->dropForeign(['id_siswa']);
        });
        Schema::dropIfExists('riwayat_pembayaran');
    }
};

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RiwayatPembayaran extends Model
{
    use HasFactory;

    protected $table = 'riwayat_pembayaran';

    /**
     * @var array<string>
     */
    protected $fillable = [
        'id_pembayaran',
        'id_siswa',
        'tanggal_pembayaran',
        'jumlah_pembayaran',
        'status_pembayaran',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'date',
        'jumlah_pembayaran'  => 'decimal:2',
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /**
     * Riwayat terhubung ke satu Pembayaran.
     */
    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'id_pembayaran');
    }

    /**
     * Riwayat terhubung ke satu Siswa.
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    /**
     * Format jumlah pembayaran ke format Rupiah.
     */
    public function getJumlahFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah_pembayaran, 0, ',', '.');
    }
}

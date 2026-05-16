<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LaporanPembayaran extends Model
{
    use HasFactory;

    protected $table = 'laporan_pembayaran';

    /**
     * @var array<string>
     */
    protected $fillable = [
        'periode',
        'total_pembayaran',
        'total_siswa_lunas',
        'total_siswa_belum_bayar',
        'tanggal_rekap',
        'id_admin',
    ];

    protected $casts = [
        'tanggal_rekap'    => 'date',
        'total_pembayaran' => 'decimal:2',
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /**
     * Laporan dibuat oleh satu Admin (User).
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }

    /**
     * Laporan memiliki banyak log cetak.
     */
    public function cetakLaporan()
    {
        return $this->hasMany(CetakLaporan::class, 'id_laporan');
    }

    /**
     * Format total pembayaran ke format Rupiah.
     */
    public function getTotalFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_pembayaran, 0, ',', '.');
    }
}

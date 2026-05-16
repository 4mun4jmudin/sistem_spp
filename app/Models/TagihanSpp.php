<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TagihanSpp extends Model
{
    use HasFactory;

    protected $table = 'tagihan_spp';

    /**
     * @var array<string>
     */
    protected $fillable = [
        'id_siswa',
        'bulan',
        'tahun',
        'nominal',
        'status',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tahun'   => 'integer',
    ];

    protected $attributes = [
        'status' => 'Belum Bayar',
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /**
     * Tagihan dimiliki oleh satu Siswa.
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    /**
     * Tagihan memiliki satu Pembayaran.
     * ONE-TO-ONE: satu tagihan dibayar satu kali.
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_tagihan');
    }

    // ============================================================
    // HELPER METHODS
    // ============================================================

    /**
     * Cek apakah tagihan sudah lunas.
     */
    public function isLunas(): bool
    {
        return $this->status === 'Lunas';
    }

    /**
     * Cek apakah tagihan sedang menunggu verifikasi admin.
     */
    public function isMenungguVerifikasi(): bool
    {
        return $this->status === 'Menunggu Verifikasi';
    }

    /**
     * Format nominal ke format Rupiah.
     * Contoh: 150000 -> "Rp 150.000"
     */
    public function getNominalFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->nominal, 0, ',', '.');
    }
}

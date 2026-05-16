<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    /**
     * @var array<string>
     */
    protected $fillable = [
        'id_tagihan',
        'tanggal_bayar',
        'metode_pembayaran',
        'jumlah_bayar',
        'bukti_pembayaran',
        'status_pembayaran',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'jumlah_bayar'  => 'decimal:2',
    ];

    protected $attributes = [
        'status_pembayaran' => 'Pending',
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /**
     * Pembayaran terhubung ke satu Tagihan SPP.
     */
    public function tagihanSpp()
    {
        return $this->belongsTo(TagihanSpp::class, 'id_tagihan');
    }

    /**
     * Pembayaran memiliki satu Riwayat (audit trail).
     */
    public function riwayat()
    {
        return $this->hasOne(RiwayatPembayaran::class, 'id_pembayaran');
    }

    // ============================================================
    // HELPER METHODS
    // ============================================================

    /**
     * Cek apakah pembayaran masih pending (belum diverifikasi admin).
     */
    public function isPending(): bool
    {
        return $this->status_pembayaran === 'Pending';
    }

    /**
     * Cek apakah pembayaran sudah berhasil diverifikasi.
     */
    public function isBerhasil(): bool
    {
        return $this->status_pembayaran === 'Berhasil';
    }

    /**
     * Format jumlah bayar ke format Rupiah.
     */
    public function getJumlahBayarFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah_bayar, 0, ',', '.');
    }

    /**
     * Dapatkan path URL bukti pembayaran.
     * Return null jika bukti tidak ada.
     */
    public function getBuktiUrlAttribute(): ?string
    {
        return $this->bukti_pembayaran
            ? asset('storage/' . $this->bukti_pembayaran)
            : null;
    }
}

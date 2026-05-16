<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'siswa';

    /**
     * Kolom yang boleh diisi secara massal.
     *
     * @var array<string>
     */
    protected $fillable = [
        'nis',
        'nama_siswa',
        'kelas',
        'id_orangtua',
        'status',
    ];

    /**
     * Nilai default untuk kolom.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'Aktif',
    ];

    // ============================================================
    // RELASI (Relationships)
    // ============================================================

    /**
     * Siswa dimiliki oleh satu User (orang tua).
     * Relasi: siswa.id_orangtua -> users.id
     */
    public function orangTua()
    {
        return $this->belongsTo(User::class, 'id_orangtua');
    }

    /**
     * Siswa memiliki banyak tagihan SPP.
     * Relasi: siswa.id -> tagihan_spp.id_siswa
     */
    public function tagihanSpp()
    {
        return $this->hasMany(TagihanSpp::class, 'id_siswa');
    }

    /**
     * Siswa memiliki banyak riwayat pembayaran.
     * Relasi: siswa.id -> riwayat_pembayaran.id_siswa
     */
    public function riwayatPembayaran()
    {
        return $this->hasMany(RiwayatPembayaran::class, 'id_siswa');
    }

    // ============================================================
    // HELPER METHODS
    // ============================================================

    /**
     * Hitung total tagihan yang belum dibayar untuk siswa ini.
     */
    public function totalTagihanBelumBayar(): int
    {
        return $this->tagihanSpp()
                    ->where('status', 'Belum Bayar')
                    ->count();
    }

    /**
     * Hitung total tagihan yang sudah lunas untuk siswa ini.
     */
    public function totalTagihanLunas(): int
    {
        return $this->tagihanSpp()
                    ->where('status', 'Lunas')
                    ->count();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CetakLaporan extends Model
{
    use HasFactory;

    protected $table = 'cetak_laporan';

    /**
     * @var array<string>
     */
    protected $fillable = [
        'id_laporan',
        'tanggal_cetak',
        'format_file',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_cetak' => 'date',
    ];

    // ============================================================
    // RELASI
    // ============================================================

    /**
     * Log cetak terhubung ke satu Laporan.
     */
    public function laporan()
    {
        return $this->belongsTo(LaporanPembayaran::class, 'id_laporan');
    }
}

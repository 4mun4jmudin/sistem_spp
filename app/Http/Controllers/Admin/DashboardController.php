<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanSekarang = date('n');
        $bulans = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $namaBulan = $bulans[$bulanSekarang - 1];
        $tahunSekarang = date('Y');

        $stats = [
            'total_siswa' => Siswa::where('status', 'Aktif')->count(),
            'menunggu_verifikasi' => Pembayaran::where('status_pembayaran', 'Pending')->count(),
            'tagihan_lunas_bulan_ini' => TagihanSpp::where('bulan', $namaBulan)
                                                   ->where('tahun', $tahunSekarang)
                                                   ->where('status', 'Lunas')
                                                   ->count(),
            'pemasukan_bulan_ini' => TagihanSpp::where('bulan', $namaBulan)
                                               ->where('tahun', $tahunSekarang)
                                               ->where('status', 'Lunas')
                                               ->sum('nominal')
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

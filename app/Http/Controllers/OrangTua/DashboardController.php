<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\TagihanSpp;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        if (!$siswa) {
            $stats = ['belum_bayar' => 0, 'menunggu' => 0, 'lunas' => 0];
            return view('orangtua.dashboard', compact('stats'));
        }

        $tagihan = TagihanSpp::where('id_siswa', $siswa->id)->get();

        $stats = [
            'belum_bayar' => $tagihan->where('status', 'Belum Bayar')->count(),
            'menunggu'    => $tagihan->where('status', 'Menunggu Verifikasi')->count(),
            'lunas'       => $tagihan->where('status', 'Lunas')->count(),
        ];

        return view('orangtua.dashboard', compact('stats'));
    }
}

<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\RiwayatPembayaran;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    /**
     * Menampilkan riwayat pembayaran.
     */
    public function index()
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        if (!$siswa) {
            return view('orangtua.riwayat.index', ['riwayat' => collect()]);
        }

        $riwayat = RiwayatPembayaran::where('id_siswa', $siswa->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('orangtua.riwayat.index', compact('riwayat'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\RiwayatPembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    /**
     * Menampilkan daftar pembayaran yang perlu diverifikasi dan riwayatnya.
     */
    public function index()
    {
        // Ambil semua pembayaran beserta relasinya, urutkan dari yang terbaru
        $pembayaran = Pembayaran::with(['tagihanSpp.siswa'])
                                ->orderBy('created_at', 'desc')
                                ->get();
                                
        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    /**
     * Memproses verifikasi bukti bayar oleh admin (Approve/Reject).
     */
    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Berhasil,Ditolak',
            'catatan' => 'nullable|string'
        ]);

        $pembayaran = Pembayaran::with('tagihanSpp')->findOrFail($id);

        if ($pembayaran->status_pembayaran !== 'Pending') {
            return back()->with('error', 'Pembayaran ini sudah diverifikasi sebelumnya.');
        }

        DB::beginTransaction();
        try {
            // 1. Update status pembayaran
            $pembayaran->update([
                'status_pembayaran' => $request->status,
                'catatan_admin'     => $request->catatan
            ]);

            // 2. Update status tagihan SPP
            // Jika berhasil -> Lunas, Jika ditolak -> Belum Bayar (agar ortu bisa upload ulang)
            $statusTagihan = $request->status === 'Berhasil' ? 'Lunas' : 'Belum Bayar';
            $pembayaran->tagihanSpp->update([
                'status' => $statusTagihan
            ]);

            // 3. Catat transaksi ke Riwayat (Audit Trail)
            RiwayatPembayaran::create([
                'id_pembayaran'      => $pembayaran->id,
                'id_siswa'           => $pembayaran->tagihanSpp->id_siswa,
                'tanggal_pembayaran' => now()->toDateString(), // Tanggal diverifikasi
                'jumlah_pembayaran'  => $pembayaran->jumlah_bayar,
                'status_pembayaran'  => $request->status,
                'keterangan'         => 'Verifikasi Admin. Catatan: ' . ($request->catatan ?: '-')
            ]);

            DB::commit();
            return back()->with('success', 'Pembayaran berhasil diverifikasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memverifikasi: ' . $e->getMessage());
        }
    }
}

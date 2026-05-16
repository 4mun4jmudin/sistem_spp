<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\TagihanSpp;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    /**
     * Menampilkan daftar tagihan untuk anak dari orang tua yang login.
     */
    public function index()
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        if (!$siswa) {
            return view('orangtua.tagihan.index', ['tagihan' => collect(), 'siswa' => null]);
        }

        // Ambil tagihan, urutkan dari yang terbaru
        $tagihan = TagihanSpp::where('id_siswa', $siswa->id)
                    ->orderBy('tahun', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('orangtua.tagihan.index', compact('tagihan', 'siswa'));
    }

    /**
     * Menampilkan form upload bukti pembayaran.
     */
    public function bayar($id)
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        $tagihan = TagihanSpp::where('id_siswa', $siswa->id)->findOrFail($id);

        if ($tagihan->status !== 'Belum Bayar') {
            return redirect()->route('orangtua.tagihan.index')
                             ->with('error', 'Tagihan ini sudah lunas atau sedang menunggu verifikasi.');
        }

        return view('orangtua.tagihan.bayar', compact('tagihan'));
    }

    /**
     * Memproses upload bukti bayar.
     */
    public function prosesBayar(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|string|max:50',
            'bukti_pembayaran'  => 'required|image|mimes:jpeg,png,jpg|max:2048', // max 2MB
        ]);

        $user = Auth::user();
        $tagihan = TagihanSpp::where('id_siswa', $user->siswa->id)->findOrFail($id);

        if ($tagihan->status !== 'Belum Bayar') {
            return redirect()->route('orangtua.tagihan.index')
                             ->with('error', 'Tagihan sudah tidak valid untuk dibayar.');
        }

        DB::beginTransaction();
        try {
            // Upload File
            $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

            // Simpan ke tabel pembayaran
            Pembayaran::create([
                'id_tagihan'        => $tagihan->id,
                'tanggal_bayar'     => now()->toDateString(),
                'metode_pembayaran' => $request->metode_pembayaran,
                'jumlah_bayar'      => $tagihan->nominal,
                'bukti_pembayaran'  => $path,
                'status_pembayaran' => 'Pending'
            ]);

            // Update status tagihan
            $tagihan->update([
                'status' => 'Menunggu Verifikasi'
            ]);

            DB::commit();
            return redirect()->route('orangtua.tagihan.index')
                             ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }
}

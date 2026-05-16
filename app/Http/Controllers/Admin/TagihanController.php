<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    /**
     * Menampilkan daftar tagihan SPP.
     */
    public function index()
    {
        // Ambil semua tagihan beserta data siswanya, urutkan dari yang terbaru
        $tagihan = TagihanSpp::with('siswa')->orderBy('tahun', 'desc')->orderBy('created_at', 'desc')->get();
        return view('admin.tagihan.index', compact('tagihan'));
    }

    /**
     * Menampilkan form generate tagihan.
     */
    public function create()
    {
        return view('admin.tagihan.create');
    }

    /**
     * Men-generate tagihan SPP massal untuk semua siswa aktif.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required|string|max:15',
            'tahun' => 'required|digits:4|integer|min:2000',
            'nominal' => 'required|numeric|min:0',
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $nominal = $request->nominal;

        // Ambil semua siswa yang masih aktif
        $siswaAktif = Siswa::where('status', 'Aktif')->get();
        
        if ($siswaAktif->isEmpty()) {
            return back()->with('error', 'Tidak ada siswa aktif untuk digenerate tagihannya.');
        }

        $berhasil = 0;
        $gagal = 0; // Karena sudah ada tagihan di bulan/tahun tersebut

        DB::beginTransaction();
        try {
            foreach ($siswaAktif as $siswa) {
                // Cek apakah tagihan untuk bulan & tahun ini sudah ada (karena unique constraint di DB)
                $exists = TagihanSpp::where('id_siswa', $siswa->id)
                                    ->where('bulan', $bulan)
                                    ->where('tahun', $tahun)
                                    ->exists();
                
                if (!$exists) {
                    TagihanSpp::create([
                        'id_siswa' => $siswa->id,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'nominal' => $nominal,
                        'status' => 'Belum Bayar'
                    ]);
                    $berhasil++;
                } else {
                    $gagal++;
                }
            }

            DB::commit();
            return redirect()->route('admin.tagihan.index')->with('success', "Generate tagihan selesai. $berhasil tagihan baru dibuat, $gagal dilewati (sudah ada).");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus tagihan SPP.
     */
    public function destroy($id)
    {
        $tagihan = TagihanSpp::findOrFail($id);
        
        // Jangan izinkan hapus jika sudah Lunas (untuk menjaga integritas laporan)
        if ($tagihan->status === 'Lunas') {
            return back()->with('error', 'Tidak dapat menghapus tagihan yang sudah lunas.');
        }

        $tagihan->delete();
        return redirect()->route('admin.tagihan.index')->with('success', 'Tagihan berhasil dihapus.');
    }
}

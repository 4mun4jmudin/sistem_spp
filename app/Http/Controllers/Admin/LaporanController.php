<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanPembayaran;
use App\Models\CetakLaporan;
use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Menampilkan daftar rekap laporan bulanan.
     */
    public function index(Request $request)
    {
        $bulan = $request->query('bulan', date('n'));
        $tahun = $request->query('tahun', date('Y'));
        
        $bulans = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $namaBulan = $bulans[$bulan - 1] ?? 'Januari';

        // Ambil riwayat laporan yang sudah direkap
        $riwayatLaporan = LaporanPembayaran::with('admin')
                            ->orderBy('created_at', 'desc')
                            ->get();

        // Cek data tagihan untuk bulan dan tahun yang dipilih (Live Preview)
        $tagihanBulanIni = TagihanSpp::where('bulan', $namaBulan)
                                    ->where('tahun', $tahun)
                                    ->get();

        $stats = [
            'total_siswa' => $tagihanBulanIni->count(),
            'lunas'       => $tagihanBulanIni->where('status', 'Lunas')->count(),
            'belum_bayar' => $tagihanBulanIni->whereIn('status', ['Belum Bayar', 'Menunggu Verifikasi'])->count(),
            'pemasukan'   => $tagihanBulanIni->where('status', 'Lunas')->sum('nominal'),
            'nama_bulan'  => $namaBulan,
            'tahun'       => $tahun
        ];

        return view('admin.laporan.index', compact('riwayatLaporan', 'stats'));
    }

    /**
     * Menyimpan (Save) rekapitulasi data ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required|string',
            'tahun' => 'required|integer',
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;

        // Validasi apakah laporan untuk periode ini sudah pernah direkap
        $exists = LaporanPembayaran::where('periode', "$bulan $tahun")->first();
        if ($exists) {
            return back()->with('error', "Laporan untuk periode $bulan $tahun sudah pernah direkap.");
        }

        $tagihan = TagihanSpp::where('bulan', $bulan)->where('tahun', $tahun)->get();
        if ($tagihan->isEmpty()) {
            return back()->with('error', "Tidak ada data tagihan pada periode $bulan $tahun untuk direkap.");
        }

        $totalLunas = $tagihan->where('status', 'Lunas')->count();
        $totalBelum = $tagihan->whereIn('status', ['Belum Bayar', 'Menunggu Verifikasi'])->count();
        $pemasukan = $tagihan->where('status', 'Lunas')->sum('nominal');

        LaporanPembayaran::create([
            'periode'                 => "$bulan $tahun",
            'total_pembayaran'        => $pemasukan,
            'total_siswa_lunas'       => $totalLunas,
            'total_siswa_belum_bayar' => $totalBelum,
            'tanggal_rekap'           => now()->toDateString(),
            'id_admin'                => Auth::id(),
        ]);

        return back()->with('success', "Rekap laporan bulan $bulan $tahun berhasil disimpan ke database.");
    }

    /**
     * Menghasilkan file PDF dan mencatat log pencetakan.
     */
    public function cetakPdf($id)
    {
        $laporan = LaporanPembayaran::with('admin')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Catat log pencetakan ke tabel cetak_laporan
            CetakLaporan::create([
                'id_laporan'    => $laporan->id,
                'tanggal_cetak' => now()->toDateString(),
                'format_file'   => 'PDF',
                'keterangan'    => 'Dicetak oleh ' . Auth::user()->username
            ]);

            DB::commit();

            // Generate PDF menggunakan DomPDF
            $pdf = Pdf::loadView('admin.laporan.pdf', compact('laporan'));
            
            // Return stream PDF (langsung tampil di browser)
            return $pdf->stream('Laporan_SPP_' . str_replace(' ', '_', $laporan->periode) . '.pdf');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mencetak laporan: ' . $e->getMessage());
        }
    }
}

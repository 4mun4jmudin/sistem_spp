<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Fitur Pencarian menggunakan Algoritma Sequential Search Murni.
     * Sesuai instruksi: Tidak menggunakan query LIKE dari database,
     * melainkan menarik data lalu diiterasi secara linear menggunakan PHP.
     */
    public function index(Request $request)
    {
        $keyword = $request->query('q', '');
        $keywordLower = strtolower(trim($keyword));
        
        $results = [];
        $timeTaken = 0;
        $totalIterasi = 0;

        if (!empty($keywordLower)) {
            // Catat waktu mulai (untuk testing performa)
            $startTime = microtime(true);

            // 1. Ambil SELURUH data siswa (Tanpa klausa WHERE / LIKE)
            $semuaSiswa = Siswa::with(['orangTua', 'tagihanSpp'])->get();

            // 2. Implementasi Algoritma SEQUENTIAL SEARCH (Pencarian Linear)
            // Sistem mengecek data satu per satu mulai dari urutan pertama (indeks 0) hingga akhir.
            foreach ($semuaSiswa as $siswa) {
                $totalIterasi++; // Menghitung jumlah iterasi (O(n))

                $nis = strtolower($siswa->nis);
                $nama = strtolower($siswa->nama_siswa);

                // Jika kata kunci ditemukan pada NIS atau Nama Siswa
                // Kita gunakan str_contains() yang merupakan fungsi pencarian string native PHP
                if (str_contains($nis, $keywordLower) || str_contains($nama, $keywordLower)) {
                    // Jika cocok, masukkan ke array hasil
                    $results[] = $siswa;
                }
            }

            // Catat waktu selesai (dalam milidetik)
            $timeTaken = round((microtime(true) - $startTime) * 1000, 2);
        }

        return view('admin.search.index', compact('results', 'keyword', 'timeTaken', 'totalIterasi'));
    }
}

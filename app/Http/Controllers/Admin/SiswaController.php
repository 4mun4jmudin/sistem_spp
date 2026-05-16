<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    /**
     * Menampilkan daftar data siswa.
     */
    public function index()
    {
        $siswa = Siswa::with('orangTua')->orderBy('created_at', 'desc')->get();
        return view('admin.siswa.index', compact('siswa'));
    }

    /**
     * Menampilkan form tambah siswa.
     */
    public function create()
    {
        return view('admin.siswa.create');
    }

    /**
     * Menyimpan data siswa baru beserta akun orang tuanya.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:20|unique:siswa,nis',
            'nama_siswa' => 'required|string|max:100',
            'kelas' => 'required|string|max:10',
            'status' => 'required|in:Aktif,Nonaktif',
            // Data akun ortu
            'username_ortu' => 'required|string|max:50|unique:users,username',
            'password_ortu' => 'required|string|min:6',
        ]);

        DB::beginTransaction();
        try {
            // 1. Buat akun orang tua
            $userOrangTua = User::create([
                'username' => $request->username_ortu,
                'password' => Hash::make($request->password_ortu),
                'role' => 'orang_tua',
            ]);

            // 2. Buat data siswa
            Siswa::create([
                'nis' => $request->nis,
                'nama_siswa' => $request->nama_siswa,
                'kelas' => $request->kelas,
                'status' => $request->status,
                'id_orangtua' => $userOrangTua->id,
            ]);

            DB::commit();
            return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa dan Akun Orang Tua berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan form edit siswa.
     */
    public function edit($id)
    {
        $siswa = Siswa::with('orangTua')->findOrFail($id);
        return view('admin.siswa.edit', compact('siswa'));
    }

    /**
     * Memperbarui data siswa (dan password orang tua jika diisi).
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis' => 'required|string|max:20|unique:siswa,nis,' . $siswa->id,
            'nama_siswa' => 'required|string|max:100',
            'kelas' => 'required|string|max:10',
            'status' => 'required|in:Aktif,Nonaktif',
            // Update ortu
            'username_ortu' => 'required|string|max:50|unique:users,username,' . $siswa->id_orangtua,
            'password_ortu' => 'nullable|string|min:6', // opsional
        ]);

        DB::beginTransaction();
        try {
            // 1. Update data siswa
            $siswa->update([
                'nis' => $request->nis,
                'nama_siswa' => $request->nama_siswa,
                'kelas' => $request->kelas,
                'status' => $request->status,
            ]);

            // 2. Update akun orang tua
            if ($siswa->id_orangtua) {
                $ortuData = ['username' => $request->username_ortu];
                if ($request->filled('password_ortu')) {
                    $ortuData['password'] = Hash::make($request->password_ortu);
                }
                User::where('id', $siswa->id_orangtua)->update($ortuData);
            }

            DB::commit();
            return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus data siswa.
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        
        DB::beginTransaction();
        try {
            $idOrangTua = $siswa->id_orangtua;
            
            // Hapus siswa (cascade akan menghapus tagihan & pembayaran otomatis via DB schema jika diset, 
            // tapi riwayat diset RESTRICT jadi kita biarkan jika ada riwayat.
            // Oh, riwayat diset ON DELETE CASCADE ke id_siswa. Jadi riwayat ikut terhapus.
            $siswa->delete();
            
            // Hapus akun ortu juga agar tidak yatim
            if ($idOrangTua) {
                User::where('id', $idOrangTua)->delete();
            }

            DB::commit();
            return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus! Pastikan data tidak terkunci oleh transaksi lain.');
        }
    }
}

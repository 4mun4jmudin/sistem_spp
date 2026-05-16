@extends('layouts.app')

@section('title', 'Laporan Pembayaran')
@section('page-title', 'Laporan & Rekapitulasi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Laporan</li>
@endsection

@section('content')
<div class="row fade-in-up">
    
    {{-- Panel Filter & Live Preview --}}
    <div class="col-12 col-xl-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0 fw-bold"><i class="bi bi-funnel-fill me-2"></i>Filter Periode</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.laporan.index') }}" method="GET" class="mb-4">
                    <div class="row g-2">
                        <div class="col-8">
                            <select class="form-select" name="bulan" required>
                                @php
                                    $bulans = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                @endphp
                                @foreach($bulans as $index => $b)
                                    <option value="{{ $index + 1 }}" {{ request('bulan', date('n')) == ($index + 1) ? 'selected' : '' }}>{{ $b }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-4">
                            <input type="number" class="form-control" name="tahun" value="{{ request('tahun', date('Y')) }}" required min="2000">
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-outline-primary w-100">Pratinjau Data</button>
                        </div>
                    </div>
                </form>

                <hr>

                <h6 class="fw-bold mb-3 text-dark">Pratinjau: {{ $stats['nama_bulan'] }} {{ $stats['tahun'] }}</h6>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Total Tagihan Dibuat
                        <span class="badge bg-primary rounded-pill">{{ $stats['total_siswa'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Sudah Lunas
                        <span class="badge bg-success rounded-pill">{{ $stats['lunas'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Belum Bayar
                        <span class="badge bg-danger rounded-pill">{{ $stats['belum_bayar'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 fw-bold">
                        Pemasukan
                        <span class="text-success">Rp {{ number_format($stats['pemasukan'], 0, ',', '.') }}</span>
                    </li>
                </ul>

                <form action="{{ route('admin.laporan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="bulan" value="{{ $stats['nama_bulan'] }}">
                    <input type="hidden" name="tahun" value="{{ $stats['tahun'] }}">
                    <button type="submit" class="btn btn-primary w-100 fw-bold" onclick="return confirm('Simpan hasil rekapitulasi bulan ini ke database?');">
                        <i class="bi bi-save-fill me-2"></i>Simpan Rekapitulasi
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Rekapitulasi --}}
    <div class="col-12 col-xl-8 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Riwayat Laporan Tersimpan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Periode</th>
                                <th>Lunas</th>
                                <th>Belum Lunas</th>
                                <th>Total Pemasukan</th>
                                <th>Direkap Oleh</th>
                                <th class="text-end pe-4">Cetak PDF</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatLaporan as $l)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $l->periode }}</td>
                                <td><span class="text-success fw-500">{{ $l->total_siswa_lunas }} Siswa</span></td>
                                <td><span class="text-danger fw-500">{{ $l->total_siswa_belum_bayar }} Siswa</span></td>
                                <td class="fw-bold text-dark">{{ $l->total_format }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border"><i class="bi bi-person-fill"></i> {{ $l->admin->username ?? 'Unknown' }}</span><br>
                                    <span class="text-muted small">{{ \Carbon\Carbon::parse($l->tanggal_rekap)->format('d/m/Y') }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.laporan.pdf', $l->id) }}" target="_blank" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Cetak PDF">
                                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <div class="fs-1 mb-2"><i class="bi bi-folder-x"></i></div>
                                    Belum ada data laporan yang direkap.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

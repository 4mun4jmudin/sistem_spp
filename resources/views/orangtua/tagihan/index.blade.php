@extends('layouts.app')

@section('title', 'Tagihan SPP Saya')
@section('page-title', 'Tagihan SPP')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('orangtua.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tagihan</li>
@endsection

@section('content')
<div class="row fade-in-up">
    <div class="col-12">
        
        @if($siswa)
            <div class="alert alert-info border-0 bg-opacity-10 mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-person-badge-fill text-info fs-3 me-3"></i>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">Data Siswa: {{ $siswa->nama_siswa }} ({{ $siswa->nis }})</h6>
                        <p class="mb-0 small text-muted">Kelas: {{ $siswa->kelas }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Daftar Tagihan Bulanan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Periode</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tagihan as $t)
                            <tr>
                                <td class="ps-4 fw-500">{{ $t->bulan }} {{ $t->tahun }}</td>
                                <td class="fw-bold text-dark">{{ $t->nominal_format }}</td>
                                <td>
                                    @if($t->status === 'Lunas')
                                        <span class="badge-lunas"><i class="bi bi-check-circle me-1"></i> Lunas</span>
                                    @elseif($t->status === 'Menunggu Verifikasi')
                                        <span class="badge-pending"><i class="bi bi-hourglass-split me-1"></i> Sedang Diverifikasi</span>
                                    @else
                                        <span class="badge-belum"><i class="bi bi-x-circle me-1"></i> Belum Bayar</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if($t->status === 'Belum Bayar')
                                        <a href="{{ route('orangtua.tagihan.bayar', $t->id) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-cash-coin me-1"></i> Bayar Sekarang
                                        </a>
                                    @elseif($t->status === 'Menunggu Verifikasi')
                                        <button class="btn btn-sm btn-secondary" disabled>
                                            <i class="bi bi-lock me-1"></i> Diproses
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-success" disabled>
                                            <i class="bi bi-check2-all me-1"></i> Selesai
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada data tagihan.</td>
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

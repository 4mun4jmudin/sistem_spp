@extends('layouts.app')

@section('title', 'Riwayat Pembayaran')
@section('page-title', 'Riwayat Pembayaran SPP')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('orangtua.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Riwayat</li>
@endsection

@section('content')
<div class="row fade-in-up">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Audit Trail & Riwayat Pembayaran</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Tanggal Transaksi</th>
                                <th>Periode Tagihan</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th class="pe-4">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $r)
                            <tr>
                                <td class="ps-4 fw-500">{{ \Carbon\Carbon::parse($r->tanggal_pembayaran)->translatedFormat('d F Y') }}</td>
                                <td>{{ $r->pembayaran->tagihanSpp->bulan ?? '-' }} {{ $r->pembayaran->tagihanSpp->tahun ?? '-' }}</td>
                                <td class="fw-bold text-dark">{{ $r->jumlah_format }}</td>
                                <td>
                                    @if($r->status_pembayaran === 'Berhasil')
                                        <span class="badge-lunas"><i class="bi bi-check-circle me-1"></i> Berhasil</span>
                                    @elseif($r->status_pembayaran === 'Ditolak')
                                        <span class="badge-belum"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
                                    @else
                                        <span class="badge-pending">{{ $r->status_pembayaran }}</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-muted small">
                                    {{ $r->keterangan }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat pembayaran.</td>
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

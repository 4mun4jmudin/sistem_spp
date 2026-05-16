@extends('layouts.app')

@section('title', 'Tagihan SPP')
@section('page-title', 'Kelola Tagihan SPP')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tagihan SPP</li>
@endsection

@section('content')
<div class="row fade-in-up">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Tagihan SPP</h5>
                <a href="{{ route('admin.tagihan.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle-fill me-1"></i> Generate Tagihan
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Periode</th>
                                <th>Siswa (NIS)</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tagihan as $index => $t)
                            <tr>
                                <td class="ps-4">{{ $index + 1 }}</td>
                                <td class="fw-500">{{ $t->bulan }} {{ $t->tahun }}</td>
                                <td>
                                    @if($t->siswa)
                                        {{ $t->siswa->nama_siswa }} <span class="text-muted">({{ $t->siswa->nis }})</span>
                                    @else
                                        <span class="text-danger">Siswa telah dihapus</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-dark">{{ $t->nominal_format }}</td>
                                <td>
                                    @if($t->status === 'Lunas')
                                        <span class="badge-lunas"><i class="bi bi-check-circle me-1"></i> Lunas</span>
                                    @elseif($t->status === 'Menunggu Verifikasi')
                                        <span class="badge-pending"><i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi</span>
                                    @else
                                        <span class="badge-belum"><i class="bi bi-x-circle me-1"></i> Belum Bayar</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.tagihan.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus tagihan ini? Data pembayaran yang terkait mungkin akan ikut terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Hapus Tagihan" {{ $t->status === 'Lunas' ? 'disabled' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data tagihan SPP.</td>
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

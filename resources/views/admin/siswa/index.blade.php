@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Kelola Data Siswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Siswa</li>
@endsection

@section('content')
<div class="row fade-in-up">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Siswa</h5>
                <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Siswa
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">No</th>
                                <th>NIS</th>
                                <th>Nama Lengkap</th>
                                <th>Kelas</th>
                                <th>Status</th>
                                <th>Akun Orang Tua</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswa as $index => $s)
                            <tr>
                                <td class="ps-4">{{ $index + 1 }}</td>
                                <td class="fw-500">{{ $s->nis }}</td>
                                <td>{{ $s->nama_siswa }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $s->kelas }}</span>
                                </td>
                                <td>
                                    @if($s->status === 'Aktif')
                                        <span class="badge-lunas"><i class="bi bi-check-circle me-1"></i> Aktif</span>
                                    @else
                                        <span class="badge-belum"><i class="bi bi-x-circle me-1"></i> Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    @if($s->orangTua)
                                        <span class="text-muted"><i class="bi bi-person-badge"></i> {{ $s->orangTua->username }}</span>
                                    @else
                                        <span class="text-danger"><i class="bi bi-exclamation-triangle"></i> Belum ada</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.siswa.edit', $s->id) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Edit Data">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.siswa.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data siswa ini beserta akun orang tuanya?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Hapus Data">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data siswa.</td>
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

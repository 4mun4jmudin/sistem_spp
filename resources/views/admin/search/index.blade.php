@extends('layouts.app')

@section('title', 'Pencarian Siswa (Sequential Search)')
@section('page-title', 'Pencarian Data (Sequential Search)')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Pencarian</li>
@endsection

@section('content')
<div class="row fade-in-up">
    <div class="col-12 col-xl-10 mx-auto">
        
        {{-- Search Box Card --}}
        <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #1a3a6c 0%, #0f2347 100%);">
            <div class="card-body p-4 p-md-5 text-center">
                <h4 class="text-white fw-bold mb-3"><i class="bi bi-search me-2"></i> Mesin Pencari SPPku</h4>
                <p class="text-white-50 mb-4">Cari data siswa berdasarkan <strong>NIS</strong> atau <strong>Nama Lengkap</strong> (Implementasi <em>Sequential Search</em>).</p>
                
                <form action="{{ route('admin.search.index') }}" method="GET" class="w-100 mx-auto" style="max-width: 600px;">
                    <div class="input-group input-group-lg">
                        <input type="text" class="form-control border-0" name="q" value="{{ request('q') }}" placeholder="Ketik NIS atau Nama Siswa..." autocomplete="off" autofocus>
                        <button class="btn btn-warning fw-bold px-4" type="submit">Cari Data</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Search Results --}}
        @if(request()->has('q'))
            <div class="d-flex justify-content-between align-items-end mb-3">
                <h5 class="fw-bold mb-0 text-dark">Hasil Pencarian: <span class="text-primary">"{{ $keyword }}"</span></h5>
                <div class="text-muted small bg-white px-3 py-1 rounded shadow-sm border">
                    <i class="bi bi-speedometer2 text-info"></i> {{ $totalIterasi }} iterasi selesai dalam <strong>{{ $timeTaken }} ms</strong>
                </div>
            </div>

            @if(count($results) > 0)
                <div class="row g-3 fade-in-up" style="animation-delay: 0.1s;">
                    @foreach($results as $s)
                    <div class="col-12 col-md-6">
                        <div class="card h-100 border-0 shadow-sm hover-shadow transition-all">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary" style="width: 50px; height: 50px; font-size: 1.5rem;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $s->nama_siswa }}</h6>
                                            <span class="text-muted small">NIS: {{ $s->nis }} | Kelas: {{ $s->kelas }}</span>
                                        </div>
                                    </div>
                                    @if($s->status === 'Aktif')
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">Aktif</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">Nonaktif</span>
                                    @endif
                                </div>
                                
                                <hr class="border-light my-3">
                                
                                <div class="row text-center g-2">
                                    <div class="col-6">
                                        <div class="p-2 bg-light rounded">
                                            <div class="small text-muted mb-1">Tagihan Lunas</div>
                                            <h5 class="mb-0 fw-bold text-success">{{ $s->totalTagihanLunas() }}</h5>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 bg-light rounded">
                                            <div class="small text-muted mb-1">Belum Dibayar</div>
                                            <h5 class="mb-0 fw-bold text-danger">{{ $s->totalTagihanBelumBayar() }}</h5>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-3 text-end">
                                    <a href="{{ route('admin.siswa.edit', $s->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                        <i class="bi bi-person-lines-fill me-1"></i> Detail Data Siswa
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="card border-0 shadow-sm fade-in-up" style="animation-delay: 0.1s;">
                    <div class="card-body text-center p-5">
                        <div class="display-1 text-muted mb-3" style="opacity: 0.2;">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">Data Tidak Ditemukan</h4>
                        <p class="text-muted mb-0">Sistem telah mencari di seluruh data siswa ({{ $totalIterasi }} iterasi), namun kata kunci <strong>"{{ $keyword }}"</strong> tidak ditemukan.</p>
                        <a href="{{ route('admin.search.index') }}" class="btn btn-primary mt-4">Coba Kata Kunci Lain</a>
                    </div>
                </div>
            @endif
        @endif

    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .transition-all {
        transition: all .25s ease;
    }
</style>
@endsection

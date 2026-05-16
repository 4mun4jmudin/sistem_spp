@extends('layouts.app')

@section('title', 'Generate Tagihan')
@section('page-title', 'Generate Tagihan SPP')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.tagihan.index') }}">Tagihan SPP</a></li>
    <li class="breadcrumb-item active" aria-current="page">Generate</li>
@endsection

@section('content')
<div class="row fade-in-up">
    <div class="col-12 col-xl-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Form Generate Tagihan Massal</h5>
            </div>
            <div class="card-body p-4">
                
                <div class="alert alert-info border-0 bg-opacity-10 mb-4">
                    <div class="d-flex">
                        <i class="bi bi-info-circle-fill text-info fs-4 me-3"></i>
                        <div>
                            <p class="mb-0 small">Fitur ini akan membuat tagihan SPP baru untuk <strong>seluruh siswa yang statusnya aktif</strong> pada periode yang Anda tentukan.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.tagihan.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="bulan" class="form-label fw-500">Bulan Tagihan</label>
                        <select class="form-select @error('bulan') is-invalid @enderror" id="bulan" name="bulan" required>
                            <option value="" disabled selected>Pilih Bulan</option>
                            @php
                                $bulans = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            @endphp
                            @foreach($bulans as $b)
                                <option value="{{ $b }}" {{ old('bulan', date('n') == array_search($b, $bulans)+1 ? $b : '') == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                        @error('bulan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tahun" class="form-label fw-500">Tahun Tagihan</label>
                        <input type="number" class="form-control @error('tahun') is-invalid @enderror" id="tahun" name="tahun" value="{{ old('tahun', date('Y')) }}" required min="2000">
                        @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="nominal" class="form-label fw-500">Nominal SPP (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted">Rp</span>
                            <input type="number" class="form-control @error('nominal') is-invalid @enderror" id="nominal" name="nominal" value="{{ old('nominal', 150000) }}" required min="0" step="1000">
                        </div>
                        <div class="form-text">Contoh: 150000 (tanpa titik atau koma)</div>
                        @error('nominal') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.tagihan.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Anda yakin ingin meng-generate tagihan untuk seluruh siswa aktif?');">
                            <i class="bi bi-lightning-charge-fill me-1"></i> Generate Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

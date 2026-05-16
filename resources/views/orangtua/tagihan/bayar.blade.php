@extends('layouts.app')

@section('title', 'Bayar Tagihan')
@section('page-title', 'Pembayaran SPP')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('orangtua.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('orangtua.tagihan.index') }}">Tagihan</a></li>
    <li class="breadcrumb-item active" aria-current="page">Bayar</li>
@endsection

@section('content')
<div class="row fade-in-up">
    <div class="col-12 col-xl-6 mx-auto">
        
        {{-- Rincian Tagihan --}}
        <div class="card mb-4 border-0" style="background: linear-gradient(135deg, #1a3a6c 0%, #0f2347 100%); color: white;">
            <div class="card-body p-4">
                <h6 class="text-white-50 mb-3 text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Rincian Tagihan</h6>
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <h3 class="mb-1 fw-bold">{{ $tagihan->nominal_format }}</h3>
                        <p class="mb-0 text-white-50">Periode: {{ $tagihan->bulan }} {{ $tagihan->tahun }}</p>
                    </div>
                    <div style="font-size: 2.5rem; color: #f0a500;">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Upload Bukti --}}
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Konfirmasi Pembayaran</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('orangtua.tagihan.prosesBayar', $tagihan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="metode_pembayaran" class="form-label fw-500">Metode Pembayaran</label>
                        <select class="form-select @error('metode_pembayaran') is-invalid @enderror" id="metode_pembayaran" name="metode_pembayaran" required>
                            <option value="" disabled selected>Pilih Bank/Metode</option>
                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                            <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                            <option value="Transfer Bank BNI">Transfer Bank BNI</option>
                            <option value="E-Wallet (Dana/Ovo/Gopay)">E-Wallet (Dana/Ovo/Gopay)</option>
                        </select>
                        @error('metode_pembayaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="bukti_pembayaran" class="form-label fw-500">Upload Bukti Transfer / Resi</label>
                        <input class="form-control @error('bukti_pembayaran') is-invalid @enderror" type="file" id="bukti_pembayaran" name="bukti_pembayaran" accept="image/jpeg, image/png, image/jpg" required>
                        <div class="form-text">Format didukung: JPG, JPEG, PNG. Maksimal ukuran: 2MB.</div>
                        @error('bukti_pembayaran') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('orangtua.tagihan.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Apakah bukti pembayaran sudah benar?');">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Bukti
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

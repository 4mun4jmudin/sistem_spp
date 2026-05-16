@extends('layouts.app')

@section('title', 'Dashboard Orang Tua')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard Orang Tua</li>
@endsection

@section('content')
<div class="row g-4 mb-4 fade-in-up">
    <div class="col-12">
        <div class="card border-0" style="background: linear-gradient(135deg, #f0a500 0%, #d89400 100%);">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-1 fw-bold text-dark">Selamat Datang, Bapak/Ibu!</h4>
                    <p class="mb-0 text-dark" style="opacity: 0.8;">Pantau tagihan dan riwayat pembayaran SPP putra/putri Anda.</p>
                </div>
                <div class="d-none d-md-block text-dark" style="font-size: 3rem; opacity: 0.2;">
                    <i class="bi bi-person-hearts"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 fade-in-up" style="animation-delay: 0.1s;">
    {{-- Stats Cards --}}
    <div class="col-12 col-md-4">
        <div class="stat-card border-start border-4 border-danger">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Belum Dibayar</div>
                <div class="stat-icon bg-light text-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>
            </div>
            <div class="stat-value text-danger">{{ $stats['belum_bayar'] }} Bulan</div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="stat-card border-start border-4 border-warning">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Menunggu Verifikasi</div>
                <div class="stat-icon bg-light text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="stat-value text-warning">{{ $stats['menunggu'] }} Tagihan</div>
        </div>
    </div>
    
    <div class="col-12 col-md-4">
        <div class="stat-card border-start border-4 border-success">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Sudah Lunas</div>
                <div class="stat-icon bg-light text-success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
            <div class="stat-value text-success">{{ $stats['lunas'] }} Bulan</div>
        </div>
    </div>
</div>
@endsection

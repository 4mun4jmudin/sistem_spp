@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard Admin</li>
@endsection

@section('content')
<div class="row g-4 mb-4 fade-in-up">
    <div class="col-12">
        <div class="card bg-primary text-white border-0" style="background: linear-gradient(135deg, #1a3a6c 0%, #2557a7 100%);">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-1 fw-bold">Selamat Datang, Admin!</h4>
                    <p class="mb-0 text-white-50">Sistem Pembayaran SPP Online SMA Al-Hikmah Cibatu</p>
                </div>
                <div class="d-none d-md-block" style="font-size: 3rem; opacity: 0.3;">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 fade-in-up" style="animation-delay: 0.1s;">
    {{-- Stats Cards --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Total Siswa Aktif</div>
                <div class="stat-icon bg-light text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="stat-value">{{ $stats['total_siswa'] }}</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Menunggu Verifikasi</div>
                <div class="stat-icon bg-light text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="stat-value text-warning">{{ $stats['menunggu_verifikasi'] }}</div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Lunas (Bulan Ini)</div>
                <div class="stat-icon bg-light text-success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
            <div class="stat-value text-success">{{ $stats['tagihan_lunas_bulan_ini'] }}</div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-label">Pemasukan (Bulan Ini)</div>
                <div class="stat-icon bg-light text-info">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
            <div class="stat-value">Rp {{ number_format($stats['pemasukan_bulan_ini'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>
@endsection

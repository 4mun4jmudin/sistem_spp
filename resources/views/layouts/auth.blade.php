<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sistem Pembayaran SPP Online - SMA Al-Hikmah Cibatu">
    <title>{{ config('app.name', 'SPP Al-Hikmah') }} - @yield('title', 'Login')</title>

    {{-- Google Fonts: Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Vite: Bootstrap SCSS + JS --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="auth-wrapper">

    <div class="auth-card">
        {{-- Logo --}}
        <div class="auth-logo">
            <i class="bi bi-mortarboard-fill"></i>
        </div>

        {{-- Title --}}
        <h1 class="auth-title">{{ config('app.name') }}</h1>
        <p class="auth-subtitle">@yield('auth-subtitle', 'Sistem Pembayaran SPP Online')</p>

        {{-- Flash Messages --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show alert-auto-dismiss" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show alert-auto-dismiss" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Main Content Slot --}}
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>

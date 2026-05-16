<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sistem Pembayaran SPP Online - SMA Al-Hikmah Cibatu">
    <title>{{ config('app.name', 'SPP Al-Hikmah') }} - @yield('title', 'Dashboard')</title>

    {{-- Google Fonts: Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Bootstrap Icons CDN (Fallback) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Vite: Bootstrap SCSS + JS --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    @stack('styles')
</head>
<body>

    {{-- ============================================================
         SIDEBAR
    ============================================================ --}}
    <nav id="appSidebar" class="sidebar">

        {{-- Brand --}}
        <div class="sidebar-brand d-flex align-items-center gap-3">
            <div class="brand-logo">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="brand-text">
                <div class="brand-title">SPP Al-Hikmah</div>
                <div class="brand-subtitle">SMA Al-Hikmah Cibatu</div>
            </div>
        </div>

        {{-- Navigation --}}
        <div class="mt-2">

            {{-- --- MENU ADMIN --- --}}
            @if(Auth::check() && Auth::user()->role === 'admin')

                <div class="nav-section-label">Utama</div>
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>

                <div class="nav-section-label">Manajemen Data</div>
                <a href="{{ route('admin.siswa.index') }}"
                   class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Data Siswa</span>
                </a>
                <a href="{{ route('admin.tagihan.index') }}"
                   class="nav-link {{ request()->routeIs('admin.tagihan.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span>Tagihan SPP</span>
                </a>
                <a href="{{ route('admin.pembayaran.index') }}"
                   class="nav-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i>
                    <span>Verifikasi Pembayaran</span>
                </a>
                
                <a href="{{ route('admin.search.index') }}"
                   class="nav-link {{ request()->routeIs('admin.search.*') ? 'active' : '' }}">
                    <i class="bi bi-search"></i>
                    <span>Cari Data Siswa</span>
                </a>

                <div class="nav-section-label">Laporan</div>
                <a href="{{ route('admin.laporan.index') }}"
                   class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Laporan</span>
                </a>

            {{-- --- MENU ORANG TUA --- --}}
            @elseif(Auth::check() && Auth::user()->role === 'orang_tua')

                <div class="nav-section-label">Menu</div>
                <a href="{{ route('orangtua.dashboard') }}"
                   class="nav-link {{ request()->routeIs('orangtua.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('orangtua.tagihan.index') }}"
                   class="nav-link {{ request()->routeIs('orangtua.tagihan.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span>Tagihan SPP</span>
                </a>
                <a href="{{ route('orangtua.riwayat.index') }}"
                   class="nav-link {{ request()->routeIs('orangtua.riwayat.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Pembayaran</span>
                </a>

            @endif

            {{-- Logout --}}
            <div class="nav-section-label">Akun</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </nav>

    {{-- ============================================================
         MAIN WRAPPER
    ============================================================ --}}
    <div class="main-wrapper">

        {{-- Top Bar --}}
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                {{-- Mobile Toggle --}}
                <button id="sidebarToggle" class="btn btn-sm btn-light d-md-none" type="button">
                    <i class="bi bi-list fs-5"></i>
                </button>

                {{-- Page Title / Breadcrumb --}}
                <div>
                    <h6 class="mb-0 fw-600">@yield('page-title', 'Dashboard')</h6>
                    @hasSection('breadcrumb')
                        <nav aria-label="breadcrumb" class="d-none d-md-block">
                            <ol class="breadcrumb mb-0" style="font-size:0.78rem">
                                @yield('breadcrumb')
                            </ol>
                        </nav>
                    @endif
                </div>
            </div>

            {{-- User Info --}}
            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-md-block text-end">
                    <div style="font-size:0.85rem; font-weight:600; color:#212529">
                        {{ Auth::user()->username ?? 'Pengguna' }}
                    </div>
                    <div style="font-size:0.75rem; color:#6c757d; text-transform:capitalize">
                        {{ Auth::user()->role ?? '' }}
                    </div>
                </div>
                <div style="width:38px;height:38px;background:linear-gradient(135deg,#1a3a6c,#2557a7);
                            border-radius:50%;display:flex;align-items:center;justify-content:center;color:#f0a500;font-weight:700;">
                    {{ strtoupper(substr(Auth::user()->username ?? 'U', 0, 1)) }}
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-3 pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show alert-auto-dismiss d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show alert-auto-dismiss d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show alert-auto-dismiss d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        {{-- Main Page Content --}}
        <main class="page-content">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="text-center py-3" style="font-size:0.78rem;color:#adb5bd;border-top:1px solid #e9ecef;background:#fff;">
            &copy; {{ date('Y') }} SMA Al-Hikmah Cibatu &mdash; Sistem Pembayaran SPP Online
        </footer>
    </div>

    @stack('scripts')

    {{-- 
        AUTO-REFRESH (POLLING) ENGINE
        Agar data update otomatis tanpa refresh halaman (Tiap 5 Detik)
    --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Kita hanya jalankan auto-refresh pada halaman Dashboard, Verifikasi, dan Tagihan
            const targetRoutes = ['dashboard', 'pembayaran', 'tagihan', 'riwayat', 'search'];
            const currentPath = window.location.pathname;
            
            const shouldRefresh = targetRoutes.some(route => currentPath.includes(route));

            if (shouldRefresh) {
                console.log('🚀 Auto-Refresh Active for this page...');
                
                setInterval(() => {
                    // Cek jika tidak ada modal yang sedang terbuka (agar input user tidak hilang)
                    const isModalOpen = document.querySelector('.modal.show');
                    if (!isModalOpen) {
                        fetch(window.location.href)
                            .then(response => response.text())
                            .then(html => {
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');
                                
                                // Ambil konten utama saja agar tidak flicker
                                const newContent = doc.querySelector('.page-content').innerHTML;
                                const currentContent = document.querySelector('.page-content').innerHTML;
                                
                                // Hanya update jika ada perubahan konten (untuk hemat resource)
                                if (newContent !== currentContent) {
                                    document.querySelector('.page-content').innerHTML = newContent;
                                    console.log('🔄 Data Updated Automatically!');
                                }
                            })
                            .catch(err => console.warn('Polling error:', err));
                    }
                }, 5000); // Cek tiap 5 detik
            }
        });
    </script>
</body>
</html>

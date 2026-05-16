@extends('layouts.auth')

@section('title', 'Login')
@section('auth-subtitle', 'Silakan masuk ke akun Anda')

@section('content')
<form action="{{ route('login.post') }}" method="POST" class="fade-in-up">
    @csrf
    
    {{-- Input Username --}}
    <div class="mb-3">
        <label for="username" class="form-label fw-500">Username</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-person"></i>
            </span>
            <input type="text" 
                   class="form-control border-start-0 ps-0 @error('username') is-invalid @enderror" 
                   id="username" 
                   name="username" 
                   value="{{ old('username') }}" 
                   placeholder="Masukkan username Anda"
                   required 
                   autofocus>
        </div>
        @error('username')
            <div class="text-danger mt-1" style="font-size: 0.8rem;">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Input Password --}}
    <div class="mb-4">
        <label for="password" class="form-label fw-500">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-lock"></i>
            </span>
            <input type="password" 
                   class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" 
                   id="password" 
                   name="password" 
                   placeholder="Masukkan password Anda"
                   required>
        </div>
        @error('password')
            <div class="text-danger mt-1" style="font-size: 0.8rem;">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Remember Me & Forgot Password --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label text-muted" for="remember" style="font-size: 0.85rem;">
                Ingat Saya
            </label>
        </div>
    </div>

    {{-- Submit Button --}}
    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg fw-600">
            Masuk <i class="bi bi-box-arrow-in-right ms-2"></i>
        </button>
    </div>
</form>

<div class="text-center mt-4 fade-in-up" style="animation-delay: 0.1s;">
    <p class="text-muted" style="font-size: 0.85rem;">
        &copy; {{ date('Y') }} SMA Al-Hikmah Cibatu
    </p>
</div>
@endsection

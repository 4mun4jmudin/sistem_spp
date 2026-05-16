@extends('layouts.app')

@section('title', 'Edit Siswa')
@section('page-title', 'Edit Data Siswa')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.siswa.index') }}">Siswa</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')
<div class="row fade-in-up">
    <div class="col-12 col-xl-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Form Edit Siswa & Akun Orang Tua</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h6 class="text-primary fw-bold mb-3"><i class="bi bi-person-vcard me-2"></i>Data Siswa</h6>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="nis" class="form-label fw-500">Nomor Induk Siswa (NIS)</label>
                            <input type="text" class="form-control @error('nis') is-invalid @enderror" id="nis" name="nis" value="{{ old('nis', $siswa->nis) }}" required>
                            @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="nama_siswa" class="form-label fw-500">Nama Lengkap Siswa</label>
                            <input type="text" class="form-control @error('nama_siswa') is-invalid @enderror" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa', $siswa->nama_siswa) }}" required>
                            @error('nama_siswa') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="kelas" class="form-label fw-500">Kelas</label>
                            <select class="form-select @error('kelas') is-invalid @enderror" id="kelas" name="kelas" required>
                                <option value="" disabled>Pilih Kelas</option>
                                <option value="X-A" {{ old('kelas', $siswa->kelas) == 'X-A' ? 'selected' : '' }}>X-A</option>
                                <option value="X-B" {{ old('kelas', $siswa->kelas) == 'X-B' ? 'selected' : '' }}>X-B</option>
                                <option value="XI-IPA1" {{ old('kelas', $siswa->kelas) == 'XI-IPA1' ? 'selected' : '' }}>XI-IPA1</option>
                                <option value="XI-IPS1" {{ old('kelas', $siswa->kelas) == 'XI-IPS1' ? 'selected' : '' }}>XI-IPS1</option>
                                <option value="XII-IPA1" {{ old('kelas', $siswa->kelas) == 'XII-IPA1' ? 'selected' : '' }}>XII-IPA1</option>
                                <option value="XII-IPS1" {{ old('kelas', $siswa->kelas) == 'XII-IPS1' ? 'selected' : '' }}>XII-IPS1</option>
                            </select>
                            @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-500">Status Keaktifan</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="Aktif" {{ old('status', $siswa->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ old('status', $siswa->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="mb-4">

                    <h6 class="text-primary fw-bold mb-3"><i class="bi bi-people-fill me-2"></i>Data Akun Orang Tua</h6>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="username_ortu" class="form-label fw-500">Username Login</label>
                            <input type="text" class="form-control @error('username_ortu') is-invalid @enderror" id="username_ortu" name="username_ortu" value="{{ old('username_ortu', $siswa->orangTua->username ?? '') }}" required>
                            @error('username_ortu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_ortu" class="form-label fw-500">Password Login <span class="text-muted fw-normal" style="font-size:0.8rem;">(Kosongkan jika tidak ingin mengubah)</span></label>
                            <input type="text" class="form-control @error('password_ortu') is-invalid @enderror" id="password_ortu" name="password_ortu" placeholder="Biarkan kosong jika tidak diubah">
                            @error('password_ortu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

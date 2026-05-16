@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')
@section('page-title', 'Verifikasi Pembayaran')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Verifikasi Pembayaran</li>
@endsection

@section('content')
<div class="row fade-in-up">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">Daftar Pembayaran Masuk</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Tgl Bayar</th>
                                <th>Siswa (NIS)</th>
                                <th>Tagihan</th>
                                <th>Metode / Nominal</th>
                                <th>Bukti Transfer</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Aksi Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pembayaran as $p)
                            <tr>
                                <td class="ps-4 fw-500">{{ \Carbon\Carbon::parse($p->tanggal_bayar)->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if($p->tagihanSpp && $p->tagihanSpp->siswa)
                                        {{ $p->tagihanSpp->siswa->nama_siswa }} <br>
                                        <span class="text-muted small">NIS: {{ $p->tagihanSpp->siswa->nis }}</span>
                                    @else
                                        <span class="text-danger">Data Siswa/Tagihan Hilang</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $p->tagihanSpp->bulan ?? '-' }} {{ $p->tagihanSpp->tahun ?? '-' }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border mb-1">{{ $p->metode_pembayaran }}</span><br>
                                    <span class="fw-bold text-dark">{{ $p->jumlah_bayar_format }}</span>
                                </td>
                                <td>
                                    @if($p->bukti_url)
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#imageModal{{ $p->id }}" title="Lihat Bukti Foto">
                                            <i class="bi bi-image"></i> Lihat Bukti
                                        </button>
                                    @else
                                        <span class="text-muted small">Tidak ada bukti</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->status_pembayaran === 'Pending')
                                        <span class="badge-pending"><i class="bi bi-hourglass-split me-1"></i> Perlu Cek</span>
                                    @elseif($p->status_pembayaran === 'Berhasil')
                                        <span class="badge-lunas"><i class="bi bi-check-circle me-1"></i> Diterima</span>
                                    @else
                                        <span class="badge-belum"><i class="bi bi-x-circle me-1"></i> Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if($p->status_pembayaran === 'Pending')
                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#verifyModal{{ $p->id }}" title="Verifikasi">
                                            <i class="bi bi-check2-square"></i> Tindakan
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-light border" disabled>
                                            Sudah Diproses
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada pembayaran yang masuk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 
    MODAL PREVIEW GAMBAR (LIHAT BUKTI)
--}}
@foreach($pembayaran as $p)
    @if($p->bukti_url)
    <div class="modal fade" id="imageModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg bg-dark">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title text-white">Bukti Transfer: {{ $p->tagihanSpp->siswa->nama_siswa ?? 'Siswa' }}</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 text-center">
                    <img src="{{ $p->bukti_url }}" class="img-fluid rounded shadow" style="max-height: 80vh;" alt="Bukti Transfer">
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center">
                    <button type="button" class="btn btn-sm btn-outline-light px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- MODAL VERIFIKASI (TINDAKAN) --}}
    @if($p->status_pembayaran === 'Pending')
    <div class="modal fade" id="verifyModal{{ $p->id }}" tabindex="-1" aria-labelledby="verifyModalLabel{{ $p->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered text-start">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold" id="verifyModalLabel{{ $p->id }}">Verifikasi Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.pembayaran.verify', $p->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        @if($p->bukti_url)
                        <div class="text-center mb-3">
                            <img src="{{ $p->bukti_url }}" class="img-fluid rounded border" alt="Bukti Transfer" style="max-height: 250px;">
                        </div>
                        @endif

                        <p class="mb-3 small text-muted">Silakan cek bukti transfer di atas. Jika valid, klik Terima. Jika nominal tidak sesuai atau bukti palsu, klik Tolak.</p>

                        <div class="mb-3">
                            <label class="form-label fw-500">Status Verifikasi <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" required>
                                <option value="" disabled selected>Pilih Status...</option>
                                <option value="Berhasil">Terima (Valid & Lunas)</option>
                                <option value="Ditolak">Tolak (Bukti Tidak Valid)</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-500">Catatan <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea class="form-control" name="catatan" rows="2" placeholder="Contoh: Bukti buram, mohon upload ulang."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Verifikasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endforeach
@endsection

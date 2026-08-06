@extends('layouts.app')

@section('content')
    <div class="d-flex">

        {{-- SIDEBAR --}}
        @include('components.sidebar-admin')

        <div class="flex-grow-1">

            {{-- TOPBAR --}}
            <div class="topbar d-flex justify-content-end align-items-center px-4 gap-1">
                <button type="button" class="btn text-white d-flex align-items-center gap-2" data-bs-toggle="modal"
                    data-bs-target="#profileModal">
                    <span class="fw-semibold text-white small">
                        {{ Auth::user()->name }}
                    </span>
                    <i class="bi bi-person-circle fs-3"></i>
                </button>
            </div>

            {{-- CONTENT --}}
            <div class="p-4" style="background:#f5f7fb; min-height:100vh;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold mb-1" style="font-size:28px;">
                            <i class="bi bi-shield-check me-2"></i>Review Verifikasi KTP
                        </h3>
                        <small class="text-muted">Detail verifikasi identitas pemilik kost</small>
                    </div>
                    <a href="{{ route('admin.verifikasi-ktp.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="row">
                    {{-- DATA PEMILIK --}}
                    <div class="col-md-4">
                        <div class="card shadow-sm rounded-4 mb-4">
                            <div class="card-header bg-dark text-white">
                                <i class="bi bi-person me-2"></i>Data Pemilik
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted" style="width:140px;">Nama</td>
                                        <td class="fw-semibold">{{ $pemilik->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Email</td>
                                        <td>{{ $pemilik->email }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">No HP</td>
                                        <td>{{ $pemilik->no_hp ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Alamat</td>
                                        <td>{{ $pemilik->alamat ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Tanggal Lahir</td>
                                        <td>{{ $pemilik->tanggal_lahir ? \Carbon\Carbon::parse($pemilik->tanggal_lahir)->translatedFormat('d M Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Status</td>
                                        <td>
                                            @if($pemilik->status_verifikasi == 'pending')
                                                <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                            @elseif($pemilik->status_verifikasi == 'disetujui')
                                                <span class="badge bg-success">Terverifikasi</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if($pemilik->verifikasi_catatan)
                                        <tr>
                                            <td class="text-muted">Catatan Tolak</td>
                                            <td class="text-danger">{{ $pemilik->verifikasi_catatan }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- FOTO KTP & SELFIE --}}
                    <div class="col-md-8">
                        <div class="row">
                            {{-- FOTO KTP --}}
                            <div class="col-md-6 mb-4">
                                <div class="card shadow-sm rounded-4 h-100">
                                    <div class="card-header bg-dark text-white">
                                        <i class="bi bi-card-image me-2"></i>Foto KTP
                                    </div>
                                    <div class="card-body text-center">
                                        @if($pemilik->foto_ktp)
                                            <a href="{{ asset('storage/' . $pemilik->foto_ktp) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $pemilik->foto_ktp) }}"
                                                    class="img-fluid rounded shadow"
                                                    style="max-height: 300px; object-fit: contain;">
                                            </a>
                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    <i class="bi bi-zoom-in me-1"></i>Klik untuk memperbesar
                                                </small>
                                            </div>
                                        @else
                                            <div class="text-muted py-5">
                                                <i class="bi bi-image" style="font-size:60px;"></i>
                                                <p>Foto KTP belum diunggah</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- SELFIE --}}
                            <div class="col-md-6 mb-4">
                                <div class="card shadow-sm rounded-4 h-100">
                                    <div class="card-header bg-dark text-white">
                                        <i class="bi bi-camera me-2"></i>Selfie Pegang KTP
                                    </div>
                                    <div class="card-body text-center">
                                        @if($pemilik->selfie_ktp)
                                            <a href="{{ asset('storage/' . $pemilik->selfie_ktp) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $pemilik->selfie_ktp) }}"
                                                    class="img-fluid rounded shadow"
                                                    style="max-height: 300px; object-fit: contain;">
                                            </a>
                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    <i class="bi bi-zoom-in me-1"></i>Klik untuk memperbesar
                                                </small>
                                            </div>
                                        @else
                                            <div class="text-muted py-5">
                                                <i class="bi bi-image" style="font-size:60px;"></i>
                                                <p>Selfie belum diunggah</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- CHECKLIST VERIFIKASI --}}
                        <div class="card shadow-sm rounded-4 mb-4">
                            <div class="card-header bg-dark text-white">
                                <i class="bi bi-check2-square me-2"></i>Checklist Verifikasi
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="check1" disabled
                                        {{ $pemilik->foto_ktp ? 'checked' : '' }}>
                                    <label class="form-check-label" for="check1">Foto KTP jelas dan terbaca</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="check2" disabled
                                        {{ $pemilik->selfie_ktp ? 'checked' : '' }}>
                                    <label class="form-check-label" for="check2">Selfie memegang KTP jelas</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="check3" disabled
                                        {{ $pemilik->tanggal_lahir ? 'checked' : '' }}>
                                    <label class="form-check-label" for="check3">Usia minimal 17 tahun</label>
                                </div>
                            </div>
                        </div>

                        {{-- AKSI VERIFIKASI --}}
                        @if($pemilik->status_verifikasi == 'pending')
                            <div class="card shadow-sm rounded-4">
                                <div class="card-header bg-dark text-white">
                                    <i class="bi bi-gavel me-2"></i>Aksi Verifikasi
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <form action="{{ route('admin.verifikasi-ktp.approve', $pemilik->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success w-100 py-2"
                                                    onclick="return confirm('Yakin ingin menyetujui KTP ini?')">
                                                    <i class="bi bi-check-circle me-2"></i>Setujui KTP
                                                </button>
                                            </form>
                                        </div>
                                        <div class="col-md-6">
                                            <form action="{{ route('admin.verifikasi-ktp.reject', $pemilik->id) }}" method="POST">
                                                @csrf
                                                <div class="mb-2">
                                                    <textarea name="catatan" class="form-control" rows="2"
                                                        placeholder="Alasan penolakan (wajib diisi)..."></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-danger w-100 py-2"
                                                    onclick="return confirm('Yakin ingin menolak KTP ini?')">
                                                    <i class="bi bi-x-circle me-2"></i>Tolak KTP
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- PROFILE MODAL --}}
    <div class="modal fade" id="profileModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content p-3 text-center" style="border-radius:20px;">
                <div class="mb-3">
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                    <small class="text-muted">Super Admin</small>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary w-100 mb-2">
                    Dashboard
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@php
    use App\Models\User;

    $pendingCount = User::where('role', 'pemilik')->where('status_verifikasi', 'pending')->count();
@endphp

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

                <h3 class="fw-bold mb-1" style="font-size:28px;">
                    <i class="bi bi-shield-check me-2"></i>Verifikasi KTP Pemilik
                </h3>
                <small class="text-muted d-block mb-4">
                    Review dan verifikasi identitas pemilik kost
                </small>

                {{-- STAT CARD --}}
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0">
                            <div class="card-body text-center">
                                <div class="fs-2 fw-bold text-warning">{{ $pendingCount }}</div>
                                <small class="text-muted">Menunggu Verifikasi</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FILTER --}}
                <form method="GET" action="{{ route('admin.verifikasi-ktp.index') }}" class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Cari nama / email..."
                                value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search me-1"></i> Filter
                            </button>
                        </div>
                    </div>
                </form>

                {{-- TABLE --}}
                <div class="card shadow-sm rounded-4">
                    <div class="card-header bg-dark text-white">
                        Data Pemilik Kost
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered mb-0 text-center align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No HP</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status Verifikasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($pemilik as $item)
                                    <tr>
                                        <td>{{ $pemilik->firstItem() + $loop->index }}</td>
                                        <td class="text-start">{{ $item->name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->no_hp }}</td>
                                        <td>{{ $item->created_at->format('d M Y') }}</td>
                                        <td>
                                            @if($item->status_verifikasi == 'pending')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($item->status_verifikasi == 'disetujui')
                                                <span class="badge bg-success">Disetujui</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.verifikasi-ktp.show', $item->id) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye me-1"></i> Review
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">Tidak ada data pemilik</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- PAGINATION --}}
                <div class="mt-3">
                    {{ $pemilik->links() }}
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

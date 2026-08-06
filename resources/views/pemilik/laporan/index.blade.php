@extends('layouts.app')

@php
    use App\Models\Kos;
    use App\Models\PengajuanSewa;
    use App\Models\Pembayaran;
    use Illuminate\Support\Facades\Auth;

    $userId = Auth::id();
    $kosIds = Kos::where('user_id', $userId)->pluck('id');

    $notifKos = Kos::where('user_id', $userId)->where('status', 'disetujui')->where('is_read', false)->latest()->get();

    $notifPengajuan = PengajuanSewa::whereIn('kos_id', $kosIds)->where('is_read', false)->latest()->get();
    $notifPembayaran = Pembayaran::whereHas('pengajuan.kos', function ($q) use ($userId) {
        $q->where('user_id', $userId);
    })
        ->where('status', 'menunggu')
        ->latest()
        ->get();
    $jumlahNotif = $notifKos->count() + $notifPengajuan->count() + $notifPembayaran->count();
@endphp

@section('content')
    <div class="d-flex flex-column flex-md-row">

        @include('components.sidebar-pemilik')

        <div class="flex-grow-1">

            {{-- TOPBAR --}}
            <div class="topbar d-flex justify-content-end align-items-center px-4 gap-1">
                @include('components.notif-pemilik')
                @include('components.chat-icon-pemilik')

                {{-- PROFILE --}}
                <button type="button" class="btn text-white d-flex align-items-center gap-2" data-bs-toggle="modal"
                    data-bs-target="#profileModal">

                    <span class="fw-semibold small">
                        {{ Auth::user()->name }}
                    </span>

                    @if (Auth::user()->photo)
                        <img src="{{ asset('storage/profile/' . Auth::user()->photo) }}"
                            style="width:35px;height:35px;border-radius:50%;object-fit:cover;">
                    @else
                        <i class="bi bi-person-circle fs-3"></i>
                    @endif
                </button>
            </div>

            {{-- CONTENT --}}
            <div class="p-4" style="background:#f5f7fb; min-height:100vh;">

                <h3 class="fw-bold mb-1" style="font-size:28px;">
                    Laporan Keuangan
                </h3>

                <small class="text-muted d-block mb-4">
                    Rekapitulasi Data Pembayaran Penyewa
                </small>

                {{-- STAT CARDS --}}
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 rounded-4">
                            <div class="card-body d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                                    <i class="bi bi-receipt text-primary fs-4"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">Total Transaksi</div>
                                    <div class="fw-bold fs-4">{{ $laporan->total() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 rounded-4">
                            <div class="card-body d-flex align-items-center">
                                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                                    <i class="bi bi-cash-stack text-success fs-4"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">Total Pendapatan</div>
                                    <div class="fw-bold fs-4 text-success">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 rounded-4">
                            <div class="card-body d-flex align-items-center">
                                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                                    <i class="bi bi-building text-info fs-4"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">Total Kost Aktif</div>
                                    <div class="fw-bold fs-4">{{ $daftarKos->count() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FILTER & EXPORT --}}
                <div class="card shadow-sm rounded-4 border-0 mb-4">
                    <div class="card-header bg-white border-bottom">
                        <i class="bi bi-funnel me-2 text-primary"></i>
                        <span class="fw-semibold">Filter & Export Data</span>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('pemilik.laporan.index') }}" id="filterForm">
                            <div class="row g-3 align-items-end">
                                {{-- FILTER KOST --}}
                                <div class="col-12 col-md-3">
                                    <label for="kos_id" class="form-label small text-muted fw-medium">Filter Kost</label>
                                    <select name="kos_id" id="kos_id" class="form-select border-primary" onchange="this.form.submit()">
                                        <option value="">Semua Kost</option>
                                        @foreach($daftarKos as $id => $nama)
                                            <option value="{{ $id }}" {{ request('kos_id') == $id ? 'selected' : '' }}>
                                                {{ $nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- SEARCH --}}
                                <div class="col-12 col-md-3">
                                    <label class="form-label small text-muted fw-medium">Cari Data</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-primary">
                                            <i class="bi bi-search text-primary"></i>
                                        </span>
                                        <input type="text" name="search" class="form-control border-primary"
                                            placeholder="Nama penyewa / kamar..." value="{{ request('search') }}"
                                            onkeyup="if(event.keyCode === 13){ this.form.submit(); }">
                                    </div>
                                </div>

                                {{-- TANGGAL --}}
                                <div class="col-6 col-md-2">
                                    <label for="dari" class="form-label small text-muted fw-medium">Dari Tanggal</label>
                                    <input type="date" name="dari" id="dari" class="form-control border-primary" value="{{ request('dari') }}">
                                </div>

                                <div class="col-6 col-md-2">
                                    <label for="sampai" class="form-label small text-muted fw-medium">Sampai Tanggal</label>
                                    <input type="date" name="sampai" id="sampai" class="form-control border-primary" value="{{ request('sampai') }}">
                                </div>

                                {{-- EXPORT --}}
                                <div class="col-12 col-md-2 d-flex flex-wrap gap-2">
                                    <a href="{{ route('pemilik.laporan.print', request()->query()) }}"
                                        class="btn btn-danger flex-fill" target="_blank" data-no-loader>
                                        <i class="bi bi-file-pdf me-1"></i> PDF
                                    </a>
                                    <a href="{{ route('pemilik.laporan.excel', request()->query()) }}"
                                        class="btn btn-success flex-fill" target="_blank" data-no-loader>
                                        <i class="bi bi-file-earmark-excel me-1"></i> Excel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                {{-- TABLE --}}
                <div class="card shadow-sm rounded-4 border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-table me-2"></i>Data Laporan Pembayaran
                        </div>
                        <span class="badge bg-white text-primary">{{ $laporan->total() }} data</span>
                    </div>

                    <div class="table-responsive" style="overflow-x:auto;">
                        <table class="table table-hover mb-0 text-center align-middle" style="min-width:850px;">

                            <thead class="table-primary">
                                <tr>
                                    <th style="width:50px;">No</th>
                                    <th>Nama Penyewa</th>
                                    <th>Nama Kamar</th>
                                    <th>Durasi</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Metode Pembayaran</th>
                                    <th style="width:150px;">Total Bayar</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($laporan as $item)
                                    <tr class="{{ $loop->even ? 'table-light' : '' }}">
                                        <td class="text-muted">{{ $laporan->firstItem() + $loop->index }}</td>
                                        <td class="text-start fw-medium">{{ optional($item->pengajuan->penyewa)->name ?? '-' }}</td>
                                        <td class="text-start">{{ $item->pengajuan->kamar->nama_kamar ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ PengajuanSewa::formatDurasiByTipe((int) ($item->durasi_tagihan ?? 1), optional($item->pengajuan->kamar)->tipe_harga) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->created_at->format('d M Y') }}</td>
                                        <td>
                                            <i class="bi bi-credit-card me-1 text-muted"></i>
                                            {{ $item->metode->nama_metode ?? '-' }}
                                        </td>
                                        <td class="fw-bold text-success">
                                            Rp {{ number_format($item->nominal_tagihan ?? 0, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-4 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                            Belum ada data pembayaran
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            @if ($laporan->count())
                                <tfoot>
                                    <tr class="table-success fw-bold">
                                        <td colspan="6" class="text-end border-top border-2 border-success">
                                            Total Halaman Ini
                                        </td>
                                        <td class="text-end border-top border-2 border-success">
                                            Rp
                                            {{ number_format($laporan->sum(fn($i) => $i->nominal_tagihan ?? 0), 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif

                        </table>
                    </div>
                </div>

                {{-- PAGINATION --}}
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted small">
                        Menampilkan {{ $laporan->firstItem() }} - {{ $laporan->lastItem() }} dari {{ $laporan->total() }} data
                    </div>
                    <div>
                        {{ $laporan->withQueryString()->links() }}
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
                            <small class="text-muted">{{ Auth::user()->email }}</small>
                        </div>

                        <a href="{{ route('pemilik.profile') }}" class="btn btn-primary w-100 mb-2">
                            Profil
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

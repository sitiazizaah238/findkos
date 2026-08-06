{{-- Overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

@php
    $pendingPembayaranCount = \App\Models\Pembayaran::whereHas('pengajuan.kos', function ($q) {
        $q->where('user_id', \Illuminate\Support\Facades\Auth::id());
    })->where('status', 'menunggu')->count();

    $chatUnreadCount = \App\Models\Chat::totalUnreadFor(\Illuminate\Support\Facades\Auth::id());
    $isKeuanganActive = request()->routeIs('pemilik.pembayaran.*', 'pemilik.verifikasi.*', 'pemilik.laporan.*');
@endphp

<style>
    /* SIDEBAR CONTAINER */
    .sidebar {
        min-height: 100vh;
        width: 260px;
        background: #eceff3;
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow-y: auto;
    }

    /* BRAND / LOGO */
    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid #c0c1c4;
    }

    .sidebar-brand img {
        height: 30px;
        width: auto;
        object-fit: contain;
    }

    .sidebar-brand-text {
        font-weight: 600;
        font-size: 18px;
        letter-spacing: 0.3px;
        color: #1f2937;
    }

    /* NAV LINKS */
    .sidebar .nav {
        margin-top: 15px;
    }

    .sidebar .nav-item {
        margin-bottom: 4px;
    }

    .sidebar .nav-link {
        padding: 9px 12px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
        color: #1f2937;
    }

    /* MAIN MENU ICON SQUARE BOX */
    .sidebar .nav-link > i.main-icon {
        font-size: 17px;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #2563eb;
        transition: 0.2s ease;
        flex-shrink: 0;
    }

    .sidebar .nav-link.active > i.main-icon {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .sidebar .nav-link.parent-active {
        background: #dbeafe;
        color: #1d4ed8 !important;
        font-weight: 600;
    }

    .sidebar .nav-link.parent-active > i.main-icon {
        background: #2563eb;
        color: white;
    }

    /* CHEVRON ROTATION ANIMATION */
    .chevron-icon {
        transition: transform 0.25s ease-in-out;
        font-size: 12px;
    }

    .nav-link[aria-expanded="true"] .chevron-icon {
        transform: rotate(180deg);
    }

    /* SUB-MENU MANAJEMEN KEUANGAN */
    .sub-menu-tree {
        border-left: 2px solid #cbd5e1;
        margin-left: 22px;
        padding-left: 8px;
        margin-top: 4px;
        margin-bottom: 6px;
    }

    .sub-nav-link {
        padding: 8px 12px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 13.5px;
        color: #4b5563;
        display: flex;
        align-items: center;
        transition: all 0.2s ease;
        text-decoration: none;
        margin-bottom: 2px;
    }

    .sub-nav-link i.sub-icon {
        font-size: 14px;
        margin-right: 8px;
        color: #6b7280;
        transition: color 0.2s ease;
    }

    .sub-nav-link:hover {
        background: #e2e8f0;
        color: #1d4ed8;
    }

    .sub-nav-link:hover i.sub-icon {
        color: #1d4ed8;
    }

    .sub-nav-link.active-sub {
        background: #2563eb;
        color: #ffffff !important;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.25);
    }

    .sub-nav-link.active-sub i.sub-icon {
        color: #ffffff !important;
    }

    /* PROFILE FOOTER SECTION */
    .sidebar-profile {
        border-top: 1px solid #c0c1c4;
        padding-top: 14px;
        margin-top: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: background 0.2s ease;
        padding: 10px;
        border-radius: 10px;
    }

    .sidebar-profile:hover {
        background: rgba(37, 99, 235, 0.06);
    }

    .sidebar-profile .profile-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #dbeafe;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        font-size: 18px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .sidebar-profile .profile-name {
        font-weight: 600;
        font-size: 14px;
        color: #1f2937;
        margin-bottom: 2px;
    }

    .sidebar-profile .profile-role {
        font-size: 12px;
        color: #6b7280;
    }
</style>

<div class="sidebar p-3" id="sidebar">

    <div>
        {{-- LOGO + TEXT --}}
        <div class="sidebar-brand">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo" onerror="this.style.display='none'">
            <span class="sidebar-brand-text">FindKos</span>
        </div>

        {{-- MAIN MENU NAVIGATION --}}
        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('pemilik.dashboard') }}"
                    class="nav-link d-flex align-items-center
                    {{ request()->routeIs('pemilik.dashboard') ? 'active bg-primary text-white rounded' : '' }}">
                    <i class="bi bi-speedometer2 me-2 main-icon"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('pemilik.kos.index') }}"
                    class="nav-link d-flex align-items-center
                    {{ request()->routeIs('pemilik.kos.*') ? 'active bg-primary text-white rounded' : '' }}">
                    <i class="bi bi-building me-2 main-icon"></i> Data Kos
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('pemilik.kamar.index') }}"
                    class="nav-link d-flex align-items-center
                    {{ request()->routeIs('pemilik.kamar.*') ? 'active bg-primary text-white rounded' : '' }}">
                    <i class="bi bi-door-open me-2 main-icon"></i> Data Kamar
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('pemilik.pengajuan.index') }}"
                    class="nav-link d-flex align-items-center
                    {{ request()->routeIs('pemilik.pengajuan.*') ? 'active bg-primary text-white rounded' : '' }}">
                    <i class="bi bi-people me-2 main-icon"></i> Data Pengajuan
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('pemilik.chat.index') }}"
                    class="nav-link d-flex align-items-center
                    {{ request()->routeIs('pemilik.chat.*') ? 'active bg-primary text-white rounded' : '' }}">
                    <i class="bi bi-chat-dots me-2 main-icon"></i> Chat
                    <span id="chatBadgeSidebar" class="badge bg-danger ms-auto rounded-pill"
                        style="{{ $chatUnreadCount > 0 ? '' : 'display:none;' }}">
                        {{ $chatUnreadCount }}
                    </span>
                </a>
            </li>

            {{-- Dropdown Manajemen Keuangan --}}
            <li class="nav-item">
                <a href="#menuKeuangan" data-bs-toggle="collapse" data-no-loader="true"
                    class="nav-link d-flex align-items-center {{ $isKeuanganActive ? 'parent-active' : '' }}"
                    aria-expanded="{{ $isKeuanganActive ? 'true' : 'false' }}">
                    <i class="bi bi-wallet2 me-2 main-icon"></i> Manajemen Keuangan
                    <i class="bi bi-chevron-down ms-auto chevron-icon"></i>
                </a>
                <div class="collapse {{ $isKeuanganActive ? 'show' : '' }}" id="menuKeuangan">
                    <ul class="nav flex-column sub-menu-tree">
                        <li class="nav-item">
                            <a href="{{ route('pemilik.pembayaran.index') }}"
                                class="sub-nav-link {{ request()->routeIs('pemilik.pembayaran.*') ? 'active-sub' : '' }}">
                                <i class="bi bi-receipt sub-icon"></i> Metode Pembayaran
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pemilik.verifikasi.index') }}"
                                class="sub-nav-link {{ request()->routeIs('pemilik.verifikasi.*') ? 'active-sub' : '' }}">
                                <i class="bi bi-credit-card sub-icon"></i> Pembayaran Penyewa
                                @if($pendingPembayaranCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 10.5px;">{{ $pendingPembayaranCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pemilik.laporan.index') }}"
                                class="sub-nav-link {{ request()->routeIs('pemilik.laporan.*') ? 'active-sub' : '' }}">
                                <i class="bi bi-cash-stack sub-icon"></i> Laporan Keuangan
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

        </ul>
    </div>

    {{-- PROFILE PEMILIK --}}
    <a href="{{ route('pemilik.profile') }}" class="text-decoration-none">
        <div class="sidebar-profile">
            <div class="profile-icon">
                @if(Auth::user() && Auth::user()->photo && Storage::exists('public/profile/' . Auth::user()->photo))
                    <img src="{{ asset('storage/profile/' . Auth::user()->photo) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                @else
                    <i class="bi bi-person"></i>
                @endif
            </div>
            <div>
                <div class="profile-name text-truncate" style="max-width: 140px;">
                    {{ Auth::user()->name ?? 'Pemilik Kost' }}
                </div>
                <div class="profile-role">
                    Pemilik Kost
                </div>
            </div>
        </div>
    </a>

</div>


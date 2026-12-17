@php
    $role = auth()->user()->role ?? '';
    $nama = auth()->user()->name ?? 'Pengguna';
@endphp

<style>
    .kk-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 260px;
        height: 100vh;
        background: #101d35;
        color: #fff;
        padding: 26px 18px;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }

    .kk-brand {
        font-size: 23px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 30px;
        padding: 0 10px;
    }

    .kk-brand span {
        color: #38bdf8;
    }

    .kk-section {
        color: #8292ad;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        padding: 0 12px;
        margin: 15px 0 10px;
    }

    .kk-sidebar .kk-link {
        display: flex;
        align-items: center;
        gap: 13px;
        color: #cbd5e1;
        text-decoration: none;
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: 500;
        transition: .2s;
    }

    .kk-sidebar .kk-link:hover,
    .kk-sidebar .kk-link.active {
        background: #233a5d;
        color: #fff;
    }

    .kk-sidebar .kk-link.active {
        border-left: 3px solid #38bdf8;
    }

    .kk-sidebar .kk-link i {
        font-size: 18px;
        width: 22px;
        text-align: center;
        flex-shrink: 0;
    }

    .kk-user {
        margin-top: auto;
        border-top: 1px solid #34445f;
        padding: 18px 8px 5px;
    }

    .kk-user-info {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .kk-user-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #233a5d;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #38bdf8;
        font-size: 17px;
        flex-shrink: 0;
    }

    .kk-user-name {
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        overflow-wrap: anywhere;
    }

    .kk-user-role {
        color: #94a3b8;
        font-size: 11px;
        text-transform: capitalize;
    }

    .kk-logout {
        width: 100%;
        margin-top: 5px;
        border: 1px solid #475569;
        background: transparent;
        color: #fca5a5;
        border-radius: 9px;
        padding: 10px 12px;
        text-align: left;
        font-size: 13px;
        transition: .2s;
    }

    .kk-logout:hover {
        background: #7f1d1d;
        color: white;
    }

    .kk-logout i {
        margin-right: 9px;
    }

    @media(max-width: 768px) {
        .kk-sidebar {
            width: 75px;
            padding: 22px 9px;
        }

        .kk-brand {
            font-size: 0;
            text-align: center;
            padding: 0;
        }

        .kk-brand span {
            font-size: 20px;
        }

        .kk-section,
        .kk-link span,
        .kk-user-info,
        .kk-logout span {
            display: none;
        }

        .kk-sidebar .kk-link {
            justify-content: center;
            padding: 13px 5px;
        }

        .kk-sidebar .kk-link i {
            font-size: 20px;
        }

        .kk-user {
            padding: 15px 0 5px;
        }

        .kk-logout {
            text-align: center;
            padding: 10px 5px;
            font-size: 0;
        }

        .kk-logout i {
            font-size: 18px;
            margin: 0;
        }
    }
</style>

<aside class="kk-sidebar">

    <div class="kk-brand">
        Karir<span>Kampus.</span>
    </div>

    <div class="kk-section">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}"
       class="kk-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>

    @if($role === 'admin')

        <div class="kk-section">KELOLA DATA</div>

        <a href="{{ route('lowongan.index') }}"
           class="kk-link {{ request()->routeIs('lowongan.*') ? 'active' : '' }}">
            <i class="bi bi-briefcase-fill"></i>
            <span>Data Lowongan</span>
        </a>

        <a href="{{ route('lamaran.index') }}"
           class="kk-link {{ request()->routeIs('lamaran.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text-fill"></i>
            <span>Data Lamaran</span>
        </a>

        <a href="{{ route('bidang.index') }}"
           class="kk-link {{ request()->routeIs('bidang.*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3-fill"></i>
            <span>Bidang Pekerjaan</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="kk-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Manajemen Pengguna</span>
        </a>

    @elseif($role === 'perusahaan')

        <div class="kk-section">KELOLA PERUSAHAAN</div>

        <a href="{{ route('lowongan.index') }}"
           class="kk-link {{ request()->routeIs('lowongan.*') ? 'active' : '' }}">
            <i class="bi bi-briefcase-fill"></i>
            <span>Lowongan Saya</span>
        </a>

        <a href="{{ route('lamaran.index') }}"
           class="kk-link {{ request()->routeIs('lamaran.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Pelamar Masuk</span>
        </a>

    @elseif($role === 'pelamar')

        <div class="kk-section">AKTIVITAS PELAMAR</div>

        <a href="{{ route('pelamar.lowongan.index') }}"
           class="kk-link {{ request()->routeIs('pelamar.lowongan.*') ? 'active' : '' }}">
            <i class="bi bi-search"></i>
            <span>Cari Lowongan</span>
        </a>

        <a href="{{ route('pelamar.lamaran.index') }}"
           class="kk-link {{ request()->routeIs('pelamar.lamaran.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-check-fill"></i>
            <span>Lamaran Saya</span>
        </a>

        <a href="{{ route('pelamar.profil.index') }}"
           class="kk-link {{ request()->routeIs('pelamar.profil.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>Profil Saya</span>
        </a>

    @endif

    <div class="kk-user">

        <div class="kk-user-info">
            <div class="kk-user-icon">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>
                <div class="kk-user-name">{{ $nama }}</div>
                <div class="kk-user-role">{{ $role }}</div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="kk-logout">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar dari Akun</span>
            </button>
        </form>

    </div>

</aside>

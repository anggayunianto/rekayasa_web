@extends('layouts.app')

@php
    $user = auth()->user();
    $role = $user->role ?? 'pelamar';

    $roleLabel = [
        'admin' => 'Administrator',
        'perusahaan' => 'Perusahaan',
        'pelamar' => 'Pelamar',
    ][$role] ?? 'Pengguna';
@endphp

@section('title', 'Dashboard | KarirKampus')
@section('page-heading', 'Dashboard')
@section('page-subtitle', 'Pusat informasi dan aktivitas KarirKampus')

@push('styles')
<style>
    .welcome-card {
        background: linear-gradient(120deg, #14284f, #176b91);
        color: white;
        border-radius: 18px;
        padding: 32px;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(20,40,79,.10);
    }

    .stat-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 23px;
        height: 100%;
        box-shadow: 0 5px 20px rgba(20,40,79,.04);
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(20,40,79,.08);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: #e8f6fa;
        color: #1685a4;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 18px;
    }

    .dashboard-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #edf0f5;
        margin-top: 25px;
        box-shadow: 0 5px 20px rgba(20,40,79,.03);
    }

    .dashboard-muted {
        color: #8792a5;
    }

    .quick-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        color: #263247;
        text-decoration: none;
        transition: .2s;
        height: 100%;
    }

    .quick-link:hover {
        border-color: #1685a4;
        background: #f5fbfd;
        color: #1685a4;
        transform: translateY(-2px);
    }

    .account-item {
        padding: 15px;
        border-radius: 12px;
        background: #f8fafc;
        height: 100%;
    }

    @media(max-width: 576px) {
        .welcome-card {
            padding: 23px;
        }

        .welcome-card h2 {
            font-size: 23px;
        }

        .dashboard-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

    {{-- WELCOME --}}
    <section class="welcome-card">
        <div class="small mb-2" style="color:#a9e8f0;">
            SELAMAT DATANG DI KARIRKAMPUS
        </div>

        <h2 class="fw-bold mb-2">
            Halo, {{ $user->name }}!
        </h2>

        <p class="mb-0" style="color:#d5e8f2;">
            @if($role === 'admin')
                Kelola platform KarirKampus, pantau data pengguna, lowongan,
                bidang pekerjaan, dan aktivitas lamaran.
            @elseif($role === 'perusahaan')
                Temukan kandidat terbaik dan kelola informasi lowongan
                pekerjaan perusahaan Anda.
            @else
                Temukan peluang karier dan magang yang sesuai dengan minat
                serta kemampuan Anda.
            @endif
        </p>
    </section>

    {{-- STATISTIK --}}
    <div class="row g-3">

        @if($role === 'admin')

            <div class="col-xl-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-building"></i></div>
                    <div class="dashboard-muted small">Total Perusahaan</div>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Perusahaan::count() }}</h3>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-briefcase"></i></div>
                    <div class="dashboard-muted small">Total Lowongan</div>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Lowongan::count() }}</h3>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                    <div class="dashboard-muted small">Total Pelamar</div>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Pelamar::count() }}</h3>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-file-earmark-check"></i></div>
                    <div class="dashboard-muted small">Total Lamaran</div>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Lamaran::count() }}</h3>
                </div>
            </div>

        @elseif($role === 'perusahaan')

            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-briefcase"></i></div>
                    <div class="dashboard-muted small">Lowongan Perusahaan</div>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Lowongan::where('perusahaan_id', $user->perusahaan?->id)->count() }}
                    </h3>
                </div>
            </div>

            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-person-check"></i></div>
                    <div class="dashboard-muted small">Lamaran Masuk</div>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Lamaran::whereHas('lowongan', fn($q) => $q->where('perusahaan_id', $user->perusahaan?->id))->count() }}
                    </h3>
                </div>
            </div>

        @else

            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-briefcase"></i></div>
                    <div class="dashboard-muted small">Lowongan Tersedia</div>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Lowongan::where('status', 'aktif')->whereDate('tanggal_ditutup', '>=', now())->count() }}
                    </h3>
                </div>
            </div>

            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-file-earmark-check"></i></div>
                    <div class="dashboard-muted small">Lamaran Saya</div>
                    <h3 class="fw-bold mb-0">
                        {{ \App\Models\Lamaran::where('pelamar_id', $user->pelamar?->id)->count() }}
                    </h3>
                </div>
            </div>

        @endif
    </div>

    {{-- AKSES CEPAT --}}
    <section class="dashboard-card">
        <h5 class="fw-bold mb-2">Akses Cepat</h5>
        <p class="dashboard-muted small mb-4">
            Pilih menu berikut untuk melanjutkan aktivitas Anda.
        </p>

        <div class="row g-3">

            @if($role === 'admin')

                <div class="col-md-6">
                    <a href="{{ route('lowongan.index') }}" class="quick-link">
                        <span><i class="bi bi-briefcase me-2"></i>Kelola Lowongan</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('bidang.index') }}" class="quick-link">
                        <span><i class="bi bi-diagram-3 me-2"></i>Kelola Bidang</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('lamaran.index') }}" class="quick-link">
                        <span><i class="bi bi-people me-2"></i>Data Lamaran</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('admin.users.index') }}" class="quick-link">
                        <span><i class="bi bi-person-gear me-2"></i>Manajemen Pengguna</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            @elseif($role === 'perusahaan')

                <div class="col-md-6">
                    <a href="{{ route('lowongan.index') }}" class="quick-link">
                        <span><i class="bi bi-briefcase me-2"></i>Kelola Lowongan</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('lamaran.index') }}" class="quick-link">
                        <span><i class="bi bi-person-lines-fill me-2"></i>Lihat Pelamar Masuk</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            @else

                <div class="col-md-6">
                    <a href="{{ route('pelamar.lowongan.index') }}" class="quick-link">
                        <span><i class="bi bi-search me-2"></i>Cari Lowongan</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('pelamar.lamaran.index') }}" class="quick-link">
                        <span><i class="bi bi-file-earmark-text me-2"></i>Lamaran Saya</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="{{ route('pelamar.profil.index') }}" class="quick-link">
                        <span><i class="bi bi-person-circle me-2"></i>Profil Saya</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            @endif

        </div>
    </section>

    {{-- INFORMASI AKUN --}}
    <section class="dashboard-card">
        <h5 class="fw-bold mb-2">Informasi Akun</h5>
        <p class="dashboard-muted small mb-4">
            Ringkasan identitas akun yang sedang digunakan.
        </p>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="account-item">
                    <div class="dashboard-muted small">Nama Pengguna</div>
                    <div class="fw-semibold">{{ $user->name }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="account-item">
                    <div class="dashboard-muted small">Email</div>
                    <div class="fw-semibold">{{ $user->email }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="account-item">
                    <div class="dashboard-muted small">Jenis Akun</div>
                    <div class="fw-semibold">{{ $roleLabel }}</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="account-item">
                    <div class="dashboard-muted small">Status Akun</div>
                    <span class="badge text-bg-success">Aktif</span>
                </div>
            </div>
        </div>
    </section>

    <div class="text-center dashboard-muted small mt-4">
        &copy; {{ date('Y') }} KarirKampus. Sistem Informasi Lowongan Kerja dan Magang.
    </div>

@endsection

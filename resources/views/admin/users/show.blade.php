@extends('layouts.app')

@section('title', 'Detail Pengguna | KarirKampus')
@section('page-heading', 'Detail Pengguna')
@section('page-subtitle', 'Informasi lengkap akun pengguna KarirKampus.')

@push('styles')
<style>
    .user-detail-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(20, 40, 79, .04);
        margin-bottom: 22px;
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        flex-shrink: 0;
        border-radius: 20px;
        background: #e8f6fa;
        color: #1685a4;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 30px;
        font-weight: 800;
    }

    .info-label {
        font-size: 12px;
        color: #8190a8;
        margin-bottom: 6px;
    }

    .info-value {
        font-weight: 600;
        color: #17233c;
        overflow-wrap: anywhere;
    }

    .info-item {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0f5;
    }

    .detail-heading {
        font-size: 17px;
        font-weight: 800;
        color: #17233c;
        margin-bottom: 12px;
    }

    .btn-back-user {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        color: #475569;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .btn-back-user:hover {
        background: #f1f5f9;
        color: #17233c;
    }
</style>
@endpush

@section('content')

<a href="{{ route('admin.users.index') }}" class="btn-back-user">
    <i class="bi bi-arrow-left"></i>
    Kembali ke daftar pengguna
</a>

{{-- IDENTITAS PENGGUNA --}}
<div class="user-detail-card">
    <div class="d-flex align-items-center gap-3 flex-wrap">

        <div class="profile-avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <div>
            <h4 class="fw-bold mb-1">{{ $user->name }}</h4>

            <div class="text-secondary">
                {{ $user->email }}
            </div>

            <div class="mt-2">
                @if($user->role === 'admin')
                    <span class="badge text-bg-dark">Administrator</span>
                @elseif($user->role === 'perusahaan')
                    <span class="badge text-bg-primary">Perusahaan</span>
                @else
                    <span class="badge text-bg-info">Pelamar</span>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- INFORMASI AKUN --}}
<div class="user-detail-card">

    <h5 class="detail-heading">
        <i class="bi bi-person-vcard me-2 text-primary"></i>
        Informasi Akun
    </h5>

    <div class="row">

        <div class="col-md-6 info-item">
            <div class="info-label">ID Pengguna</div>
            <div class="info-value">{{ $user->id }}</div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Nama Pengguna</div>
            <div class="info-value">{{ $user->name }}</div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Email</div>
            <div class="info-value">{{ $user->email }}</div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Jenis Akun</div>
            <div class="info-value">{{ ucfirst($user->role) }}</div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Tanggal Terdaftar</div>
            <div class="info-value">
                {{ $user->created_at?->format('d F Y, H:i') ?? '-' }}
            </div>
        </div>

    </div>
</div>

{{-- INFORMASI PERUSAHAAN --}}
@if($user->role === 'perusahaan' && $user->perusahaan)

<div class="user-detail-card">

    <h5 class="detail-heading">
        <i class="bi bi-building me-2 text-primary"></i>
        Informasi Perusahaan
    </h5>

    <div class="row">

        <div class="col-md-6 info-item">
            <div class="info-label">Nama Perusahaan</div>
            <div class="info-value">
                {{ $user->perusahaan->nama_perusahaan ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Email Perusahaan</div>
            <div class="info-value">
                {{ $user->perusahaan->email ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Nomor Telepon</div>
            <div class="info-value">
                {{ $user->perusahaan->telepon ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Alamat</div>
            <div class="info-value">
                {{ $user->perusahaan->alamat ?? '-' }}
            </div>
        </div>

    </div>
</div>

@endif

{{-- INFORMASI PELAMAR --}}
@if($user->role === 'pelamar' && $user->pelamar)

<div class="user-detail-card">

    <h5 class="detail-heading">
        <i class="bi bi-person-badge me-2 text-primary"></i>
        Informasi Pelamar
    </h5>

    <div class="row">

        <div class="col-md-6 info-item">
            <div class="info-label">Nama Lengkap</div>
            <div class="info-value">
                {{ $user->pelamar->nama_lengkap ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Email Pelamar</div>
            <div class="info-value">
                {{ $user->pelamar->email ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Nomor Telepon</div>
            <div class="info-value">
                {{ $user->pelamar->telepon ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Tanggal Lahir</div>
            <div class="info-value">
                {{ $user->pelamar->tanggal_lahir?->format('d F Y') ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Pendidikan Terakhir</div>
            <div class="info-value">
                {{ $user->pelamar->pendidikan_terakhir ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 info-item">
            <div class="info-label">Jurusan</div>
            <div class="info-value">
                {{ $user->pelamar->jurusan ?? '-' }}
            </div>
        </div>

        <div class="col-12 info-item">
            <div class="info-label">Alamat</div>
            <div class="info-value">
                {{ $user->pelamar->alamat ?? '-' }}
            </div>
        </div>

    </div>
</div>

@endif

<div class="text-center text-secondary small mt-4">
    &copy; {{ date('Y') }} KarirKampus
</div>

@endsection
```
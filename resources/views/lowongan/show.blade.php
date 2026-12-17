@extends('layouts.app')

@section('title', 'Detail Lowongan | KarirKampus')
@section('page-heading', 'Detail Lowongan')
@section('page-subtitle', 'Informasi lengkap pekerjaan dan perusahaan.')

@push('styles')
<style>
    .detail-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 5px 20px rgba(20, 40, 79, .04);
        margin-bottom: 22px;
    }

    .detail-title {
        font-size: 17px;
        font-weight: 800;
        color: #17233c;
        margin-bottom: 22px;
    }

    .info-label {
        color: #8190a8;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .info-value {
        font-weight: 600;
        color: #17233c;
        overflow-wrap: anywhere;
    }

    .info-box {
        padding: 15px;
        background: #f8fafc;
        border-radius: 10px;
        height: 100%;
    }

    .job-title {
        font-size: 25px;
        font-weight: 800;
        color: #17233c;
    }

    .job-company {
        color: #718096;
        font-size: 14px;
    }

    .job-description {
        white-space: pre-line;
        line-height: 1.8;
        color: #475569;
        font-size: 14px;
    }

    .btn-edit-job {
        background: #1769aa;
        color: #fff;
        padding: 10px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-edit-job:hover {
        background: #12558b;
        color: #fff;
    }

    .table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        padding: 14px;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 14px;
        font-size: 13px;
        color: #475569;
    }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <a href="{{ route('lowongan.index') }}"
       class="text-decoration-none text-secondary small">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Data Lowongan
    </a>

    <a href="{{ route('lowongan.edit', $lowongan) }}"
       class="btn-edit-job">
        <i class="bi bi-pencil-square me-1"></i>
        Edit Lowongan
    </a>

</div>

{{-- INFORMASI UTAMA --}}
<div class="detail-card">

    <div class="d-flex flex-wrap justify-content-between gap-3">

        <div>
            <span class="badge bg-primary-subtle text-primary mb-3">
                {{ $lowongan->bidang->nama_bidang ?? 'Tanpa Bidang' }}
            </span>

            <h3 class="job-title">
                {{ $lowongan->judul_lowongan }}
            </h3>

            <p class="job-company mb-0">
                <i class="bi bi-building me-1"></i>
                {{ $lowongan->perusahaan->nama_perusahaan ?? '-' }}
            </p>
        </div>

        <div>
            @if($lowongan->status === 'aktif')
                <span class="badge bg-success px-3 py-2">Aktif</span>
            @elseif($lowongan->status === 'nonaktif')
                <span class="badge bg-warning text-dark px-3 py-2">Nonaktif</span>
            @else
                <span class="badge bg-secondary px-3 py-2">Ditutup</span>
            @endif
        </div>

    </div>

    <hr class="my-4">

    {{-- RINGKASAN LOWONGAN --}}
    <div class="row g-3">

        <div class="col-md-4">
            <div class="info-box">
                <div class="info-label">Lokasi Pekerjaan</div>
                <div class="info-value">
                    <i class="bi bi-geo-alt text-primary me-1"></i>
                    {{ $lowongan->lokasi }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box">
                <div class="info-label">Jenis Pekerjaan</div>
                <div class="info-value">
                    <i class="bi bi-clock text-primary me-1"></i>
                    {{ $lowongan->jenis_pekerjaan }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box">
                <div class="info-label">Kisaran Gaji</div>
                <div class="info-value">
                    {{ $lowongan->gaji ? 'Rp ' . number_format($lowongan->gaji, 0, ',', '.') : 'Tidak dicantumkan' }}
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-box">
                <div class="info-label">Tanggal Dibuka</div>
                <div class="info-value">
                    {{ \Carbon\Carbon::parse($lowongan->tanggal_dibuka)->format('d F Y') }}
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-box">
                <div class="info-label">Batas Pendaftaran</div>
                <div class="info-value">
                    {{ \Carbon\Carbon::parse($lowongan->tanggal_ditutup)->format('d F Y') }}
                </div>
            </div>
        </div>

    </div>

    <hr class="my-4">

    <h5 class="detail-title">
        <i class="bi bi-file-text text-primary me-2"></i>
        Deskripsi Pekerjaan
    </h5>

    <div class="job-description">{{ $lowongan->deskripsi }}</div>

</div>

{{-- DAFTAR PELAMAR --}}
<div class="detail-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

        <h5 class="detail-title mb-0">
            <i class="bi bi-people text-primary me-2"></i>
            Daftar Pelamar
        </h5>

        <span class="badge bg-primary-subtle text-primary">
            {{ $lowongan->lamarans->count() }} Pelamar
        </span>

    </div>

    @if($lowongan->lamarans->count() > 0)

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>Nama Pelamar</th>
                        <th>Email</th>
                        <th>Tanggal Melamar</th>
                        <th>Status Lamaran</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($lowongan->lamarans as $lamaran)
                        <tr>
                            <td class="fw-semibold">
                                {{ $lamaran->pelamar->nama_lengkap ?? '-' }}
                            </td>

                            <td>
                                {{ $lamaran->pelamar->email ?? '-' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($lamaran->tanggal_lamaran)->format('d/m/Y') }}
                            </td>

                            <td>
                                @if($lamaran->status === 'diterima')
                                    <span class="badge bg-success">Diterima</span>
                                @elseif($lamaran->status === 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @elseif($lamaran->status === 'diproses')
                                    <span class="badge bg-primary">Diproses</span>
                                @else
                                    <span class="badge bg-info text-dark">
                                        {{ ucfirst($lamaran->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @else

        <div class="text-center py-5 bg-light rounded-3">
            <i class="bi bi-inbox fs-1 text-secondary"></i>
            <p class="text-muted mt-2 mb-0">
                Belum ada pelamar untuk lowongan ini.
            </p>
        </div>

    @endif

</div>

@endsection

@extends('layouts.app')

@section('title', 'Detail Bidang | KarirKampus')
@section('page-heading', 'Detail Bidang')
@section('page-subtitle', 'Informasi kategori bidang pekerjaan dan lowongan terkait.')

@push('styles')
<style>
    .detail-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(20,40,79,.05);
    }

    .icon-box {
        width: 65px;
        height: 65px;
        border-radius: 16px;
        background: #eaf2ff;
        color: #245080;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        flex-shrink: 0;
    }

    .info-label {
        color: #8490a3;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .info-value {
        color: #17233c;
        font-weight: 600;
    }

    .btn-primary {
        background: #17365f;
        border-color: #17365f;
        border-radius: 10px;
        padding: 10px 18px;
    }

    .btn-primary:hover {
        background: #245080;
        border-color: #245080;
    }

    .table thead th {
        background: #f5f7fb;
        color: #596579;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .table td {
        padding-top: 14px;
        padding-bottom: 14px;
    }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <a href="{{ route('bidang.index') }}" class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Data Bidang
    </a>

    <a href="{{ route('bidang.edit', $bidang) }}" class="btn btn-primary">
        <i class="bi bi-pencil-square me-2"></i>
        Edit Bidang
    </a>
</div>

<div class="detail-card mb-4">
    <div class="card-body p-4">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="icon-box">
                <i class="bi bi-grid-1x2-fill"></i>
            </div>

            <div>
                <h4 class="fw-bold mb-2">{{ $bidang->nama_bidang }}</h4>
                <span class="badge bg-success-subtle text-success">
                    <i class="bi bi-check-circle me-1"></i>
                    Data Terdaftar
                </span>
            </div>
        </div>

        <hr class="my-4">

        <div class="row g-4">
            <div class="col-md-6">
                <div class="info-label">Nama Bidang</div>
                <div class="info-value">{{ $bidang->nama_bidang }}</div>
            </div>

            <div class="col-md-6">
                <div class="info-label">Jumlah Lowongan</div>
                <div class="info-value">
                    {{ $bidang->lowongans->count() }} Lowongan
                </div>
            </div>

            <div class="col-12">
                <div class="info-label">Deskripsi Bidang</div>
                <p class="mb-0">
                    {{ $bidang->deskripsi ?: 'Belum ada deskripsi.' }}
                </p>
            </div>
        </div>

    </div>
</div>

<div class="detail-card">
    <div class="card-body p-4">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Lowongan pada Bidang Ini</h5>
            <p class="text-secondary small mb-0">
                Daftar lowongan pekerjaan yang menggunakan kategori bidang ini.
            </p>
        </div>

        @if($bidang->lowongans->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Judul Lowongan</th>
                            <th>Perusahaan</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($bidang->lowongans as $lowongan)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $lowongan->judul_lowongan }}
                                </td>

                                <td>
                                    {{ $lowongan->perusahaan->nama_perusahaan ?? '-' }}
                                </td>

                                <td>
                                    <i class="bi bi-geo-alt text-secondary me-1"></i>
                                    {{ $lowongan->lokasi }}
                                </td>

                                <td>
                                    @if($lowongan->status === 'aktif')
                                        <span class="badge bg-success-subtle text-success">
                                            {{ ucfirst($lowongan->status) }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            {{ ucfirst($lowongan->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else

            <div class="text-center bg-light rounded-4 py-5">
                <i class="bi bi-inbox fs-1 text-secondary"></i>
                <p class="text-muted mb-0 mt-2">
                    Belum ada lowongan pada bidang ini.
                </p>
            </div>

        @endif

    </div>
</div>

@endsection

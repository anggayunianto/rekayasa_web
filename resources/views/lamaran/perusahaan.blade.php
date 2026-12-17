@extends('layouts.app')

@section('title', 'Lamaran Masuk | KarirKampus')
@section('page-heading', 'Lamaran Masuk')
@section('page-subtitle', 'Kelola dan pantau pelamar yang mendaftar pada lowongan pekerjaan.')

@push('styles')
<style>
    .stat-card {
        border: 0;
        border-radius: 16px;
        background: #fff;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 21px;
    }

    .content-card {
        border: 0;
        border-radius: 16px;
    }

    .table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        padding: 15px 12px;
    }

    .table tbody td {
        padding: 16px 12px;
        font-size: 13px;
    }

    .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .btn {
        border-radius: 9px;
    }
</style>
@endpush

@section('content')

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <small class="text-muted">Total Lamaran</small>
                        <h3 class="fw-bold mb-0">{{ $lamarans->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <small class="text-muted">Menunggu</small>
                        <h3 class="fw-bold mb-0">
                            {{ $lamarans->getCollection()->where('status', 'menunggu')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <small class="text-muted">Diterima</small>
                        <h3 class="fw-bold mb-0">
                            {{ $lamarans->getCollection()->where('status', 'diterima')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Lamaran --}}
    <div class="card content-card shadow-sm">
        <div class="card-body p-3">

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h6 class="fw-bold mb-1">Daftar Pelamar</h6>
                    <small class="text-muted">Informasi pelamar yang telah mengirimkan lamaran.</small>
                </div>

                <span class="badge bg-primary-subtle text-primary">
                    {{ $lamarans->total() }} Lamaran
                </span>
            </div>

            @if($lamarans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NAMA PELAMAR</th>
                                <th>POSISI</th>
                                <th>TANGGAL MELAMAR</th>
                                <th>STATUS</th>
                                <th>CV</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($lamarans as $index => $lamaran)
                                <tr>
                                    <td>{{ $lamarans->firstItem() + $index }}</td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $lamaran->pelamar->nama_lengkap ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $lamaran->lowongan->judul_lowongan ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $lamaran->tanggal_lamaran
                                            ? \Carbon\Carbon::parse($lamaran->tanggal_lamaran)->format('d/m/Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        @php
                                            $warna = [
                                                'menunggu' => 'warning',
                                                'diproses' => 'info',
                                                'diterima' => 'success',
                                                'ditolak' => 'danger'
                                            ];
                                        @endphp

                                        <span class="badge text-bg-{{ $warna[$lamaran->status] ?? 'secondary' }}">
                                            {{ ucfirst($lamaran->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($lamaran->cv_path)
                                            <a href="{{ route('lamaran.cv', $lamaran->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download me-1"></i> Unduh
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('lamaran.edit', $lamaran->id) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Kelola
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $lamarans->links() }}
                </div>

            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                    <h5 class="fw-bold mt-3">Belum Ada Lamaran Masuk</h5>
                    <p class="text-secondary mb-0">
                        Lamaran dari pelamar akan muncul di halaman ini.
                    </p>
                </div>
            @endif

        </div>
    </div>

    <div class="text-center text-muted mt-4 small">
        &copy; {{ date('Y') }} KarirKampus. Portal Lowongan Kerja dan Magang.
    </div>

@endsection

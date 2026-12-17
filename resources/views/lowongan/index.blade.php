@extends('layouts.app')

@section('title', 'Data Lowongan | KarirKampus')
@section('page-heading', 'Data Lowongan Kerja')
@section('page-subtitle', 'Kelola informasi lowongan pekerjaan dan magang.')

@section('page-actions')
    <a href="{{ route('lowongan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Lowongan
    </a>
@endsection

@push('styles')
<style>
    .stat-card {
        border: 0;
        border-radius: 16px;
        background: #fff;
        transition: .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .content-card {
        border: 0;
        border-radius: 16px;
        background: #fff;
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

    .form-control,
    .form-select {
        border-color: #e2e8f0;
        border-radius: 9px;
        padding: 10px 12px;
        font-size: 13px;
    }

    .btn {
        border-radius: 9px;
    }

    .pagination {
        margin-bottom: 0;
    }
</style>
@endpush

@section('content')

    {{-- Ringkasan Data --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <div>
                        <small class="text-muted">Total Lowongan Ditampilkan</small>
                        <h3 class="fw-bold mb-0">{{ $lowongans->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <small class="text-muted">Halaman Saat Ini</small>
                        <h3 class="fw-bold mb-0">{{ $lowongans->currentPage() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-grid"></i>
                    </div>
                    <div>
                        <small class="text-muted">Jumlah Bidang</small>
                        <h3 class="fw-bold mb-0">{{ $bidangs->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Filter dan Pencarian --}}
    <div class="card content-card shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('lowongan.index') }}" method="GET">
                <div class="row g-2">

                    <div class="col-md-5">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari judul lowongan..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="bidang_id" class="form-select">
                            <option value="">Semua Bidang</option>
                            @foreach($bidangs as $bidang)
                                <option
                                    value="{{ $bidang->id }}"
                                    @selected(request('bidang_id') == $bidang->id)>
                                    {{ $bidang->nama_bidang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="aktif" @selected(request('status') == 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(request('status') == 'nonaktif')>Nonaktif</option>
                            <option value="ditutup" @selected(request('status') == 'ditutup')>Ditutup</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="{{ route('lowongan.index') }}"
                           class="btn btn-light border"
                           title="Reset pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Lowongan --}}
    <div class="card content-card shadow-sm">
        <div class="card-body p-3">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-1">Daftar Lowongan</h6>
                    <small class="text-muted">Informasi lowongan pekerjaan yang tersedia.</small>
                </div>
                <span class="badge bg-primary-subtle text-primary">
                    {{ $lowongans->total() }} Data
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>POSISI</th>
                            <th>PERUSAHAAN</th>
                            <th>BIDANG</th>
                            <th>LOKASI</th>
                            <th>STATUS</th>
                            <th>BATAS LAMAR</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($lowongans as $index => $lowongan)
                            <tr>
                                <td>
                                    {{ $lowongans->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $lowongan->judul_lowongan }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $lowongan->jenis_pekerjaan }}
                                    </small>
                                </td>

                                <td>
                                    {{ $lowongan->perusahaan->nama_perusahaan ?? '-' }}
                                </td>

                                <td>
                                    {{ $lowongan->bidang->nama_bidang ?? '-' }}
                                </td>

                                <td>{{ $lowongan->lokasi }}</td>

                                <td>
                                    @if($lowongan->status === 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @elseif($lowongan->status === 'nonaktif')
                                        <span class="badge bg-warning text-dark">Nonaktif</span>
                                    @else
                                        <span class="badge bg-secondary">Ditutup</span>
                                    @endif
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($lowongan->tanggal_ditutup)->format('d/m/Y') }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a
                                            href="{{ route('lowongan.show', $lowongan) }}"
                                            class="btn btn-sm btn-outline-info"
                                            title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a
                                            href="{{ route('lowongan.edit', $lowongan) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form
                                            action="{{ route('lowongan.destroy', $lowongan) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                                    <h6 class="mt-3 fw-bold">Belum Ada Data Lowongan</h6>
                                    <p class="text-muted mb-0">
                                        Silakan tambahkan lowongan pekerjaan pertama.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $lowongans->links() }}
            </div>

        </div>
    </div>

    <div class="text-center text-muted mt-4 small">
        &copy; {{ date('Y') }} KarirKampus. Portal Lowongan Kerja dan Magang.
    </div>

@endsection

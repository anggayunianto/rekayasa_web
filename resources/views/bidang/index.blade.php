@extends('layouts.app')

@section('title', 'Data Bidang | KarirKampus')
@section('page-heading', 'Data Bidang Pekerjaan')
@section('page-subtitle', 'Kelola kategori bidang pekerjaan dan magang.')

@section('page-actions')
    <a href="{{ route('bidang.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Bidang
    </a>
@endsection

@push('styles')
<style>
    .stat-card {
        background: #fff;
        border: 0;
        border-radius: 16px;
    }

    .content-card {
        background: #fff;
        border: 0;
        border-radius: 16px;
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

    .field-icon {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e8f6fa;
        color: #1685a4;
        border-radius: 12px;
        margin-right: 10px;
    }

    .table thead th {
        color: #64748b;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 15px 12px;
        background: #f8fafc;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 16px 12px;
        vertical-align: middle;
        font-size: 13px;
    }

    .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .form-control {
        border-color: #e2e8f0;
        border-radius: 9px;
        padding: 10px 12px;
        font-size: 13px;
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
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <div>
                        <small class="text-muted">Total Bidang</small>
                        <h3 class="fw-bold mb-0">{{ $bidangs->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card stat-card shadow-sm p-3 h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <div>
                        <small class="text-muted">Informasi</small>
                        <div class="fw-semibold">
                            Gunakan kategori bidang untuk mengelompokkan lowongan pekerjaan.
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Daftar Bidang --}}
    <div class="card content-card shadow-sm">
        <div class="card-body p-3">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h6 class="fw-bold mb-1">Daftar Kategori Bidang</h6>
                    <small class="text-muted">
                        Daftar kategori yang tersedia pada sistem.
                    </small>
                </div>

                <form action="{{ route('bidang.index') }}"
                      method="GET"
                      class="d-flex gap-2">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari bidang..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>

                    @if(request('search'))
                        <a href="{{ route('bidang.index') }}"
                           class="btn btn-light border"
                           title="Reset pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="7%">NO.</th>
                            <th>NAMA BIDANG</th>
                            <th>DESKRIPSI</th>
                            <th>JUMLAH LOWONGAN</th>
                            <th width="22%">AKSI</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bidangs as $index => $bidang)
                            <tr>
                                <td>
                                    {{ $bidangs->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="field-icon">
                                        <i class="bi bi-diagram-3"></i>
                                    </span>
                                    <strong>{{ $bidang->nama_bidang }}</strong>
                                </td>

                                <td>
                                    {{ $bidang->deskripsi ?: 'Belum ada deskripsi' }}
                                </td>

                                <td>
                                    <span class="badge bg-info-subtle text-info">
                                        {{ $bidang->lowongans_count }} Lowongan
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('bidang.show', $bidang) }}"
                                           class="btn btn-sm btn-outline-info"
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('bidang.edit', $bidang) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('bidang.destroy', $bidang) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus bidang ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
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
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                                    <h6 class="fw-bold mt-3">Belum Ada Data Bidang</h6>
                                    <p class="text-secondary small">
                                        Tambahkan kategori bidang pekerjaan pertama.
                                    </p>

                                    <a href="{{ route('bidang.create') }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg me-1"></i>
                                        Tambah Bidang
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $bidangs->links() }}
            </div>

        </div>
    </div>

    <div class="text-center text-muted small mt-4">
        &copy; {{ date('Y') }} KarirKampus. All Rights Reserved.
    </div>

@endsection

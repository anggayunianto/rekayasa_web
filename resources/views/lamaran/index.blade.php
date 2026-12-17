@extends('layouts.app')

@section('title', 'Lamaran Saya')
@section('page-heading', 'Lamaran Saya')
@section('page-subtitle', 'Pantau riwayat dan status lamaran pekerjaan kamu.')

@push('styles')
<style>
    .lamaran-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(0,0,0,.03);
    }

    .lamaran-table thead th {
        background: #eef3f9;
        color: #243b5a;
        white-space: nowrap;
        font-size: 13px;
        padding: 15px;
    }

    .lamaran-table tbody td {
        padding: 15px;
        font-size: 13px;
        vertical-align: middle;
    }

    .lamaran-empty {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 16px;
        padding: 55px 25px;
    }

    .lamaran-muted {
        color: #78869c;
    }
</style>
@endpush

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($lamarans->count() > 0)

        <div class="lamaran-card">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">Riwayat Lamaran</h5>
                        <small class="lamaran-muted">
                            Daftar pekerjaan yang sudah kamu lamar.
                        </small>
                    </div>

                    <a href="{{ route('pelamar.lowongan.index') }}"
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-search me-1"></i>
                        Cari Lowongan
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle lamaran-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Posisi</th>
                                <th>Perusahaan</th>
                                <th>Tanggal Melamar</th>
                                <th>Status</th>
                                <th>CV</th>
                                <th>Detail</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($lamarans as $index => $lamaran)
                                <tr>
                                    <td>
                                        {{ $lamarans->firstItem() + $index }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $lamaran->lowongan->judul_lowongan ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $lamaran->lowongan->perusahaan->nama_perusahaan ?? '-' }}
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
                                            <a href="{{ route('pelamar.lamaran.cv', $lamaran->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-file-earmark-pdf me-1"></i>
                                                Lihat CV
                                            </a>
                                        @else
                                            <span class="lamaran-muted">-</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('pelamar.lamaran.show', $lamaran->id) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye me-1"></i>
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $lamarans->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>

    @else

        <div class="lamaran-empty text-center">
            <i class="bi bi-file-earmark-text display-3 lamaran-muted"></i>

            <h5 class="fw-bold mt-3">Belum Ada Lamaran</h5>

            <p class="lamaran-muted mb-4">
                Kamu belum mengirim lamaran pekerjaan.
            </p>

            <a href="{{ route('pelamar.lowongan.index') }}"
               class="btn btn-primary">
                <i class="bi bi-search me-1"></i>
                Cari Lowongan
            </a>
        </div>

    @endif

@endsection

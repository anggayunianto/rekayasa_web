@extends('layouts.app')

@section('title', 'Cari Lowongan')
@section('page-heading', 'Lowongan Pekerjaan')
@section('page-subtitle', 'Temukan peluang karir dan magang terbaik untuk masa depanmu.')

@push('styles')
<style>
    .job-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 16px;
        padding: 24px;
        height: 100%;
        transition: .2s;
    }

    .job-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(20, 40, 70, .08);
    }

    .job-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #e8f8f5;
        color: #0b9e89;
        font-size: 22px;
    }

    .job-muted {
        color: #78869c;
    }

    .kk-job-btn {
        background: #126b9a;
        border-color: #126b9a;
        color: white;
        border-radius: 9px;
        padding: 10px 18px;
    }

    .kk-job-btn:hover {
        background: #0d5278;
        border-color: #0d5278;
        color: white;
    }
</style>
@endpush

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <h4 class="fw-bold">Temukan Pekerjaanmu</h4>
        <p class="job-muted">
            Jelajahi kesempatan kerja dan magang dari berbagai perusahaan.
        </p>
    </div>

    <div class="row g-4">

        @forelse($lowongans as $lowongan)

            <div class="col-lg-6 col-xl-4">
                <div class="job-card">

                    <div class="d-flex justify-content-between mb-3">
                        <div class="job-icon">
                            <i class="bi bi-building"></i>
                        </div>

                        <span class="badge bg-success-subtle text-success align-self-start">
                            {{ ucfirst($lowongan->status) }}
                        </span>
                    </div>

                    <h5 class="fw-bold">
                        {{ $lowongan->judul_lowongan }}
                    </h5>

                    <p class="job-muted mb-3">
                        {{ $lowongan->perusahaan->nama_perusahaan ?? 'Perusahaan' }}
                    </p>

                    <div class="small job-muted mb-2">
                        <i class="bi bi-geo-alt me-2"></i>
                        {{ $lowongan->lokasi }}
                    </div>

                    <div class="small job-muted mb-2">
                        <i class="bi bi-diagram-3 me-2"></i>
                        {{ $lowongan->bidang->nama_bidang ?? '-' }}
                    </div>

                    <div class="small job-muted mb-2">
                        <i class="bi bi-clock me-2"></i>
                        {{ $lowongan->jenis_pekerjaan }}
                    </div>

                    <div class="small job-muted mb-3">
                        <i class="bi bi-calendar-event me-2"></i>
                        Batas akhir:
                        {{ \Carbon\Carbon::parse($lowongan->tanggal_ditutup)->format('d M Y') }}
                    </div>

                    <hr>

                    <a href="{{ route('lamaran.create', $lowongan->id) }}"
                       class="btn kk-job-btn w-100">
                        Lamar Sekarang
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="bg-white rounded-4 p-5 text-center">
                    <i class="bi bi-briefcase display-4 job-muted"></i>

                    <h5 class="fw-bold mt-3">
                        Belum Ada Lowongan
                    </h5>

                    <p class="job-muted mb-0">
                        Saat ini belum tersedia lowongan pekerjaan yang aktif.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $lowongans->links('pagination::bootstrap-5') }}
    </div>

@endsection

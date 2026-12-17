@extends('layouts.app')

@section('title', 'Tambah Lowongan | KarirKampus')
@section('page-heading', 'Tambah Lowongan Kerja')
@section('page-subtitle', 'Lengkapi informasi lowongan pekerjaan atau magang.')

@push('styles')
<style>
    .form-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(20, 40, 79, .04);
        margin-bottom: 22px;
    }

    .form-card .card-body {
        padding: 28px;
    }

    .form-section-title {
        font-size: 17px;
        font-weight: 800;
        color: #17233c;
        margin-bottom: 24px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        min-height: 44px;
        border-color: #dfe5ee;
        border-radius: 9px;
        font-size: 13px;
    }

    textarea.form-control {
        min-height: 125px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #38bdf8;
        box-shadow: 0 0 0 .2rem rgba(56, 189, 248, .12);
    }

    .btn-save {
        background: #1769aa;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 11px 22px;
        font-weight: 600;
        font-size: 13px;
    }

    .btn-save:hover {
        background: #12558b;
        color: #fff;
    }

    .btn-cancel {
        background: #fff;
        color: #475569;
        border: 1px solid #dfe5ee;
        border-radius: 9px;
        padding: 11px 22px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: #f1f5f9;
        color: #17233c;
    }

    .form-hint {
        color: #8792a5;
        font-size: 12px;
        margin-top: 6px;
    }
</style>
@endpush

@section('content')

<a href="{{ route('lowongan.index') }}"
   class="text-decoration-none text-secondary small d-inline-block mb-3">
    <i class="bi bi-arrow-left me-1"></i>
    Kembali ke Data Lowongan
</a>

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm">
        <strong><i class="bi bi-exclamation-circle me-1"></i>
            Periksa kembali data yang dimasukkan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('lowongan.store') }}" method="POST" novalidate>
    @csrf

    {{-- INFORMASI LOWONGAN --}}
    <div class="form-card">
        <div class="card-body">

            <h5 class="form-section-title">
                <i class="bi bi-info-circle text-primary me-2"></i>
                Informasi Lowongan
            </h5>

            @if(auth()->user()->role === 'admin')
                <div class="mb-3">
                    <label class="form-label">Perusahaan</label>
                    <select name="perusahaan_id" class="form-select" required>
                        <option value="">Pilih Perusahaan</option>
                        @foreach($perusahaans as $perusahaan)
                            <option value="{{ $perusahaan->id }}"
                                @selected(old('perusahaan_id') == $perusahaan->id)>
                                {{ $perusahaan->nama_perusahaan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Judul Lowongan</label>
                <input type="text"
                       name="judul_lowongan"
                       class="form-control"
                       value="{{ old('judul_lowongan') }}"
                       placeholder="Contoh: Staff Administrasi"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Bidang Pekerjaan</label>
                <select name="bidang_id" class="form-select" required>
                    <option value="">Pilih Bidang</option>
                    @foreach($bidangs as $bidang)
                        <option value="{{ $bidang->id }}"
                            @selected(old('bidang_id') == $bidang->id)>
                            {{ $bidang->nama_bidang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lokasi Pekerjaan</label>
                    <input type="text"
                           name="lokasi"
                           class="form-control"
                           value="{{ old('lokasi') }}"
                           placeholder="Contoh: Bekasi, Jawa Barat"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Pekerjaan</label>
                    <select name="jenis_pekerjaan" class="form-select" required>
                        <option value="">Pilih Jenis</option>
                        @foreach(['Full Time', 'Part Time', 'Magang', 'Freelance', 'Kontrak'] as $jenis)
                            <option value="{{ $jenis }}"
                                @selected(old('jenis_pekerjaan') == $jenis)>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label">Kisaran Gaji (Rp)</label>
                <input type="number"
                       name="gaji"
                       class="form-control"
                       value="{{ old('gaji') }}"
                       min="0"
                       placeholder="Contoh: 5000000">
                <div class="form-hint">
                    Boleh dikosongkan jika tidak dicantumkan.
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label">Deskripsi Pekerjaan</label>
                <textarea name="deskripsi"
                          rows="5"
                          class="form-control"
                          placeholder="Jelaskan tanggung jawab, kualifikasi, dan persyaratan pekerjaan..."
                          required>{{ old('deskripsi') }}</textarea>
            </div>

        </div>
    </div>

    {{-- JADWAL DAN STATUS --}}
    <div class="form-card">
        <div class="card-body">

            <h5 class="form-section-title">
                <i class="bi bi-calendar-event text-primary me-2"></i>
                Jadwal dan Status
            </h5>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Tanggal Dibuka</label>
                    <input type="date"
                           name="tanggal_dibuka"
                           class="form-control"
                           value="{{ old('tanggal_dibuka', now()->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Ditutup</label>
                    <input type="date"
                           name="tanggal_ditutup"
                           class="form-control"
                           value="{{ old('tanggal_ditutup') }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status Lowongan</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif"
                            @selected(old('status', 'aktif') == 'aktif')>
                            Aktif
                        </option>
                        <option value="nonaktif"
                            @selected(old('status') == 'nonaktif')>
                            Nonaktif
                        </option>
                        <option value="ditutup"
                            @selected(old('status') == 'ditutup')>
                            Ditutup
                        </option>
                    </select>
                </div>

            </div>
        </div>
    </div>

    {{-- TOMBOL --}}
    <div class="d-flex justify-content-end gap-2 flex-wrap mb-4">
        <a href="{{ route('lowongan.index') }}" class="btn-cancel">
            Batal
        </a>

        <button type="submit" class="btn-save">
            <i class="bi bi-save me-1"></i>
            Simpan Lowongan
        </button>
    </div>

</form>

@endsection

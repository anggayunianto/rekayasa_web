@extends('layouts.app')

@section('title', 'Tambah Bidang | KarirKampus')
@section('page-heading', 'Tambah Data Bidang')
@section('page-subtitle', 'Tambahkan kategori bidang pekerjaan baru.')

@push('styles')
<style>
    .form-card {
        max-width: 850px;
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 8px 30px rgba(20,40,79,.05);
    }

    .icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #e8f6fa;
        color: #1685a4;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .form-control {
        padding: 12px 14px;
        border-radius: 10px;
        border-color: #e0e6ef;
    }

    .form-control:focus {
        border-color: #1685a4;
        box-shadow: 0 0 0 .2rem rgba(22,133,164,.1);
    }

    .btn-primary {
        background: #17365f;
        border-color: #17365f;
        padding: 11px 22px;
        border-radius: 10px;
    }

    .btn-primary:hover {
        background: #245080;
        border-color: #245080;
    }

    .btn-light {
        padding: 11px 22px;
        border-radius: 10px;
    }
</style>
@endpush

@section('content')

<div class="mb-4">
    <a href="{{ route('bidang.index') }}" class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Data Bidang
    </a>
</div>

<div class="form-card">

    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="icon-box">
            <i class="bi bi-diagram-3"></i>
        </div>

        <div>
            <h4 class="fw-bold mb-1">Tambah Data Bidang</h4>
            <p class="text-secondary mb-0 small">
                Masukkan informasi kategori bidang pekerjaan.
            </p>
        </div>
    </div>

    <hr class="mb-4">

    <form action="{{ route('bidang.store') }}" method="POST" novalidate>
        @csrf

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Nama Bidang <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="nama_bidang"
                class="form-control @error('nama_bidang') is-invalid @enderror"
                placeholder="Contoh: Teknologi Informasi"
                value="{{ old('nama_bidang') }}"
                maxlength="100"
            >

            @error('nama_bidang')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="form-text">
                Gunakan nama kategori yang jelas dan mudah dipahami.
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi Bidang</label>

            <textarea
                name="deskripsi"
                class="form-control @error('deskripsi') is-invalid @enderror"
                rows="5"
                maxlength="1000"
                placeholder="Jelaskan bidang pekerjaan ini..."
            >{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="form-text">
                Deskripsi bersifat opsional, maksimal 1.000 karakter.
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('bidang.index') }}" class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-2"></i>
                Simpan Bidang
            </button>
        </div>
    </form>

</div>

@endsection

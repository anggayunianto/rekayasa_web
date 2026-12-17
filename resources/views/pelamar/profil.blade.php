@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-heading', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi pribadi dan pendidikan Anda.')

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(120deg, #14284f, #176b91);
        color: white;
        padding: 30px;
        border-radius: 18px;
        margin-bottom: 25px;
    }

    .profile-icon {
        width: 75px;
        height: 75px;
        background: rgba(255,255,255,.15);
        border-radius: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 35px;
        flex-shrink: 0;
    }

    .form-card {
        background: white;
        border-radius: 16px;
        padding: 28px;
        border: 1px solid #edf0f5;
        box-shadow: 0 5px 20px rgba(20,40,79,.04);
    }

    .form-label {
        font-weight: 600;
        font-size: 14px;
    }

    .form-control {
        padding: 12px 14px;
        border-radius: 10px;
        border-color: #e1e7ef;
    }

    .form-control:focus {
        border-color: #1685a4;
        box-shadow: 0 0 0 .2rem rgba(22,133,164,.12);
    }

    .btn-save {
        background: #176b91;
        color: white;
        padding: 12px 25px;
        border-radius: 10px;
        border: none;
    }

    .btn-save:hover {
        background: #14284f;
        color: white;
    }
</style>
@endpush

@section('content')

    <section class="profile-header">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="profile-icon">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $pelamar->nama_lengkap }}
                </h3>

                <div style="color:#d5e8f2;">
                    {{ $pelamar->email }}
                </div>

                <span class="badge bg-info text-dark mt-2">
                    Akun Pelamar
                </span>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data Anda:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="form-card">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Informasi Pribadi</h5>

            <p class="text-secondary small">
                Pastikan informasi yang Anda masukkan sudah benar.
            </p>
        </div>

        <form action="{{ route('pelamar.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>

                    <input type="text"
                           name="nama_lengkap"
                           class="form-control"
                           value="{{ old('nama_lengkap', $pelamar->nama_lengkap) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $pelamar->email) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon</label>

                    <input type="text"
                           name="telepon"
                           class="form-control"
                           value="{{ old('telepon', $pelamar->telepon) }}"
                           placeholder="Masukkan nomor telepon">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>

                    <input type="date"
                           name="tanggal_lahir"
                           class="form-control"
                           value="{{ old('tanggal_lahir', $pelamar->tanggal_lahir?->format('Y-m-d')) }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>

                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan alamat lengkap">{{ old('alamat', $pelamar->alamat) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Pendidikan Terakhir</label>

                    <select name="pendidikan_terakhir"
                            class="form-select form-control">

                        <option value="">Pilih Pendidikan</option>

                        @foreach(['SMP','SMA/SMK','D1','D2','D3','D4','S1','S2','S3'] as $pendidikan)
                            <option value="{{ $pendidikan }}"
                                {{ old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) == $pendidikan ? 'selected' : '' }}>
                                {{ $pendidikan }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jurusan</label>

                    <input type="text"
                           name="jurusan"
                           class="form-control"
                           value="{{ old('jurusan', $pelamar->jurusan) }}"
                           placeholder="Contoh: Sistem Informasi">
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <a href="{{ route('dashboard') }}"
                   class="btn btn-light border">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-circle me-2"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </section>

    <div class="text-center text-secondary small mt-4">
        &copy; {{ date('Y') }} KarirKampus.
        Sistem Informasi Lowongan Kerja dan Magang.
    </div>

@endsection

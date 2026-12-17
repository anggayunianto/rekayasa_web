@extends('layouts.app')

@section('title', 'Manajemen Pengguna | KarirKampus')
@section('page-heading', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola dan pantau akun pengguna KarirKampus.')

@push('styles')
<style>
    .user-content-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(20, 40, 79, .04);
    }

    .user-table th {
        color: #71809a;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        background: #f8fafd;
        padding: 15px;
        white-space: nowrap;
    }

    .user-table td {
        padding: 16px 15px;
        vertical-align: middle;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #e8f6fa;
        color: #1685a4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-right: 10px;
        flex-shrink: 0;
    }

    .btn-user-primary {
        background: #176b91;
        border-color: #176b91;
        color: white;
    }

    .btn-user-primary:hover {
        background: #125473;
        border-color: #125473;
        color: white;
    }

    .user-search {
        border-radius: 9px;
        min-height: 42px;
    }

    @media(max-width: 576px) {
        .user-content-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

    <div class="user-content-card">

        {{-- HEADER DAFTAR --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Pengguna</h5>
                <div class="text-secondary small">
                    Total {{ $users->total() }} akun terdaftar
                </div>
            </div>

            <span class="badge rounded-pill text-bg-primary px-3 py-2">
                <i class="bi bi-people me-1"></i>
                Data Pengguna
            </span>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 mb-4">

            <div class="col-lg-6 col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control user-search"
                    placeholder="Cari nama atau email pengguna..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-lg-3 col-md-3">
                <select name="role" class="form-select user-search">
                    <option value="">Semua Jenis Akun</option>
                    <option value="admin" @selected(request('role') === 'admin')>
                        Admin
                    </option>
                    <option value="perusahaan" @selected(request('role') === 'perusahaan')>
                        Perusahaan
                    </option>
                    <option value="pelamar" @selected(request('role') === 'pelamar')>
                        Pelamar
                    </option>
                </select>
            </div>

            <div class="col-lg-3 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-user-primary w-100">
                    <i class="bi bi-search me-1"></i> Cari
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-light border">
                    Reset
                </a>
            </div>

        </form>

        {{-- TABEL PENGGUNA --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 user-table">

                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Jenis Akun</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="fw-semibold">
                                            {{ $user->name }}
                                        </div>
                                        <small class="text-secondary">
                                            ID: {{ $user->id }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge text-bg-dark">Admin</span>
                                @elseif($user->role === 'perusahaan')
                                    <span class="badge text-bg-primary">Perusahaan</span>
                                @else
                                    <span class="badge text-bg-info">Pelamar</span>
                                @endif
                            </td>

                            <td>
                                {{ $user->created_at?->format('d/m/Y') }}
                            </td>

                            <td>
                                <a href="{{ route('admin.users.show', $user) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-people fs-1 text-secondary"></i>
                                <p class="text-secondary mt-2 mb-0">
                                    Belum ada pengguna yang ditemukan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-4">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>

    </div>

    <div class="text-center text-secondary small mt-4">
        &copy; {{ date('Y') }} KarirKampus
    </div>

@endsection

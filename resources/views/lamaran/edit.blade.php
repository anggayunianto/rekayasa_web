<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Status Lamaran - KarirKampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; }
        .navbar { background: #142b4a; }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark px-4 py-3">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
        KarirKampus
    </a>
    <a href="{{ route('lamaran.index') }}" class="btn btn-outline-light btn-sm">
        Kembali
    </a>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Kelola Status Lamaran</h3>
        <p class="text-secondary">
            Perbarui hasil seleksi pelamar pekerjaan.
        </p>
    </div>

    <div class="card">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">Informasi Pelamar</h5>

            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <small class="text-secondary">Nama Pelamar</small>
                    <div class="fw-semibold">
                        {{ $lamaran->pelamar->nama_lengkap ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-secondary">Email</small>
                    <div class="fw-semibold">
                        {{ $lamaran->pelamar->email ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-secondary">Posisi</small>
                    <div class="fw-semibold">
                        {{ $lamaran->lowongan->judul_lowongan ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-secondary">Tanggal Melamar</small>
                    <div class="fw-semibold">
                        {{ $lamaran->tanggal_lamaran
                            ? \Carbon\Carbon::parse($lamaran->tanggal_lamaran)->format('d/m/Y')
                            : '-' }}
                    </div>
                </div>
            </div>

            <hr>

            <form action="{{ route('lamaran.update', $lamaran->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Lamaran</label>

                    <select name="status" class="form-select" required>
                        <option value="menunggu"
                            {{ old('status', $lamaran->status) == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>

                        <option value="diproses"
                            {{ old('status', $lamaran->status) == 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>

                        <option value="diterima"
                            {{ old('status', $lamaran->status) == 'diterima' ? 'selected' : '' }}>
                            Diterima
                        </option>

                        <option value="ditolak"
                            {{ old('status', $lamaran->status) == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>

                    @error('status')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Catatan Perusahaan</label>

                    <textarea name="catatan"
                              class="form-control"
                              rows="4"
                              maxlength="1000"
                              placeholder="Masukkan catatan untuk pelamar...">{{ old('catatan', $lamaran->catatan) }}</textarea>

                    @error('catatan')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('lamaran.index') }}"
                       class="btn btn-light border">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>

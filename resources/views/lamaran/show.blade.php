<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Lamaran - KarirKampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; }
        .navbar { background: #142b4a; }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }
        .label {
            color: #718096;
            font-size: 13px;
            margin-bottom: 5px;
        }
        .value {
            color: #1e293b;
            font-weight: 600;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark px-4 py-3">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">KarirKampus</a>
    <a href="{{ route('pelamar.lamaran.index') }}" class="btn btn-outline-light btn-sm">
        Kembali
    </a>
</nav>

<div class="container py-5">

    <h3 class="fw-bold mb-1">Detail Lamaran</h3>
    <p class="text-secondary mb-4">Informasi lengkap lamaran pekerjaan kamu.</p>

    <div class="card p-4">
        <h5 class="fw-bold mb-4">Informasi Pekerjaan</h5>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="label">Posisi Pekerjaan</div>
                <div class="value">{{ $lamaran->lowongan->judul_lowongan ?? '-' }}</div>
            </div>

            <div class="col-md-6">
                <div class="label">Perusahaan</div>
                <div class="value">{{ $lamaran->lowongan->perusahaan->nama_perusahaan ?? '-' }}</div>
            </div>

            <div class="col-md-6">
                <div class="label">Tanggal Melamar</div>
                <div class="value">
                    {{ $lamaran->tanggal_lamaran
                        ? \Carbon\Carbon::parse($lamaran->tanggal_lamaran)->format('d F Y')
                        : '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="label">Status Lamaran</div>
                <div class="value">
                    {{ ucfirst($lamaran->status) }}
                </div>
            </div>
        </div>

        <hr class="my-4">

        <h5 class="fw-bold mb-3">Informasi CV</h5>

        @if($lamaran->cv_path)
            <a href="{{ route('pelamar.lamaran.cv', $lamaran->id) }}"
               class="btn btn-outline-primary">
                Unduh CV Saya
            </a>
        @else
            <p class="text-secondary">Belum ada CV yang diunggah.</p>
        @endif

        <hr class="my-4">

        <h5 class="fw-bold mb-3">Catatan Perusahaan</h5>

        <p class="text-secondary">
            {{ $lamaran->catatan ?: 'Belum ada catatan dari perusahaan.' }}
        </p>

        <a href="{{ route('pelamar.lamaran.index') }}"
           class="btn btn-secondary mt-3">
            Kembali ke Lamaran Saya
        </a>
    </div>

</div>

</body>
</html>

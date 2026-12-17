<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Lamaran - KarirKampus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: 'Segoe UI', sans-serif;
            color: #17233c;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #101d35;
            position: fixed;
            padding: 28px 18px;
            color: white;
        }
        .brand {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 38px;
        }
        .brand span { color: #39d6bd; }
        .menu {
            display: block;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 10px;
            color: #b9c5d8;
            text-decoration: none;
        }
        .menu:hover, .menu.active {
            background: #203653;
            color: white;
        }
        .main {
            margin-left: 250px;
            padding: 35px;
        }
        .panel {
            background: white;
            border: 1px solid #e8edf4;
            border-radius: 18px;
            padding: 30px;
        }
        .job-summary {
            background: #f0f7fb;
            border: 1px solid #dcebf4;
            border-radius: 14px;
            padding: 20px;
        }
        .form-control {
            padding: 12px;
            border-radius: 9px;
        }
        .btn-primary {
            background: #126b9a;
            border-color: #126b9a;
            border-radius: 9px;
            padding: 11px 22px;
        }
        .muted { color: #78869c; }
        @media(max-width: 768px) {
            .sidebar { width: 75px; padding: 20px 10px; }
            .brand { font-size: 13px; }
            .menu { text-align: center; font-size: 0; }
            .menu i { font-size: 20px; }
            .main { margin-left: 75px; padding: 18px; }
            .panel { padding: 20px; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">Karir<span>Kampus.</span></div>

    <a href="{{ route('dashboard') }}" class="menu">
        <i class="bi bi-grid me-2"></i> Dashboard
    </a>

    <a href="{{ route('pelamar.lowongan.index') }}" class="menu active">
        <i class="bi bi-briefcase me-2"></i> Lowongan Tersedia
    </a>

    <a href="{{ route('pelamar.lamaran.index') }}" class="menu">
        <i class="bi bi-file-earmark-text me-2"></i> Lamaran Saya
    </a>

    <form action="{{ route('logout') }}" method="POST" class="mt-5">
        @csrf
        <button class="menu w-100 text-start border-0 bg-transparent">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </button>
    </form>
</aside>

<main class="main">

    <div class="mb-4">
        <a href="{{ route('pelamar.lowongan.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali ke Lowongan
        </a>
        <h3 class="fw-bold mt-3">Formulir Lamaran</h3>
        <p class="muted">Lengkapi pengajuan lamaran pekerjaan Anda.</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel">

        <div class="job-summary mb-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-3 bg-white p-3 text-primary">
                    <i class="bi bi-building fs-3"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">{{ $lowongan->judul_lowongan }}</h5>
                    <div class="muted">
                        {{ $lowongan->perusahaan->nama_perusahaan ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="row g-3 small">
                <div class="col-md-6">
                    <i class="bi bi-geo-alt me-2"></i>
                    {{ $lowongan->lokasi }}
                </div>
                <div class="col-md-6">
                    <i class="bi bi-diagram-3 me-2"></i>
                    {{ $lowongan->bidang->nama_bidang ?? '-' }}
                </div>
                <div class="col-md-6">
                    <i class="bi bi-clock me-2"></i>
                    {{ $lowongan->jenis_pekerjaan }}
                </div>
                <div class="col-md-6">
                    <i class="bi bi-calendar-event me-2"></i>
                    Batas akhir:
                    {{ $lowongan->tanggal_ditutup->format('d M Y') }}
                </div>
            </div>
        </div>

        <form action="{{ route('lamaran.store') }}"
              method="POST"
              enctype="multipart/form-data"
              novalidate>

            @csrf

            <input type="hidden" name="lowongan_id" value="{{ $lowongan->id }}">

            <h5 class="fw-bold mb-3">Informasi Pelamar</h5>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text"
                       class="form-control"
                       value="{{ auth()->user()->pelamar->nama_lengkap ?? auth()->user()->name }}"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email"
                       class="form-control"
                       value="{{ auth()->user()->email }}"
                       readonly>
            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-2">Unggah Curriculum Vitae</h5>
            <p class="muted small">
                Silakan unggah CV terbaru dalam format PDF dengan ukuran maksimal 2 MB.
            </p>

            <div class="mb-4">
                <label for="cv" class="form-label fw-semibold">
                    File CV (PDF)
                </label>
                <input type="file"
                       name="cv"
                       id="cv"
                       class="form-control @error('cv') is-invalid @enderror"
                       accept=".pdf,application/pdf">

                @error('cv')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Format yang diperbolehkan: PDF. Maksimal 2 MB.
                </small>
            </div>

            <div class="alert alert-warning small">
                <i class="bi bi-info-circle me-2"></i>
                Pastikan informasi dan CV yang Anda kirim sudah benar.
                Setiap pelamar hanya dapat mengirim satu lamaran untuk setiap lowongan.
            </div>

            <div class="d-flex justify-content-end gap-2 flex-wrap">
                <a href="{{ route('pelamar.lowongan.index') }}"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-2"></i>
                    Kirim Lamaran
                </button>
            </div>

        </form>

    </div>

</main>

</body>
</html>

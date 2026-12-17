
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak | KarirKampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f3f6fc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .error-card {
            background: white;
            max-width: 520px;
            width: 92%;
            padding: 45px 35px;
            border-radius: 22px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(20,40,79,.08);
        }
        .error-number {
            font-size: 90px;
            font-weight: 800;
            line-height: 1;
            color: #17365f;
        }
        .error-icon {
            font-size: 48px;
            color: #e6a23c;
            margin-bottom: 20px;
        }
        .btn-home {
            background: #17365f;
            color: white;
            border-radius: 10px;
            padding: 12px 25px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-home:hover {
            background: #245080;
            color: white;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">⚠</div>
        <div class="error-number">403</div>
        <h3 class="fw-bold mt-3">Akses Ditolak</h3>
        <p class="text-secondary mt-3 mb-4">
            Maaf, akun Anda tidak memiliki izin untuk mengakses halaman ini.
            Silakan kembali ke dashboard.
        </p>
        <a href="{{ route('dashboard') }}" class="btn-home">
            Kembali ke Dashboard
        </a>
        <div class="text-secondary small mt-4">
            © {{ date('Y') }} KarirKampus
        </div>
    </div>
</body>
</html>

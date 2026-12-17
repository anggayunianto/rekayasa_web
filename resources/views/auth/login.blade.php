
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | KarirKampus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f3f6fc;
            font-family: "Segoe UI", sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .auth-container {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            background: white;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(16, 43, 80, .12);
        }

        .visual-panel {
            background: linear-gradient(145deg, #102b50, #145da0 65%, #1685bd);
            padding: 55px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .visual-panel::before,
        .visual-panel::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            width: 350px;
            height: 350px;
            right: -120px;
            top: 80px;
        }

        .visual-panel::after {
            width: 230px;
            height: 230px;
            right: -60px;
            top: 140px;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        .brand i { color: #69d5ff; }

        .visual-content {
            position: relative;
            z-index: 1;
        }

        .visual-content h1 {
            font-size: 43px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .visual-content p {
            color: #d6e8fa;
            line-height: 1.8;
            max-width: 390px;
        }

        .visual-icon {
            font-size: 100px;
            color: rgba(255,255,255,.85);
            margin-bottom: 20px;
        }

        .visual-footer {
            color: #c8def2;
            font-size: 13px;
        }

        .form-panel {
            padding: 65px 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-panel h2 {
            font-weight: 800;
            color: #102b50;
            font-size: 31px;
        }

        .subtitle { color: #8491a5; }

        .form-label {
            font-weight: 650;
            font-size: 14px;
            color: #34445c;
        }

        .form-control {
            padding: 14px 15px;
            border-radius: 10px;
            border: 1px solid #dce4ef;
            background: #fbfcff;
        }

        .form-control:focus {
            border-color: #1768b5;
            box-shadow: 0 0 0 4px rgba(23,104,181,.09);
            background: white;
        }

        .btn-primary-custom {
            background: linear-gradient(100deg, #174ea6, #1685bd);
            border: none;
            color: white;
            padding: 14px;
            border-radius: 10px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-primary-custom:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(23,78,166,.2);
        }

        .bottom-text {
            color: #8491a5;
            font-size: 14px;
        }

        .bottom-text a {
            color: #174ea6;
            font-weight: 700;
            text-decoration: none;
        }

        @media(max-width: 800px) {
            .auth-container { grid-template-columns: 1fr; }
            .visual-panel { display: none; }
            .form-panel { padding: 45px 28px; }
        }
    </style>
</head>

<body>

<div class="auth-container">

    <div class="visual-panel">
        <div class="brand">
            <i class="bi bi-briefcase-fill me-2"></i>KarirKampus
        </div>

        <div class="visual-content">
            <div class="visual-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <h1>Mulai Langkah<br>Menuju Karier<br>Impianmu.</h1>
            <p>
                Temukan peluang kerja dan magang terbaik.
                Bangun pengalaman, kembangkan kemampuan,
                dan wujudkan masa depan profesionalmu.
            </p>
        </div>

        <div class="visual-footer">
            © 2026 KarirKampus. All rights reserved.
        </div>
    </div>

    <div class="form-panel">

        <div class="mb-5">
            <div class="text-primary mb-3">
                <i class="bi bi-shield-lock-fill fs-2"></i>
            </div>
            <h2>Selamat Datang!</h2>
            <p class="subtitle">
                Masuk untuk melanjutkan ke akun KarirKampus Anda.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-envelope text-secondary"></i>
                    </span>
                    <input type="email" name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="username"
                        required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-lock text-secondary"></i>
                    </span>
                    <input type="password" name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required>
                    <button type="button" class="input-group-text bg-white"
                        onclick="togglePassword()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary-custom w-100">
                Masuk ke Akun <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-5 bottom-text">
            Belum mempunyai akun?
            <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>

    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>

</body>
</html>

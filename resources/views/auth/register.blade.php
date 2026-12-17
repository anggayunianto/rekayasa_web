
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun | KarirKampus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            background: #f3f6fc;
            font-family: "Segoe UI", sans-serif;
            padding: 35px 20px;
        }

        .register-container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(16,43,80,.12);
        }

        .visual-panel {
            background: linear-gradient(145deg, #102b50, #145da0 65%, #1685bd);
            color: white;
            padding: 50px 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
        }

        .brand i { color: #69d5ff; }

        .visual-panel h1 {
            font-size: 39px;
            font-weight: 800;
            line-height: 1.2;
        }

        .visual-panel p {
            color: #d6e8fa;
            line-height: 1.8;
        }

        .feature {
            display: flex;
            gap: 12px;
            margin-top: 22px;
            color: #e3efff;
        }

        .feature i { color: #69d5ff; }

        .form-panel { padding: 45px 55px; }

        .form-panel h2 {
            color: #102b50;
            font-weight: 800;
        }

        .subtitle { color: #8491a5; }

        .form-label {
            font-size: 14px;
            font-weight: 650;
            color: #34445c;
        }

        .form-control, .form-select {
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #dce4ef;
            background: #fbfcff;
        }

        .form-control:focus, .form-select:focus {
            border-color: #1768b5;
            box-shadow: 0 0 0 4px rgba(23,104,181,.09);
            background: white;
        }

        .role-box {
            padding: 18px;
            border: 1px solid #e0e8f3;
            background: #f7f9fd;
            border-radius: 13px;
            margin-bottom: 18px;
        }

        .role-title {
            color: #174ea6;
            font-weight: 750;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .dynamic-fields { display: none; }

        .btn-register {
            background: linear-gradient(100deg, #174ea6, #1685bd);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-register:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(23,78,166,.2);
        }

        .footer-text {
            font-size: 14px;
            color: #8491a5;
        }

        .footer-text a {
            color: #174ea6;
            text-decoration: none;
            font-weight: 700;
        }

        @media(max-width: 800px) {
            .register-container { grid-template-columns: 1fr; }
            .visual-panel { padding: 30px; }
            .visual-panel h1 { font-size: 30px; }
            .form-panel { padding: 32px 24px; }
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="visual-panel">
        <div class="brand">
            <i class="bi bi-briefcase-fill me-2"></i>KarirKampus
        </div>

        <div>
            <div class="mb-4">
                <i class="bi bi-rocket-takeoff-fill display-1"></i>
            </div>

            <h1>Bangun Masa Depan Kariermu.</h1>

            <p class="mt-3">
                Bergabunglah bersama KarirKampus dan temukan
                kesempatan untuk berkembang melalui pekerjaan
                maupun program magang.
            </p>

            <div class="mt-4">
                <div class="feature">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Informasi lowongan terpercaya</span>
                </div>
                <div class="feature">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Kesempatan kerja dan magang</span>
                </div>
                <div class="feature">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Pengelolaan lamaran secara online</span>
                </div>
            </div>
        </div>

        <small class="text-white-50">
            © 2026 KarirKampus. All rights reserved.
        </small>
    </div>

    <div class="form-panel">

        <h2>Buat Akun Baru</h2>
        <p class="subtitle mb-4">
            Isi informasi berikut untuk bergabung.
        </p>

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

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Pengguna</label>
                <input type="text" name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama pengguna" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="telepon"
                    class="form-control"
                    value="{{ old('telepon') }}"
                    placeholder="08xxxxxxxxxx">
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Akun</label>
                <select name="role" id="role" class="form-select" required>
                    <option value="">Pilih jenis akun</option>
                    <option value="pelamar" {{ old('role') == 'pelamar' ? 'selected' : '' }}>
                        Pelamar
                    </option>
                    <option value="perusahaan" {{ old('role') == 'perusahaan' ? 'selected' : '' }}>
                        Perusahaan
                    </option>
                </select>
            </div>

            <div id="pelamarFields" class="role-box dynamic-fields">
                <div class="role-title">
                    <i class="bi bi-person-fill me-2"></i>Informasi Pelamar
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap"
                        id="nama_lengkap"
                        class="form-control"
                        value="{{ old('nama_lengkap') }}"
                        placeholder="Nama lengkap">
                </div>

                <div>
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat_pelamar"
                        class="form-control"
                        rows="2"
                        placeholder="Alamat tempat tinggal">{{ old('alamat_pelamar') }}</textarea>
                </div>
            </div>

            <div id="perusahaanFields" class="role-box dynamic-fields">
                <div class="role-title">
                    <i class="bi bi-building me-2"></i>Informasi Perusahaan
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan"
                        id="nama_perusahaan"
                        class="form-control"
                        value="{{ old('nama_perusahaan') }}"
                        placeholder="Nama perusahaan">
                </div>

                <div>
                    <label class="form-label">Alamat Perusahaan</label>
                    <textarea name="alamat_perusahaan"
                        id="alamat_perusahaan"
                        class="form-control"
                        rows="2"
                        placeholder="Alamat perusahaan">{{ old('alamat_perusahaan') }}</textarea>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn btn-register w-100">
                Daftar Sekarang
                <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-4 footer-text">
            Sudah mempunyai akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </div>

    </div>
</div>

<script>
const role = document.getElementById('role');
const pelamar = document.getElementById('pelamarFields');
const perusahaan = document.getElementById('perusahaanFields');

function updateFields() {
    const isPelamar = role.value === 'pelamar';
    const isPerusahaan = role.value === 'perusahaan';

    pelamar.style.display = isPelamar ? 'block' : 'none';
    perusahaan.style.display = isPerusahaan ? 'block' : 'none';

    document.getElementById('nama_lengkap').required = isPelamar;
    document.getElementById('nama_perusahaan').required = isPerusahaan;
    document.getElementById('alamat_perusahaan').required = isPerusahaan;
}

role.addEventListener('change', updateFields);
updateFields();
</script>

</body>
</html>

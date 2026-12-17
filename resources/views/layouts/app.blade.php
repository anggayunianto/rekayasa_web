<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KarirKampus')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            color: #263247;
        }

        .kk-main {
            margin-left: 260px;
            min-height: 100vh;
            padding: 32px;
        }

        .kk-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .kk-topbar h4 {
            font-weight: 800;
            margin: 0;
            color: #17243b;
        }

        .kk-subtitle {
            color: #8792a5;
            font-size: 13px;
            margin-top: 6px;
        }

        .kk-content {
            width: 100%;
        }

        @media (max-width: 768px) {
            .kk-main {
                margin-left: 0;
                padding: 20px 14px;
                padding-top: 90px;
            }

            .kk-topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    @include('layouts.sidebar')

    <main class="kk-main">
        <div class="kk-topbar">
            <div>
                <h4>@yield('page-heading', 'Dashboard')</h4>
                @hasSection('page-subtitle')
                    <div class="kk-subtitle">@yield('page-subtitle')</div>
                @endif
            </div>

            <div>
                @yield('page-actions')
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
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

        <div class="kk-content">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

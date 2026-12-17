<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\LamaranController;
use App\Http\Controllers\ProfilPelamarController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Lowongan;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect()->route('login');
});

// LOGIN DAN REGISTER
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// SEMUA PENGGUNA LOGIN
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // ADMIN
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin-area', function () {
            return 'Akses Admin Berhasil!';
        })->name('admin.area');

        // MANAJEMEN PENGGUNA
        Route::get('/admin/pengguna', [UserController::class, 'index'])
            ->name('admin.users.index');

        Route::get('/admin/pengguna/{user}', [UserController::class, 'show'])
            ->name('admin.users.show');

        // MANAJEMEN BIDANG
        Route::resource('bidang', BidangController::class);

        // HAPUS LAMARAN
        Route::delete('/lamaran/{lamaran}', [LamaranController::class, 'destroy'])
            ->name('lamaran.destroy');
    });

    // ADMIN DAN PERUSAHAAN
    Route::middleware('role:admin,perusahaan')->group(function () {

        // MANAJEMEN LOWONGAN
        Route::resource('lowongan', LowonganController::class);

        // DATA LAMARAN
        Route::get('/lamaran', [LamaranController::class, 'index'])
            ->name('lamaran.index');

        Route::get('/lamaran/{lamaran}', [LamaranController::class, 'show'])
            ->name('lamaran.show');

        Route::get('/lamaran/{lamaran}/edit', [LamaranController::class, 'edit'])
            ->name('lamaran.edit');

        Route::put('/lamaran/{lamaran}', [LamaranController::class, 'update'])
            ->name('lamaran.update');

        Route::get('/lamaran/{lamaran}/cv', [LamaranController::class, 'downloadCv'])
            ->name('lamaran.cv');
    });

    // KHUSUS PELAMAR
    Route::middleware('role:pelamar')->group(function () {

        // DAFTAR LOWONGAN
        Route::get('/lowongan-tersedia', function () {

            $lowongans = Lowongan::with(['perusahaan', 'bidang'])
                ->where('status', 'aktif')
                ->whereDate('tanggal_dibuka', '<=', now()->toDateString())
                ->whereDate('tanggal_ditutup', '>=', now()->toDateString())
                ->latest()
                ->paginate(10);

            return view('pelamar.lowongan', compact('lowongans'));

        })->name('pelamar.lowongan.index');

        // FORM LAMARAN
        Route::get('/lowongan/{lowongan}/lamar', [LamaranController::class, 'create'])
            ->name('lamaran.create');

        // KIRIM LAMARAN
        Route::post('/lamaran', [LamaranController::class, 'store'])
            ->name('lamaran.store');

        // DAFTAR LAMARAN PELAMAR
        Route::get('/lamaran-saya', [LamaranController::class, 'index'])
            ->name('pelamar.lamaran.index');

        // DETAIL LAMARAN PELAMAR
        Route::get('/lamaran-saya/{lamaran}', [LamaranController::class, 'show'])
            ->name('pelamar.lamaran.show');

        // DOWNLOAD CV
        Route::get('/lamaran-saya/{lamaran}/cv', [LamaranController::class, 'downloadCv'])
            ->name('pelamar.lamaran.cv');

        // PROFIL PELAMAR
        Route::get('/profil-saya', [ProfilPelamarController::class, 'index'])
            ->name('pelamar.profil.index');

        Route::put('/profil-saya', [ProfilPelamarController::class, 'update'])
            ->name('pelamar.profil.update');
    });

});

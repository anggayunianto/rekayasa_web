<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLamaranRequest;
use App\Http\Requests\UpdateLamaranRequest;
use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;

class LamaranController extends Controller
{
    // DAFTAR LAMARAN
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Lamaran::with([
            'lowongan.perusahaan',
            'pelamar'
        ]);

        // Khusus Pelamar
        if ($user->role === 'pelamar') {
            $pelamar = $user->pelamar;

            abort_unless($pelamar, 403);

            $query->where('pelamar_id', $pelamar->id);

        // Khusus Perusahaan
        } elseif ($user->role === 'perusahaan') {
            $perusahaan = $user->perusahaan;

            abort_unless($perusahaan, 403);

            $query->whereHas('lowongan', function ($q) use ($perusahaan) {
                $q->where('perusahaan_id', $perusahaan->id);
            });

        // Admin
        } elseif ($user->role !== 'admin') {
            abort(403);
        }

        // Pencarian
        $query->when($request->search, function ($q, $search) {
            $q->where(function ($subQuery) use ($search) {

                $subQuery->whereHas('pelamar', function ($pelamarQuery) use ($search) {
                    $pelamarQuery->where('nama_lengkap', 'like', "%{$search}%");
                })->orWhereHas('lowongan', function ($lowonganQuery) use ($search) {
                    $lowonganQuery->where('judul_lowongan', 'like', "%{$search}%");
                });

            });
        });

        $lamarans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        // Tampilan berdasarkan role
        if ($user->role === 'pelamar') {
            return view('lamaran.index', compact('lamarans'));
        }

        return view('lamaran.perusahaan', compact('lamarans'));
    }


    // FORM MELAMAR
    public function create(Lowongan $lowongan)
    {
        abort_unless(auth()->user()->role === 'pelamar', 403);

        $pelamar = auth()->user()->pelamar;

        abort_unless($pelamar, 403, 'Profil pelamar tidak ditemukan.');

        $lowongan->load([
            'perusahaan',
            'bidang'
        ]);

        $this->pastikanLowonganAktif($lowongan);

        return view('lamaran.create', compact('lowongan'));
    }


    // PROSES KIRIM LAMARAN
    public function store(StoreLamaranRequest $request)
    {
        $pelamar = auth()->user()->pelamar;

        abort_unless($pelamar, 403, 'Profil pelamar belum tersedia.');

        $lowongan = Lowongan::findOrFail($request->lowongan_id);

        $this->pastikanLowonganAktif($lowongan);

        // Cek apakah sudah pernah melamar
        if (
            Lamaran::where('lowongan_id', $lowongan->id)
                ->where('pelamar_id', $pelamar->id)
                ->exists()
        ) {
            return back()->withInput()
                ->with('error', 'Anda sudah pernah melamar lowongan ini.');
        }

        // Upload CV secara privat
        $cvPath = $request->file('cv')->store('cv', 'local');

        try {

            DB::transaction(function () use ($lowongan, $pelamar, $cvPath) {

                Lamaran::create([
                    'lowongan_id' => $lowongan->id,
                    'pelamar_id' => $pelamar->id,
                    'tanggal_lamaran' => now()->toDateString(),
                    'cv_path' => $cvPath,
                    'status' => 'menunggu',
                ]);

            });

        } catch (QueryException $e) {

            Storage::disk('local')->delete($cvPath);

            if (str_contains($e->getMessage(), 'unique_lamaran_pelamar')) {
                return back()->withInput()
                    ->with('error', 'Anda sudah pernah melamar lowongan ini.');
            }

            throw $e;
        }

        return redirect()->route('pelamar.lamaran.index')
            ->with('success', 'Lamaran berhasil dikirim.');
    }


    // DETAIL LAMARAN
    public function show(Lamaran $lamaran)
    {
        $this->cekAkses($lamaran);

        $lamaran->load([
            'lowongan.perusahaan',
            'pelamar'
        ]);

        return view('lamaran.show', compact('lamaran'));
    }


    // FORM EDIT STATUS
    public function edit(Lamaran $lamaran)
    {
        $this->cekAksesPerusahaan($lamaran);

        return view('lamaran.edit', compact('lamaran'));
    }


    // UPDATE STATUS LAMARAN
    public function update(UpdateLamaranRequest $request, Lamaran $lamaran)
    {
        $this->cekAksesPerusahaan($lamaran);

        $lamaran->update($request->validated());

        return redirect()->route('lamaran.index')
            ->with('success', 'Status lamaran berhasil diperbarui.');
    }


    // HAPUS LAMARAN
    public function destroy(Lamaran $lamaran)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $cvPath = $lamaran->cv_path;

        DB::transaction(function () use ($lamaran) {
            $lamaran->delete();
        });

        if ($cvPath) {
            Storage::disk('local')->delete($cvPath);
        }

        return redirect()->route('lamaran.index')
            ->with('success', 'Data lamaran berhasil dihapus.');
    }


    // DOWNLOAD CV
    public function downloadCv(Lamaran $lamaran)
    {
        $this->cekAkses($lamaran);

        abort_unless($lamaran->cv_path, 404);

        abort_unless(
            Storage::disk('local')->exists($lamaran->cv_path),
            404
        );

        return Storage::disk('local')->download(
            $lamaran->cv_path,
            'CV-' . $lamaran->pelamar->nama_lengkap . '.pdf'
        );
    }


    // VALIDASI STATUS LOWONGAN
    private function pastikanLowonganAktif(Lowongan $lowongan): void
    {
        $hariIni = now()->toDateString();

        abort_if(
            $lowongan->status !== 'aktif' ||
            $lowongan->tanggal_dibuka->toDateString() > $hariIni ||
            $lowongan->tanggal_ditutup->toDateString() < $hariIni,
            422,
            'Lowongan ini sudah tidak menerima lamaran.'
        );
    }


    // PEMERIKSAAN HAK AKSES DETAIL DAN CV
    private function cekAkses(Lamaran $lamaran): void
    {
        $user = auth()->user();

        if ($user->role === 'pelamar') {

            abort_unless(
                $user->pelamar &&
                $lamaran->pelamar_id === $user->pelamar->id,
                403
            );

        } elseif ($user->role === 'perusahaan') {

            abort_unless(
                $user->perusahaan &&
                $lamaran->lowongan()->where(
                    'perusahaan_id',
                    $user->perusahaan->id
                )->exists(),
                403
            );

        } elseif ($user->role !== 'admin') {
            abort(403);
        }
    }


    // PEMERIKSAAN HAK AKSES EDIT STATUS
    private function cekAksesPerusahaan(Lamaran $lamaran): void
    {
        $user = auth()->user();

        if ($user->role === 'perusahaan') {

            abort_unless(
                $user->perusahaan &&
                $lamaran->lowongan()->where(
                    'perusahaan_id',
                    $user->perusahaan->id
                )->exists(),
                403
            );

        } elseif ($user->role !== 'admin') {
            abort(403);
        }
    }
}

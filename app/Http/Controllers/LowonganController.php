<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use App\Http\Requests\StoreLowonganRequest;
use App\Http\Requests\UpdateLowonganRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LowonganController extends Controller
{
    private function cekAkses(Lowongan $lowongan): void
    {
        $user = auth()->user();

        if ($user->role === 'perusahaan') {
            abort_unless(
                $user->perusahaan &&
                $lowongan->perusahaan_id === $user->perusahaan->id,
                403,
                'Anda tidak memiliki akses ke lowongan ini.'
            );
        } elseif ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses.');
        }
    }

    public function index(Request $request)
    {
        $query = Lowongan::with(['perusahaan', 'bidang']);

        if (auth()->user()->role === 'perusahaan') {
            $perusahaan = auth()->user()->perusahaan;
            abort_unless($perusahaan, 403);

            $query->where('perusahaan_id', $perusahaan->id);
        }

        $query->when($request->search, function ($q, $search) {
            $q->where('judul_lowongan', 'like', "%{$search}%");
        });

        $query->when($request->bidang_id, function ($q, $bidangId) {
            $q->where('bidang_id', $bidangId);
        });

        $query->when($request->status, function ($q, $status) {
            $q->where('status', $status);
        });

        $lowongans = $query->latest()->paginate(10)->withQueryString();
        $bidangs = Bidang::orderBy('nama_bidang')->get();

        return view('lowongan.index', compact('lowongans', 'bidangs'));
    }

    public function create()
    {
        $bidangs = Bidang::orderBy('nama_bidang')->get();
        $perusahaans = collect();

        if (auth()->user()->role === 'admin') {
            $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get();
        } else {
            abort_unless(auth()->user()->perusahaan, 403);
        }

        return view('lowongan.create', compact('bidangs', 'perusahaans'));
    }

    public function store(StoreLowonganRequest $request)
    {
        $validated = $request->validated();

        if (auth()->user()->role === 'perusahaan') {
            $perusahaan = auth()->user()->perusahaan;
            abort_unless($perusahaan, 403);

            $validated['perusahaan_id'] = $perusahaan->id;
        }

        DB::transaction(function () use ($validated) {
            Lowongan::create($validated);
        });

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function show(Lowongan $lowongan)
    {
        $this->cekAkses($lowongan);

        $lowongan->load(['perusahaan', 'bidang', 'lamarans.pelamar']);

        return view('lowongan.show', compact('lowongan'));
    }

    public function edit(Lowongan $lowongan)
    {
        $this->cekAkses($lowongan);

        $bidangs = Bidang::orderBy('nama_bidang')->get();
        $perusahaans = collect();

        if (auth()->user()->role === 'admin') {
            $perusahaans = Perusahaan::orderBy('nama_perusahaan')->get();
        }

        return view('lowongan.edit', compact(
            'lowongan',
            'bidangs',
            'perusahaans'
        ));
    }

    public function update(
        UpdateLowonganRequest $request,
        Lowongan $lowongan
    ) {
        $this->cekAkses($lowongan);

        $validated = $request->validated();

        if (auth()->user()->role === 'perusahaan') {
            $perusahaan = auth()->user()->perusahaan;
            abort_unless($perusahaan, 403);

            $validated['perusahaan_id'] = $perusahaan->id;
        }

        DB::transaction(function () use ($lowongan, $validated) {
            $lowongan->update($validated);
        });

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Lowongan $lowongan)
    {
        $this->cekAkses($lowongan);

        if ($lowongan->lamarans()->exists()) {
            return back()->with(
                'error',
                'Lowongan tidak dapat dihapus karena sudah memiliki pelamar.'
            );
        }

        $lowongan->delete();

        return redirect()->route('lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }
}

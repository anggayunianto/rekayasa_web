<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class LowonganApiController extends Controller
{
    // GET: Menampilkan semua lowongan
    public function index(Request $request)
    {
        $lowongans = Lowongan::with(['perusahaan', 'bidang'])
            ->when($request->search, function ($query, $search) {
                $query->where('judul_lowongan', 'like', "%{$search}%");
            })
            ->where('status', 'aktif')
            ->whereDate('tanggal_ditutup', '>=', now()->toDateString())
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data lowongan berhasil diambil.',
            'data' => $lowongans,
        ], 200);
    }

    // GET: Menampilkan detail satu lowongan
    public function show(Lowongan $lowongan)
    {
        $lowongan->load(['perusahaan', 'bidang']);

        return response()->json([
            'success' => true,
            'message' => 'Detail lowongan berhasil diambil.',
            'data' => $lowongan,
        ], 200);
    }

    // POST: Menambahkan lowongan baru
    public function store(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'perusahaan'])) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses.',
            ], 403);
        }

        $validated = $request->validate([
            'bidang_id' => 'required|exists:bidangs,id',
            'judul_lowongan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'jenis_pekerjaan' => 'required|string|max:100',
            'gaji' => 'nullable|numeric|min:0',
            'tanggal_dibuka' => 'required|date',
            'tanggal_ditutup' => 'required|date|after_or_equal:tanggal_dibuka',
            'status' => 'required|in:aktif,ditutup',
        ]);

        if ($user->role === 'perusahaan') {
            $perusahaan = $user->perusahaan;

            if (!$perusahaan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil perusahaan tidak ditemukan.',
                ], 403);
            }

            $validated['perusahaan_id'] = $perusahaan->id;
        } else {
            $request->validate([
                'perusahaan_id' => 'required|exists:perusahaans,id',
            ]);

            $validated['perusahaan_id'] = $request->perusahaan_id;
        }

        $lowongan = Lowongan::create($validated);
        $lowongan->load(['perusahaan', 'bidang']);

        return response()->json([
            'success' => true,
            'message' => 'Lowongan berhasil ditambahkan.',
            'data' => $lowongan,
        ], 201);
    }

    // PUT/PATCH: Mengubah lowongan
    public function update(Request $request, Lowongan $lowongan)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'perusahaan'])) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses.',
            ], 403);
        }

        if (
            $user->role === 'perusahaan' &&
            $user->perusahaan?->id !== $lowongan->perusahaan_id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat mengubah lowongan perusahaan lain.',
            ], 403);
        }

        $validated = $request->validate([
            'bidang_id' => 'sometimes|required|exists:bidangs,id',
            'judul_lowongan' => 'sometimes|required|string|max:255',
            'deskripsi' => 'sometimes|required|string',
            'lokasi' => 'sometimes|required|string|max:255',
            'jenis_pekerjaan' => 'sometimes|required|string|max:100',
            'gaji' => 'sometimes|nullable|numeric|min:0',
            'tanggal_dibuka' => 'sometimes|required|date',
            'tanggal_ditutup' => 'sometimes|required|date|after_or_equal:tanggal_dibuka',
            'status' => 'sometimes|required|in:aktif,ditutup',
        ]);

        $lowongan->update($validated);
        $lowongan->load(['perusahaan', 'bidang']);

        return response()->json([
            'success' => true,
            'message' => 'Lowongan berhasil diperbarui.',
            'data' => $lowongan,
        ], 200);
    }

    // DELETE: Menghapus lowongan
    public function destroy(Request $request, Lowongan $lowongan)
    {
        $user = $request->user();

        if (!in_array($user->role, ['admin', 'perusahaan'])) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses.',
            ], 403);
        }

        if (
            $user->role === 'perusahaan' &&
            $user->perusahaan?->id !== $lowongan->perusahaan_id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus lowongan perusahaan lain.',
            ], 403);
        }

        $lowongan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lowongan berhasil dihapus.',
        ], 200);
    }
}

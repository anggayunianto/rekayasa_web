<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilPelamarController extends Controller
{
    public function index()
    {
        $pelamar = Auth::user()->pelamar;

        if (!$pelamar) {
            abort(404, 'Profil pelamar tidak ditemukan.');
        }

        return view('pelamar.profil', compact('pelamar'));
    }

    public function update(Request $request)
    {
        $pelamar = Auth::user()->pelamar;

        if (!$pelamar) {
            abort(404, 'Profil pelamar tidak ditemukan.');
        }

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:1000',
            'tanggal_lahir' => 'nullable|date|before:today',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'jurusan' => 'nullable|string|max:150',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
        ]);

        $pelamar->update($validated);

        return redirect()
            ->route('pelamar.profil.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}

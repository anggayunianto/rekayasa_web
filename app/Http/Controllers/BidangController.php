<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBidangRequest;
use App\Http\Requests\UpdateBidangRequest;

class BidangController extends Controller
{
    public function index(Request $request)
    {
        $bidangs = Bidang::withCount('lowongans')
            ->when($request->search, function ($query, $search) {
                $query->where('nama_bidang', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bidang.index', compact('bidangs'));
    }

    public function create()
    {
        return view('bidang.create');
    }

    public function store(StoreBidangRequest $request)
    {
        Bidang::create($request->validated());

        return redirect()
            ->route('bidang.index')
            ->with('success', 'Bidang pekerjaan berhasil ditambahkan.');
    }

    public function show(Bidang $bidang)
    {
        $bidang->load('lowongans.perusahaan');

        return view('bidang.show', compact('bidang'));
    }

    public function edit(Bidang $bidang)
    {
        return view('bidang.edit', compact('bidang'));
    }

    public function update(
        UpdateBidangRequest $request,
        Bidang $bidang
    ) {
        $bidang->update($request->validated());

        return redirect()
            ->route('bidang.index')
            ->with('success', 'Bidang pekerjaan berhasil diperbarui.');
    }

    public function destroy(Bidang $bidang)
    {
        if ($bidang->lowongans()->exists()) {
            return redirect()
                ->route('bidang.index')
                ->with('error', 'Bidang tidak dapat dihapus karena masih digunakan oleh lowongan.');
        }

        $bidang->delete();

        return redirect()
            ->route('bidang.index')
            ->with('success', 'Bidang pekerjaan berhasil dihapus.');
    }
}

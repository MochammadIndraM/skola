<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of mata pelajaran with search.
     */
    public function index(Request $request)
    {
        $query = MataPelajaran::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        $mapelList = $query->orderBy('kode')
            ->paginate(15)
            ->withQueryString();

        return view('mapel.index', compact('mapelList'));
    }

    /**
     * Show the form for creating a new mata pelajaran.
     */
    public function create()
    {
        return view('mapel.create');
    }

    /**
     * Store a newly created mata pelajaran.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['required', 'string', 'max:10', 'unique:mata_pelajaran,kode'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        MataPelajaran::create($validated);

        return redirect()->route('mapel.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a mata pelajaran.
     */
    public function edit(MataPelajaran $mapel)
    {
        return view('mapel.edit', compact('mapel'));
    }

    /**
     * Update the specified mata pelajaran.
     */
    public function update(Request $request, MataPelajaran $mapel)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kode' => ['required', 'string', 'max:10', 'unique:mata_pelajaran,kode,' . $mapel->id],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $mapel->update($validated);

        return redirect()->route('mapel.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified mata pelajaran.
     */
    public function destroy(MataPelajaran $mapel)
    {
        // Check if mapel has jadwal or nilai
        if ($mapel->jadwal()->count() > 0 || $mapel->nilai()->count() > 0) {
            return redirect()->route('mapel.index')
                ->with('error', 'Tidak bisa menghapus mata pelajaran yang masih digunakan di jadwal atau nilai.');
        }

        $mapel->delete();

        return redirect()->route('mapel.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}

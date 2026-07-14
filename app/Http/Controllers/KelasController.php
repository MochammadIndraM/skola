<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    /**
     * Display a listing of kelas with filter and search.
     */
    public function index(Request $request)
    {
        $query = Kelas::with(['waliKelas', 'siswa']);

        // Filter by tingkat
        if ($request->filled('tingkat') && $request->tingkat !== 'all') {
            $query->where('tingkat', $request->tingkat);
        }

        // Filter by tahun ajaran
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhereHas('waliKelas', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $kelasList = $query->orderBy('tingkat')
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        // Counts by tingkat
        $tingkatCounts = Kelas::selectRaw('tingkat, COUNT(*) as total')
            ->groupBy('tingkat')
            ->pluck('total', 'tingkat');

        // Available tahun ajaran for filter
        $tahunAjaranList = Kelas::distinct()->pluck('tahun_ajaran')->sort();

        return view('kelas.index', compact('kelasList', 'tingkatCounts', 'tahunAjaranList'));
    }

    /**
     * Show the form for creating a new kelas.
     */
    public function create()
    {
        $guruList = User::whereIn('role', ['guru'])
            ->orderBy('name')
            ->get();

        return view('kelas.create', compact('guruList'));
    }

    /**
     * Store a newly created kelas.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'tingkat' => ['required', Rule::in(['10', '11', '12'])],
            'tahun_ajaran' => ['required', 'string', 'max:9', 'regex:/^\d{4}\/\d{4}$/'],
            'wali_kelas_id' => ['nullable', 'exists:users,id'],
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a kelas.
     */
    public function edit(Kelas $kela)
    {
        $guruList = User::whereIn('role', ['guru'])
            ->orderBy('name')
            ->get();

        return view('kelas.edit', [
            'kelas' => $kela,
            'guruList' => $guruList,
        ]);
    }

    /**
     * Update the specified kelas.
     */
    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'tingkat' => ['required', Rule::in(['10', '11', '12'])],
            'tahun_ajaran' => ['required', 'string', 'max:9', 'regex:/^\d{4}\/\d{4}$/'],
            'wali_kelas_id' => ['nullable', 'exists:users,id'],
        ]);

        $kela->update($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified kelas.
     */
    public function destroy(Kelas $kela)
    {
        // Check if kelas has students
        if ($kela->siswa()->count() > 0) {
            return redirect()->route('kelas.index')
                ->with('error', 'Tidak bisa menghapus kelas yang masih memiliki siswa.');
        }

        $kela->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}

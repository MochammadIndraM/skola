<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * Display attendance list with filters.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get filter parameters
        $kelasId = $request->get('kelas_id');
        $tanggal = $request->get('tanggal', now()->format('Y-m-d'));
        $status = $request->get('status');

        // Build query
        $query = Absensi::with(['siswa', 'kelas', 'recordedBy'])
            ->tanggal($tanggal);

        // Role-based filtering
        if ($user->isGuru()) {
            // Guru hanya bisa lihat kelas yang dia ajar
            $kelasIds = $user->jadwal()->pluck('kelas_id')->unique();
            $query->whereIn('kelas_id', $kelasIds);
        }

        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $absensiList = $query->orderBy('kelas_id')
            ->orderBy('siswa_id')
            ->paginate(50);

        // Get kelas list for filter
        if ($user->canManage() || $user->isStaff()) {
            $kelasList = Kelas::with('waliKelas')->orderBy('nama')->get();
        } elseif ($user->isGuru()) {
            $kelasIds = $user->jadwal()->pluck('kelas_id')->unique();
            $kelasList = Kelas::whereIn('id', $kelasIds)->with('waliKelas')->orderBy('nama')->get();
        } else {
            $kelasList = collect();
        }

        // Statistics for the day
        $stats = [
            'total' => Absensi::tanggal($tanggal)->count(),
            'hadir' => Absensi::tanggal($tanggal)->where('status', 'hadir')->count(),
            'izin' => Absensi::tanggal($tanggal)->where('status', 'izin')->count(),
            'sakit' => Absensi::tanggal($tanggal)->where('status', 'sakit')->count(),
            'alpa' => Absensi::tanggal($tanggal)->where('status', 'alpa')->count(),
        ];

        return view('absensi.index', compact('absensiList', 'kelasList', 'stats', 'tanggal', 'kelasId', 'status'));
    }

    /**
     * Show form to input attendance for a class.
     */
    public function create(Request $request)
    {
        $user = Auth::user();

        if (!$user->canManage() && !$user->isGuru() && !$user->isStaff()) {
            return redirect()->route('absensi.index')
                ->with('error', 'Anda tidak memiliki akses untuk menginput absensi.');
        }

        $kelasId = $request->get('kelas_id');
        $tanggal = $request->get('tanggal', now()->format('Y-m-d'));

        // Get kelas list
        if ($user->canManage() || $user->isStaff()) {
            $kelasList = Kelas::with('waliKelas')->orderBy('nama')->get();
        } elseif ($user->isGuru()) {
            $kelasIds = $user->jadwal()->pluck('kelas_id')->unique();
            $kelasList = Kelas::whereIn('id', $kelasIds)->with('waliKelas')->orderBy('nama')->get();
        }

        // If kelas selected, get students
        $siswaList = collect();
        $kelas = null;
        $existingAbsensi = collect();

        if ($kelasId) {
            $kelas = Kelas::findOrFail($kelasId);
            $siswaList = User::where('role', 'siswa')
                ->where('kelas_id', $kelasId)
                ->orderBy('name')
                ->get();

            // Check existing attendance for this date
            $existingAbsensi = Absensi::where('kelas_id', $kelasId)
                ->whereDate('tanggal', $tanggal)
                ->pluck('status', 'siswa_id');
        }

        return view('absensi.create', compact('kelasList', 'siswaList', 'kelas', 'kelasId', 'tanggal', 'existingAbsensi'));
    }

    /**
     * Store attendance data.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->canManage() && !$user->isGuru() && !$user->isStaff()) {
            return redirect()->route('absensi.index')
                ->with('error', 'Anda tidak memiliki akses untuk menginput absensi.');
        }

        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date',
            'absensi' => 'required|array',
            'absensi.*.status' => 'required|in:hadir,izin,sakit,alpa',
            'absensi.*.keterangan' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->absensi as $siswaId => $data) {
                Absensi::updateOrCreate(
                    [
                        'siswa_id' => $siswaId,
                        'kelas_id' => $request->kelas_id,
                        'tanggal' => $request->tanggal,
                    ],
                    [
                        'status' => $data['status'],
                        'keterangan' => $data['keterangan'] ?? null,
                        'recorded_by' => $user->id,
                    ]
                );
            }

            DB::commit();

            return redirect()->route('absensi.index', [
                'kelas_id' => $request->kelas_id,
                'tanggal' => $request->tanggal
            ])->with('success', 'Absensi berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show rekap absensi per siswa.
     */
    public function rekap(Request $request)
    {
        $user = Auth::user();

        // Only siswa can access their own rekap, others need to select
        if ($user->isSiswa()) {
            $siswaId = $user->id;
            $siswa = $user;
        } else {
            $siswaId = $request->get('siswa_id');
            $siswa = $siswaId ? User::findOrFail($siswaId) : null;
        }

        $bulan = $request->get('bulan', now()->format('m'));
        $tahun = $request->get('tahun', now()->format('Y'));

        $absensiList = collect();
        $stats = [];

        if ($siswa) {
            $absensiList = Absensi::where('siswa_id', $siswa->id)
                ->bulan($bulan, $tahun)
                ->orderBy('tanggal')
                ->get();

            $stats = [
                'total' => $absensiList->count(),
                'hadir' => $absensiList->where('status', 'hadir')->count(),
                'izin' => $absensiList->where('status', 'izin')->count(),
                'sakit' => $absensiList->where('status', 'sakit')->count(),
                'alpa' => $absensiList->where('status', 'alpa')->count(),
                'persentase_hadir' => $absensiList->count() > 0 
                    ? round(($absensiList->where('status', 'hadir')->count() / $absensiList->count()) * 100, 1) 
                    : 0
            ];
        }

        // For non-siswa, get siswa list for selection
        $siswaList = collect();
        if (!$user->isSiswa()) {
            if ($user->canManage() || $user->isStaff()) {
                $siswaList = User::where('role', 'siswa')
                    ->whereNotNull('kelas_id')
                    ->with('kelas')
                    ->orderBy('name')
                    ->get();
            } elseif ($user->isGuru()) {
                $kelasIds = $user->jadwal()->pluck('kelas_id')->unique();
                $siswaList = User::where('role', 'siswa')
                    ->whereIn('kelas_id', $kelasIds)
                    ->with('kelas')
                    ->orderBy('name')
                    ->get();
            }
        }

        return view('absensi.rekap', compact('siswa', 'absensiList', 'stats', 'bulan', 'tahun', 'siswaList'));
    }
}

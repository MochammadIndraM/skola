<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AkademikController extends Controller
{
    /**
     * Display schedule based on user role.
     * - Siswa: Shows their class schedule
     * - Guru: Shows their teaching schedule
     * - Other roles: Shows all schedules
     */
    public function jadwal(Request $request)
    {
        $user = Auth::user();
        
        // For students - show their class schedule
        if ($user->isSiswa()) {
            // Check if student has a class assigned
            if (!$user->kelas_id) {
                return view('akademik.jadwal', [
                    'jadwalPerHari' => [],
                    'kelas' => null,
                    'message' => 'Anda belum terdaftar di kelas manapun. Silakan hubungi admin.',
                    'userRole' => 'siswa'
                ]);
            }

            // Get schedule for student's class
            $jadwalPerHari = JadwalPelajaran::with(['mapel', 'guru', 'kelas'])
                ->where('kelas_id', $user->kelas_id)
                ->orderByRaw("
                    CASE hari
                        WHEN 'senin' THEN 1
                        WHEN 'selasa' THEN 2
                        WHEN 'rabu' THEN 3
                        WHEN 'kamis' THEN 4
                        WHEN 'jumat' THEN 5
                        WHEN 'sabtu' THEN 6
                        WHEN 'minggu' THEN 7
                    END
                ")
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');

            return view('akademik.jadwal', [
                'jadwalPerHari' => $jadwalPerHari,
                'kelas' => $user->kelas,
                'message' => null,
                'userRole' => 'siswa'
            ]);
        }
        
        // For guru - show their teaching schedule
        if ($user->isGuru()) {
            $jadwalPerHari = JadwalPelajaran::with(['mapel', 'guru', 'kelas'])
                ->where('guru_id', $user->id)
                ->orderByRaw("
                    CASE hari
                        WHEN 'senin' THEN 1
                        WHEN 'selasa' THEN 2
                        WHEN 'rabu' THEN 3
                        WHEN 'kamis' THEN 4
                        WHEN 'jumat' THEN 5
                        WHEN 'sabtu' THEN 6
                        WHEN 'minggu' THEN 7
                    END
                ")
                ->orderBy('jam_mulai')
                ->get()
                ->groupBy('hari');

            return view('akademik.jadwal', [
                'jadwalPerHari' => $jadwalPerHari,
                'kelas' => null,
                'message' => $jadwalPerHari->isEmpty() ? 'Anda belum memiliki jadwal mengajar.' : null,
                'userRole' => 'guru'
            ]);
        }
        
        // For management roles (admin, kepala sekolah, staff) - show all schedules or filtered
        $kelasId = $request->get('kelas_id');
        
        $query = JadwalPelajaran::with(['mapel', 'guru', 'kelas']);
        
        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }
        
        $jadwalPerHari = $query->orderByRaw("
                CASE hari
                    WHEN 'senin' THEN 1
                    WHEN 'selasa' THEN 2
                    WHEN 'rabu' THEN 3
                    WHEN 'kamis' THEN 4
                    WHEN 'jumat' THEN 5
                    WHEN 'sabtu' THEN 6
                    WHEN 'minggu' THEN 7
                END
            ")
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy('hari');

        return view('akademik.jadwal', [
            'jadwalPerHari' => $jadwalPerHari,
            'kelas' => null,
            'message' => $jadwalPerHari->isEmpty() ? 'Belum ada jadwal pelajaran yang terdaftar.' : null,
            'userRole' => 'management'
        ]);
    }
}

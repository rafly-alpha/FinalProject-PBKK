<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $taAktif = TahunAjaran::active();
        $hariMap = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        $hariIni = $hariMap[now()->format('l')] ?? 'Senin';

        // Pengumuman sesuai role
        $pengumumanQuery = Pengumuman::with('user')
            ->orderByDesc('is_pinned')
            ->orderByDesc('tanggal_publish')
            ->orderByDesc('id');

        if ($user->isGuru()) {
            $pengumumanQuery->whereIn('target_role', ['semua', 'guru']);
        } elseif ($user->isSiswa()) {
            $pengumumanQuery->whereIn('target_role', ['semua', 'siswa']);
        }
        $pengumuman = $pengumumanQuery->take(5)->get();

        if ($user->isAdmin()) {
            $stats = [
                'siswa' => Siswa::count(),
                'guru' => Guru::count(),
                'kelas' => Kelas::count(),
                'mapel' => Mapel::count(),
            ];

            // Grafik rata-rata nilai per kelas
            $nilaiPerKelas = Kelas::select('kelas.nama_kelas', DB::raw('ROUND(AVG(nilai.nilai_akhir), 2) as rata_rata'))
                ->leftJoin('siswa', 'siswa.kelas_id', '=', 'kelas.id')
                ->leftJoin('nilai', function ($join) use ($taAktif) {
                    $join->on('nilai.siswa_id', '=', 'siswa.id');
                    if ($taAktif) {
                        $join->where('nilai.tahun_ajaran_id', '=', $taAktif->id);
                    }
                })
                ->groupBy('kelas.id', 'kelas.nama_kelas')
                ->orderBy('kelas.nama_kelas')
                ->get();

            // Grafik distribusi absensi
            $absensiSummary = Absensi::when($taAktif, fn($q) => $q->where('tahun_ajaran_id', $taAktif->id))
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray();

            $absensiChart = [
                'Hadir' => $absensiSummary['Hadir'] ?? 0,
                'Izin' => $absensiSummary['Izin'] ?? 0,
                'Sakit' => $absensiSummary['Sakit'] ?? 0,
                'Alpa' => $absensiSummary['Alpa'] ?? 0,
            ];

            return view('dashboard', compact('user', 'taAktif', 'stats', 'nilaiPerKelas', 'absensiChart', 'pengumuman', 'hariIni'));
        }

        if ($user->isGuru()) {
            $guru = $user->guru;
            $mapelDiampu = $guru ? Mapel::where('guru_id', $guru->id)->get() : collect();
            $kelasPerwalian = $guru ? Kelas::where('wali_kelas_id', $guru->id)->withCount('siswa')->get() : collect();
            $jadwalHariIni = ($guru && $taAktif)
                ? JadwalPelajaran::with(['kelas', 'mapel'])
                    ->where('tahun_ajaran_id', $taAktif->id)
                    ->where('guru_id', $guru->id)
                    ->where('hari', $hariIni)
                    ->orderBy('jam_mulai')
                    ->get()
                : collect();

            $totalNilaiDiinput = ($guru && $taAktif)
                ? Nilai::where('tahun_ajaran_id', $taAktif->id)->where('guru_id', $guru->id)->count()
                : 0;

            return view('dashboard', compact('user', 'taAktif', 'guru', 'mapelDiampu', 'kelasPerwalian', 'jadwalHariIni', 'totalNilaiDiinput', 'pengumuman', 'hariIni'));
        }

        // Siswa
        $siswa = $user->siswa?->load('kelas.waliKelas');
        $jadwalHariIni = ($siswa && $siswa->kelas_id && $taAktif)
            ? JadwalPelajaran::with(['mapel', 'guru'])
                ->where('tahun_ajaran_id', $taAktif->id)
                ->where('kelas_id', $siswa->kelas_id)
                ->where('hari', $hariIni)
                ->orderBy('jam_mulai')
                ->get()
            : collect();

        $nilaiSiswa = ($siswa && $taAktif)
            ? Nilai::with('mapel')->where('tahun_ajaran_id', $taAktif->id)->where('siswa_id', $siswa->id)->get()
            : collect();

        $rataRataNilai = $nilaiSiswa->count() > 0 ? round($nilaiSiswa->avg('nilai_akhir'), 2) : 0;

        $absensiRaw = ($siswa && $taAktif)
            ? Absensi::where('tahun_ajaran_id', $taAktif->id)
                ->where('siswa_id', $siswa->id)
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray()
            : [];

        $totalAbsen = array_sum($absensiRaw);
        $persenHadir = $totalAbsen > 0 ? round((($absensiRaw['Hadir'] ?? 0) / $totalAbsen) * 100, 1) : 100;

        return view('dashboard', compact('user', 'taAktif', 'siswa', 'jadwalHariIni', 'nilaiSiswa', 'rataRataNilai', 'absensiRaw', 'persenHadir', 'pengumuman', 'hariIni'));
    }
}

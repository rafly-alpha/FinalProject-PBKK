<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\CatatanWaliKelas;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RaporController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $taList = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();
        $taAktif = $request->filled('tahun_ajaran_id')
            ? TahunAjaran::find($request->tahun_ajaran_id)
            : TahunAjaran::active();

        if ($user->isSiswa()) {
            $siswa = $user->siswa?->load('kelas.waliKelas');
            $rankings = ($siswa && $siswa->kelas_id && $taAktif)
                ? $this->buildClassRanking($siswa->kelas_id, $taAktif->id)
                : collect();
            $myRank = $rankings->firstWhere('siswa.id', $siswa?->id);
            $kelasList = collect();
            $kelasId = $siswa?->kelas_id;

            return view('rapor.index', compact('taList', 'taAktif', 'kelasList', 'kelasId', 'rankings', 'myRank', 'siswa'));
        }

        $kelasQuery = Kelas::orderBy('nama_kelas');
        if ($user->isGuru() && $user->guru) {
            $kelasWaliIds = Kelas::where('wali_kelas_id', $user->guru->id)->pluck('id');
            if ($kelasWaliIds->isNotEmpty()) {
                $kelasQuery->whereIn('id', $kelasWaliIds);
            }
        }
        $kelasList = $kelasQuery->get();
        $kelasId = $request->input('kelas_id', $kelasList->first()?->id);

        $rankings = ($kelasId && $taAktif)
            ? $this->buildClassRanking((int) $kelasId, $taAktif->id)
            : collect();

        return view('rapor.index', compact('taList', 'taAktif', 'kelasList', 'kelasId', 'rankings'));
    }

    public function pdf(Request $request, Siswa $siswa)
    {
        $user = Auth::user();
        if ($user->isSiswa() && $user->siswa?->id !== $siswa->id) {
            abort(403, 'Anda hanya dapat mengunduh rapor milik sendiri.');
        }

        $taAktif = $request->filled('tahun_ajaran_id')
            ? TahunAjaran::findOrFail($request->tahun_ajaran_id)
            : TahunAjaran::active();

        $siswa->load('kelas.waliKelas');

        $nilais = Nilai::with('mapel')
            ->where('tahun_ajaran_id', $taAktif->id)
            ->where('siswa_id', $siswa->id)
            ->get();

        $rataRata = $nilais->count() > 0 ? round($nilais->avg('nilai_akhir'), 2) : 0;

        $rankings = $siswa->kelas_id ? $this->buildClassRanking($siswa->kelas_id, $taAktif->id) : collect();
        $rankInfo = $rankings->firstWhere('siswa.id', $siswa->id);
        $ranking = $rankInfo['ranking'] ?? '-';
        $totalSiswaKelas = $rankings->count();

        $absensiRaw = Absensi::where('tahun_ajaran_id', $taAktif->id)
            ->where('siswa_id', $siswa->id)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $absensi = [
            'Hadir' => $absensiRaw['Hadir'] ?? 0,
            'Izin' => $absensiRaw['Izin'] ?? 0,
            'Sakit' => $absensiRaw['Sakit'] ?? 0,
            'Alpa' => $absensiRaw['Alpa'] ?? 0,
        ];

        $catatan = CatatanWaliKelas::where('tahun_ajaran_id', $taAktif->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        $pdf = Pdf::loadView('rapor.pdf', compact(
            'siswa',
            'taAktif',
            'nilais',
            'rataRata',
            'ranking',
            'totalSiswaKelas',
            'absensi',
            'catatan'
        ))->setPaper('a4', 'portrait');

        $filename = 'Rapor_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $siswa->nama) . '_' . str_replace('/', '-', $taAktif->nama) . '.pdf';
        return $pdf->stream($filename);
    }

    private function buildClassRanking(int $kelasId, int $tahunAjaranId)
    {
        $siswas = Siswa::where('kelas_id', $kelasId)->orderBy('nama')->get();

        $rows = $siswas->map(function ($s) use ($tahunAjaranId) {
            $nilaiSiswa = Nilai::where('tahun_ajaran_id', $tahunAjaranId)
                ->where('siswa_id', $s->id)
                ->get();

            $total = round($nilaiSiswa->sum('nilai_akhir'), 2);
            $avg = $nilaiSiswa->count() > 0 ? round($nilaiSiswa->avg('nilai_akhir'), 2) : 0;

            return [
                'siswa' => $s,
                'jumlah_mapel' => $nilaiSiswa->count(),
                'total_nilai' => $total,
                'rata_rata' => $avg,
            ];
        })->sortByDesc('rata_rata')->values();

        return $rows->map(function ($row, $idx) {
            $row['ranking'] = $idx + 1;
            return $row;
        });
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $taAktif = TahunAjaran::active();
        $kelasId = $request->input('kelas_id');
        $tanggal = $request->input('tanggal');

        $query = Absensi::with(['siswa', 'kelas', 'mapel', 'guru'])
            ->when($taAktif, fn($q) => $q->where('tahun_ajaran_id', $taAktif->id))
            ->when($tanggal, fn($q) => $q->whereDate('tanggal', $tanggal));

        if ($user->isSiswa()) {
            $query->where('siswa_id', $user->siswa?->id ?? 0);
        } elseif ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }

        $absensis = $query->orderByDesc('tanggal')->orderBy('kelas_id')->paginate(15)->withQueryString();
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('absensi.index', compact('absensis', 'kelasList', 'kelasId', 'tanggal', 'taAktif'));
    }

    public function create(Request $request)
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mapelList = Mapel::orderBy('nama_mapel')->get();

        $kelasId = $request->input('kelas_id', $kelasList->first()?->id);
        $tanggal = $request->input('tanggal', now()->format('Y-m-d'));
        $mapelId = $request->input('mapel_id');

        $siswas = $kelasId ? Siswa::where('kelas_id', $kelasId)->orderBy('nama')->get() : collect();
        $taAktif = TahunAjaran::active();

        $existing = collect();
        if ($kelasId && $taAktif) {
            $existing = Absensi::where('tahun_ajaran_id', $taAktif->id)
                ->where('kelas_id', $kelasId)
                ->whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('siswa_id');
        }

        return view('absensi.create', compact('kelasList', 'mapelList', 'kelasId', 'tanggal', 'mapelId', 'siswas', 'existing', 'taAktif'));
    }

    public function store(Request $request)
    {
        $taAktif = TahunAjaran::active();
        if (!$taAktif) {
            return back()->with('error', 'Belum ada Tahun Ajaran aktif.');
        }

        $validated = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'tanggal' => ['required', 'date'],
            'mapel_id' => ['nullable', 'exists:mapel,id'],
            'status' => ['required', 'array'],
            'status.*' => ['required', 'in:Hadir,Izin,Sakit,Alpa'],
            'keterangan' => ['nullable', 'array'],
        ]);

        $guruId = Auth::user()->guru?->id;

        foreach ($validated['status'] as $siswaId => $status) {
            Absensi::updateOrCreate(
                [
                    'tahun_ajaran_id' => $taAktif->id,
                    'kelas_id' => $validated['kelas_id'],
                    'siswa_id' => $siswaId,
                    'tanggal' => $validated['tanggal'],
                ],
                [
                    'mapel_id' => $validated['mapel_id'] ?? null,
                    'guru_id' => $guruId,
                    'status' => $status,
                    'keterangan' => $validated['keterangan'][$siswaId] ?? null,
                ]
            );
        }

        return redirect()->route('absensi.index', [
            'kelas_id' => $validated['kelas_id'],
            'tanggal' => $validated['tanggal'],
        ])->with('success', 'Data presensi berhasil disimpan.');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();
        return back()->with('success', 'Data presensi berhasil dihapus.');
    }
}

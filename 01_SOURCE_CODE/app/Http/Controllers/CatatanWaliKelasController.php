<?php

namespace App\Http\Controllers;

use App\Models\CatatanWaliKelas;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatatanWaliKelasController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $taAktif = TahunAjaran::active();

        $kelasQuery = Kelas::orderBy('nama_kelas');
        if ($user->isGuru() && $user->guru) {
            $kelasQuery->where('wali_kelas_id', $user->guru->id);
        }
        $kelasList = $kelasQuery->get();

        $kelasId = $request->input('kelas_id', $kelasList->first()?->id);
        $siswas = $kelasId ? Siswa::where('kelas_id', $kelasId)->orderBy('nama')->get() : collect();

        $catatanMap = ($taAktif && $siswas->isNotEmpty())
            ? CatatanWaliKelas::where('tahun_ajaran_id', $taAktif->id)
                ->whereIn('siswa_id', $siswas->pluck('id'))
                ->get()
                ->keyBy('siswa_id')
            : collect();

        return view('catatan_wali.index', compact('kelasList', 'kelasId', 'siswas', 'catatanMap', 'taAktif'));
    }

    public function store(Request $request)
    {
        $taAktif = TahunAjaran::active();
        if (!$taAktif) {
            return back()->with('error', 'Belum ada Tahun Ajaran aktif.');
        }

        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'sikap_spiritual' => ['required', 'in:Sangat Baik,Baik,Cukup'],
            'sikap_sosial' => ['required', 'in:Sangat Baik,Baik,Cukup'],
            'catatan' => ['required', 'string', 'max:1000'],
        ]);

        $siswa = Siswa::with('kelas')->findOrFail($validated['siswa_id']);
        $guruId = Auth::user()->guru?->id ?? $siswa->kelas?->wali_kelas_id;

        CatatanWaliKelas::updateOrCreate(
            [
                'tahun_ajaran_id' => $taAktif->id,
                'siswa_id' => $siswa->id,
            ],
            [
                'guru_id' => $guruId,
                'sikap_spiritual' => $validated['sikap_spiritual'],
                'sikap_sosial' => $validated['sikap_sosial'],
                'catatan' => $validated['catatan'],
            ]
        );

        return back()->with('success', "Catatan wali kelas untuk {$siswa->nama} berhasil disimpan.");
    }
}

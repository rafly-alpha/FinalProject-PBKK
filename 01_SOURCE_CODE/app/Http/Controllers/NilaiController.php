<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $taList = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();
        $taAktif = $request->filled('tahun_ajaran_id')
            ? TahunAjaran::find($request->tahun_ajaran_id)
            : TahunAjaran::active();

        $kelasId = $request->input('kelas_id');
        $mapelId = $request->input('mapel_id');

        $query = Nilai::with(['siswa.kelas', 'mapel', 'guru', 'tahunAjaran'])
            ->when($taAktif, fn($q) => $q->where('tahun_ajaran_id', $taAktif->id))
            ->when($mapelId, fn($q) => $q->where('mapel_id', $mapelId));

        if ($user->isSiswa()) {
            $query->where('siswa_id', $user->siswa?->id ?? 0);
        } else {
            if ($user->isGuru() && $user->guru) {
                $mapelGuruIds = Mapel::where('guru_id', $user->guru->id)->pluck('id');
                $kelasWaliIds = Kelas::where('wali_kelas_id', $user->guru->id)->pluck('id');
                $query->where(function ($sub) use ($mapelGuruIds, $kelasWaliIds) {
                    $sub->whereIn('mapel_id', $mapelGuruIds)
                        ->orWhereHas('siswa', fn($sq) => $sq->whereIn('kelas_id', $kelasWaliIds));
                });
            }
            if ($kelasId) {
                $query->whereHas('siswa', fn($sq) => $sq->where('kelas_id', $kelasId));
            }
        }

        $nilais = $query->orderByDesc('updated_at')->paginate(15)->withQueryString();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mapelList = $user->isGuru() && $user->guru
            ? Mapel::where('guru_id', $user->guru->id)->orderBy('nama_mapel')->get()
            : Mapel::orderBy('nama_mapel')->get();

        return view('nilai.index', compact('nilais', 'taList', 'taAktif', 'kelasList', 'mapelList', 'kelasId', 'mapelId'));
    }

    public function create()
    {
        $user = Auth::user();
        $taAktif = TahunAjaran::active();
        $siswas = Siswa::with('kelas')->orderBy('nama')->get();
        $mapels = ($user->isGuru() && $user->guru)
            ? Mapel::where('guru_id', $user->guru->id)->orderBy('nama_mapel')->get()
            : Mapel::orderBy('nama_mapel')->get();

        return view('nilai.form', [
            'nilai' => new Nilai(['tahun_ajaran_id' => $taAktif?->id]),
            'taList' => TahunAjaran::orderByDesc('is_active')->get(),
            'siswas' => $siswas,
            'mapels' => $mapels,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'siswa_id' => ['required', 'exists:siswa,id'],
            'mapel_id' => ['required', 'exists:mapel,id'],
            'nilai_tugas' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_uts' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_uas' => ['required', 'numeric', 'min:0', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ], [
            'nilai_tugas.max' => 'Nilai tugas maksimal 100.',
            'nilai_uts.max' => 'Nilai UTS maksimal 100.',
            'nilai_uas.max' => 'Nilai UAS maksimal 100.',
        ]);

        $calc = Nilai::hitung(
            (float) $validated['nilai_tugas'],
            (float) $validated['nilai_uts'],
            (float) $validated['nilai_uas']
        );

        $mapel = Mapel::find($validated['mapel_id']);
        $guruId = Auth::user()->guru?->id ?? $mapel?->guru_id;

        Nilai::updateOrCreate(
            [
                'tahun_ajaran_id' => $validated['tahun_ajaran_id'],
                'siswa_id' => $validated['siswa_id'],
                'mapel_id' => $validated['mapel_id'],
            ],
            [
                'guru_id' => $guruId,
                'nilai_tugas' => $validated['nilai_tugas'],
                'nilai_uts' => $validated['nilai_uts'],
                'nilai_uas' => $validated['nilai_uas'],
                'nilai_akhir' => $calc['nilai_akhir'],
                'predikat' => $calc['predikat'],
                'deskripsi' => $validated['deskripsi'] ?: $calc['deskripsi'],
            ]
        );

        return redirect()->route('nilai.index')->with('success', 'Nilai siswa berhasil disimpan (Nilai Akhir & Predikat dihitung otomatis).');
    }

    public function edit(Nilai $nilai)
    {
        $user = Auth::user();
        $siswas = Siswa::with('kelas')->orderBy('nama')->get();
        $mapels = ($user->isGuru() && $user->guru)
            ? Mapel::where('guru_id', $user->guru->id)->orderBy('nama_mapel')->get()
            : Mapel::orderBy('nama_mapel')->get();

        return view('nilai.form', [
            'nilai' => $nilai,
            'taList' => TahunAjaran::orderByDesc('is_active')->get(),
            'siswas' => $siswas,
            'mapels' => $mapels,
        ]);
    }

    public function update(Request $request, Nilai $nilai)
    {
        $validated = $request->validate([
            'nilai_tugas' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_uts' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_uas' => ['required', 'numeric', 'min:0', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ]);

        $calc = Nilai::hitung(
            (float) $validated['nilai_tugas'],
            (float) $validated['nilai_uts'],
            (float) $validated['nilai_uas']
        );

        $nilai->update([
            'nilai_tugas' => $validated['nilai_tugas'],
            'nilai_uts' => $validated['nilai_uts'],
            'nilai_uas' => $validated['nilai_uas'],
            'nilai_akhir' => $calc['nilai_akhir'],
            'predikat' => $calc['predikat'],
            'deskripsi' => $validated['deskripsi'] ?: $calc['deskripsi'],
        ]);

        return redirect()->route('nilai.index')->with('success', 'Nilai siswa berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil dihapus.');
    }
}

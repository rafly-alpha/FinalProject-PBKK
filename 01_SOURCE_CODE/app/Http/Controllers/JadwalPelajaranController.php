<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $taList = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();
        $taAktif = $request->filled('tahun_ajaran_id')
            ? TahunAjaran::find($request->tahun_ajaran_id)
            : TahunAjaran::active();

        $kelasId = $request->input('kelas_id');
        $hari = $request->input('hari');

        $query = JadwalPelajaran::with(['kelas', 'mapel', 'guru', 'tahunAjaran'])
            ->when($taAktif, fn($q) => $q->where('tahun_ajaran_id', $taAktif->id))
            ->when($hari, fn($q) => $q->where('hari', $hari));

        if ($user->isSiswa()) {
            $query->where('kelas_id', $user->siswa?->kelas_id ?? 0);
        } elseif ($user->isGuru()) {
            $query->where('guru_id', $user->guru?->id ?? 0);
        } elseif ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }

        $jadwals = $query->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('jam_mulai')
            ->get();

        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $hariList = JadwalPelajaran::HARI_LIST;

        return view('jadwal.index', compact('jadwals', 'taList', 'taAktif', 'kelasList', 'kelasId', 'hari', 'hariList'));
    }

    public function create()
    {
        $taAktif = TahunAjaran::active();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mapelList = Mapel::with('guru')->orderBy('nama_mapel')->get();
        $guruList = Guru::orderBy('nama')->get();
        $hariList = JadwalPelajaran::HARI_LIST;

        return view('jadwal.form', [
            'jadwal' => new JadwalPelajaran(['tahun_ajaran_id' => $taAktif?->id]),
            'taList' => TahunAjaran::orderByDesc('is_active')->get(),
            'kelasList' => $kelasList,
            'mapelList' => $mapelList,
            'guruList' => $guruList,
            'hariList' => $hariList,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateJadwal($request);

        if ($conflict = $this->findConflict($validated)) {
            return back()->withInput()->withErrors(['jam_mulai' => $conflict]);
        }

        JadwalPelajaran::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function edit(JadwalPelajaran $jadwal)
    {
        return view('jadwal.form', [
            'jadwal' => $jadwal,
            'taList' => TahunAjaran::orderByDesc('is_active')->get(),
            'kelasList' => Kelas::orderBy('nama_kelas')->get(),
            'mapelList' => Mapel::with('guru')->orderBy('nama_mapel')->get(),
            'guruList' => Guru::orderBy('nama')->get(),
            'hariList' => JadwalPelajaran::HARI_LIST,
        ]);
    }

    public function update(Request $request, JadwalPelajaran $jadwal)
    {
        $validated = $this->validateJadwal($request);

        if ($conflict = $this->findConflict($validated, $jadwal->id)) {
            return back()->withInput()->withErrors(['jam_mulai' => $conflict]);
        }

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(JadwalPelajaran $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    private function validateJadwal(Request $request): array
    {
        return $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajaran,id'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mapel_id' => ['required', 'exists:mapel,id'],
            'guru_id' => ['required', 'exists:guru,id'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'ruangan' => ['nullable', 'string', 'max:50'],
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);
    }

    private function findConflict(array $data, ?int $ignoreId = null): ?string
    {
        $overlap = function ($q) use ($data) {
            $q->where('jam_mulai', '<', $data['jam_selesai'])
                ->where('jam_selesai', '>', $data['jam_mulai']);
        };

        $kelasConflict = JadwalPelajaran::where('tahun_ajaran_id', $data['tahun_ajaran_id'])
            ->where('hari', $data['hari'])
            ->where('kelas_id', $data['kelas_id'])
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->where($overlap)
            ->exists();

        if ($kelasConflict) {
            return 'Bentrok jadwal! Kelas ini sudah memiliki jadwal pada hari dan jam tersebut.';
        }

        $guruConflict = JadwalPelajaran::where('tahun_ajaran_id', $data['tahun_ajaran_id'])
            ->where('hari', $data['hari'])
            ->where('guru_id', $data['guru_id'])
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->where($overlap)
            ->exists();

        if ($guruConflict) {
            return 'Bentrok jadwal! Guru tersebut sudah mengajar di kelas lain pada hari dan jam tersebut.';
        }

        return null;
    }
}

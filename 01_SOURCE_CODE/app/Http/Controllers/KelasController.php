<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $tingkat = $request->input('tingkat');
        $search = $request->input('search');

        $kelasList = Kelas::with('waliKelas')
            ->withCount('siswa')
            ->when($tingkat, fn($q) => $q->where('tingkat', $tingkat))
            ->when($search, function ($q) use ($search) {
                $q->where('nama_kelas', 'like', "%{$search}%")
                    ->orWhere('jurusan', 'like', "%{$search}%");
            })
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        return view('kelas.index', compact('kelasList', 'tingkat', 'search'));
    }

    public function create()
    {
        $gurus = Guru::orderBy('nama')->get();
        return view('kelas.form', ['kelas' => new Kelas(), 'gurus' => $gurus]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:50', 'unique:kelas,nama_kelas'],
            'tingkat' => ['required', 'in:X,XI,XII'],
            'jurusan' => ['required', 'string', 'max:50'],
            'wali_kelas_id' => ['nullable', 'exists:guru,id'],
            'kapasitas' => ['required', 'integer', 'min:5', 'max:60'],
        ], [
            'nama_kelas.unique' => 'Nama kelas sudah terdaftar.',
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kela)
    {
        $gurus = Guru::orderBy('nama')->get();
        return view('kelas.form', ['kelas' => $kela, 'gurus' => $gurus]);
    }

    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:50', Rule::unique('kelas', 'nama_kelas')->ignore($kela->id)],
            'tingkat' => ['required', 'in:X,XI,XII'],
            'jurusan' => ['required', 'string', 'max:50'],
            'wali_kelas_id' => ['nullable', 'exists:guru,id'],
            'kapasitas' => ['required', 'integer', 'min:5', 'max:60'],
        ]);

        $kela->update($validated);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil dihapus.');
    }
}

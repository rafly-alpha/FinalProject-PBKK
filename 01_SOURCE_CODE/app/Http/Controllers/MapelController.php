<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MapelController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');

        $mapels = Mapel::with('guru')
            ->when($search, function ($q) use ($search) {
                $q->where('nama_mapel', 'like', "%{$search}%")
                    ->orWhere('kode_mapel', 'like', "%{$search}%");
            })
            ->when($kategori, fn($q) => $q->where('kategori', $kategori))
            ->orderBy('kode_mapel')
            ->paginate(10)
            ->withQueryString();

        return view('mapel.index', compact('mapels', 'search', 'kategori'));
    }

    public function create()
    {
        $gurus = Guru::orderBy('nama')->get();
        return view('mapel.form', ['mapel' => new Mapel(['kkm' => 75]), 'gurus' => $gurus]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20', 'unique:mapel,kode_mapel'],
            'nama_mapel' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'in:Wajib,Kejuruan,Muatan Lokal'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
            'guru_id' => ['nullable', 'exists:guru,id'],
        ], [
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
        ]);

        Mapel::create($validated);

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(Mapel $mapel)
    {
        $gurus = Guru::orderBy('nama')->get();
        return view('mapel.form', compact('mapel', 'gurus'));
    }

    public function update(Request $request, Mapel $mapel)
    {
        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:20', Rule::unique('mapel', 'kode_mapel')->ignore($mapel->id)],
            'nama_mapel' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'in:Wajib,Kejuruan,Muatan Lokal'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
            'guru_id' => ['nullable', 'exists:guru,id'],
        ]);

        $mapel->update($validated);

        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}

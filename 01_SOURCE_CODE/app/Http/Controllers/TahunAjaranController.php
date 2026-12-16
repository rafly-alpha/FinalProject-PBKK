<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $items = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->paginate(10);
        return view('tahun_ajaran.index', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => [
                'required', 'string', 'max:20',
                Rule::unique('tahun_ajaran')->where(fn($q) => $q->where('semester', $request->semester)),
            ],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'nama.unique' => 'Kombinasi Tahun Ajaran dan Semester sudah ada.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        if ($request->boolean('is_active')) {
            TahunAjaran::query()->update(['is_active' => false]);
        }

        TahunAjaran::create([
            'nama' => $validated['nama'],
            'semester' => $validated['semester'],
            'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function update(Request $request, TahunAjaran $tahunAjaran)
    {
        $validated = $request->validate([
            'nama' => [
                'required', 'string', 'max:20',
                Rule::unique('tahun_ajaran')
                    ->where(fn($q) => $q->where('semester', $request->semester))
                    ->ignore($tahunAjaran->id),
            ],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $tahunAjaran->update($validated);

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function activate(TahunAjaran $tahunAjaran)
    {
        TahunAjaran::query()->update(['is_active' => false]);
        $tahunAjaran->update(['is_active' => true]);

        return redirect()->route('tahun-ajaran.index')->with('success', "Tahun ajaran {$tahunAjaran->label} sekarang aktif.");
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->is_active) {
            return back()->with('error', 'Tahun ajaran yang sedang aktif tidak dapat dihapus.');
        }

        $tahunAjaran->delete();
        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }
}

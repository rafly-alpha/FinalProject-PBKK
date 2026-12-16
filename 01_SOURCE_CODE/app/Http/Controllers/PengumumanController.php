<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Pengumuman::with('user')
            ->orderByDesc('is_pinned')
            ->orderByDesc('tanggal_publish')
            ->orderByDesc('id');

        if ($user->isGuru()) {
            $query->whereIn('target_role', ['semua', 'guru']);
        } elseif ($user->isSiswa()) {
            $query->whereIn('target_role', ['semua', 'siswa']);
        }

        $pengumumans = $query->paginate(10);
        return view('pengumuman.index', compact('pengumumans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string'],
            'target_role' => ['required', 'in:semua,guru,siswa'],
            'tanggal_publish' => ['required', 'date'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        Pengumuman::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'target_role' => $validated['target_role'],
            'tanggal_publish' => $validated['tanggal_publish'],
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $pengumuman->user_id !== $user->id) {
            abort(403);
        }

        $pengumuman->delete();
        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}

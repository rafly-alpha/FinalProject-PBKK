@extends('layouts.app')

@section('title', 'Pengumuman Akademik')
@section('page-title', 'Pengumuman Akademik')

@section('content')
<div class="row g-4">
    @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-megaphone-fill me-2 text-danger"></i>Buat Pengumuman Baru</div>
            <div class="card-body">
                <form action="{{ route('pengumuman.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Judul Pengumuman *</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Isi Pengumuman *</label>
                        <textarea name="isi" rows="4" class="form-control" required></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Target Role</label>
                            <select name="target_role" class="form-select">
                                <option value="semua">Semua</option>
                                <option value="guru">Khusus Guru</option>
                                <option value="siswa">Khusus Siswa</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Tgl Publish</label>
                            <input type="date" name="tanggal_publish" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_pinned" value="1" id="is_pinned">
                        <label class="form-check-label small" for="is_pinned">Sematkan (Pin) di paling atas</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send me-1"></i>Publikasikan</button>
                </form>
            </div>
        </div>
    </div>
    @endif

    <div class="{{ (auth()->user()->isAdmin() || auth()->user()->isGuru()) ? 'col-lg-8' : 'col-12' }}">
        <div class="card">
            <div class="card-header">Daftar Pengumuman</div>
            <div class="list-group list-group-flush">
                @forelse($pengumumans as $p)
                    <div class="list-group-item py-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <h6 class="fw-bold mb-1">
                                    @if($p->is_pinned)
                                        <span class="badge text-bg-warning me-1"><i class="bi bi-pin-angle-fill"></i> Disematkan</span>
                                    @endif
                                    {{ $p->judul }}
                                </h6>
                                <p class="mb-2 text-muted small" style="white-space: pre-line;">{{ $p->isi }}</p>
                                <small class="text-secondary">
                                    <i class="bi bi-person me-1"></i>{{ $p->user->name }} &bull;
                                    <i class="bi bi-calendar3 me-1"></i>{{ $p->tanggal_publish->format('d M Y') }} &bull;
                                    Target: <span class="badge text-bg-light border">{{ ucfirst($p->target_role) }}</span>
                                </small>
                            </div>
                            @if(auth()->user()->isAdmin() || auth()->id() === $p->user_id)
                                <form action="{{ route('pengumuman.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted">Belum ada pengumuman.</div>
                @endforelse
            </div>
            @if($pengumumans->hasPages())
                <div class="card-footer bg-white">{{ $pengumumans->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

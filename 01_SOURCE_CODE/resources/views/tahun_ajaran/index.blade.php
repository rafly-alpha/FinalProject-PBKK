@extends('layouts.app')

@section('title', 'Tahun Ajaran')
@section('page-title', 'Tahun Ajaran & Semester Aktif')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Tahun Ajaran</div>
            <div class="card-body">
                <form action="{{ route('tahun-ajaran.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Tahun Ajaran</label>
                        <input type="text" name="nama" class="form-control" placeholder="contoh: 2026/2027" value="{{ old('nama') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Semester</label>
                        <select name="semester" class="form-select" required>
                            <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Tgl Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Tgl Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai') }}">
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active">
                        <label class="form-check-label small" for="is_active">Jadikan Tahun Ajaran Aktif</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-calendar-range me-2 text-primary"></i>Daftar Tahun Ajaran</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tahun Ajaran</th>
                                <th>Semester</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $item->nama }}</td>
                                <td>{{ $item->semester }}</td>
                                <td class="small text-muted">
                                    {{ $item->tanggal_mulai?->format('d/m/Y') ?? '-' }} s/d {{ $item->tanggal_selesai?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td>
                                    @if($item->is_active)
                                        <span class="badge text-bg-success"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                    @else
                                        <span class="badge text-bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    @if(!$item->is_active)
                                        <form action="{{ route('tahun-ajaran.activate', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-outline-success" title="Aktifkan"><i class="bi bi-check2-circle"></i> Aktifkan</button>
                                        </form>
                                        <form action="{{ route('tahun-ajaran.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tahun ajaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @else
                                        <span class="text-muted small">Sedang berjalan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data tahun ajaran.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($items->hasPages())
                <div class="card-footer bg-white">{{ $items->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

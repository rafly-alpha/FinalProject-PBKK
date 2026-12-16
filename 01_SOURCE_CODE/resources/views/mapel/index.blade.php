@extends('layouts.app')

@section('title', 'Mata Pelajaran')
@section('page-title', 'Manajemen Mata Pelajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="kategori" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach(['Wajib', 'Kejuruan', 'Muatan Lokal'] as $kat)
                    <option value="{{ $kat }}" {{ $kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kode / nama mapel..." value="{{ $search }}">
            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            @if($search || $kategori)<a href="{{ route('mapel.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
        <a href="{{ route('mapel.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Mapel</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode</th>
                        <th>Mata Pelajaran</th>
                        <th>Kategori</th>
                        <th class="text-center">KKM</th>
                        <th>Guru Pengampu</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($mapels as $m)
                    <tr>
                        <td class="ps-3"><span class="badge text-bg-dark">{{ $m->kode_mapel }}</span></td>
                        <td class="fw-semibold">{{ $m->nama_mapel }}</td>
                        <td><span class="badge text-bg-light border">{{ $m->kategori }}</span></td>
                        <td class="text-center fw-semibold">{{ $m->kkm }}</td>
                        <td>{{ $m->guru?->nama ?? '-' }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('mapel.edit', $m) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('mapel.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data mata pelajaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($mapels->hasPages())
        <div class="card-footer bg-white">{{ $mapels->links() }}</div>
    @endif
</div>
@endsection

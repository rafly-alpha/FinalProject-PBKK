@extends('layouts.app')

@section('title', 'Kelas & Jurusan')
@section('page-title', 'Manajemen Kelas & Jurusan')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="tingkat" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                <option value="">Semua Tingkat</option>
                @foreach(['X', 'XI', 'XII'] as $t)
                    <option value="{{ $t }}" {{ $tingkat == $t ? 'selected' : '' }}>Tingkat {{ $t }}</option>
                @endforeach
            </select>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kelas / jurusan..." value="{{ $search }}">
            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            @if($search || $tingkat)<a href="{{ route('kelas.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
        <a href="{{ route('kelas.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Kelas</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Jurusan</th>
                        <th>Wali Kelas</th>
                        <th>Siswa / Kapasitas</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($kelasList as $k)
                    <tr>
                        <td class="ps-3 fw-semibold">{{ $k->nama_kelas }}</td>
                        <td><span class="badge text-bg-primary">{{ $k->tingkat }}</span></td>
                        <td><span class="badge text-bg-light border">{{ $k->jurusan }}</span></td>
                        <td>{{ $k->waliKelas?->nama ?? '-' }}</td>
                        <td>{{ $k->siswa_count }} / {{ $k->kapasitas }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('kelas.edit', $k) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('kelas.destroy', $k) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kelas ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data kelas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($kelasList->hasPages())
        <div class="card-footer bg-white">{{ $kelasList->links() }}</div>
    @endif
</div>
@endsection

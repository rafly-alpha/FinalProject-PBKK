@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Manajemen Data Siswa')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="kelas_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama, NIS, NISN..." value="{{ $search }}" style="min-width:210px;">
            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            @if($search || $kelasId)<a href="{{ route('siswa.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
        <a href="{{ route('siswa.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Siswa</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">NIS / NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>L/P</th>
                        <th>Email Akun</th>
                        <th>Orang Tua</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($siswas as $s)
                    <tr>
                        <td class="ps-3 small">
                            <div class="fw-semibold">{{ $s->nis }}</div>
                            <div class="text-muted">{{ $s->nisn ?? '-' }}</div>
                        </td>
                        <td class="fw-semibold">{{ $s->nama }}</td>
                        <td><span class="badge text-bg-primary-subtle text-primary border">{{ $s->kelas?->nama_kelas ?? '-' }}</span></td>
                        <td><span class="badge text-bg-light border">{{ $s->jenis_kelamin }}</span></td>
                        <td class="small">{{ $s->user?->email }}</td>
                        <td class="small">{{ $s->nama_ortu ?? '-' }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('siswa.edit', $s) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('siswa.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data siswa dan akun loginnya?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data siswa.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($siswas->hasPages())
        <div class="card-footer bg-white">{{ $siswas->links() }}</div>
    @endif
</div>
@endsection

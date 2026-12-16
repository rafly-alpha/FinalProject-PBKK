@extends('layouts.app')

@section('title', 'Data Guru')
@section('page-title', 'Manajemen Data Guru')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama, NIP, spesialisasi..." value="{{ $search }}" style="min-width:230px;">
            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
            @if($search)<a href="{{ route('guru.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
        <a href="{{ route('guru.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Guru</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">NIP</th>
                        <th>Nama Guru</th>
                        <th>Email Akun</th>
                        <th>L/P</th>
                        <th>Spesialisasi</th>
                        <th>No. HP</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($gurus as $g)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $g->nip }}</td>
                        <td class="fw-semibold">{{ $g->nama }}</td>
                        <td class="small">{{ $g->user?->email }}</td>
                        <td><span class="badge text-bg-light border">{{ $g->jenis_kelamin }}</span></td>
                        <td>{{ $g->spesialisasi ?? '-' }}</td>
                        <td class="small">{{ $g->no_hp ?? '-' }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('guru.edit', $g) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('guru.destroy', $g) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data guru dan akun loginnya?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data guru.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($gurus->hasPages())
        <div class="card-footer bg-white">{{ $gurus->links() }}</div>
    @endif
</div>
@endsection

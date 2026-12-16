@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')
@section('page-title', 'Jadwal Pelajaran')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="tahun_ajaran_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                @foreach($taList as $ta)
                    <option value="{{ $ta->id }}" {{ $taAktif?->id == $ta->id ? 'selected' : '' }}>TA {{ $ta->label }}</option>
                @endforeach
            </select>
            @if(auth()->user()->isAdmin())
                <select name="kelas_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            @endif
            <select name="hari" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                <option value="">Semua Hari</option>
                @foreach($hariList as $h)
                    <option value="{{ $h }}" {{ $hari == $h ? 'selected' : '' }}>{{ $h }}</option>
                @endforeach
            </select>
        </form>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('jadwal.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Jadwal</a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Hari</th>
                        <th>Jam</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                        <th>Ruangan</th>
                        @if(auth()->user()->isAdmin())<th class="text-end pe-3">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody>
                @forelse($jadwals as $jd)
                    <tr>
                        <td class="ps-3 fw-semibold">{{ $jd->hari }}</td>
                        <td><span class="badge text-bg-primary">{{ substr($jd->jam_mulai, 0, 5) }} - {{ substr($jd->jam_selesai, 0, 5) }}</span></td>
                        <td><span class="badge text-bg-light border">{{ $jd->kelas->nama_kelas }}</span></td>
                        <td class="fw-semibold">{{ $jd->mapel->nama_mapel }}</td>
                        <td>{{ $jd->guru->nama }}</td>
                        <td>{{ $jd->ruangan ?? '-' }}</td>
                        @if(auth()->user()->isAdmin())
                            <td class="text-end pe-3">
                                <a href="{{ route('jadwal.edit', $jd) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('jadwal.destroy', $jd) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada jadwal pelajaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Presensi Siswa')
@section('page-title', 'Presensi / Absensi Siswa')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            @if(!auth()->user()->isSiswa())
                <select name="kelas_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            @endif
            <input type="date" name="tanggal" class="form-control form-control-sm" style="width:auto;" value="{{ $tanggal }}" onchange="this.form.submit()">
            @if($kelasId || $tanggal)<a href="{{ route('absensi.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>@endif
        </form>
        @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
            <a href="{{ route('absensi.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-clipboard-plus me-1"></i>Input Presensi Massal</a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Tanggal</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isGuru())<th class="text-end pe-3">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody>
                @forelse($absensis as $a)
                    @php
                        $badge = match($a->status) {
                            'Hadir' => 'success',
                            'Izin' => 'info',
                            'Sakit' => 'warning',
                            default => 'danger',
                        };
                    @endphp
                    <tr>
                        <td class="ps-3 small">{{ $a->tanggal->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $a->siswa->nama }}</td>
                        <td><span class="badge text-bg-light border">{{ $a->kelas->nama_kelas }}</span></td>
                        <td class="small">{{ $a->mapel?->nama_mapel ?? 'Harian' }}</td>
                        <td><span class="badge text-bg-{{ $badge }}">{{ $a->status }}</span></td>
                        <td class="small text-muted">{{ $a->keterangan ?? '-' }}</td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
                            <td class="text-end pe-3">
                                <form action="{{ route('absensi.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data presensi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data presensi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($absensis->hasPages())
        <div class="card-footer bg-white">{{ $absensis->links() }}</div>
    @endif
</div>
@endsection

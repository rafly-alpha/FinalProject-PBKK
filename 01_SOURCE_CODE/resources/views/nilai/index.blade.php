@extends('layouts.app')

@section('title', 'Nilai Akademik')
@section('page-title', 'Pengelolaan Nilai Akademik')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" class="d-flex flex-wrap gap-2">
            <select name="tahun_ajaran_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                @foreach($taList as $ta)
                    <option value="{{ $ta->id }}" {{ $taAktif?->id == $ta->id ? 'selected' : '' }}>TA {{ $ta->label }}</option>
                @endforeach
            </select>
            @if(!auth()->user()->isSiswa())
                <select name="kelas_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            @endif
            <select name="mapel_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                <option value="">Semua Mapel</option>
                @foreach($mapelList as $m)
                    <option value="{{ $m->id }}" {{ $mapelId == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                @endforeach
            </select>
        </form>
        @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
            <a href="{{ route('nilai.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Input Nilai</a>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Siswa</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Tugas</th>
                        <th class="text-center">UTS</th>
                        <th class="text-center">UAS</th>
                        <th class="text-center">Akhir</th>
                        <th class="text-center">Predikat</th>
                        <th class="text-center">Status KKM</th>
                        @if(auth()->user()->isAdmin() || auth()->user()->isGuru())<th class="text-end pe-3">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody>
                @forelse($nilais as $n)
                    <tr>
                        <td class="ps-3 fw-semibold">{{ $n->siswa->nama }}</td>
                        <td><span class="badge text-bg-light border">{{ $n->siswa->kelas?->nama_kelas ?? '-' }}</span></td>
                        <td>{{ $n->mapel->nama_mapel }} <small class="text-muted">(KKM {{ $n->mapel->kkm }})</small></td>
                        <td class="text-center">{{ $n->nilai_tugas }}</td>
                        <td class="text-center">{{ $n->nilai_uts }}</td>
                        <td class="text-center">{{ $n->nilai_uas }}</td>
                        <td class="text-center fw-bold">{{ number_format($n->nilai_akhir, 2) }}</td>
                        <td class="text-center">
                            <span class="badge text-bg-{{ $n->predikat == 'A' ? 'success' : ($n->predikat == 'B' ? 'primary' : ($n->predikat == 'C' ? 'warning' : 'danger')) }}">
                                {{ $n->predikat }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($n->is_tuntas)
                                <span class="badge text-bg-success-subtle text-success border border-success-subtle">Tuntas</span>
                            @else
                                <span class="badge text-bg-danger-subtle text-danger border border-danger-subtle">Belum Tuntas</span>
                            @endif
                        </td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
                            <td class="text-end pe-3">
                                <a href="{{ route('nilai.edit', $n) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('nilai.destroy', $n) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data nilai ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center py-4 text-muted">Belum ada data nilai.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($nilais->hasPages())
        <div class="card-footer bg-white">{{ $nilais->links() }}</div>
    @endif
</div>
@endsection

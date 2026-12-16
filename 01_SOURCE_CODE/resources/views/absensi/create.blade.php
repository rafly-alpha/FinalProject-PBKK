@extends('layouts.app')

@section('title', 'Input Presensi')
@section('page-title', 'Input Presensi Massal per Kelas')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Pilih Kelas</label>
                <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Mata Pelajaran (Opsional)</label>
                <select name="mapel_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Presensi Harian --</option>
                    @foreach($mapelList as $m)
                        <option value="{{ $m->id }}" {{ $mapelId == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100"><i class="bi bi-funnel me-1"></i>Muat Siswa</button>
            </div>
        </form>
    </div>
</div>

@if($siswas->isNotEmpty())
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar Siswa ({{ $siswas->count() }} siswa) — {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</span>
        <span class="badge text-bg-primary">TA {{ $taAktif?->label ?? '-' }}</span>
    </div>
    <form action="{{ route('absensi.store') }}" method="POST">
        @csrf
        <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
        <input type="hidden" name="mapel_id" value="{{ $mapelId }}">

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width:120px;">NIS</th>
                            <th>Nama Siswa</th>
                            <th style="width:260px;">Status Kehadiran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($siswas as $s)
                        @php $curr = $existing->get($s->id); $st = $curr?->status ?? 'Hadir'; @endphp
                        <tr>
                            <td class="ps-3 small text-muted">{{ $s->nis }}</td>
                            <td class="fw-semibold">{{ $s->nama }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    @foreach(['Hadir' => 'success', 'Izin' => 'info', 'Sakit' => 'warning', 'Alpa' => 'danger'] as $opt => $clr)
                                        <input type="radio" class="btn-check" name="status[{{ $s->id }}]" id="st_{{ $s->id }}_{{ $opt }}" value="{{ $opt }}" {{ $st == $opt ? 'checked' : '' }}>
                                        <label class="btn btn-outline-{{ $clr }}" for="st_{{ $s->id }}_{{ $opt }}">{{ $opt }}</label>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <input type="text" name="keterangan[{{ $s->id }}]" class="form-control form-control-sm" placeholder="Opsional..." value="{{ $curr?->keterangan }}">
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Presensi</button>
            <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </form>
</div>
@else
    <div class="alert alert-info">Belum ada siswa terdaftar di kelas yang dipilih.</div>
@endif
@endsection

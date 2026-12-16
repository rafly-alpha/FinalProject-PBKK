@extends('layouts.app')

@section('title', 'Export Laporan')
@section('page-title', 'Pusat Export Laporan (PDF & Excel/CSV)')

@section('content')
<div class="row g-4">
    <!-- Export Data Siswa -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-people me-2 text-primary"></i>Laporan Data Siswa</div>
            <div class="card-body">
                <p class="small text-muted">Cetak daftar siswa lengkap dengan NIS, NISN, kelas, kontak, dan nama orang tua.</p>
                <form action="{{ route('laporan.siswa') }}" method="GET" target="_blank">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Filter Kelas</label>
                        <select name="kelas_id" class="form-select form-select-sm">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="format" value="pdf" class="btn btn-sm btn-danger flex-fill"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</button>
                        <button type="submit" name="format" value="csv" class="btn btn-sm btn-success flex-fill"><i class="bi bi-file-earmark-excel me-1"></i>Excel/CSV</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Export Rekap Nilai -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-award me-2 text-success"></i>Rekap Nilai Akademik</div>
            <div class="card-body">
                <p class="small text-muted">Export rekap nilai Tugas, UTS, UAS, Nilai Akhir, Predikat, dan status ketuntasan KKM.</p>
                <form action="{{ route('laporan.nilai') }}" method="GET" target="_blank">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" class="form-select form-select-sm">
                            @foreach($taList as $ta)
                                <option value="{{ $ta->id }}" {{ $taAktif?->id == $ta->id ? 'selected' : '' }}>{{ $ta->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Filter Kelas</label>
                        <select name="kelas_id" class="form-select form-select-sm">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="format" value="pdf" class="btn btn-sm btn-danger flex-fill"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</button>
                        <button type="submit" name="format" value="csv" class="btn btn-sm btn-success flex-fill"><i class="bi bi-file-earmark-excel me-1"></i>Excel/CSV</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Export Rekap Absensi -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-clipboard-check me-2 text-warning"></i>Rekap Kehadiran Siswa</div>
            <div class="card-body">
                <p class="small text-muted">Export rekap jumlah Hadir, Izin, Sakit, Alpa, dan persentase kehadiran per siswa.</p>
                <form action="{{ route('laporan.absensi') }}" method="GET" target="_blank">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" class="form-select form-select-sm">
                            @foreach($taList as $ta)
                                <option value="{{ $ta->id }}" {{ $taAktif?->id == $ta->id ? 'selected' : '' }}>{{ $ta->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Filter Kelas</label>
                        <select name="kelas_id" class="form-select form-select-sm">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="format" value="pdf" class="btn btn-sm btn-danger flex-fill"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</button>
                        <button type="submit" name="format" value="csv" class="btn btn-sm btn-success flex-fill"><i class="bi bi-file-earmark-excel me-1"></i>Excel/CSV</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

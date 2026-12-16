@extends('layouts.app')

@section('title', 'Rapor & Ranking Kelas')
@section('page-title', 'Rapor Digital & Peringkat Kelas')

@section('content')
@if(auth()->user()->isSiswa())
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Rapor Digital Saya</span>
            <form method="GET" class="d-flex gap-2">
                <select name="tahun_ajaran_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($taList as $ta)
                        <option value="{{ $ta->id }}" {{ $taAktif?->id == $ta->id ? 'selected' : '' }}>TA {{ $ta->label }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="card-body">
            @if($siswa)
                <div class="row g-3 align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold mb-1">{{ $siswa->nama }}</h5>
                        <p class="text-muted mb-2 small">
                            NIS: <strong>{{ $siswa->nis }}</strong> &bull;
                            Kelas: <strong>{{ $siswa->kelas?->nama_kelas ?? '-' }}</strong> &bull;
                            Wali Kelas: <strong>{{ $siswa->kelas?->waliKelas?->nama ?? '-' }}</strong>
                        </p>
                        @if($myRank)
                            <div class="d-flex flex-wrap gap-3 mt-3">
                                <div class="border rounded-3 px-3 py-2 bg-light">
                                    <div class="small text-muted">Rata-rata Nilai</div>
                                    <div class="fs-4 fw-bold text-primary">{{ number_format($myRank['rata_rata'], 2) }}</div>
                                </div>
                                <div class="border rounded-3 px-3 py-2 bg-light">
                                    <div class="small text-muted">Peringkat Kelas</div>
                                    <div class="fs-4 fw-bold text-success">#{{ $myRank['ranking'] }} <small class="fs-6 text-muted">dari {{ $rankings->count() }}</small></div>
                                </div>
                                <div class="border rounded-3 px-3 py-2 bg-light">
                                    <div class="small text-muted">Jumlah Mapel</div>
                                    <div class="fs-4 fw-bold">{{ $myRank['jumlah_mapel'] }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="{{ route('rapor.pdf', ['siswa' => $siswa->id, 'tahun_ajaran_id' => $taAktif?->id]) }}" target="_blank" class="btn btn-danger btn-lg">
                            <i class="bi bi-file-earmark-pdf-fill me-2"></i>Cetak Rapor PDF
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@else
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <form method="GET" class="d-flex flex-wrap gap-2">
                <select name="tahun_ajaran_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    @foreach($taList as $ta)
                        <option value="{{ $ta->id }}" {{ $taAktif?->id == $ta->id ? 'selected' : '' }}>TA {{ $ta->label }}</option>
                    @endforeach
                </select>
                <select name="kelas_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </form>
            <span class="badge text-bg-primary">Otomatis Diurutkan Berdasarkan Rata-rata Nilai</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3 text-center" style="width:90px;">Peringkat</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th class="text-center">Jumlah Mapel</th>
                            <th class="text-center">Total Nilai</th>
                            <th class="text-center">Rata-rata</th>
                            <th class="text-end pe-3">Rapor PDF</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($rankings as $row)
                        <tr>
                            <td class="ps-3 text-center">
                                @if($row['ranking'] === 1)
                                    <span class="badge text-bg-warning fs-6"><i class="bi bi-trophy-fill me-1"></i>1</span>
                                @elseif($row['ranking'] === 2)
                                    <span class="badge text-bg-secondary fs-6">#2</span>
                                @elseif($row['ranking'] === 3)
                                    <span class="badge text-bg-info fs-6">#3</span>
                                @else
                                    <span class="fw-semibold text-muted">#{{ $row['ranking'] }}</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $row['siswa']->nis }}</td>
                            <td class="fw-semibold">{{ $row['siswa']->nama }}</td>
                            <td class="text-center">{{ $row['jumlah_mapel'] }}</td>
                            <td class="text-center">{{ number_format($row['total_nilai'], 2) }}</td>
                            <td class="text-center fw-bold text-primary">{{ number_format($row['rata_rata'], 2) }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('rapor.pdf', ['siswa' => $row['siswa']->id, 'tahun_ajaran_id' => $taAktif?->id]) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>Cetak PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data siswa/nilai pada kelas ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection

@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Akademik')

@section('content')
@if($user->isAdmin())
    <!-- Admin Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Total Siswa</div>
                        <div class="fs-3 fw-bold text-primary">{{ $stats['siswa'] }}</div>
                    </div>
                    <span class="bg-primary-subtle text-primary rounded-3 p-3"><i class="bi bi-people-fill fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Total Guru</div>
                        <div class="fs-3 fw-bold text-success">{{ $stats['guru'] }}</div>
                    </div>
                    <span class="bg-success-subtle text-success rounded-3 p-3"><i class="bi bi-person-badge-fill fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Total Kelas</div>
                        <div class="fs-3 fw-bold text-warning">{{ $stats['kelas'] }}</div>
                    </div>
                    <span class="bg-warning-subtle text-warning rounded-3 p-3"><i class="bi bi-building-fill fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Mata Pelajaran</div>
                        <div class="fs-3 fw-bold text-info">{{ $stats['mapel'] }}</div>
                    </div>
                    <span class="bg-info-subtle text-info rounded-3 p-3"><i class="bi bi-book-fill fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Charts -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bar-chart-line me-2 text-primary"></i>Rata-rata Nilai Akhir per Kelas</span>
                    <span class="badge text-bg-light border">{{ $taAktif?->label ?? '-' }}</span>
                </div>
                <div class="card-body">
                    <canvas id="nilaiChart" height="115"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-pie-chart me-2 text-success"></i>Ringkasan Kehadiran
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="absensiChart" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>

@elseif($user->isGuru())
    <!-- Guru Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Mapel Diampu</div>
                        <div class="fs-3 fw-bold text-primary">{{ $mapelDiampu->count() }}</div>
                    </div>
                    <span class="bg-primary-subtle text-primary rounded-3 p-3"><i class="bi bi-book-fill fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Kelas Perwalian</div>
                        <div class="fs-3 fw-bold text-success">{{ $kelasPerwalian->count() }}</div>
                    </div>
                    <span class="bg-success-subtle text-success rounded-3 p-3"><i class="bi bi-people-fill fs-4"></i></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Nilai Diinput ({{ $taAktif?->semester ?? '-' }})</div>
                        <div class="fs-3 fw-bold text-info">{{ $totalNilaiDiinput }}</div>
                    </div>
                    <span class="bg-info-subtle text-info rounded-3 p-3"><i class="bi bi-award-fill fs-4"></i></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock me-2 text-primary"></i>Jadwal Mengajar Hari Ini ({{ $hariIni }})</span>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @if($jadwalHariIni->isEmpty())
                        <div class="p-4 text-center text-muted small">Tidak ada jadwal mengajar pada hari {{ $hariIni }}.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr><th>Jam</th><th>Kelas</th><th>Mata Pelajaran</th><th>Ruang</th></tr>
                                </thead>
                                <tbody>
                                @foreach($jadwalHariIni as $jd)
                                    <tr>
                                        <td><span class="badge text-bg-primary">{{ substr($jd->jam_mulai, 0, 5) }} - {{ substr($jd->jam_selesai, 0, 5) }}</span></td>
                                        <td class="fw-semibold">{{ $jd->kelas->nama_kelas }}</td>
                                        <td>{{ $jd->mapel->nama_mapel }}</td>
                                        <td>{{ $jd->ruangan ?? '-' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-lightning-charge me-2 text-warning"></i>Pintasan Cepat</div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('absensi.create') }}" class="btn btn-outline-primary text-start"><i class="bi bi-clipboard-check me-2"></i>Input Presensi Siswa</a>
                    <a href="{{ route('nilai.create') }}" class="btn btn-outline-success text-start"><i class="bi bi-plus-circle me-2"></i>Input Nilai Mata Pelajaran</a>
                    <a href="{{ route('catatan-wali.index') }}" class="btn btn-outline-secondary text-start"><i class="bi bi-journal-text me-2"></i>Isi Catatan Wali Kelas</a>
                    <a href="{{ route('rapor.index') }}" class="btn btn-outline-danger text-start"><i class="bi bi-file-earmark-pdf me-2"></i>Lihat Ranking & Cetak Rapor</a>
                </div>
            </div>
        </div>
    </div>

@else
    <!-- Siswa Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Kelas & Wali Kelas</div>
                    <div class="fs-4 fw-bold text-primary">{{ $siswa?->kelas?->nama_kelas ?? 'Belum Diatur' }}</div>
                    <div class="small text-muted">Wali: {{ $siswa?->kelas?->waliKelas?->nama ?? '-' }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Rata-rata Nilai ({{ $taAktif?->semester ?? '-' }})</div>
                    <div class="fs-3 fw-bold text-success">{{ number_format($rataRataNilai, 2) }}</div>
                    <div class="small text-muted">Dari {{ $nilaiSiswa->count() }} mata pelajaran</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Persentase Kehadiran</div>
                    <div class="fs-3 fw-bold text-info">{{ $persenHadir }}%</div>
                    <div class="small text-muted">
                        H: {{ $absensiRaw['Hadir'] ?? 0 }} | I: {{ $absensiRaw['Izin'] ?? 0 }} | S: {{ $absensiRaw['Sakit'] ?? 0 }} | A: {{ $absensiRaw['Alpa'] ?? 0 }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock me-2 text-primary"></i>Jadwal Pelajaran Hari Ini ({{ $hariIni }})</span>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-outline-primary">Jadwal Lengkap</a>
                </div>
                <div class="card-body p-0">
                    @if($jadwalHariIni->isEmpty())
                        <div class="p-4 text-center text-muted small">Tidak ada jadwal pelajaran hari {{ $hariIni }}.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr><th>Jam</th><th>Mata Pelajaran</th><th>Guru</th><th>Ruang</th></tr>
                                </thead>
                                <tbody>
                                @foreach($jadwalHariIni as $jd)
                                    <tr>
                                        <td><span class="badge text-bg-primary">{{ substr($jd->jam_mulai, 0, 5) }} - {{ substr($jd->jam_selesai, 0, 5) }}</span></td>
                                        <td class="fw-semibold">{{ $jd->mapel->nama_mapel }}</td>
                                        <td>{{ $jd->guru->nama }}</td>
                                        <td>{{ $jd->ruangan ?? '-' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-award me-2 text-success"></i>Ringkasan Nilai</span>
                    <a href="{{ route('rapor.index') }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>Rapor PDF</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0 align-middle">
                            <thead class="table-light"><tr><th class="ps-3">Mapel</th><th class="text-center">Akhir</th><th class="text-center">Predikat</th></tr></thead>
                            <tbody>
                            @forelse($nilaiSiswa->take(6) as $n)
                                <tr>
                                    <td class="ps-3 small">{{ $n->mapel->nama_mapel }}</td>
                                    <td class="text-center fw-semibold">{{ number_format($n->nilai_akhir, 1) }}</td>
                                    <td class="text-center"><span class="badge text-bg-{{ $n->predikat == 'A' ? 'success' : ($n->predikat == 'B' ? 'primary' : ($n->predikat == 'C' ? 'warning' : 'danger')) }}">{{ $n->predikat }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3 small">Belum ada nilai diinput.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Pengumuman Akademik (Semua Role) -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-megaphone me-2 text-danger"></i>Pengumuman Akademik Terbaru</span>
        <a href="{{ route('pengumuman.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
    </div>
    <div class="list-group list-group-flush">
        @forelse($pengumuman as $p)
            <div class="list-group-item py-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <h6 class="mb-1 fw-bold">
                            @if($p->is_pinned)
                                <span class="badge text-bg-warning me-1"><i class="bi bi-pin-angle-fill"></i> Disematkan</span>
                            @endif
                            {{ $p->judul }}
                        </h6>
                        <p class="mb-1 text-muted small">{{ \Illuminate\Support\Str::limit($p->isi, 200) }}</p>
                        <small class="text-secondary">
                            <i class="bi bi-person me-1"></i>{{ $p->user->name }} &bull;
                            <i class="bi bi-calendar3 me-1"></i>{{ $p->tanggal_publish->format('d M Y') }} &bull;
                            Target: <span class="badge text-bg-light border">{{ ucfirst($p->target_role) }}</span>
                        </small>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-4 text-center text-muted small">Belum ada pengumuman.</div>
        @endforelse
    </div>
</div>
@endsection

@if($user->isAdmin())
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const nilaiLabels = @json($nilaiPerKelas->pluck('nama_kelas'));
    const nilaiData = @json($nilaiPerKelas->pluck('rata_rata')->map(fn($v) => (float) ($v ?? 0)));

    new Chart(document.getElementById('nilaiChart'), {
        type: 'bar',
        data: {
            labels: nilaiLabels,
            datasets: [{
                label: 'Rata-rata Nilai Akhir',
                data: nilaiData,
                backgroundColor: 'rgba(37, 99, 235, 0.75)',
                borderColor: '#2563eb',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, max: 100 }
            }
        }
    });

    new Chart(document.getElementById('absensiChart'), {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
            datasets: [{
                data: [
                    {{ $absensiChart['Hadir'] }},
                    {{ $absensiChart['Izin'] }},
                    {{ $absensiChart['Sakit'] }},
                    {{ $absensiChart['Alpa'] }}
                ],
                backgroundColor: ['#198754', '#0dcaf0', '#ffc107', '#dc3545'],
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endpush
@endif

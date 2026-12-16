<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor Digital — {{ $siswa->nama }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; line-height: 1.4; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
        .header h2 { margin: 0; font-size: 16px; letter-spacing: 0.5px; }
        .header p { margin: 2px 0 0; font-size: 10px; }
        .title { text-align: center; font-weight: bold; font-size: 13px; margin-bottom: 12px; text-transform: uppercase; }
        .info-table { width: 100%; margin-bottom: 12px; border-collapse: collapse; }
        .info-table td { padding: 2px 4px; vertical-align: top; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 5px 6px; }
        .data-table th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .section-title { font-weight: bold; margin: 10px 0 4px; font-size: 11.5px; }
        .box { border: 1px solid #000; padding: 8px; margin-bottom: 12px; }
        .sign-table { width: 100%; margin-top: 24px; border-collapse: collapse; }
        .sign-table td { width: 33.3%; text-align: center; vertical-align: top; }
        .sign-space { height: 55px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SMK / SMA SKOLARA NUSANTARA</h2>
        <p>Sistem Informasi Akademik Terpadu (SKOLARA) &bull; Jl. Pendidikan No. 1, Surabaya</p>
    </div>

    <div class="title">Laporan Hasil Belajar Siswa (Rapor Digital)</div>

    <table class="info-table">
        <tr>
            <td style="width:18%;">Nama Siswa</td>
            <td style="width:35%;">: <strong>{{ $siswa->nama }}</strong></td>
            <td style="width:18%;">Kelas / Jurusan</td>
            <td style="width:29%;">: {{ $siswa->kelas?->nama_kelas ?? '-' }} ({{ $siswa->kelas?->jurusan ?? '-' }})</td>
        </tr>
        <tr>
            <td>NIS / NISN</td>
            <td>: {{ $siswa->nis }} / {{ $siswa->nisn ?? '-' }}</td>
            <td>Tahun Ajaran</td>
            <td>: {{ $taAktif->nama }}</td>
        </tr>
        <tr>
            <td>Wali Kelas</td>
            <td>: {{ $siswa->kelas?->waliKelas?->nama ?? '-' }}</td>
            <td>Semester</td>
            <td>: {{ $taAktif->semester }}</td>
        </tr>
    </table>

    <div class="section-title">A. Capaian Nilai Akademik</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:5%;">No</th>
                <th style="width:28%;">Mata Pelajaran</th>
                <th style="width:8%;">KKM</th>
                <th style="width:8%;">Tugas</th>
                <th style="width:8%;">UTS</th>
                <th style="width:8%;">UAS</th>
                <th style="width:9%;">Akhir</th>
                <th style="width:8%;">Pred.</th>
                <th style="width:18%;">Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse($nilais as $i => $n)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $n->mapel->nama_mapel }}</td>
                <td class="text-center">{{ $n->mapel->kkm }}</td>
                <td class="text-center">{{ $n->nilai_tugas }}</td>
                <td class="text-center">{{ $n->nilai_uts }}</td>
                <td class="text-center">{{ $n->nilai_uas }}</td>
                <td class="text-center"><strong>{{ number_format($n->nilai_akhir, 2) }}</strong></td>
                <td class="text-center"><strong>{{ $n->predikat }}</strong></td>
                <td class="text-center">{{ $n->is_tuntas ? 'Tuntas' : 'Belum Tuntas' }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center">Belum ada data nilai.</td></tr>
        @endforelse
            <tr>
                <td colspan="6" style="text-align:right;"><strong>Rata-rata Nilai Akhir</strong></td>
                <td class="text-center"><strong>{{ number_format($rataRata, 2) }}</strong></td>
                <td colspan="2" class="text-center"><strong>Peringkat {{ $ranking }} dari {{ $totalSiswaKelas }} siswa</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">B. Rekapitulasi Kehadiran</div>
    <table class="data-table" style="width:60%;">
        <thead>
            <tr>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpa</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">{{ $absensi['Hadir'] }} hari</td>
                <td class="text-center">{{ $absensi['Izin'] }} hari</td>
                <td class="text-center">{{ $absensi['Sakit'] }} hari</td>
                <td class="text-center">{{ $absensi['Alpa'] }} hari</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">C. Penilaian Sikap &amp; Catatan Wali Kelas</div>
    <div class="box">
        <div><strong>Sikap Spiritual:</strong> {{ $catatan?->sikap_spiritual ?? 'Baik' }} &nbsp;&nbsp;|&nbsp;&nbsp; <strong>Sikap Sosial:</strong> {{ $catatan?->sikap_sosial ?? 'Baik' }}</div>
        <div style="margin-top:6px;"><strong>Catatan Wali Kelas:</strong><br>{{ $catatan?->catatan ?? 'Terus tingkatkan prestasi belajar dan kedisiplinan di sekolah.' }}</div>
    </div>

    <table class="sign-table">
        <tr>
            <td>
                Mengetahui,<br>Orang Tua / Wali Siswa
                <div class="sign-space"></div>
                ( ........................................ )
            </td>
            <td>
                Surabaya, {{ now()->format('d M Y') }}<br>Wali Kelas
                <div class="sign-space"></div>
                <strong>{{ $siswa->kelas?->waliKelas?->nama ?? '................................' }}</strong>
            </td>
            <td>
                Mengetahui,<br>Kepala Sekolah
                <div class="sign-space"></div>
                <strong>Dr. H. Ahmad Wijaya, M.Pd.</strong>
            </td>
        </tr>
    </table>
</body>
</html>

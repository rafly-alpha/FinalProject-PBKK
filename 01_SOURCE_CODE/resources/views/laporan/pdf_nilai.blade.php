<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai — Skolara</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #111; }
        h2 { text-align: center; margin: 0 0 4px; font-size: 15px; }
        .sub { text-align: center; margin-bottom: 12px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background: #f0f0f0; }
        .c { text-align: center; }
    </style>
</head>
<body>
    <h2>REKAPITULASI NILAI AKADEMIK — SKOLARA</h2>
    <div class="sub">Tahun Ajaran: {{ $ta?->label ?? '-' }} &bull; Kelas: {{ $kelas?->nama_kelas ?? 'Semua Kelas' }} &bull; Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Mata Pelajaran</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Akhir</th><th>Pred.</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
        @foreach($nilais as $i => $n)
            <tr>
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $n->siswa->nis }}</td>
                <td>{{ $n->siswa->nama }}</td>
                <td class="c">{{ $n->siswa->kelas?->nama_kelas ?? '-' }}</td>
                <td>{{ $n->mapel->nama_mapel }}</td>
                <td class="c">{{ $n->nilai_tugas }}</td>
                <td class="c">{{ $n->nilai_uts }}</td>
                <td class="c">{{ $n->nilai_uas }}</td>
                <td class="c"><strong>{{ number_format($n->nilai_akhir, 2) }}</strong></td>
                <td class="c">{{ $n->predikat }}</td>
                <td class="c">{{ $n->is_tuntas ? 'Tuntas' : 'Belum Tuntas' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Kehadiran — Skolara</title>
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
    <h2>REKAPITULASI KEHADIRAN SISWA — SKOLARA</h2>
    <div class="sub">Tahun Ajaran: {{ $ta?->label ?? '-' }} &bull; Kelas: {{ $kelas?->nama_kelas ?? 'Semua Kelas' }} &bull; Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpa</th><th>% Hadir</th>
            </tr>
        </thead>
        <tbody>
        @foreach($rekap as $i => $r)
            <tr>
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $r['siswa']->nis }}</td>
                <td>{{ $r['siswa']->nama }}</td>
                <td class="c">{{ $r['siswa']->kelas?->nama_kelas ?? '-' }}</td>
                <td class="c">{{ $r['Hadir'] }}</td>
                <td class="c">{{ $r['Izin'] }}</td>
                <td class="c">{{ $r['Sakit'] }}</td>
                <td class="c">{{ $r['Alpa'] }}</td>
                <td class="c"><strong>{{ $r['persen'] }}%</strong></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>

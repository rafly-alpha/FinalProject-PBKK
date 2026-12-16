<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa — Skolara</title>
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
    <h2>LAPORAN DAFTAR SISWA — SKOLARA</h2>
    <div class="sub">Kelas: {{ $kelas?->nama_kelas ?? 'Semua Kelas' }} &bull; Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th><th>NIS</th><th>NISN</th><th>Nama Siswa</th><th>L/P</th><th>Kelas</th><th>Email</th><th>No. HP</th><th>Orang Tua</th>
            </tr>
        </thead>
        <tbody>
        @foreach($siswas as $i => $s)
            <tr>
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nisn ?? '-' }}</td>
                <td>{{ $s->nama }}</td>
                <td class="c">{{ $s->jenis_kelamin }}</td>
                <td class="c">{{ $s->kelas?->nama_kelas ?? '-' }}</td>
                <td>{{ $s->user?->email ?? '-' }}</td>
                <td>{{ $s->no_hp ?? '-' }}</td>
                <td>{{ $s->nama_ortu ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>

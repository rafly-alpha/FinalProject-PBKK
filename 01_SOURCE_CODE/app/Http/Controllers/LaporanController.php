<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $taList = TahunAjaran::orderByDesc('is_active')->orderByDesc('nama')->get();
        $taAktif = TahunAjaran::active();

        return view('laporan.index', compact('kelasList', 'taList', 'taAktif'));
    }

    public function exportSiswa(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $format = $request->input('format', 'pdf');
        $kelas = $kelasId ? Kelas::find($kelasId) : null;

        $siswas = Siswa::with(['kelas', 'user'])
            ->when($kelasId, fn($q) => $q->where('kelas_id', $kelasId))
            ->orderBy('kelas_id')
            ->orderBy('nama')
            ->get();

        if ($format === 'csv') {
            return $this->streamCsv('Data_Siswa_Skolara.csv', ['NIS', 'NISN', 'Nama', 'L/P', 'Kelas', 'Email', 'No HP', 'Nama Orang Tua'], function ($out) use ($siswas) {
                foreach ($siswas as $s) {
                    fputcsv($out, [
                        $s->nis, $s->nisn, $s->nama, $s->jenis_kelamin,
                        $s->kelas?->nama_kelas ?? '-', $s->user?->email ?? '-',
                        $s->no_hp ?? '-', $s->nama_ortu ?? '-',
                    ]);
                }
            });
        }

        $pdf = Pdf::loadView('laporan.pdf_siswa', compact('siswas', 'kelas'))->setPaper('a4', 'landscape');
        return $pdf->stream('Daftar_Siswa_Skolara.pdf');
    }

    public function exportNilai(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $taId = $request->input('tahun_ajaran_id', TahunAjaran::active()?->id);
        $format = $request->input('format', 'pdf');

        $ta = TahunAjaran::find($taId);
        $kelas = $kelasId ? Kelas::find($kelasId) : null;

        $nilais = Nilai::with(['siswa.kelas', 'mapel'])
            ->when($taId, fn($q) => $q->where('tahun_ajaran_id', $taId))
            ->when($kelasId, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('kelas_id', $kelasId)))
            ->orderBy('siswa_id')
            ->get();

        if ($format === 'csv') {
            return $this->streamCsv('Rekap_Nilai_Skolara.csv', ['NIS', 'Nama Siswa', 'Kelas', 'Mata Pelajaran', 'Tugas', 'UTS', 'UAS', 'Nilai Akhir', 'Predikat', 'Status'], function ($out) use ($nilais) {
                foreach ($nilais as $n) {
                    fputcsv($out, [
                        $n->siswa->nis, $n->siswa->nama, $n->siswa->kelas?->nama_kelas ?? '-',
                        $n->mapel->nama_mapel, $n->nilai_tugas, $n->nilai_uts, $n->nilai_uas,
                        $n->nilai_akhir, $n->predikat, $n->is_tuntas ? 'Tuntas' : 'Belum Tuntas',
                    ]);
                }
            });
        }

        $pdf = Pdf::loadView('laporan.pdf_nilai', compact('nilais', 'kelas', 'ta'))->setPaper('a4', 'landscape');
        return $pdf->stream('Rekap_Nilai_Skolara.pdf');
    }

    public function exportAbsensi(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $taId = $request->input('tahun_ajaran_id', TahunAjaran::active()?->id);
        $format = $request->input('format', 'pdf');

        $ta = TahunAjaran::find($taId);
        $kelas = $kelasId ? Kelas::find($kelasId) : null;

        $siswas = Siswa::with('kelas')
            ->when($kelasId, fn($q) => $q->where('kelas_id', $kelasId))
            ->orderBy('kelas_id')
            ->orderBy('nama')
            ->get();

        $rekap = $siswas->map(function ($s) use ($taId) {
            $counts = Absensi::where('siswa_id', $s->id)
                ->when($taId, fn($q) => $q->where('tahun_ajaran_id', $taId))
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray();

            $h = $counts['Hadir'] ?? 0;
            $i = $counts['Izin'] ?? 0;
            $sk = $counts['Sakit'] ?? 0;
            $a = $counts['Alpa'] ?? 0;
            $tot = $h + $i + $sk + $a;

            return [
                'siswa' => $s,
                'Hadir' => $h,
                'Izin' => $i,
                'Sakit' => $sk,
                'Alpa' => $a,
                'persen' => $tot > 0 ? round(($h / $tot) * 100, 1) : 100,
            ];
        });

        if ($format === 'csv') {
            return $this->streamCsv('Rekap_Absensi_Skolara.csv', ['NIS', 'Nama Siswa', 'Kelas', 'Hadir', 'Izin', 'Sakit', 'Alpa', 'Persentase Hadir (%)'], function ($out) use ($rekap) {
                foreach ($rekap as $r) {
                    fputcsv($out, [
                        $r['siswa']->nis, $r['siswa']->nama, $r['siswa']->kelas?->nama_kelas ?? '-',
                        $r['Hadir'], $r['Izin'], $r['Sakit'], $r['Alpa'], $r['persen'] . '%',
                    ]);
                }
            });
        }

        $pdf = Pdf::loadView('laporan.pdf_absensi', compact('rekap', 'kelas', 'ta'))->setPaper('a4', 'portrait');
        return $pdf->stream('Rekap_Absensi_Skolara.pdf');
    }

    private function streamCsv(string $filename, array $headers, callable $writer)
    {
        return response()->streamDownload(function () use ($headers, $writer) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar dibuka rapi di Microsoft Excel
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, $headers);
            $writer($out);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}

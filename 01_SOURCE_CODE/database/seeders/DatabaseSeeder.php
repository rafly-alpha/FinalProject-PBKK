<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\CatatanWaliKelas;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Account
        $admin = User::create([
            'name' => 'Administrator Skolara',
            'email' => 'admin@skolara.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Tahun Ajaran
        TahunAjaran::create([
            'nama' => '2025/2026',
            'semester' => 'Genap',
            'is_active' => false,
            'tanggal_mulai' => '2026-01-05',
            'tanggal_selesai' => '2026-06-19',
        ]);

        $taAktif = TahunAjaran::create([
            'nama' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
            'tanggal_mulai' => '2026-07-13',
            'tanggal_selesai' => '2026-12-18',
        ]);

        // 3. Guru (5 Guru)
        $guruData = [
            ['nip' => '198503122010011001', 'nama' => 'Drs. Budi Santoso, M.Pd.', 'email' => 'budi@skolara.sch.id', 'jk' => 'L', 'hp' => '081234567801', 'spes' => 'Matematika'],
            ['nip' => '198807212012012002', 'nama' => 'Siti Aminah, S.Kom., M.T.', 'email' => 'siti@skolara.sch.id', 'jk' => 'P', 'hp' => '081234567802', 'spes' => 'Rekayasa Perangkat Lunak'],
            ['nip' => '199001152014021003', 'nama' => 'Ahmad Fauzi, S.Pd.', 'email' => 'ahmad@skolara.sch.id', 'jk' => 'L', 'hp' => '081234567803', 'spes' => 'Bahasa Inggris'],
            ['nip' => '198711042011012004', 'nama' => 'Rina Kusuma, S.Si.', 'email' => 'rina@skolara.sch.id', 'jk' => 'P', 'hp' => '081234567804', 'spes' => 'Fisika & IPA'],
            ['nip' => '199205192016031005', 'nama' => 'Dedi Pratama, S.Kom.', 'email' => 'dedi@skolara.sch.id', 'jk' => 'L', 'hp' => '081234567805', 'spes' => 'Teknik Komputer & Jaringan'],
        ];

        $gurus = [];
        foreach ($guruData as $g) {
            $u = User::create([
                'name' => $g['nama'],
                'email' => $g['email'],
                'password' => Hash::make('password123'),
                'role' => 'guru',
                'is_active' => true,
            ]);

            $gurus[] = Guru::create([
                'user_id' => $u->id,
                'nip' => $g['nip'],
                'nama' => $g['nama'],
                'jenis_kelamin' => $g['jk'],
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1988-05-10',
                'no_hp' => $g['hp'],
                'alamat' => 'Jl. Pendidikan No. ' . rand(10, 99) . ', Surabaya',
                'spesialisasi' => $g['spes'],
            ]);
        }

        // 4. Kelas & Jurusan (4 Kelas SMA/SMK)
        $kelasList = [
            Kelas::create(['nama_kelas' => 'X RPL 1', 'tingkat' => 'X', 'jurusan' => 'RPL', 'wali_kelas_id' => $gurus[1]->id, 'kapasitas' => 36]),
            Kelas::create(['nama_kelas' => 'XI RPL 1', 'tingkat' => 'XI', 'jurusan' => 'RPL', 'wali_kelas_id' => $gurus[0]->id, 'kapasitas' => 36]),
            Kelas::create(['nama_kelas' => 'XI TKJ 1', 'tingkat' => 'XI', 'jurusan' => 'TKJ', 'wali_kelas_id' => $gurus[4]->id, 'kapasitas' => 36]),
            Kelas::create(['nama_kelas' => 'XII IPA 1', 'tingkat' => 'XII', 'jurusan' => 'IPA', 'wali_kelas_id' => $gurus[3]->id, 'kapasitas' => 36]),
        ];

        // 5. Mata Pelajaran (6 Mapel)
        $mapelList = [
            Mapel::create(['kode_mapel' => 'MTK-01', 'nama_mapel' => 'Matematika', 'kategori' => 'Wajib', 'kkm' => 75, 'guru_id' => $gurus[0]->id]),
            Mapel::create(['kode_mapel' => 'RPL-01', 'nama_mapel' => 'Pemrograman Web & Framework', 'kategori' => 'Kejuruan', 'kkm' => 78, 'guru_id' => $gurus[1]->id]),
            Mapel::create(['kode_mapel' => 'BIG-01', 'nama_mapel' => 'Bahasa Inggris', 'kategori' => 'Wajib', 'kkm' => 75, 'guru_id' => $gurus[2]->id]),
            Mapel::create(['kode_mapel' => 'FIS-01', 'nama_mapel' => 'Fisika Terapan', 'kategori' => 'Wajib', 'kkm' => 75, 'guru_id' => $gurus[3]->id]),
            Mapel::create(['kode_mapel' => 'TKJ-01', 'nama_mapel' => 'Administrasi Jaringan', 'kategori' => 'Kejuruan', 'kkm' => 78, 'guru_id' => $gurus[4]->id]),
            Mapel::create(['kode_mapel' => 'RPL-02', 'nama_mapel' => 'Basis Data Relasional', 'kategori' => 'Kejuruan', 'kkm' => 78, 'guru_id' => $gurus[1]->id]),
        ];

        // 6. Siswa (16 Siswa — 4 per kelas)
        $siswaNama = [
            ['Andi Saputra', 'L', 'andi@skolara.sch.id'],
            ['Nadia Putri Rahayu', 'P', 'nadia@skolara.sch.id'],
            ['Dimas Prasetyo', 'L', 'dimas@skolara.sch.id'],
            ['Aulia Azzahra', 'P', 'aulia@skolara.sch.id'],
            ['Rizky Ramadhan', 'L', 'rizky@skolara.sch.id'],
            ['Salsa Bella Wijaya', 'P', 'salsa@skolara.sch.id'],
            ['Fajar Nugroho', 'L', 'fajar@skolara.sch.id'],
            ['Citra Dewi Lestari', 'P', 'citra@skolara.sch.id'],
            ['Bagas Setiawan', 'L', 'bagas@skolara.sch.id'],
            ['Intan Permata Sari', 'P', 'intan@skolara.sch.id'],
            ['Kevin Pratama', 'L', 'kevin@skolara.sch.id'],
            ['Tiara Maharani', 'P', 'tiara@skolara.sch.id'],
            ['Arif Hidayat', 'L', 'arif@skolara.sch.id'],
            ['Putri Handayani', 'P', 'putri@skolara.sch.id'],
            ['Yoga Mahendra', 'L', 'yoga@skolara.sch.id'],
            ['Nabila Khairunnisa', 'P', 'nabila@skolara.sch.id'],
        ];

        $siswas = [];
        foreach ($siswaNama as $idx => $s) {
            $kelas = $kelasList[$idx % count($kelasList)];
            $u = User::create([
                'name' => $s[0],
                'email' => $s[2],
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'is_active' => true,
            ]);

            $nis = '2025' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT);
            $siswas[] = Siswa::create([
                'user_id' => $u->id,
                'kelas_id' => $kelas->id,
                'nis' => $nis,
                'nisn' => '008' . str_pad((string) ($idx + 10001), 7, '0', STR_PAD_LEFT),
                'nama' => $s[0],
                'jenis_kelamin' => $s[1],
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '2009-0' . (($idx % 9) + 1) . '-15',
                'no_hp' => '0856123400' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'alamat' => 'Jl. Merdeka No. ' . ($idx + 11) . ', Surabaya',
                'nama_ortu' => 'Bapak/Ibu ' . explode(' ', $s[0])[0],
                'no_hp_ortu' => '0813987600' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
            ]);
        }

        // 7. Jadwal Pelajaran
        $jadwalSeed = [
            [$kelasList[0]->id, $mapelList[0]->id, $gurus[0]->id, 'Senin', '07:30', '09:00', 'R. 101'],
            [$kelasList[0]->id, $mapelList[1]->id, $gurus[1]->id, 'Senin', '09:15', '11:00', 'Lab RPL 1'],
            [$kelasList[0]->id, $mapelList[2]->id, $gurus[2]->id, 'Selasa', '07:30', '09:00', 'R. 101'],
            [$kelasList[0]->id, $mapelList[5]->id, $gurus[1]->id, 'Rabu', '08:00', '10:00', 'Lab Basis Data'],
            [$kelasList[1]->id, $mapelList[1]->id, $gurus[1]->id, 'Senin', '07:30', '09:00', 'Lab RPL 2'],
            [$kelasList[1]->id, $mapelList[0]->id, $gurus[0]->id, 'Selasa', '07:30', '09:00', 'R. 201'],
            [$kelasList[1]->id, $mapelList[5]->id, $gurus[1]->id, 'Kamis', '09:15', '11:00', 'Lab RPL 2'],
            [$kelasList[2]->id, $mapelList[4]->id, $gurus[4]->id, 'Senin', '08:00', '10:00', 'Lab Jaringan'],
            [$kelasList[2]->id, $mapelList[2]->id, $gurus[2]->id, 'Rabu', '07:30', '09:00', 'R. 202'],
            [$kelasList[3]->id, $mapelList[3]->id, $gurus[3]->id, 'Selasa', '09:15', '11:00', 'Lab Fisika'],
            [$kelasList[3]->id, $mapelList[0]->id, $gurus[0]->id, 'Kamis', '07:30', '09:00', 'R. 301'],
        ];

        foreach ($jadwalSeed as $jd) {
            JadwalPelajaran::create([
                'tahun_ajaran_id' => $taAktif->id,
                'kelas_id' => $jd[0],
                'mapel_id' => $jd[1],
                'guru_id' => $jd[2],
                'hari' => $jd[3],
                'jam_mulai' => $jd[4],
                'jam_selesai' => $jd[5],
                'ruangan' => $jd[6],
            ]);
        }

        // 8. Nilai (untuk semua siswa pada 5 mapel utama)
        $presetScores = [
            [92, 88, 94], [85, 82, 86], [78, 76, 80], [95, 91, 93], [88, 85, 90],
            [80, 78, 82], [72, 70, 74], [90, 86, 89], [84, 80, 85], [76, 75, 79],
        ];
        foreach ($siswas as $sIdx => $siswa) {
            foreach ($mapelList as $mIdx => $mapel) {
                $sc = $presetScores[($sIdx + $mIdx) % count($presetScores)];
                $calc = Nilai::hitung($sc[0], $sc[1], $sc[2]);
                Nilai::create([
                    'tahun_ajaran_id' => $taAktif->id,
                    'siswa_id' => $siswa->id,
                    'mapel_id' => $mapel->id,
                    'guru_id' => $mapel->guru_id,
                    'nilai_tugas' => $sc[0],
                    'nilai_uts' => $sc[1],
                    'nilai_uas' => $sc[2],
                    'nilai_akhir' => $calc['nilai_akhir'],
                    'predikat' => $calc['predikat'],
                    'deskripsi' => $calc['deskripsi'],
                ]);
            }
        }

        // 9. Absensi (5 hari terakhir untuk semua siswa)
        $statuses = ['Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Hadir', 'Alpa'];
        for ($d = 1; $d <= 5; $d++) {
            $tgl = now()->subDays($d)->format('Y-m-d');
            foreach ($siswas as $sIdx => $siswa) {
                $status = $statuses[($sIdx + $d) % count($statuses)];
                Absensi::create([
                    'tahun_ajaran_id' => $taAktif->id,
                    'kelas_id' => $siswa->kelas_id,
                    'mapel_id' => $mapelList[0]->id,
                    'siswa_id' => $siswa->id,
                    'guru_id' => $siswa->kelas->wali_kelas_id,
                    'tanggal' => $tgl,
                    'status' => $status,
                    'keterangan' => $status === 'Hadir' ? null : "Keterangan {$status} siswa",
                ]);
            }
        }

        // 10. Catatan Wali Kelas
        foreach ($siswas as $sIdx => $siswa) {
            CatatanWaliKelas::create([
                'tahun_ajaran_id' => $taAktif->id,
                'siswa_id' => $siswa->id,
                'guru_id' => $siswa->kelas->wali_kelas_id,
                'sikap_spiritual' => $sIdx % 3 === 0 ? 'Sangat Baik' : 'Baik',
                'sikap_sosial' => $sIdx % 2 === 0 ? 'Sangat Baik' : 'Baik',
                'catatan' => 'Terus pertahankan semangat belajar, tingkatkan kedisiplinan, dan aktif berpartisipasi dalam kegiatan kelas.',
            ]);
        }

        // 11. Pengumuman Akademik
        Pengumuman::create([
            'user_id' => $admin->id,
            'judul' => 'Jadwal Penilaian Akhir Semester (PAS) Ganjil 2026/2027',
            'isi' => 'Pelaksanaan Penilaian Akhir Semester (PAS) Ganjil Tahun Ajaran 2026/2027 akan dilaksanakan mulai tanggal 1 Desember 2026. Seluruh siswa diharapkan mempersiapkan diri dengan baik dan memastikan kartu ujian telah dicetak.',
            'target_role' => 'semua',
            'tanggal_publish' => now()->subDays(3)->format('Y-m-d'),
            'is_pinned' => true,
        ]);

        Pengumuman::create([
            'user_id' => $admin->id,
            'judul' => 'Batas Akhir Penginputan Nilai & Catatan Wali Kelas',
            'isi' => 'Kepada Bapak/Ibu Guru pengampu mata pelajaran dan Wali Kelas, mohon menyelesaikan penginputan nilai tugas, UTS, UAS, serta catatan wali kelas paling lambat tanggal 15 Desember 2026 sebelum pencetakan rapor digital.',
            'target_role' => 'guru',
            'tanggal_publish' => now()->subDays(2)->format('Y-m-d'),
            'is_pinned' => false,
        ]);

        Pengumuman::create([
            'user_id' => $gurus[1]->user_id,
            'judul' => 'Pengumpulan Proyek Akhir Pemrograman Web',
            'isi' => 'Untuk seluruh siswa kelas X RPL 1 dan XI RPL 1, pengumpulan proyek akhir Pemrograman Web dilaksanakan pada hari Jumat melalui repository GitHub masing-masing.',
            'target_role' => 'siswa',
            'tanggal_publish' => now()->subDay()->format('Y-m-d'),
            'is_pinned' => false,
        ]);
    }
}

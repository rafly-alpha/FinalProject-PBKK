<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';

    protected $fillable = [
        'tahun_ajaran_id',
        'siswa_id',
        'mapel_id',
        'guru_id',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'predikat',
        'deskripsi',
    ];

    protected $casts = [
        'nilai_tugas' => 'float',
        'nilai_uts' => 'float',
        'nilai_uas' => 'float',
        'nilai_akhir' => 'float',
    ];

    public static function hitung(float $tugas, float $uts, float $uas): array
    {
        $akhir = round(($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40), 2);

        if ($akhir >= 90) {
            $predikat = 'A';
            $deskripsi = 'Melampaui capaian kompetensi dengan sangat baik.';
        } elseif ($akhir >= 80) {
            $predikat = 'B';
            $deskripsi = 'Mencapai kompetensi yang diharapkan dengan baik.';
        } elseif ($akhir >= 70) {
            $predikat = 'C';
            $deskripsi = 'Cukup mencapai kompetensi minimum yang ditetapkan.';
        } else {
            $predikat = 'D';
            $deskripsi = 'Perlu bimbingan dan pendalaman materi lebih lanjut.';
        }

        return [
            'nilai_akhir' => $akhir,
            'predikat' => $predikat,
            'deskripsi' => $deskripsi,
        ];
    }

    public function getIsTuntasAttribute(): bool
    {
        $kkm = $this->mapel?->kkm ?? 75;
        return $this->nilai_akhir >= $kkm;
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}

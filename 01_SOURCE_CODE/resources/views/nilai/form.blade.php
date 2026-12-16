@extends('layouts.app')

@section('title', $nilai->exists ? 'Edit Nilai' : 'Input Nilai')
@section('page-title', $nilai->exists ? 'Edit Nilai Siswa' : 'Input Nilai Siswa')

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-header">{{ $nilai->exists ? 'Perbarui Nilai Akademik' : 'Formulir Input Nilai (Bobot: 30% Tugas, 30% UTS, 40% UAS)' }}</div>
    <div class="card-body">
        <form action="{{ $nilai->exists ? route('nilai.update', $nilai) : route('nilai.store') }}" method="POST">
            @csrf
            @if($nilai->exists) @method('PUT') @endif

            <div class="row g-3">
                @if(!$nilai->exists)
                    <div class="col-md-12">
                        <label class="form-label fw-semibold small">Tahun Ajaran *</label>
                        <select name="tahun_ajaran_id" class="form-select" required>
                            @foreach($taList as $ta)
                                <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id', $nilai->tahun_ajaran_id) == $ta->id ? 'selected' : '' }}>{{ $ta->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Siswa *</label>
                        <select name="siswa_id" class="form-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswas as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }} ({{ $s->kelas?->nama_kelas ?? '-' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Mata Pelajaran *</label>
                        <select name="mapel_id" class="form-select" required>
                            <option value="">-- Pilih Mapel --</option>
                            @foreach($mapels as $m)
                                <option value="{{ $m->id }}" {{ old('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->kode_mapel }} - {{ $m->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Siswa</label>
                        <input type="text" class="form-control bg-light" value="{{ $nilai->siswa->nama }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Mata Pelajaran</label>
                        <input type="text" class="form-control bg-light" value="{{ $nilai->mapel->nama_mapel }}" readonly>
                    </div>
                @endif

                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Nilai Tugas (30%) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_tugas" id="nilai_tugas" class="form-control" value="{{ old('nilai_tugas', $nilai->nilai_tugas ?? 0) }}" required oninput="previewNilai()">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Nilai UTS (30%) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_uts" id="nilai_uts" class="form-control" value="{{ old('nilai_uts', $nilai->nilai_uts ?? 0) }}" required oninput="previewNilai()">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Nilai UAS (40%) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_uas" id="nilai_uas" class="form-control" value="{{ old('nilai_uas', $nilai->nilai_uas ?? 0) }}" required oninput="previewNilai()">
                </div>

                <div class="col-12">
                    <div class="alert alert-light border d-flex justify-content-between align-items-center mb-0 py-2">
                        <span class="small text-muted">Pratinjau Perhitungan Otomatis:</span>
                        <span class="fw-bold" id="previewResult">Nilai Akhir: {{ $nilai->nilai_akhir ?? 0 }} | Predikat: {{ $nilai->predikat ?? '-' }}</span>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold small">Deskripsi Capaian (Opsional — otomatis terisi jika kosong)</label>
                    <textarea name="deskripsi" rows="2" class="form-control">{{ old('deskripsi', $nilai->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Nilai</button>
                <a href="{{ route('nilai.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewNilai() {
        const t = parseFloat(document.getElementById('nilai_tugas').value) || 0;
        const u1 = parseFloat(document.getElementById('nilai_uts').value) || 0;
        const u2 = parseFloat(document.getElementById('nilai_uas').value) || 0;
        const akhir = (t * 0.30 + u1 * 0.30 + u2 * 0.40).toFixed(2);
        let pred = 'D';
        if (akhir >= 90) pred = 'A';
        else if (akhir >= 80) pred = 'B';
        else if (akhir >= 70) pred = 'C';
        document.getElementById('previewResult').innerText = `Nilai Akhir: ${akhir} | Predikat: ${pred}`;
    }
    previewNilai();
</script>
@endpush

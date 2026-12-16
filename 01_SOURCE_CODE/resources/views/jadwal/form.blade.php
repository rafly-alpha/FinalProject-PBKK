@extends('layouts.app')

@section('title', $jadwal->exists ? 'Edit Jadwal' : 'Tambah Jadwal')
@section('page-title', $jadwal->exists ? 'Edit Jadwal Pelajaran' : 'Tambah Jadwal Pelajaran')

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-header">{{ $jadwal->exists ? 'Perbarui Jadwal Pelajaran' : 'Formulir Jadwal Baru' }}</div>
    <div class="card-body">
        <form action="{{ $jadwal->exists ? route('jadwal.update', $jadwal) : route('jadwal.store') }}" method="POST">
            @csrf
            @if($jadwal->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tahun Ajaran *</label>
                    <select name="tahun_ajaran_id" class="form-select" required>
                        @foreach($taList as $ta)
                            <option value="{{ $ta->id }}" {{ old('tahun_ajaran_id', $jadwal->tahun_ajaran_id) == $ta->id ? 'selected' : '' }}>{{ $ta->label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Kelas *</label>
                    <select name="kelas_id" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $jadwal->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Mata Pelajaran *</label>
                    <select name="mapel_id" class="form-select" required>
                        <option value="">-- Pilih Mapel --</option>
                        @foreach($mapelList as $m)
                            <option value="{{ $m->id }}" {{ old('mapel_id', $jadwal->mapel_id) == $m->id ? 'selected' : '' }}>{{ $m->kode_mapel }} - {{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Guru Pengajar *</label>
                    <select name="guru_id" class="form-select" required>
                        <option value="">-- Pilih Guru --</option>
                        @foreach($guruList as $g)
                            <option value="{{ $g->id }}" {{ old('guru_id', $jadwal->guru_id) == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Hari *</label>
                    <select name="hari" class="form-select" required>
                        @foreach($hariList as $h)
                            <option value="{{ $h }}" {{ old('hari', $jadwal->hari) == $h ? 'selected' : '' }}>{{ $h }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Jam Mulai *</label>
                    <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai', $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '07:30') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Jam Selesai *</label>
                    <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai', $jadwal->jam_selesai ? substr($jadwal->jam_selesai, 0, 5) : '09:00') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Ruangan</label>
                    <input type="text" name="ruangan" class="form-control" placeholder="contoh: Lab RPL 1 / R. 101" value="{{ old('ruangan', $jadwal->ruangan) }}">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Jadwal</button>
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

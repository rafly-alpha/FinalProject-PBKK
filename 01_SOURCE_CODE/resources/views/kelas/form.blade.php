@extends('layouts.app')

@section('title', $kelas->exists ? 'Edit Kelas' : 'Tambah Kelas')
@section('page-title', $kelas->exists ? 'Edit Data Kelas' : 'Tambah Data Kelas')

@section('content')
<div class="card" style="max-width:650px;">
    <div class="card-header">{{ $kelas->exists ? 'Perbarui Data Kelas' : 'Formulir Kelas Baru' }}</div>
    <div class="card-body">
        <form action="{{ $kelas->exists ? route('kelas.update', $kelas) : route('kelas.store') }}" method="POST">
            @csrf
            @if($kelas->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nama Kelas *</label>
                    <input type="text" name="nama_kelas" class="form-control" placeholder="contoh: XI RPL 1" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Tingkat *</label>
                    <select name="tingkat" class="form-select" required>
                        @foreach(['X', 'XI', 'XII'] as $t)
                            <option value="{{ $t }}" {{ old('tingkat', $kelas->tingkat) == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Kapasitas *</label>
                    <input type="number" name="kapasitas" class="form-control" min="5" max="60" value="{{ old('kapasitas', $kelas->kapasitas ?? 36) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Jurusan *</label>
                    <input type="text" name="jurusan" class="form-control" placeholder="contoh: RPL, TKJ, IPA, IPS" value="{{ old('jurusan', $kelas->jurusan) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Wali Kelas</label>
                    <select name="wali_kelas_id" class="form-select">
                        <option value="">-- Pilih Wali Kelas --</option>
                        @foreach($gurus as $g)
                            <option value="{{ $g->id }}" {{ old('wali_kelas_id', $kelas->wali_kelas_id) == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

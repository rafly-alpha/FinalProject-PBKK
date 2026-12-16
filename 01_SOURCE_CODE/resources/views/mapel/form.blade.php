@extends('layouts.app')

@section('title', $mapel->exists ? 'Edit Mapel' : 'Tambah Mapel')
@section('page-title', $mapel->exists ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran')

@section('content')
<div class="card" style="max-width:650px;">
    <div class="card-header">{{ $mapel->exists ? 'Perbarui Mata Pelajaran' : 'Formulir Mata Pelajaran Baru' }}</div>
    <div class="card-body">
        <form action="{{ $mapel->exists ? route('mapel.update', $mapel) : route('mapel.store') }}" method="POST">
            @csrf
            @if($mapel->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Kode Mapel *</label>
                    <input type="text" name="kode_mapel" class="form-control" placeholder="contoh: RPL-01" value="{{ old('kode_mapel', $mapel->kode_mapel) }}" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold small">Nama Mata Pelajaran *</label>
                    <input type="text" name="nama_mapel" class="form-control" value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold small">Kategori *</label>
                    <select name="kategori" class="form-select" required>
                        @foreach(['Wajib', 'Kejuruan', 'Muatan Lokal'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $mapel->kategori) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">KKM *</label>
                    <input type="number" name="kkm" class="form-control" min="0" max="100" value="{{ old('kkm', $mapel->kkm ?? 75) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Guru Pengampu</label>
                    <select name="guru_id" class="form-select">
                        <option value="">-- Pilih Guru --</option>
                        @foreach($gurus as $g)
                            <option value="{{ $g->id }}" {{ old('guru_id', $mapel->guru_id) == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

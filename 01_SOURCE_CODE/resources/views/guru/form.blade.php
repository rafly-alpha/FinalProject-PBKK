@extends('layouts.app')

@section('title', $guru->exists ? 'Edit Guru' : 'Tambah Guru')
@section('page-title', $guru->exists ? 'Edit Data Guru' : 'Tambah Data Guru')

@section('content')
<div class="card" style="max-width:800px;">
    <div class="card-header">{{ $guru->exists ? 'Perbarui Data Guru' : 'Formulir Guru Baru' }}</div>
    <div class="card-body">
        <form action="{{ $guru->exists ? route('guru.update', $guru) : route('guru.store') }}" method="POST">
            @csrf
            @if($guru->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">NIP *</label>
                    <input type="text" name="nip" class="form-control" value="{{ old('nip', $guru->nip) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nama Lengkap & Gelar *</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $guru->nama) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Email Login *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $guru->user?->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Password {{ $guru->exists ? '(Kosongkan jika tidak diubah)' : '(Default: password123)' }}</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $guru->tempat_lahir) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $guru->tanggal_lahir?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $guru->no_hp) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Spesialisasi / Bidang Studi</label>
                    <input type="text" name="spesialisasi" class="form-control" value="{{ old('spesialisasi', $guru->spesialisasi) }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $guru->alamat) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', $siswa->exists ? 'Edit Siswa' : 'Tambah Siswa')
@section('page-title', $siswa->exists ? 'Edit Data Siswa' : 'Tambah Data Siswa')

@section('content')
<div class="card" style="max-width:850px;">
    <div class="card-header">{{ $siswa->exists ? 'Perbarui Data Siswa' : 'Formulir Siswa Baru' }}</div>
    <div class="card-body">
        <form action="{{ $siswa->exists ? route('siswa.update', $siswa) : route('siswa.store') }}" method="POST">
            @csrf
            @if($siswa->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">NIS *</label>
                    <input type="text" name="nis" class="form-control" value="{{ old('nis', $siswa->nis) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">NISN</label>
                    <input type="text" name="nisn" class="form-control" value="{{ old('nisn', $siswa->nisn) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Kelas *</label>
                    <select name="kelas_id" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }} ({{ $k->jurusan }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $siswa->nama) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">No. HP Siswa</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $siswa->no_hp) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Email Login *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $siswa->user?->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Password {{ $siswa->exists ? '(Kosongkan jika tidak diubah)' : '(Default: password123)' }}</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir?->format('Y-m-d')) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nama Orang Tua / Wali</label>
                    <input type="text" name="nama_ortu" class="form-control" value="{{ old('nama_ortu', $siswa->nama_ortu) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">No. HP Orang Tua</label>
                    <input type="text" name="no_hp_ortu" class="form-control" value="{{ old('no_hp_ortu', $siswa->no_hp_ortu) }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold small">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $siswa->alamat) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

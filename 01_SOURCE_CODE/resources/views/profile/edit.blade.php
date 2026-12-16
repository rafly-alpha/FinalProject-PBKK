@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil & Keamanan Akun')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Informasi Profil</div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="{{ $user->foto_url }}" alt="Foto Profil" class="rounded-circle border" style="width:80px;height:80px;object-fit:cover;">
                        <div>
                            <label class="form-label fw-semibold small mb-1">Ubah Foto Profil (JPG/PNG, maks 2MB)</label>
                            <input type="file" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png">
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>

                        @if($user->isGuru() && $user->guru)
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">NIP</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->guru->nip }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">No. HP</label>
                                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $user->guru->no_hp) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Alamat</label>
                                <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $user->guru->alamat) }}</textarea>
                            </div>
                        @elseif($user->isSiswa() && $user->siswa)
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">NIS</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->siswa->nis }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Kelas</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->siswa->kelas?->nama_kelas ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">No. HP</label>
                                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $user->siswa->no_hp) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Alamat</label>
                                <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $user->siswa->alamat) }}</textarea>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-key-fill me-2 text-warning"></i>Ganti Password</div>
            <div class="card-body">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password Lama</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password Baru (min. 6 karakter)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-warning fw-semibold"><i class="bi bi-shield-check me-1"></i>Perbarui Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

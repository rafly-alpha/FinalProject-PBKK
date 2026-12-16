@extends('layouts.app')

@section('title', 'Catatan Wali Kelas')
@section('page-title', 'Penilaian Sikap & Catatan Wali Kelas')

@section('content')
<div class="card mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="fw-semibold small mb-0">Pilih Kelas:</label>
            <select name="kelas_id" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                @foreach($kelasList as $k)
                    <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </form>
        <span class="badge text-bg-primary">TA Aktif: {{ $taAktif?->label ?? '-' }}</span>
    </div>
</div>

@if($kelasList->isEmpty())
    <div class="alert alert-warning">Anda belum ditugaskan sebagai Wali Kelas pada kelas manapun.</div>
@elseif($siswas->isEmpty())
    <div class="alert alert-info">Belum ada siswa pada kelas ini.</div>
@else
    <div class="row g-3">
        @foreach($siswas as $s)
            @php $cat = $catatanMap->get($s->id); @endphp
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold">{{ $s->nama }} <small class="text-muted">({{ $s->nis }})</small></span>
                        @if($cat)
                            <span class="badge text-bg-success"><i class="bi bi-check-lg"></i> Terisi</span>
                        @else
                            <span class="badge text-bg-secondary">Belum diisi</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <form action="{{ route('catatan-wali.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="siswa_id" value="{{ $s->id }}">
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Sikap Spiritual</label>
                                    <select name="sikap_spiritual" class="form-select form-select-sm" required>
                                        @foreach(['Sangat Baik', 'Baik', 'Cukup'] as $opt)
                                            <option value="{{ $opt }}" {{ ($cat?->sikap_spiritual ?? 'Baik') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Sikap Sosial</label>
                                    <select name="sikap_sosial" class="form-select form-select-sm" required>
                                        @foreach(['Sangat Baik', 'Baik', 'Cukup'] as $opt)
                                            <option value="{{ $opt }}" {{ ($cat?->sikap_sosial ?? 'Baik') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Catatan Wali Kelas untuk Rapor</label>
                                <textarea name="catatan" rows="2" class="form-control form-control-sm" required placeholder="Tulis catatan perkembangan siswa...">{{ $cat?->catatan }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save me-1"></i>Simpan Catatan</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

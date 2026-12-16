<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Skolara SIAKAD SMA/SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .login-card {
            max-width: 920px;
            width: 100%;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }
        .login-hero {
            background: linear-gradient(160deg, #1d4ed8 0%, #0f172a 100%);
            color: #ffffff;
            padding: 2.5rem;
        }
        .demo-btn {
            font-size: 0.78rem;
        }
    </style>
</head>
<body>
<div class="card login-card border-0">
    <div class="row g-0">
        <div class="col-md-5 login-hero d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-2 mb-4">
                    <span class="bg-white text-primary rounded-3 d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                        <i class="bi bi-mortarboard-fill fs-4"></i>
                    </span>
                    <div>
                        <div class="fw-bold fs-4 lh-1">SKOLARA</div>
                        <small class="text-white-50">SIAKAD SMA / SMK</small>
                    </div>
                </div>
                <h4 class="fw-bold mb-3">Sistem Informasi Akademik Terpadu</h4>
                <p class="text-white-50 small mb-4">
                    Kelola data siswa, guru, kelas & jurusan, jadwal pelajaran, presensi, nilai otomatis, ranking kelas, hingga cetak Rapor Digital PDF dalam satu platform.
                </p>
            </div>
            <div class="small text-white-50">
                <i class="bi bi-shield-lock me-1"></i> Akses Berbasis Role: Admin, Guru, Siswa
            </div>
        </div>

        <div class="col-md-7 bg-white p-4 p-md-5">
            <h4 class="fw-bold mb-1">Masuk ke Akun</h4>
            <p class="text-muted small mb-4">Silakan masukkan email dan password Anda untuk melanjutkan.</p>

            @if(session('success'))
                <div class="alert alert-success small py-2">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small py-2">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="contoh@skolara.sch.id" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <hr class="my-4">
            <div class="small text-muted mb-2 fw-semibold">Akun Demo (Klik untuk isi otomatis):</div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-outline-primary demo-btn" onclick="fillDemo('admin@skolara.sch.id')">
                    <i class="bi bi-person-gear me-1"></i>Admin
                </button>
                <button type="button" class="btn btn-outline-success demo-btn" onclick="fillDemo('siti@skolara.sch.id')">
                    <i class="bi bi-person-badge me-1"></i>Guru / Wali Kelas
                </button>
                <button type="button" class="btn btn-outline-info demo-btn" onclick="fillDemo('andi@skolara.sch.id')">
                    <i class="bi bi-person me-1"></i>Siswa
                </button>
            </div>
            <div class="text-muted mt-2" style="font-size:0.75rem;">Password default semua akun demo: <code>password123</code></div>
        </div>
    </div>
</div>

<script>
    function fillDemo(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password123';
    }
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Skolara SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --skolara-sidebar-bg: #0f172a;
            --skolara-sidebar-hover: #1e293b;
            --skolara-primary: #2563eb;
            --skolara-bg: #f1f5f9;
        }
        body {
            background-color: var(--skolara-bg);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            background: var(--skolara-sidebar-bg);
            color: #cbd5e1;
            height: 100vh;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.25s ease;
            display: flex;
            flex-direction: column;
        }
        .sidebar nav {
            flex: 1;
            min-height: 0;
            flex-wrap: nowrap;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #334155 transparent;
        }
        .sidebar .brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar .nav-section {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 1rem 1.25rem 0.35rem;
            font-weight: 700;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.6rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 0.92rem;
            border-radius: 0;
            border-left: 3px solid transparent;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link:hover {
            background: var(--skolara-sidebar-hover);
            color: #ffffff;
        }
        .sidebar .nav-link.active {
            background: rgba(37, 99, 235, 0.18);
            color: #ffffff;
            border-left-color: #3b82f6;
            font-weight: 600;
        }
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .content-area {
            padding: 1.5rem;
            flex: 1;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            padding: 0.9rem 1.25rem;
        }
        .stat-card {
            transition: transform 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        .avatar-sm {
            width: 36px;
            height: 36px;
            object-fit: cover;
            border-radius: 50%;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $authUser = auth()->user();
    $taGlobal = \App\Models\TahunAjaran::active();
@endphp

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="brand d-flex align-items-center justify-content-between">
        <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2 text-white">
            <span class="bg-primary rounded-3 d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                <i class="bi bi-mortarboard-fill fs-5"></i>
            </span>
            <div>
                <div class="fw-bold lh-1 fs-5">SKOLARA</div>
                <small class="text-secondary" style="font-size:0.72rem;">SIAKAD SMA / SMK</small>
            </div>
        </a>
        <button class="btn btn-sm btn-outline-secondary d-lg-none" onclick="toggleSidebar()">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="nav flex-column flex-nowrap pb-4">
        <div class="nav-section">Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        @if($authUser->isAdmin())
            <div class="nav-section">Data Master</div>
            <a href="{{ route('tahun-ajaran.index') }}" class="nav-link {{ request()->routeIs('tahun-ajaran.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-range"></i> Tahun Ajaran
            </a>
            <a href="{{ route('guru.index') }}" class="nav-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Data Guru
            </a>
            <a href="{{ route('kelas.index') }}" class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Kelas & Jurusan
            </a>
            <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Siswa
            </a>
            <a href="{{ route('mapel.index') }}" class="nav-link {{ request()->routeIs('mapel.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Mata Pelajaran
            </a>
        @endif

        <div class="nav-section">Akademik</div>
        <a href="{{ route('jadwal.index') }}" class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Jadwal Pelajaran
        </a>
        <a href="{{ route('absensi.index') }}" class="nav-link {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i> Presensi / Absensi
        </a>
        <a href="{{ route('nilai.index') }}" class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
            <i class="bi bi-award"></i> Nilai Akademik
        </a>
        @if($authUser->isAdmin() || $authUser->isGuru())
            <a href="{{ route('catatan-wali.index') }}" class="nav-link {{ request()->routeIs('catatan-wali.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i> Catatan Wali Kelas
            </a>
        @endif
        <a href="{{ route('pengumuman.index') }}" class="nav-link {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
            <i class="bi bi-megaphone"></i> Pengumuman
        </a>

        <div class="nav-section">Rapor & Laporan</div>
        <a href="{{ route('rapor.index') }}" class="nav-link {{ request()->routeIs('rapor.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-pdf"></i> Rapor & Ranking
        </a>
        @if($authUser->isAdmin() || $authUser->isGuru())
            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-spreadsheet"></i> Export Laporan
            </a>
        @endif

        <div class="nav-section">Akun</div>
        <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Profil Saya
        </a>
    </nav>
</aside>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <header class="topbar d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h5 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Dashboard')</h5>
        </div>

        <div class="d-flex align-items-center gap-3">
            @if($taGlobal)
                <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle d-none d-md-inline-flex align-items-center gap-1 px-3 py-2">
                    <i class="bi bi-calendar-check"></i> TA {{ $taGlobal->label }}
                </span>
            @endif

            <div class="dropdown">
                <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2 py-1 px-2" data-bs-toggle="dropdown">
                    <img src="{{ $authUser->foto_url }}" alt="Avatar" class="avatar-sm">
                    <div class="text-start d-none d-sm-block lh-sm">
                        <div class="fw-semibold small">{{ $authUser->name }}</div>
                        <span class="text-muted" style="font-size:0.72rem;">{{ strtoupper($authUser->role) }}</span>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil & Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <main class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Terdapat kesalahan input:</div>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 px-4 text-center text-muted small">
        &copy; {{ date('Y') }} <strong>Skolara</strong> — Sistem Informasi Akademik SMA/SMK. Created By Rafly Al Fahrezi
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }
</script>
@stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | SIPADU</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border: 0;
        }

        .stat-icon {
            font-size: 2rem;
            opacity: .6;
        }
    </style>
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <i class="bi bi-building"></i> SIPADU
            </a>
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuUtama">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuUtama">
                @auth
                @php
                // true jika yang login adalah admin, petugas, atau kepala
                $staf = auth()->user()->hasRole('admin', 'petugas', 'kepala');
                @endphp
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    @if (auth()->user()->hasRole('warga') && Route::has('warga.pengajuan.index'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('warga.pengajuan.*')
 ? 'active' : '' }}"
                            href="{{ route('warga.pengajuan.index') }}">
                            <i class="bi bi-file-earmark-text"></i> Pengajuan Saya
                        </a>
                    </li>
                    @endif
                    @if ($staf && Route::has('pengajuan.index'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pengajuan.*')
 ? 'active' : '' }}"
                            href="{{ route('pengajuan.index') }}">
                            <i class="bi bi-inbox"></i> Data Pengajuan
                        </a>
                    </li>
                    @endif
                    @if (auth()->user()->hasRole('admin') && Route::has('users.index'))
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle
 {{ request()->routeIs('users.*', 'jenis-layanan.*')
 ? 'active' : '' }}"
                            href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-database"></i> Master Data
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('users.index') }}">
                                    <i class="bi bi-people"></i> Pengguna
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item"
                                    href="{{ route('jenis-layanan.index') }}">
                                    <i class="bi bi-list-check"></i> Jenis Layanan
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif
                    @if ($staf && Route::has('laporan.index'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan.*')
 ? 'active' : '' }}"
                            href="{{ route('laporan.index') }}">
                            <i class="bi bi-printer"></i> Laporan
                        </a>
                    </li>
                    @endif
                    @includeIf('layouts.menu-kreasi')
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                            <span class="badge bg-light text-primary">
                                {{ auth()->user()->role_label }}
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('profil.edit') }}">
                                    <i class="bi bi-person"></i> Profil Saya
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
                @else
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                    </li>
                    @if (Route::has('register'))
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm ms-lg-2"
                            href="{{ route('register') }}">Daftar</a>
                    </li>
                    @endif
                </ul>
                @endauth
            </div>
        </div>
    </nav>
    <main class="container py-4">
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali isian Anda:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        @yield('content')
    </main>
    <footer class="text-center text-muted small py-3">
        &copy; {{ date('Y') }} SIPADU – Sistem Informasi Pelayanan Administrasi Terpadu
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
    @stack('scripts')
</body>

</html>
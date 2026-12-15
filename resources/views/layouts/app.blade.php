<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Perpustakaan Sekolah')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Laravel Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #faf7fc;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        /* SIDEBAR */
        .sidebar {
            background: #f0eafa;
            min-height: 100vh;
            width: 250px;
            flex-shrink: 0;
        }

        .sidebar a {
            display: block;
            padding: 12px 16px;
            margin-bottom: 7px;
            color: #655675;
            border-radius: 12px;
            text-decoration: none;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e2d5f5;
            color: #594477;
        }

        .sidebar .menu-title {
            color: #9b8ba9;
            font-size: 12px;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }

        /* KONTEN */
        .content {
            flex: 1;
            min-width: 0;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #eee5f4;
        }

        .main-card {
            background: #ffffff;
            border: 1px solid #f0e8f5;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(130, 100, 150, 0.04);
        }

        .brand {
            color: #765d91;
        }

        .btn-primary {
            background: #b99bd5;
            border-color: #b99bd5;
        }

        .btn-primary:hover {
            background: #a486c2;
            border-color: #a486c2;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border-color: #e8deef;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #c5a9df;
            box-shadow: 0 0 0 0.2rem rgba(197, 169, 223, 0.2);
        }

        .table thead th {
            background: #f5effa;
            color: #655675;
            font-weight: 600;
            white-space: nowrap;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .sidebar a {
                padding: 10px;
                font-size: 13px;
            }

            main {
                padding: 15px !important;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 150px;
            }

            .sidebar .brand {
                font-size: 17px;
            }

            .sidebar small {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <aside class="sidebar p-3">

        <div class="text-center py-3 mb-4">
            <h4 class="brand fw-bold">Library Raa</h4>
            <small class="text-muted">Sistem Informasi Perpustakaan</small>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <!-- Dashboard: Admin dan Petugas -->
        @if(in_array(Auth::user()->role, ['admin', 'petugas']))
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('anggota.index') }}"
               class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                👩‍🎓 Data Anggota
            </a>

            <a href="{{ route('kategori.index') }}"
               class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                🗂️ Kategori Buku
            </a>

            <a href="{{ route('rak.index') }}"
               class="{{ request()->routeIs('rak.*') ? 'active' : '' }}">
                🗄️ Data Rak
            </a>
        @endif

        <!-- Katalog Buku: Semua Role -->
        <a href="{{ route('buku.index') }}"
           class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
            📚 Katalog Buku
        </a>

        <!-- Transaksi: Admin dan Petugas -->
        @if(in_array(Auth::user()->role, ['admin', 'petugas']))

            <p class="menu-title">TRANSAKSI</p>

            <a href="{{ route('peminjaman.index') }}"
               class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                📖 Peminjaman
            </a>

            <a href="{{ route('pengembalian.index') }}"
               class="{{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                📥 Pengembalian
            </a>

            <a href="{{ route('denda.index') }}"
               class="{{ request()->routeIs('denda.*') ? 'active' : '' }}">
                💰 Data Denda
            </a>

            <a href="{{ route('kunjungan.index') }}"
               class="{{ request()->routeIs('kunjungan.*') ? 'active' : '' }}">
                📝 Kunjungan
            </a>

        @endif

        <!-- Pengaturan: Admin -->
        @if(Auth::user()->role === 'admin')

            <p class="menu-title">LAINNYA</p>

            <a href="{{ route('pengaturan.index') }}"
               class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                ⚙️ Pengaturan
            </a>

        @endif

        <!-- Profil: Semua Role -->
        <p class="menu-title">AKUN</p>

        <a href="{{ route('profile.edit') }}"
           class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
            👤 Profil
        </a>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf

            <button type="submit"
                    class="btn btn-outline-danger w-100 rounded-3">
                Keluar
            </button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <div class="content">

        <!-- NAVBAR -->
        <nav class="navbar px-4 py-3">

            <div>
                <h5 class="mb-0 brand fw-bold">
                    @yield('page-title', 'Dashboard')
                </h5>

                <small class="text-muted">
                    Sistem Informasi Perpustakaan Sekolah
                </small>
            </div>

            <div class="text-end">
                <span class="fw-semibold text-secondary">
                    {{ Auth::user()->name }}
                </span>

                <br>

                <small class="text-muted text-capitalize">
                    {{ Auth::user()->role }}
                </small>
            </div>

        </nav>

        <!-- ISI HALAMAN -->
        <main class="p-4">

            @if(session('success'))
                <div class="alert alert-success rounded-3">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger rounded-3">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>

@extends('layouts.app')

@section('title', 'Dashboard Perpustakaan')
@section('page-title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold" style="color: #765d91;">
        Selamat Datang, {{ Auth::user()->name }}! 💗
    </h4>
    <p class="text-muted">
        Selamat datang di Sistem Informasi Perpustakaan Sekolah.
    </p>
</div>

<div class="row g-4">

    <div class="col-md-3">
        <div class="main-card">
            <p class="text-muted mb-2">Total Anggota</p>
            <h2 class="fw-bold" style="color: #b58acb;">
                {{ \App\Models\Anggota::count() }}
            </h2>
            <span>👩‍🎓 Data anggota</span>
        </div>
    </div>

    <div class="col-md-3">
        <div class="main-card">
            <p class="text-muted mb-2">Total Buku</p>
            <h2 class="fw-bold" style="color: #86a9c9;">
                {{ \App\Models\Buku::count() }}
            </h2>
            <span>📚 Koleksi buku</span>
        </div>
    </div>

    <div class="col-md-3">
        <div class="main-card">
            <p class="text-muted mb-2">Total Peminjaman</p>
            <h2 class="fw-bold" style="color: #d69ab0;">
                {{ \App\Models\Peminjaman::count() }}
            </h2>
            <span>📖 Transaksi peminjaman</span>
        </div>
    </div>

    <div class="col-md-3">
        <div class="main-card">
            <p class="text-muted mb-2">Total Kunjungan</p>
            <h2 class="fw-bold" style="color: #c4a77d;">
                {{ \App\Models\Kunjungan::count() }}
            </h2>
            <span>📝 Kunjungan perpustakaan</span>
        </div>
    </div>

</div>

<div class="main-card mt-4">

    <h5 class="fw-bold mb-3" style="color: #765d91;">
        📖 Peminjaman Terbaru
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse(\App\Models\Peminjaman::with('anggota')->latest()->take(5)->get() as $peminjaman)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $peminjaman->anggota->nama ?? '-' }}</td>
                        <td>{{ $peminjaman->tanggal_pinjam }}</td>
                        <td>{{ $peminjaman->tanggal_jatuh_tempo }}</td>
                        <td>
                            <span class="badge rounded-pill bg-light text-dark">
                                {{ ucfirst($peminjaman->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
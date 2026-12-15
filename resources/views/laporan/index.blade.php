@extends('layouts.app')

@section('title', 'Monitoring dan Laporan')
@section('page-title', 'Monitoring dan Laporan')

@section('content')

<style>
    .laporan-card {
        background: #fff;
        border: 1px solid #f0e6f3;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .laporan-stat {
        background: #faf5ff;
        border-radius: 14px;
        padding: 18px;
        height: 100%;
    }

    .laporan-stat h3 {
        color: #8b6ba8;
        font-weight: bold;
    }

    .laporan-stat p {
        color: #777;
        margin-bottom: 5px;
    }

    .table thead th {
        background: #f5edfa;
        color: #705487;
        white-space: nowrap;
    }

    .badge-status {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    .judul-laporan {
        color: #76578e;
        font-weight: bold;
    }

    @media print {
        nav, aside, header, footer,
        .sidebar, .navbar, .no-print,
        button, form {
            display: none !important;
        }

        body {
            background: white !important;
        }

        .laporan-card {
            border: 1px solid #ddd;
            box-shadow: none;
            break-inside: avoid;
        }

        .table {
            font-size: 10px;
        }

        .table thead th {
            background: #eee !important;
            print-color-adjust: exact;
        }

        .container-fluid {
            padding: 0 !important;
        }
    }
</style>

<div class="container-fluid">

    @if(!$modeCetak)
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="judul-laporan">Monitoring Sirkulasi</h4>
            <p class="text-muted mb-0">
                Pantau transaksi peminjaman dan pengembalian buku.
            </p>
        </div>
    </div>
    @endif

    {{-- Kartu Monitoring --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="laporan-stat">
                <p>Peminjaman Aktif</p>
                <h3>{{ $totalAktif }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="laporan-stat">
                <p>Peminjaman Terlambat</p>
                <h3>{{ $totalTerlambat }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="laporan-stat">
                <p>Total Peminjaman</p>
                <h3>{{ $totalPeminjaman }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="laporan-stat">
                <p>Total Pengembalian</p>
                <h3>{{ $totalPengembalian }}</h3>
            </div>
        </div>

    </div>

    {{-- Peminjaman Aktif --}}
    <div class="laporan-card">
        <h5 class="judul-laporan mb-3">Daftar Peminjaman Aktif</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanAktif as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->anggota->nama ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge bg-warning text-dark badge-status">
                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Tidak ada peminjaman aktif.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Peminjaman Terlambat --}}
    <div class="laporan-card">
        <h5 class="judul-laporan mb-3">Daftar Peminjaman Terlambat</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Keterlambatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamanTerlambat as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->anggota->nama ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->startOfDay()->diffInDays(now()->startOfDay()) }}
                            hari
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Tidak ada peminjaman terlambat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Filter Periode --}}
    <div class="laporan-card no-print">
        <h5 class="judul-laporan mb-3">Filter Periode Laporan</h5>

        <form action="{{ route('laporan.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date"
                           name="tanggal_mulai"
                           class="form-control"
                           value="{{ $tanggalMulai }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date"
                           name="tanggal_akhir"
                           class="form-control"
                           value="{{ $tanggalAkhir }}"
                           required>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Tampilkan
                    </button>

                    <a href="{{ route('laporan.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Rekap Peminjaman --}}
    <div class="laporan-card">
        <h5 class="judul-laporan mb-1">Rekap Peminjaman</h5>
        <p class="text-muted">
            Periode {{ $tanggalMulai }} sampai {{ $tanggalAkhir }}
        </p>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->anggota->nama ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Tidak ada data peminjaman pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Rekap Pengembalian --}}
    <div class="laporan-card">
        <h5 class="judul-laporan mb-1">Rekap Pengembalian</h5>
        <p class="text-muted">
            Periode {{ $tanggalMulai }} sampai {{ $tanggalAkhir }}
        </p>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Kembali</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ $item->detailPeminjaman->peminjaman->anggota->nama ?? '-' }}
                        </td>
                        <td>
                            {{ $item->detailPeminjaman->buku->judul ?? '-' }}
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
                        </td>
                        <td>{{ $item->jumlah_dikembalikan }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Tidak ada data pengembalian pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tombol Cetak --}}
    @if(!$modeCetak)
    <div class="d-flex justify-content-end gap-2 mb-4 no-print">

        <a href="{{ route('laporan.pdf', [
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir
        ]) }}"
           class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i>
            Export / Cetak PDF
        </a>

    </div>
    @endif

</div>

@if($modeCetak)
<script>
    window.addEventListener('load', function () {
        window.print();
    });
</script>
@endif

@endsection

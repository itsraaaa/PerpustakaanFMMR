@extends('layouts.app')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Detail Peminjaman
            </h4>
            <p class="text-muted mb-0">
                Informasi transaksi dan daftar buku yang dipinjam.
            </p>
        </div>

        <a href="{{ route('peminjaman.index') }}"
           class="btn btn-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Identitas Anggota --}}
    <div class="rounded-4 p-4 mb-4" style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 65px; height: 65px; background: #e4d5f5; color: #765d91;">
                <i class="bi bi-person-fill fs-2"></i>
            </div>

            <div>
                <p class="text-muted mb-1">Nama Anggota</p>
                <h4 class="fw-bold mb-1" style="color: #765d91;">
                    {{ $peminjaman->anggota->nama ?? '-' }}
                </h4>
                <span class="text-muted small">
                    NIS: {{ $peminjaman->anggota->nis ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Ringkasan --}}
    @php
        $totalBuku = $peminjaman->detailPeminjamans->sum('jumlah');
        $totalKembali = $peminjaman->detailPeminjamans->sum('jumlah_dikembalikan');
        $sisaPinjaman = $totalBuku - $totalKembali;
    @endphp

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100" style="background: #f5effa;">
                <p class="text-muted mb-1">Total Buku Dipinjam</p>
                <h4 class="fw-bold mb-0" style="color: #765d91;">
                    {{ $totalBuku }} Buku
                </h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100" style="background: #eaf7ef;">
                <p class="text-muted mb-1">Sudah Dikembalikan</p>
                <h4 class="fw-bold mb-0" style="color: #398456;">
                    {{ $totalKembali }} Buku
                </h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100" style="background: #fff5e8;">
                <p class="text-muted mb-1">Sisa Pinjaman</p>
                <h4 class="fw-bold mb-0" style="color: #b98742;">
                    {{ $sisaPinjaman }} Buku
                </h4>
            </div>
        </div>

    </div>

    {{-- Informasi Peminjaman --}}
    <h5 class="fw-bold mb-3" style="color: #765d91;">
        <i class="bi bi-calendar-check me-2"></i>
        Informasi Peminjaman
    </h5>

    <div class="row g-3">

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-1">Petugas</label>
                <h6 class="fw-semibold mb-0">
                    {{ $peminjaman->petugas->name ?? '-' }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-1">Tanggal Pinjam</label>
                <h6 class="fw-semibold mb-0">
                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-1">Tanggal Jatuh Tempo</label>
                <h6 class="fw-semibold mb-0">
                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d-m-Y') }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-2">Status Peminjaman</label>
                <div>
                    @if($peminjaman->status == 'dipinjam')
                        <span class="badge rounded-pill px-3 py-2"
                              style="background: #fff0d9; color: #b98742;">
                            Dipinjam
                        </span>
                    @elseif($peminjaman->status == 'sebagian_kembali')
                        <span class="badge rounded-pill px-3 py-2"
                              style="background: #e3f0fa; color: #5684aa;">
                            Sebagian Kembali
                        </span>
                    @elseif($peminjaman->status == 'selesai')
                        <span class="badge rounded-pill px-3 py-2"
                              style="background: #e3f5e9; color: #398456;">
                            Selesai
                        </span>
                    @else
                        <span class="badge rounded-pill bg-secondary">
                            {{ ucfirst($peminjaman->status) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="rounded-3 p-3" style="background: #faf7fc;">
                <label class="text-muted small mb-2">Keterangan</label>
                <p class="mb-0">
                    {{ $peminjaman->keterangan ?: 'Tidak ada keterangan.' }}
                </p>
            </div>
        </div>

    </div>

    <hr class="my-4" style="border-color: #eee5f7;">

    {{-- Daftar Buku --}}
    <h5 class="fw-bold mb-3" style="color: #765d91;">
        <i class="bi bi-book me-2"></i>
        Daftar Buku yang Dipinjam
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr style="background: #f5effa; color: #765d91;">
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Jumlah Dipinjam</th>
                    <th>Jumlah Dikembalikan</th>
                    <th>Sisa Pinjaman</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjaman->detailPeminjamans as $detail)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $detail->buku->kode_buku ?? '-' }}</td>

                        <td class="fw-semibold">
                            {{ $detail->buku->judul ?? '-' }}
                        </td>

                        <td>{{ $detail->jumlah }} Buku</td>

                        <td>
                            <span style="color: #398456;">
                                {{ $detail->jumlah_dikembalikan }} Buku
                            </span>
                        </td>

                        <td>
                            @php
                                $sisa = $detail->jumlah - $detail->jumlah_dikembalikan;
                            @endphp

                            @if($sisa > 0)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #fff0d9; color: #b98742;">
                                    {{ $sisa }} Buku
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #e3f5e9; color: #398456;">
                                    Lengkap
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-book display-5 d-block mb-2"
                               style="color: #c7b5dc;"></i>
                            <h6 class="fw-bold" style="color: #765d91;">
                                Belum Ada Detail Buku
                            </h6>
                            <p class="text-muted mb-0">
                                Tidak ada buku dalam transaksi ini.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <hr class="my-4" style="border-color: #eee5f7;">

    {{-- Tombol --}}
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('peminjaman.edit', $peminjaman->id) }}"
           class="btn rounded-3 px-4"
           style="background: #eee5f7; color: #765d91;">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Peminjaman
        </a>

        <a href="{{ route('peminjaman.index') }}"
           class="btn btn-light rounded-3 px-4">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar
        </a>
    </div>

</div>

@endsection

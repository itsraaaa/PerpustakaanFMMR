@extends('layouts.app')

@section('title', 'Detail Pengembalian')
@section('page-title', 'Detail Pengembalian')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Detail Pengembalian Buku
            </h4>
            <p class="text-muted mb-0">
                Informasi lengkap transaksi pengembalian buku.
            </p>
        </div>

        <a href="{{ route('pengembalian.index') }}"
           class="btn btn-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Identitas Anggota --}}
    <div class="rounded-4 p-4 mb-4" style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 60px; height: 60px; background: #e8dcf5; color: #765d91;">
                <i class="bi bi-person-fill fs-2"></i>
            </div>

            <div>
                <p class="text-muted small mb-1">Nama Anggota</p>
                <h5 class="fw-bold mb-1" style="color: #765d91;">
                    {{ $pengembalian->detailPeminjaman->peminjaman->anggota->nama ?? '-' }}
                </h5>
                <small class="text-muted">
                    NIS: {{ $pengembalian->detailPeminjaman->peminjaman->anggota->nis ?? '-' }}
                </small>
            </div>
        </div>
    </div>

    {{-- Informasi Buku --}}
    <h5 class="fw-bold mb-3" style="color: #765d91;">
        <i class="bi bi-book me-2"></i>
        Informasi Buku
    </h5>

    <div class="rounded-4 p-3 mb-4" style="background: #faf7fc;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 p-3"
                 style="background: #eee5f7; color: #765d91;">
                <i class="bi bi-journal-bookmark fs-3"></i>
            </div>

            <div>
                <p class="text-muted small mb-1">Judul Buku</p>
                <h6 class="fw-bold mb-1">
                    {{ $pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                </h6>
                <small class="text-muted">
                    Kode Buku:
                    {{ $pengembalian->detailPeminjaman->buku->kode_buku ?? '-' }}
                </small>
            </div>
        </div>
    </div>

    {{-- Ringkasan Pengembalian --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100"
                 style="background: #edf4fc;">
                <p class="text-muted small mb-2">Jumlah Dikembalikan</p>
                <h3 class="fw-bold mb-0" style="color: #6687aa;">
                    {{ $pengembalian->jumlah_dikembalikan }}
                </h3>
                <small class="text-muted">Buku</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100"
                 style="background: #eaf7ef;">
                <p class="text-muted small mb-2">Tanggal Kembali</p>
                <h5 class="fw-bold mb-0" style="color: #398456;">
                    {{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->format('d-m-Y') }}
                </h5>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100"
                 style="background: #fff5e9;">
                <p class="text-muted small mb-2">Petugas</p>
                <h5 class="fw-bold mb-0" style="color: #b98742;">
                    {{ $pengembalian->petugas->name ?? '-' }}
                </h5>
            </div>
        </div>

    </div>

    {{-- Riwayat Peminjaman --}}
    <h5 class="fw-bold mb-3" style="color: #765d91;">
        <i class="bi bi-calendar-check me-2"></i>
        Riwayat Peminjaman
    </h5>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-2">
                    Tanggal Pinjam
                </label>
                <h6 class="fw-semibold mb-0">
                    {{ \Carbon\Carbon::parse($pengembalian->detailPeminjaman->peminjaman->tanggal_pinjam)->format('d-m-Y') }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-2">
                    Tanggal Jatuh Tempo
                </label>
                <h6 class="fw-semibold mb-0">
                    {{ \Carbon\Carbon::parse($pengembalian->detailPeminjaman->peminjaman->tanggal_jatuh_tempo)->format('d-m-Y') }}
                </h6>
            </div>
        </div>

    </div>

    {{-- Keterangan --}}
    <div class="rounded-4 p-3 mb-4" style="background: #faf7fc;">
        <h6 class="fw-bold mb-2" style="color: #765d91;">
            <i class="bi bi-card-text me-2"></i>
            Keterangan
        </h6>

        <p class="text-muted mb-0">
            {{ $pengembalian->keterangan ?: 'Tidak ada keterangan.' }}
        </p>
    </div>

    {{-- Tombol --}}
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('pengembalian.edit', $pengembalian->id) }}"
           class="btn rounded-3 px-4"
           style="background: #eee5f7; color: #765d91;">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Keterangan
        </a>

        <a href="{{ route('pengembalian.index') }}"
           class="btn btn-light rounded-3 px-4">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar
        </a>
    </div>

</div>

@endsection

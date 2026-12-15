@extends('layouts.app')

@section('title', 'Detail Denda')
@section('page-title', 'Detail Denda')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Detail Denda
            </h4>
            <p class="text-muted mb-0">
                Informasi lengkap denda keterlambatan pengembalian buku.
            </p>
        </div>

        <a href="{{ route('denda.index') }}" class="btn btn-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Status Pembayaran --}}
    <div class="rounded-4 p-4 mb-4"
         style="background: {{ $denda->status_pembayaran == 'lunas' ? '#e8f5ec' : '#fff2df' }};">

        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle p-3"
                 style="background: {{ $denda->status_pembayaran == 'lunas' ? '#d4ebdc' : '#ffe5bd' }};
                        color: {{ $denda->status_pembayaran == 'lunas' ? '#398456' : '#b47b2d' }};">
                <i class="bi {{ $denda->status_pembayaran == 'lunas' ? 'bi-check-circle' : 'bi-clock-history' }} fs-3"></i>
            </div>

            <div>
                <p class="text-muted mb-1">Status Pembayaran</p>

                <h5 class="fw-bold mb-0"
                    style="color: {{ $denda->status_pembayaran == 'lunas' ? '#398456' : '#b47b2d' }};">
                    {{ $denda->status_pembayaran == 'lunas' ? 'Lunas' : 'Belum Bayar' }}
                </h5>
            </div>
        </div>
    </div>

    {{-- Informasi Anggota --}}
    <div class="mb-4">
        <h5 class="fw-bold mb-3" style="color: #765d91;">
            <i class="bi bi-person-circle me-1"></i> Informasi Anggota
        </h5>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="text-muted small">Nama Anggota</label>
                <div class="fw-semibold">
                    {{ $denda->pengembalian->detailPeminjaman->peminjaman->anggota->nama ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">NIS</label>
                <div class="fw-semibold">
                    {{ $denda->pengembalian->detailPeminjaman->peminjaman->anggota->nis ?? '-' }}
                </div>
            </div>
        </div>
    </div>

    <hr style="border-color: #eee5f7;">

    {{-- Informasi Buku --}}
    <div class="mb-4">
        <h5 class="fw-bold mb-3" style="color: #765d91;">
            <i class="bi bi-book me-1"></i> Informasi Buku
        </h5>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="text-muted small">Judul Buku</label>
                <div class="fw-semibold">
                    {{ $denda->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Tanggal Pengembalian</label>
                <div class="fw-semibold">
                    {{ $denda->pengembalian->tanggal_kembali
                        ? \Carbon\Carbon::parse($denda->pengembalian->tanggal_kembali)->format('d-m-Y')
                        : '-' }}
                </div>
            </div>
        </div>
    </div>

    <hr style="border-color: #eee5f7;">

    {{-- Rincian Denda --}}
    <div class="mb-4">
        <h5 class="fw-bold mb-3" style="color: #765d91;">
            <i class="bi bi-receipt me-1"></i> Rincian Denda
        </h5>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="text-muted small">Hari Terlambat</label>
                <div class="fw-semibold">
                    {{ $denda->hari_terlambat }} hari
                </div>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Tarif per Hari</label>
                <div class="fw-semibold">
                    Rp{{ number_format($denda->tarif_per_hari, 0, ',', '.') }}
                </div>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Total Denda</label>
                <div class="fw-bold fs-4" style="color: #765d91;">
                    Rp{{ number_format($denda->total_denda, 0, ',', '.') }}
                </div>
            </div>

            <div class="col-md-6">
                <label class="text-muted small">Tanggal Bayar</label>
                <div class="fw-semibold">
                    {{ $denda->tanggal_bayar
                        ? \Carbon\Carbon::parse($denda->tanggal_bayar)->format('d-m-Y')
                        : 'Belum dibayar' }}
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 flex-wrap mt-4">
        <a href="{{ route('denda.edit', $denda->id) }}"
           class="btn rounded-3 px-4"
           style="background: #eee5f7; color: #765d91;">
            <i class="bi bi-pencil-square me-1"></i> Edit Pembayaran
        </a>

        <a href="{{ route('denda.index') }}"
           class="btn btn-light rounded-3 px-4">
            Kembali
        </a>
    </div>

</div>

@endsection

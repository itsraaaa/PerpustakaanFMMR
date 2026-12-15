@extends('layouts.app')

@section('title', 'Detail Kunjungan')
@section('page-title', 'Detail Kunjungan')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Detail Kunjungan
            </h4>
            <p class="text-muted mb-0">
                Informasi lengkap kunjungan anggota perpustakaan.
            </p>
        </div>

        <a href="{{ route('kunjungan.index') }}"
           class="btn btn-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Identitas Anggota --}}
    <div class="rounded-4 p-4 mb-4"
         style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 65px; height: 65px; background: #e4d5f5; color: #765d91;">
                <i class="bi bi-person-fill fs-2"></i>
            </div>

            <div>
                <p class="text-muted mb-1">Nama Anggota</p>
                <h4 class="fw-bold mb-1" style="color: #765d91;">
                    {{ $kunjungan->anggota->nama ?? '-' }}
                </h4>
                <span class="text-muted small">
                    NIS: {{ $kunjungan->anggota->nis ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Informasi Kunjungan --}}
    <h5 class="fw-bold mb-3" style="color: #765d91;">
        <i class="bi bi-calendar-check me-2"></i>
        Informasi Kunjungan
    </h5>

    <div class="row g-3">

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-1">Kelas</label>
                <h6 class="fw-semibold mb-0">
                    {{ $kunjungan->anggota->kelas ?? '-' }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-1">Tanggal Kunjungan</label>
                <h6 class="fw-semibold mb-0">
                    {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d-m-Y') }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-1">Keperluan</label>
                <h6 class="fw-semibold mb-0">
                    {{ $kunjungan->keperluan ?? '-' }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-1">Petugas</label>
                <h6 class="fw-semibold mb-0">
                    {{ $kunjungan->petugas->name ?? '-' }}
                </h6>
            </div>
        </div>

        <div class="col-12">
            <div class="rounded-3 p-3" style="background: #faf7fc;">
                <label class="text-muted small mb-2">Keterangan</label>
                <p class="mb-0">
                    {{ $kunjungan->keterangan ?: 'Tidak ada keterangan.' }}
                </p>
            </div>
        </div>

    </div>

    <hr class="my-4" style="border-color: #eee5f7;">

    {{-- Tombol --}}
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('kunjungan.edit', $kunjungan->id) }}"
           class="btn rounded-3 px-4"
           style="background: #eee5f7; color: #765d91;">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Kunjungan
        </a>

        <a href="{{ route('kunjungan.index') }}"
           class="btn btn-light rounded-3 px-4">
            Kembali
        </a>
    </div>

</div>

@endsection

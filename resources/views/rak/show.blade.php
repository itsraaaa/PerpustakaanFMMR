
@extends('layouts.app')

@section('title', 'Detail Rak')
@section('page-title', 'Detail Rak')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                <i class="bi bi-bookshelf me-2"></i>Detail Rak Buku
            </h4>
            <p class="text-muted mb-0">
                Informasi rak dan daftar buku yang tersimpan di dalamnya.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('rak.edit', $rak->id) }}"
               class="btn rounded-3 px-3"
               style="background: #fff3df; color: #bd914c;">
                <i class="bi bi-pencil-square me-1"></i> Edit Rak
            </a>

            <a href="{{ route('rak.index') }}"
               class="btn rounded-3 px-3"
               style="background: #f0e8fa; color: #765d91;">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Informasi Rak --}}
    <div class="main-card mb-4">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-4 p-3"
                 style="background: #f0e8fa; color: #8969ad;">
                <i class="bi bi-bookshelf fs-2"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-1" style="color: #765d91;">
                    {{ $rak->nama_rak }}
                </h5>
                <span class="text-muted">
                    Kode Rak: {{ $rak->kode_rak }}
                </span>
            </div>
        </div>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="rounded-4 p-3 h-100"
                     style="background: #faf7fc;">
                    <small class="text-muted d-block mb-2">
                        <i class="bi bi-upc-scan me-1"></i> Kode Rak
                    </small>
                    <h6 class="fw-bold mb-0">
                        {{ $rak->kode_rak }}
                    </h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="rounded-4 p-3 h-100"
                     style="background: #faf7fc;">
                    <small class="text-muted d-block mb-2">
                        <i class="bi bi-tag me-1"></i> Nama Rak
                    </small>
                    <h6 class="fw-bold mb-0">
                        {{ $rak->nama_rak }}
                    </h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="rounded-4 p-3 h-100"
                     style="background: #faf7fc;">
                    <small class="text-muted d-block mb-2">
                        <i class="bi bi-geo-alt me-1"></i> Lokasi
                    </small>
                    <h6 class="fw-bold mb-0">
                        {{ $rak->lokasi ?? '-' }}
                    </h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="rounded-4 p-3 h-100"
                     style="background: #fceaf2;">
                    <small class="d-block mb-2" style="color: #b87596;">
                        <i class="bi bi-book me-1"></i> Jumlah Buku
                    </small>
                    <h5 class="fw-bold mb-0" style="color: #b87596;">
                        {{ $rak->bukus->count() }} Buku
                    </h5>
                </div>
            </div>

            <div class="col-md-8">
                <div class="rounded-4 p-3 h-100"
                     style="background: #faf7fc;">
                    <small class="text-muted d-block mb-2">
                        <i class="bi bi-card-text me-1"></i> Keterangan
                    </small>
                    <p class="mb-0">
                        {{ $rak->keterangan ?? 'Tidak ada keterangan.' }}
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- Daftar Buku --}}
    <div class="main-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h5 class="fw-bold mb-1" style="color: #765d91;">
                    <i class="bi bi-book-half me-2"></i>Daftar Buku pada Rak Ini
                </h5>
                <p class="text-muted small mb-0">
                    Buku-buku yang ditempatkan pada rak {{ $rak->nama_rak }}.
                </p>
            </div>

            <span class="badge rounded-pill px-3 py-2"
                  style="background: #f0e8fa; color: #765d91;">
                {{ $rak->bukus->count() }} Buku
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr style="background: #f8f3fc;">
                        <th class="py-3">No</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($rak->bukus as $buku)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="fw-semibold" style="color: #8969ad;">
                                    {{ $buku->kode_buku }}
                                </span>
                            </td>

                            <td class="fw-semibold">
                                {{ $buku->judul }}
                            </td>

                            <td>
                                {{ $buku->kategori->nama_kategori ?? '-' }}
                            </td>

                            <td>
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #e8f5ed; color: #57916d;">
                                    {{ $buku->stok_tersedia }} Buku
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-book fs-1 d-block mb-3"
                                   style="color: #c5afd9;"></i>
                                <h6 class="fw-semibold" style="color: #765d91;">
                                    Belum Ada Buku
                                </h6>
                                <p class="text-muted mb-0">
                                    Belum ada buku yang ditempatkan pada rak ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection

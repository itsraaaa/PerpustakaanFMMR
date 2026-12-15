@extends('layouts.app')

@section('title', 'Pengaturan Perpustakaan')
@section('page-title', 'Pengaturan Perpustakaan')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Pengaturan Perpustakaan
            </h4>
            <p class="text-muted mb-0">
                Atur ketentuan peminjaman dan denda perpustakaan.
            </p>
        </div>

        @if ($pengaturan)
            <a href="{{ route('pengaturan.edit', $pengaturan->id) }}"
               class="btn rounded-3 px-4"
               style="background: #eee5f7; color: #765d91;">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Pengaturan
            </a>
        @else
            <a href="{{ route('pengaturan.create') }}"
               class="btn rounded-3 px-4"
               style="background: #eee5f7; color: #765d91;">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Pengaturan
            </a>
        @endif
    </div>

    @if ($pengaturan)

        {{-- Informasi --}}
        <div class="rounded-4 p-3 mb-4"
             style="background: #f5effa;">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-info-circle fs-3"
                   style="color: #9678b5;"></i>
                <div>
                    <h6 class="fw-bold mb-1" style="color: #765d91;">
                        Ketentuan Perpustakaan
                    </h6>
                    <p class="text-muted small mb-0">
                        Ketentuan berikut digunakan sebagai acuan dalam proses peminjaman dan pengembalian buku.
                    </p>
                </div>
            </div>
        </div>

        {{-- Kartu Pengaturan --}}
        <div class="row g-3">

            <div class="col-md-4">
                <div class="rounded-4 p-4 h-100"
                     style="background: #f5effa;">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-2">
                                Maksimal Peminjaman
                            </p>
                            <h2 class="fw-bold mb-0"
                                style="color: #765d91;">
                                {{ $pengaturan->maksimal_pinjam }}
                            </h2>
                            <span class="text-muted small">Buku</span>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #e8dcf5; color: #765d91;">
                            <i class="bi bi-book fs-4"></i>
                        </div>
                    </div>

                    <p class="text-muted small mb-0">
                        Jumlah maksimal buku yang dapat dipinjam oleh anggota.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="rounded-4 p-4 h-100"
                     style="background: #edf4fc;">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-2">
                                Lama Peminjaman
                            </p>
                            <h2 class="fw-bold mb-0"
                                style="color: #6687aa;">
                                {{ $pengaturan->lama_pinjam }}
                            </h2>
                            <span class="text-muted small">Hari</span>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #dceafa; color: #6687aa;">
                            <i class="bi bi-calendar-week fs-4"></i>
                        </div>
                    </div>

                    <p class="text-muted small mb-0">
                        Batas waktu anggota untuk mengembalikan buku.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="rounded-4 p-4 h-100"
                     style="background: #fff5e9;">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted mb-2">
                                Denda per Hari
                            </p>
                            <h2 class="fw-bold mb-0"
                                style="color: #b98742;">
                                Rp{{ number_format($pengaturan->denda_per_hari, 0, ',', '.') }}
                            </h2>
                            <span class="text-muted small">/ Hari</span>
                        </div>

                        <div class="rounded-3 p-3"
                             style="background: #ffebd0; color: #b98742;">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                    </div>

                    <p class="text-muted small mb-0">
                        Biaya denda yang dikenakan untuk setiap hari keterlambatan.
                    </p>
                </div>
            </div>

        </div>

        {{-- Keterangan --}}
        <div class="rounded-4 p-3 mt-4"
             style="background: #faf7fc;">
            <h6 class="fw-bold mb-2" style="color: #765d91;">
                <i class="bi bi-lightbulb me-2"></i>
                Catatan
            </h6>
            <p class="text-muted small mb-0">
                Pastikan ketentuan perpustakaan selalu diperbarui agar proses peminjaman, pengembalian, dan perhitungan denda berjalan sesuai aturan.
            </p>
        </div>

    @else

        {{-- Belum Ada Pengaturan --}}
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="bi bi-gear-wide-connected display-3"
                   style="color: #c7b5dc;"></i>
            </div>

            <h5 class="fw-bold" style="color: #765d91;">
                Pengaturan Belum Tersedia
            </h5>

            <p class="text-muted">
                Tambahkan ketentuan perpustakaan terlebih dahulu.
            </p>

            <a href="{{ route('pengaturan.create') }}"
               class="btn rounded-3 px-4"
               style="background: #eee5f7; color: #765d91;">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Pengaturan
            </a>
        </div>

    @endif

</div>

@endsection

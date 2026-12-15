@extends('layouts.app')

@section('title', 'Edit Pengaturan')
@section('page-title', 'Edit Pengaturan')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            Edit Pengaturan Perpustakaan
        </h4>
        <p class="text-muted mb-0">
            Perbarui ketentuan peminjaman dan denda perpustakaan.
        </p>
    </div>

    {{-- Informasi --}}
    <div class="rounded-4 p-3 mb-4" style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-info-circle fs-3" style="color: #9678b5;"></i>
            <div>
                <h6 class="fw-bold mb-1" style="color: #765d91;">
                    Informasi Pengaturan
                </h6>
                <p class="text-muted small mb-0">
                    Perubahan pengaturan akan digunakan sebagai acuan dalam proses peminjaman dan pengembalian buku.
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('pengaturan.update', $pengaturan->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- Maksimal Peminjaman --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">
                <i class="bi bi-book me-2" style="color: #9678b5;"></i>
                Maksimal Peminjaman Buku
                <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <input type="number"
                       name="maksimal_pinjam"
                       class="form-control @error('maksimal_pinjam') is-invalid @enderror"
                       min="1"
                       value="{{ old('maksimal_pinjam', $pengaturan->maksimal_pinjam) }}"
                       placeholder="Contoh: 3"
                       required>

                <span class="input-group-text"
                      style="background: #f5effa; color: #765d91;">
                    Buku
                </span>
            </div>

            @error('maksimal_pinjam')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <small class="text-muted">
                Jumlah maksimal buku yang boleh dipinjam oleh satu anggota.
            </small>
        </div>

        {{-- Lama Peminjaman --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">
                <i class="bi bi-calendar-week me-2" style="color: #6687aa;"></i>
                Lama Peminjaman
                <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <input type="number"
                       name="lama_pinjam"
                       class="form-control @error('lama_pinjam') is-invalid @enderror"
                       min="1"
                       value="{{ old('lama_pinjam', $pengaturan->lama_pinjam) }}"
                       placeholder="Contoh: 7"
                       required>

                <span class="input-group-text"
                      style="background: #edf4fc; color: #6687aa;">
                    Hari
                </span>
            </div>

            @error('lama_pinjam')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <small class="text-muted">
                Batas waktu anggota untuk mengembalikan buku.
            </small>
        </div>

        {{-- Denda --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">
                <i class="bi bi-wallet2 me-2" style="color: #b98742;"></i>
                Denda per Hari
                <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <span class="input-group-text"
                      style="background: #fff5e9; color: #b98742;">
                    Rp
                </span>

                <input type="number"
                       name="denda_per_hari"
                       class="form-control @error('denda_per_hari') is-invalid @enderror"
                       min="0"
                       value="{{ old('denda_per_hari', $pengaturan->denda_per_hari) }}"
                       placeholder="Contoh: 1000"
                       required>
            </div>

            @error('denda_per_hari')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <small class="text-muted">
                Biaya yang dikenakan untuk setiap hari keterlambatan pengembalian.
            </small>
        </div>

        <hr class="my-4" style="border-color: #eee5f7;">

        {{-- Tombol --}}
        <div class="d-flex gap-2 flex-wrap">
            <button type="submit"
                    class="btn rounded-3 px-4"
                    style="background: #765d91; color: white;">
                <i class="bi bi-save me-1"></i>
                Simpan Pengaturan
            </button>

            <a href="{{ route('pengaturan.index') }}"
               class="btn btn-light rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection

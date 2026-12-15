@extends('layouts.app')

@section('title', 'Edit Pengembalian')
@section('page-title', 'Edit Pengembalian')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            Edit Keterangan Pengembalian
        </h4>
        <p class="text-muted mb-0">
            Perbarui keterangan dari transaksi pengembalian buku.
        </p>
    </div>

    {{-- Informasi --}}
    <div class="rounded-4 p-3 mb-4" style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-info-circle fs-3" style="color: #9678b5;"></i>
            <div>
                <h6 class="fw-bold mb-1" style="color: #765d91;">
                    Informasi Pengembalian
                </h6>
                <p class="text-muted small mb-0">
                    Data anggota, buku, dan tanggal pengembalian hanya dapat dilihat.
                    Kamu hanya bisa mengubah bagian keterangan.
                </p>
            </div>
        </div>
    </div>

    {{-- Data Pengembalian --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-2">
                    <i class="bi bi-person me-1"></i>
                    Anggota
                </label>
                <h6 class="fw-semibold mb-0">
                    {{ $pengembalian->detailPeminjaman->peminjaman->anggota->nama ?? '-' }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-2">
                    <i class="bi bi-book me-1"></i>
                    Buku
                </label>
                <h6 class="fw-semibold mb-0">
                    {{ $pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-2">
                    <i class="bi bi-calendar-check me-1"></i>
                    Tanggal Kembali
                </label>
                <h6 class="fw-semibold mb-0">
                    {{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->format('d-m-Y') }}
                </h6>
            </div>
        </div>

        <div class="col-md-6">
            <div class="rounded-3 p-3 h-100" style="background: #faf7fc;">
                <label class="text-muted small mb-2">
                    <i class="bi bi-journal-check me-1"></i>
                    Jumlah Dikembalikan
                </label>
                <h6 class="fw-semibold mb-0">
                    {{ $pengembalian->jumlah_dikembalikan }} Buku
                </h6>
            </div>
        </div>

    </div>

    <hr class="my-4" style="border-color: #eee5f7;">

    {{-- Form Edit --}}
    <form action="{{ route('pengembalian.update', $pengembalian->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="form-label fw-semibold">
                <i class="bi bi-card-text me-2" style="color: #9678b5;"></i>
                Keterangan
            </label>

            <textarea name="keterangan"
                      class="form-control @error('keterangan') is-invalid @enderror"
                      rows="4"
                      placeholder="Masukkan keterangan pengembalian jika ada...">{{ old('keterangan', $pengembalian->keterangan) }}</textarea>

            @error('keterangan')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <small class="text-muted">
                Isi keterangan tambahan jika diperlukan.
            </small>
        </div>

        {{-- Tombol --}}
        <div class="d-flex gap-2 flex-wrap">
            <button type="submit"
                    class="btn rounded-3 px-4"
                    style="background: #765d91; color: white;">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('pengembalian.index') }}"
               class="btn btn-light rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection

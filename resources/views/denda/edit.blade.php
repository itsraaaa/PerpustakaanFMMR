
@extends('layouts.app')

@section('title', 'Edit Pembayaran Denda')
@section('page-title', 'Edit Pembayaran Denda')

@section('content')

<div class="main-card">

    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            Edit Pembayaran Denda
        </h4>
        <p class="text-muted mb-0">
            Perbarui status pembayaran denda anggota.
        </p>
    </div>

    <div class="rounded-4 p-3 mb-4" style="background: #f5effa;">
        <h6 class="fw-bold mb-3" style="color: #765d91;">
            <i class="bi bi-receipt me-1"></i> Informasi Denda
        </h6>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-muted">Nama Anggota</label>
                <div class="fw-semibold">
                    {{ $denda->pengembalian->detailPeminjaman->peminjaman->anggota->nama ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label text-muted">Judul Buku</label>
                <div class="fw-semibold">
                    {{ $denda->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label text-muted">Hari Terlambat</label>
                <div class="fw-semibold">
                    {{ $denda->hari_terlambat }} hari
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label text-muted">Total Denda</label>
                <div class="fw-bold fs-5" style="color: #765d91;">
                    Rp{{ number_format($denda->total_denda, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('denda.update', $denda->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Status Pembayaran <span class="text-danger">*</span>
            </label>

            <select
                name="status_pembayaran"
                id="status_pembayaran"
                class="form-select rounded-3 @error('status_pembayaran') is-invalid @enderror"
                required
            >
                <option value="belum_bayar"
                    {{ old('status_pembayaran', $denda->status_pembayaran) == 'belum_bayar' ? 'selected' : '' }}>
                    Belum Bayar
                </option>

                <option value="lunas"
                    {{ old('status_pembayaran', $denda->status_pembayaran) == 'lunas' ? 'selected' : '' }}>
                    Lunas
                </option>
            </select>

            @error('status_pembayaran')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Tanggal Bayar</label>

            <input
                type="date"
                name="tanggal_bayar"
                class="form-control rounded-3 @error('tanggal_bayar') is-invalid @enderror"
                value="{{ old('tanggal_bayar', $denda->tanggal_bayar ? \Carbon\Carbon::parse($denda->tanggal_bayar)->format('Y-m-d') : '') }}"
            >

            @error('tanggal_bayar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">
                Isi tanggal pembayaran jika status sudah lunas.
            </small>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <button type="submit"
                    class="btn rounded-3 px-4"
                    style="background: #765d91; color: white;">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>

            <a href="{{ route('denda.index') }}"
               class="btn btn-light rounded-3 px-4">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection

@extends('layouts.app')

@section('title', 'Tambah Pengembalian')
@section('page-title', 'Tambah Pengembalian')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            Tambah Pengembalian Buku
        </h4>
        <p class="text-muted mb-0">
            Catat buku yang dikembalikan oleh anggota perpustakaan.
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
                    Pilih buku dari daftar peminjaman yang masih memiliki sisa pinjaman.
                </p>
            </div>
        </div>
    </div>

    {{-- Pesan Error --}}
    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengembalian.store') }}" method="POST">
        @csrf

        {{-- Pilih Buku --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">
                <i class="bi bi-book me-2" style="color: #9678b5;"></i>
                Buku yang Dipinjam
                <span class="text-danger">*</span>
            </label>

            <select name="detail_peminjaman_id"
                    class="form-select rounded-3 @error('detail_peminjaman_id') is-invalid @enderror"
                    required>

                <option value="">-- Pilih Anggota dan Buku --</option>

                @forelse ($detailPeminjamans as $detail)
                    <option value="{{ $detail->id }}"
                        {{ old('detail_peminjaman_id') == $detail->id ? 'selected' : '' }}>

                        {{ $detail->peminjaman->anggota->nama ?? '-' }}
                        — {{ $detail->buku->judul ?? '-' }}
                        (Sisa: {{ $detail->jumlah - $detail->jumlah_dikembalikan }})

                    </option>
                @empty
                    <option value="" disabled>
                        Tidak ada buku yang perlu dikembalikan
                    </option>
                @endforelse

            </select>

            @error('detail_peminjaman_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">
                Pilihan hanya menampilkan buku yang masih memiliki sisa pinjaman.
            </small>
        </div>

        {{-- Tanggal dan Jumlah --}}
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    <i class="bi bi-calendar-check me-2" style="color: #6687aa;"></i>
                    Tanggal Kembali
                    <span class="text-danger">*</span>
                </label>

                <input type="date"
                       name="tanggal_kembali"
                       class="form-control rounded-3 @error('tanggal_kembali') is-invalid @enderror"
                       value="{{ old('tanggal_kembali', date('Y-m-d')) }}"
                       required>

                @error('tanggal_kembali')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    <i class="bi bi-journal-check me-2" style="color: #398456;"></i>
                    Jumlah Dikembalikan
                    <span class="text-danger">*</span>
                </label>

                <div class="input-group">
                    <input type="number"
                           name="jumlah_dikembalikan"
                           class="form-control @error('jumlah_dikembalikan') is-invalid @enderror"
                           min="1"
                           value="{{ old('jumlah_dikembalikan', 1) }}"
                           placeholder="Masukkan jumlah"
                           required>

                    <span class="input-group-text"
                          style="background: #eaf7ef; color: #398456;">
                        Buku
                    </span>
                </div>

                @error('jumlah_dikembalikan')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Jumlah tidak boleh melebihi sisa pinjaman.
                </small>
            </div>

        </div>

        {{-- Keterangan --}}
        <div class="mt-4 mb-4">
            <label class="form-label fw-semibold">
                <i class="bi bi-card-text me-2" style="color: #9678b5;"></i>
                Keterangan
            </label>

            <textarea name="keterangan"
                      class="form-control rounded-3 @error('keterangan') is-invalid @enderror"
                      rows="4"
                      placeholder="Masukkan keterangan jika ada...">{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <hr class="my-4" style="border-color: #eee5f7;">

        {{-- Tombol --}}
        <div class="d-flex gap-2 flex-wrap">

            <button type="submit"
                    class="btn rounded-3 px-4"
                    style="background: #765d91; color: white;"
                    {{ $detailPeminjamans->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-save me-1"></i>
                Simpan Pengembalian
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

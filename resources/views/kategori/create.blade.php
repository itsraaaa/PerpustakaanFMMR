@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<div class="main-card">

    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori Buku
        </h4>
        <p class="text-muted mb-0">
            Masukkan informasi kategori buku baru.
        </p>
    </div>

    <div class="rounded-4 p-3 mb-4" style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 p-3"
                 style="background: #e4d5f5; color: #765d91;">
                <i class="bi bi-tags fs-3"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1" style="color: #765d91;">
                    Kategori Buku
                </h6>
                <p class="text-muted small mb-0">
                    Kategori digunakan untuk mengelompokkan koleksi buku perpustakaan.
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama Kategori <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="nama_kategori"
                class="form-control rounded-3 @error('nama_kategori') is-invalid @enderror"
                value="{{ old('nama_kategori') }}"
                placeholder="Contoh: Novel, Pendidikan, Sejarah"
                required
                autofocus
            >

            @error('nama_kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Deskripsi
            </label>

            <textarea
                name="deskripsi"
                class="form-control rounded-3 @error('deskripsi') is-invalid @enderror"
                rows="4"
                placeholder="Masukkan deskripsi kategori buku..."
            >{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <button
                type="submit"
                class="btn rounded-3 px-4"
                style="background: #765d91; color: white;"
            >
                <i class="bi bi-save me-1"></i> Simpan Kategori
            </button>

            <a href="{{ route('kategori.index') }}"
               class="btn btn-light rounded-3 px-4">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection

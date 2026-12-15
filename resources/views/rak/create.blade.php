@extends('layouts.app')

@section('title', 'Tambah Rak')
@section('page-title', 'Tambah Rak')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            <i class="bi bi-plus-circle me-2"></i>Tambah Rak Buku
        </h4>
        <p class="text-muted mb-0">
            Masukkan informasi rak penyimpanan buku perpustakaan.
        </p>
    </div>

    <div class="main-card">

        {{-- Informasi --}}
        <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-4"
             style="background: #f8f3fc;">
            <div class="rounded-3 p-3"
                 style="background: #f0e8fa; color: #8969ad;">
                <i class="bi bi-bookshelf fs-3"></i>
            </div>

            <div>
                <h6 class="fw-bold mb-1" style="color: #765d91;">
                    Informasi Rak Baru
                </h6>
                <small class="text-muted">
                    Lengkapi data rak dengan benar.
                </small>
            </div>
        </div>

        <form action="{{ route('rak.store') }}" method="POST">
            @csrf

            <div class="row">

                {{-- Kode Rak --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-upc-scan me-1" style="color: #8969ad;"></i>
                        Kode Rak <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="kode_rak"
                        class="form-control rounded-3 @error('kode_rak') is-invalid @enderror"
                        value="{{ old('kode_rak') }}"
                        placeholder="Contoh: RAK-001"
                        required
                    >

                    @error('kode_rak')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Gunakan kode rak yang berbeda untuk setiap rak.
                    </small>
                </div>

                {{-- Nama Rak --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-tag me-1" style="color: #8969ad;"></i>
                        Nama Rak <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_rak"
                        class="form-control rounded-3 @error('nama_rak') is-invalid @enderror"
                        value="{{ old('nama_rak') }}"
                        placeholder="Contoh: Rak Novel"
                        required
                    >

                    @error('nama_rak')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Lokasi --}}
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-geo-alt me-1" style="color: #8969ad;"></i>
                        Lokasi
                    </label>

                    <input
                        type="text"
                        name="lokasi"
                        class="form-control rounded-3 @error('lokasi') is-invalid @enderror"
                        value="{{ old('lokasi') }}"
                        placeholder="Contoh: Lantai 1, dekat jendela"
                    >

                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Keterangan --}}
                <div class="col-12 mb-4">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-card-text me-1" style="color: #8969ad;"></i>
                        Keterangan
                    </label>

                    <textarea
                        name="keterangan"
                        class="form-control rounded-3 @error('keterangan') is-invalid @enderror"
                        rows="4"
                        placeholder="Masukkan keterangan tambahan mengenai rak..."
                    >{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-3">

            {{-- Tombol --}}
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a href="{{ route('rak.index') }}"
                   class="btn rounded-3 px-4"
                   style="background: #f1edf5; color: #765d91;">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>

                <button type="submit"
                        class="btn rounded-3 px-4"
                        style="background: #a88bc5; color: white;">
                    <i class="bi bi-save me-1"></i> Simpan Rak
                </button>
            </div>

        </form>
    </div>

</div>

@endsection

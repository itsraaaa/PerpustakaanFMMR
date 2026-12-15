@extends('layouts.app')

@section('title', 'Tambah Kunjungan')
@section('page-title', 'Tambah Kunjungan')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            Tambah Kunjungan
        </h4>
        <p class="text-muted mb-0">
            Catat kunjungan anggota ke perpustakaan sekolah.
        </p>
    </div>

    <div class="rounded-4 p-3 mb-4"
         style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-info-circle fs-4" style="color: #765d91;"></i>
            <p class="mb-0 small" style="color: #765d91;">
                Pastikan data anggota dan keperluan kunjungan sudah sesuai sebelum disimpan.
            </p>
        </div>
    </div>

    <form action="{{ route('kunjungan.store') }}" method="POST">
        @csrf

        <div class="row g-3">

            {{-- Anggota --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Anggota <span class="text-danger">*</span>
                </label>

                <select name="anggota_id"
                        class="form-select rounded-3 @error('anggota_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Anggota --</option>

                    @foreach ($anggotas as $anggota)
                        <option value="{{ $anggota->id }}"
                            {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nis }} - {{ $anggota->nama }}
                        </option>
                    @endforeach
                </select>

                @error('anggota_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanggal Kunjungan --}}
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Tanggal Kunjungan <span class="text-danger">*</span>
                </label>

                <input type="date"
                       name="tanggal_kunjungan"
                       class="form-control rounded-3 @error('tanggal_kunjungan') is-invalid @enderror"
                       value="{{ old('tanggal_kunjungan', date('Y-m-d')) }}"
                       required>

                @error('tanggal_kunjungan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Keperluan --}}
            <div class="col-md-12">
                <label class="form-label fw-semibold">
                    Keperluan <span class="text-danger">*</span>
                </label>

                <select name="keperluan"
                        class="form-select rounded-3 @error('keperluan') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Keperluan --</option>

                    @foreach (['Membaca', 'Belajar', 'Mencari Buku', 'Mengembalikan Buku', 'Lainnya'] as $keperluan)
                        <option value="{{ $keperluan }}"
                            {{ old('keperluan') == $keperluan ? 'selected' : '' }}>
                            {{ $keperluan }}
                        </option>
                    @endforeach
                </select>

                @error('keperluan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Keterangan --}}
            <div class="col-md-12">
                <label class="form-label fw-semibold">
                    Keterangan
                </label>

                <textarea name="keterangan"
                          class="form-control rounded-3 @error('keterangan') is-invalid @enderror"
                          rows="4"
                          placeholder="Masukkan keterangan tambahan jika ada">{{ old('keterangan') }}</textarea>

                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <hr class="my-4" style="border-color: #eee5f7;">

        {{-- Tombol --}}
        <div class="d-flex gap-2 flex-wrap">
            <button type="submit"
                    class="btn rounded-3 px-4"
                    style="background: #765d91; color: white;">
                <i class="bi bi-save me-1"></i>
                Simpan Kunjungan
            </button>

            <a href="{{ route('kunjungan.index') }}"
               class="btn btn-light rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection

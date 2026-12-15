@extends('layouts.app')

@section('title', 'Tambah Anggota')
@section('page-title', 'Tambah Anggota')

@section('content')

<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            Tambah Anggota
        </h4>
        <p class="text-muted mb-0">
            Masukkan data siswa yang akan didaftarkan sebagai anggota perpustakaan.
        </p>
    </div>

    {{-- Form Tambah Anggota --}}
    <div class="main-card bg-white rounded-4 shadow-sm p-3 p-md-4">

        <div class="d-flex align-items-center gap-2 mb-4">
            <div class="rounded-3 p-2"
                 style="background-color: #f0eafa; color: #765d91;">
                <i class="bi bi-person-plus fs-5"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-0" style="color: #765d91;">
                    Formulir Anggota
                </h5>
                <small class="text-muted">
                    Lengkapi informasi anggota di bawah ini.
                </small>
            </div>
        </div>

        <form action="{{ route('anggota.store') }}" method="POST">
            @csrf

            <div class="row">

                {{-- NIS --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        NIS <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="nis"
                        class="form-control rounded-3 @error('nis') is-invalid @enderror"
                        value="{{ old('nis') }}"
                        placeholder="Masukkan NIS siswa"
                        required
                    >

                    @error('nis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control rounded-3 @error('nama') is-invalid @enderror"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kelas --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        Kelas <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="kelas"
                        class="form-control rounded-3 @error('kelas') is-invalid @enderror"
                        value="{{ old('kelas') }}"
                        placeholder="Contoh: XI RPL 2"
                        required
                    >

                    @error('kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nomor HP --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        class="form-control rounded-3 @error('no_hp') is-invalid @enderror"
                        value="{{ old('no_hp') }}"
                        placeholder="Masukkan nomor HP"
                    >

                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        class="form-control rounded-3 @error('alamat') is-invalid @enderror"
                        rows="3"
                        placeholder="Masukkan alamat lengkap"
                    >{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold">
                        Status Anggota <span class="text-danger">*</span>
                    </label>

                    <select
                        name="status"
                        class="form-select rounded-3 @error('status') is-invalid @enderror"
                        required
                    >
                        <option value="aktif"
                            {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr style="border-color: #eee5f5;">

            {{-- Tombol --}}
            <div class="d-flex flex-wrap gap-2 mt-3">

                <button type="submit"
                        class="btn rounded-3 px-4"
                        style="background-color: #b99bd5; color: white;">
                    <i class="bi bi-save me-1"></i>
                    Simpan Anggota
                </button>

                <a href="{{ route('anggota.index') }}"
                   class="btn rounded-3 px-4"
                   style="background-color: #f1edf5; color: #765d91;">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

            </div>

            <small class="text-muted d-block mt-3">
                <span class="text-danger">*</span> Wajib diisi.
            </small>

        </form>
    </div>

</div>

@endsection

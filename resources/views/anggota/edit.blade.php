@extends('layouts.app')

@section('title', 'Edit Anggota')
@section('page-title', 'Edit Anggota')

@section('content')

<div class="main-card">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-person-gear fs-3" style="color: #a78bca;"></i>
        <h4 class="fw-bold mb-0" style="color: #765d91;">
            Edit Data Anggota
        </h4>
    </div>

    <p class="text-muted mb-4">
        Ubah informasi anggota perpustakaan sesuai data terbaru.
    </p>

    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    NIS <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="nis"
                    class="form-control rounded-3 @error('nis') is-invalid @enderror"
                    value="{{ old('nis', $anggota->nis) }}"
                    placeholder="Masukkan NIS"
                    required
                >
                @error('nis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Nama Lengkap <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="nama"
                    class="form-control rounded-3 @error('nama') is-invalid @enderror"
                    value="{{ old('nama', $anggota->nama) }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Kelas <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="kelas"
                    class="form-control rounded-3 @error('kelas') is-invalid @enderror"
                    value="{{ old('kelas', $anggota->kelas) }}"
                    placeholder="Contoh: XII RPL 1"
                    required
                >
                @error('kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Nomor HP</label>
                <input
                    type="text"
                    name="no_hp"
                    class="form-control rounded-3 @error('no_hp') is-invalid @enderror"
                    value="{{ old('no_hp', $anggota->no_hp) }}"
                    placeholder="Masukkan nomor HP"
                >
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea
                    name="alamat"
                    class="form-control rounded-3 @error('alamat') is-invalid @enderror"
                    rows="3"
                    placeholder="Masukkan alamat lengkap"
                >{{ old('alamat', $anggota->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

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
                        {{ old('status', $anggota->status) == 'aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="nonaktif"
                        {{ old('status', $anggota->status) == 'nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary rounded-3 px-4">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('anggota.index') }}"
               class="btn btn-light rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection

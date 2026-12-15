@extends('layouts.app')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')

@section('content')

<div class="main-card">

    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-book-half fs-3" style="color: #a78bca;"></i>
        <h4 class="fw-bold mb-0" style="color: #765d91;">
            Edit Data Buku
        </h4>
    </div>

    <p class="text-muted mb-4">
        Ubah informasi koleksi buku perpustakaan.
    </p>

    <form action="{{ route('buku.update', $buku->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Kode Buku <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="kode_buku"
                    class="form-control rounded-3 @error('kode_buku') is-invalid @enderror"
                    value="{{ old('kode_buku', $buku->kode_buku) }}"
                    placeholder="Contoh: BK-001"
                    required
                >
                @error('kode_buku')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Judul Buku <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="judul"
                    class="form-control rounded-3 @error('judul') is-invalid @enderror"
                    value="{{ old('judul', $buku->judul) }}"
                    placeholder="Masukkan judul buku"
                    required
                >
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Kategori <span class="text-danger">*</span>
                </label>
                <select
                    name="kategori_id"
                    class="form-select rounded-3 @error('kategori_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Pilih Kategori --</option>

                    @foreach($kategoris as $kategori)
                        <option
                            value="{{ $kategori->id }}"
                            {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}
                        >
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Rak Buku <span class="text-danger">*</span>
                </label>
                <select
                    name="rak_id"
                    class="form-select rounded-3 @error('rak_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Pilih Rak --</option>

                    @foreach($raks as $rak)
                        <option
                            value="{{ $rak->id }}"
                            {{ old('rak_id', $buku->rak_id) == $rak->id ? 'selected' : '' }}
                        >
                            {{ $rak->kode_rak }} - {{ $rak->nama_rak }}
                        </option>
                    @endforeach
                </select>
                @error('rak_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Penulis <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="penulis"
                    class="form-control rounded-3 @error('penulis') is-invalid @enderror"
                    value="{{ old('penulis', $buku->penulis) }}"
                    placeholder="Nama penulis"
                    required
                >
                @error('penulis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Penerbit</label>
                <input
                    type="text"
                    name="penerbit"
                    class="form-control rounded-3 @error('penerbit') is-invalid @enderror"
                    value="{{ old('penerbit', $buku->penerbit) }}"
                    placeholder="Nama penerbit"
                >
                @error('penerbit')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Tahun Terbit</label>
                <input
                    type="number"
                    name="tahun_terbit"
                    class="form-control rounded-3 @error('tahun_terbit') is-invalid @enderror"
                    value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                    placeholder="Contoh: 2024"
                    min="1000"
                    max="{{ date('Y') }}"
                >
                @error('tahun_terbit')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">ISBN</label>
                <input
                    type="text"
                    name="isbn"
                    class="form-control rounded-3 @error('isbn') is-invalid @enderror"
                    value="{{ old('isbn', $buku->isbn) }}"
                    placeholder="Nomor ISBN"
                >
                @error('isbn')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">
                    Jumlah Stok <span class="text-danger">*</span>
                </label>
                <input
                    type="number"
                    name="jumlah_stok"
                    class="form-control rounded-3 @error('jumlah_stok') is-invalid @enderror"
                    value="{{ old('jumlah_stok', $buku->jumlah_stok) }}"
                    min="0"
                    required
                >
                @error('jumlah_stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Jumlah seluruh eksemplar buku.
                </small>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Cover Buku</label>

                @if($buku->cover)
                    <div class="mb-3">
                        <img
                            src="{{ asset('storage/' . $buku->cover) }}"
                            alt="Cover {{ $buku->judul }}"
                            style="width: 110px; height: 145px; object-fit: cover; border: 1px solid #eee5f5;"
                            class="rounded-3"
                        >
                        <p class="text-muted small mt-2 mb-0">
                            Cover yang saat ini digunakan.
                        </p>
                    </div>
                @else
                    <div class="mb-3">
                        <div class="rounded-3 d-flex flex-column align-items-center justify-content-center"
                             style="width: 110px; height: 145px; background: #faf7fc; border: 1px dashed #c9b5dc;">
                            <i class="bi bi-image fs-2" style="color: #b9a2ce;"></i>
                            <small class="text-muted">Belum ada cover</small>
                        </div>
                    </div>
                @endif

                <input
                    type="file"
                    name="cover"
                    class="form-control rounded-3 @error('cover') is-invalid @enderror"
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                >

                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Kosongkan jika tidak ingin mengganti cover.
                </small>

                @error('cover')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-4">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea
                    name="deskripsi"
                    class="form-control rounded-3 @error('deskripsi') is-invalid @enderror"
                    rows="4"
                    placeholder="Masukkan deskripsi singkat buku..."
                >{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary rounded-3 px-4">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('buku.index') }}"
               class="btn btn-light rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection

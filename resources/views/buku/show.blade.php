
@extends('layouts.app')

@section('title', 'Detail Buku')
@section('page-title', 'Detail Buku')

@section('content')

<div class="main-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Detail Buku
            </h4>
            <p class="text-muted mb-0">
                Informasi lengkap koleksi buku perpustakaan.
            </p>
        </div>

        <a href="{{ route('buku.index') }}" class="btn btn-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-4 text-center mb-4">
            @if($buku->cover)
                <img
                    src="{{ asset('storage/' . $buku->cover) }}"
                    alt="Cover {{ $buku->judul }}"
                    class="img-fluid rounded-4 shadow-sm"
                    style="max-height: 320px; object-fit: cover;"
                >
            @else
                <div class="rounded-4 d-flex flex-column align-items-center justify-content-center mx-auto"
                     style="width: 200px; height: 260px; background: #f3edf8; color: #9b83b5;">
                    <i class="bi bi-book" style="font-size: 65px;"></i>
                    <span class="mt-2">Tidak ada cover</span>
                </div>
            @endif
        </div>

        <div class="col-md-8">
            <h4 class="fw-bold mb-2" style="color: #765d91;">
                {{ $buku->judul }}
            </h4>

            <span class="badge rounded-pill mb-3"
                  style="background: #eee5f7; color: #765d91;">
                {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
            </span>

            <div class="table-responsive">
                <table class="table table-borderless">
                    <tr>
                        <th width="35%">Kode Buku</th>
                        <td>: {{ $buku->kode_buku }}</td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td>: {{ $buku->penulis }}</td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>: {{ $buku->penerbit ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>: {{ $buku->tahun_terbit ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>ISBN</th>
                        <td>: {{ $buku->isbn ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Rak Buku</th>
                        <td>: {{ $buku->rak->kode_rak ?? '-' }} - {{ $buku->rak->nama_rak ?? 'Tidak diketahui' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Stok</th>
                        <td>: {{ $buku->jumlah_stok }} buku</td>
                    </tr>
                    <tr>
                        <th>Stok Tersedia</th>
                        <td>
                            :
                            @if($buku->stok_tersedia > 0)
                                <span class="badge rounded-pill"
                                      style="background: #e3f5e9; color: #398456;">
                                    {{ $buku->stok_tersedia }} buku
                                </span>
                            @else
                                <span class="badge rounded-pill"
                                      style="background: #fde8e8; color: #c65c5c;">
                                    Stok Habis
                                </span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="col-12 mt-3">
            <h6 class="fw-bold" style="color: #765d91;">Deskripsi Buku</h6>
            <div class="rounded-3 p-3" style="background: #faf7fc;">
                {{ $buku->deskripsi ?: 'Tidak ada deskripsi buku.' }}
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('buku.edit', $buku->id) }}"
           class="btn rounded-3 px-4"
           style="background: #eee5f7; color: #765d91;">
            <i class="bi bi-pencil-square me-1"></i> Edit Buku
        </a>

        <a href="{{ route('buku.index') }}"
           class="btn btn-light rounded-3 px-4">
            Kembali
        </a>
    </div>
</div>

@endsection

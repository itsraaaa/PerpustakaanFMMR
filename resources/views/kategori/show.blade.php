
@extends('layouts.app')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Detail Kategori Buku
            </h4>
            <p class="text-muted mb-0">
                Informasi kategori dan daftar koleksi buku.
            </p>
        </div>

        <a href="{{ route('kategori.index') }}"
           class="btn btn-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Informasi Kategori --}}
    <div class="rounded-4 p-4 mb-4" style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 p-3"
                 style="background: #e4d5f5; color: #765d91;">
                <i class="bi bi-tags fs-1"></i>
            </div>

            <div>
                <p class="text-muted mb-1">Nama Kategori</p>
                <h4 class="fw-bold mb-1" style="color: #765d91;">
                    {{ $kategori->nama_kategori }}
                </h4>
                <span class="badge rounded-pill"
                      style="background: #e4d5f5; color: #765d91;">
                    {{ $kategori->bukus->count() }} Buku
                </span>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <h5 class="fw-bold mb-2" style="color: #765d91;">
            Deskripsi Kategori
        </h5>

        <div class="rounded-3 p-3" style="background: #faf7fc;">
            {{ $kategori->deskripsi ?: 'Tidak ada deskripsi kategori.' }}
        </div>
    </div>

    <hr style="border-color: #eee5f7;">

    {{-- Daftar Buku --}}
    <div class="mb-3">
        <h5 class="fw-bold mb-1" style="color: #765d91;">
            <i class="bi bi-book me-1"></i> Daftar Buku dalam Kategori Ini
        </h5>
        <p class="text-muted small mb-0">
            Koleksi buku yang termasuk dalam kategori {{ $kategori->nama_kategori }}.
        </p>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr style="background: #f5effa; color: #765d91;">
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok Tersedia</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategori->bukus as $buku)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $buku->kode_buku }}</td>

                        <td class="fw-semibold">
                            {{ $buku->judul }}
                        </td>

                        <td>{{ $buku->penulis }}</td>

                        <td>
                            @if($buku->stok_tersedia > 0)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #e3f5e9; color: #398456;">
                                    {{ $buku->stok_tersedia }} Buku
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #fde8e8; color: #c65c5c;">
                                    Stok Habis
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-book display-5 d-block mb-2"
                               style="color: #c7b5dc;"></i>
                            <h6 class="fw-bold" style="color: #765d91;">
                                Belum Ada Buku
                            </h6>
                            <p class="text-muted mb-0">
                                Belum ada koleksi buku dalam kategori ini.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex gap-2 flex-wrap mt-4">
        <a href="{{ route('kategori.edit', $kategori->id) }}"
           class="btn rounded-3 px-4"
           style="background: #eee5f7; color: #765d91;">
            <i class="bi bi-pencil-square me-1"></i> Edit Kategori
        </a>

        <a href="{{ route('kategori.index') }}"
           class="btn btn-light rounded-3 px-4">
            Kembali
        </a>
    </div>

</div>

@endsection

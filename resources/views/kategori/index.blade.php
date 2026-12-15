@extends('layouts.app')

@section('title', 'Data Kategori')
@section('page-title', 'Kategori Buku')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Data Kategori Buku
            </h4>
            <p class="text-muted mb-0">
                Kelola kategori koleksi buku perpustakaan.
            </p>
        </div>

        <a href="{{ route('kategori.create') }}"
           class="btn rounded-3 px-4"
           style="background: #765d91; color: white;">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="rounded-4 p-3" style="background: #f1eafa;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3"
                         style="background: #e4d5f5; color: #765d91;">
                        <i class="bi bi-tags fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Kategori</p>
                        <h4 class="fw-bold mb-0" style="color: #765d91;">
                            {{ $kategoris->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-3" style="background: #e8f5ec;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3"
                         style="background: #d4ebdc; color: #398456;">
                        <i class="bi bi-book fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Koleksi Buku</p>
                        <h4 class="fw-bold mb-0" style="color: #398456;">
                            {{ $kategoris->sum('bukus_count') }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Kategori --}}
    <div class="d-flex align-items-center mb-3">
        <h5 class="fw-bold mb-0" style="color: #765d91;">
            <i class="bi bi-list-ul me-1"></i> Daftar Kategori
        </h5>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr style="background: #f5effa; color: #765d91;">
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Buku</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategoris as $kategori)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $kategori->nama_kategori }}
                        </td>

                        <td>
                            {{ $kategori->deskripsi ?: '-' }}
                        </td>

                        <td>
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background: #eee5f7; color: #765d91;">
                                {{ $kategori->bukus_count }} Buku
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('kategori.show', $kategori->id) }}"
                                   class="btn btn-sm rounded-3"
                                   style="background: #e8e0f5; color: #765d91;"
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('kategori.edit', $kategori->id) }}"
                                   class="btn btn-sm rounded-3"
                                   style="background: #fff0d9; color: #b47b2d;"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('kategori.destroy', $kategori->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm rounded-3"
                                            style="background: #fde8e8; color: #c65c5c;"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-tags display-5 d-block mb-2"
                               style="color: #c7b5dc;"></i>
                            <h6 class="fw-bold" style="color: #765d91;">
                                Belum Ada Kategori
                            </h6>
                            <p class="text-muted mb-0">
                                Silakan tambahkan kategori buku terlebih dahulu.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

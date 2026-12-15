@extends('layouts.app')

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-book-half fs-3" style="color: #a78bca;"></i>
            <h4 class="fw-bold mb-0" style="color: #765d91;">
                Katalog Buku Perpustakaan
            </h4>
        </div>

        <p class="text-muted mb-0">
            Lihat koleksi buku yang tersedia di perpustakaan.
        </p>
    </div>

    @if(in_array(Auth::user()->role, ['admin', 'petugas']))
        <a href="{{ route('buku.create') }}"
           class="btn btn-primary rounded-3 px-4">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Buku
        </a>
    @endif
</div>

<!-- RINGKASAN BUKU -->
<div class="row mb-4">

    <div class="col-md-4 mb-3">
        <div class="main-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 50px; height: 50px; background: #eee5f5;">
                    <i class="bi bi-book fs-4" style="color: #9275b5;"></i>
                </div>

                <div>
                    <p class="text-muted mb-1 small">Jenis Buku</p>
                    <h4 class="fw-bold mb-0" style="color: #765d91;">
                        {{ $bukus->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="main-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 50px; height: 50px; background: #e4f4e9;">
                    <i class="bi bi-box-seam fs-4" style="color: #398653;"></i>
                </div>

                <div>
                    <p class="text-muted mb-1 small">Total Stok</p>
                    <h4 class="fw-bold mb-0" style="color: #398653;">
                        {{ $bukus->sum('jumlah_stok') }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="main-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 50px; height: 50px; background: #fff0dc;">
                    <i class="bi bi-bookmark-check fs-4" style="color: #c58a42;"></i>
                </div>

                <div>
                    <p class="text-muted mb-1 small">Stok Tersedia</p>
                    <h4 class="fw-bold mb-0" style="color: #c58a42;">
                        {{ $bukus->sum('stok_tersedia') }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- DAFTAR BUKU -->
<div class="main-card">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0" style="color: #765d91;">
            <i class="bi bi-list-ul me-1"></i>
            Daftar Koleksi Buku
        </h5>

        <span class="text-muted small">
            {{ $bukus->count() }} data buku
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Kategori</th>
                    <th>Rak</th>
                    <th>Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bukus as $buku)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <span class="fw-semibold" style="color: #765d91;">
                                {{ $buku->kode_buku }}
                            </span>
                        </td>

                        <td class="fw-semibold">
                            {{ $buku->judul }}
                        </td>

                        <td>
                            {{ $buku->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            {{ $buku->rak->nama_rak ?? '-' }}
                        </td>

                        <td>
                            @if($buku->stok_tersedia > 0)
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #e4f4e9; color: #398653;">
                                    {{ $buku->stok_tersedia }} / {{ $buku->jumlah_stok }}
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #fde8e8; color: #c45b5b;">
                                    Habis
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1 flex-wrap">

                                <!-- Detail: Semua Role -->
                                <a href="{{ route('buku.show', $buku->id) }}"
                                   class="btn btn-sm btn-outline-info rounded-3">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>

                                <!-- Edit dan Hapus: Admin dan Petugas -->
                                @if(in_array(Auth::user()->role, ['admin', 'petugas']))

                                    <a href="{{ route('buku.edit', $buku->id) }}"
                                       class="btn btn-sm btn-outline-warning rounded-3">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('buku.destroy', $buku->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-3">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>

                                    </form>

                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-book fs-1 d-block mb-2"
                               style="color: #c9b5dc;"></i>

                            <h6 class="fw-semibold text-muted">
                                Belum Ada Data Buku
                            </h6>

                            <p class="text-muted small mb-0">
                                Belum ada koleksi buku di perpustakaan.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

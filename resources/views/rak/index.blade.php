@extends('layouts.app')

@section('title', 'Data Rak')
@section('page-title', 'Rak Buku')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                <i class="bi bi-bookshelf me-2"></i>Data Rak Buku
            </h4>
            <p class="text-muted mb-0">
                Kelola lokasi penyimpanan buku di perpustakaan.
            </p>
        </div>

        <a href="{{ route('rak.create') }}"
           class="btn rounded-3 px-4 py-2"
           style="background: #a88bc5; color: white;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Rak
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="main-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 p-3"
                         style="background: #f0e8fa; color: #8969ad;">
                        <i class="bi bi-bookshelf fs-3"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Rak</p>
                        <h4 class="fw-bold mb-0" style="color: #765d91;">
                            {{ $raks->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="main-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 p-3"
                         style="background: #fceaf2; color: #c27b9d;">
                        <i class="bi bi-book fs-3"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Buku di Semua Rak</p>
                        <h4 class="fw-bold mb-0" style="color: #c27b9d;">
                            {{ $raks->sum('bukus_count') }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Rak --}}
    <div class="main-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0" style="color: #765d91;">
                <i class="bi bi-list-ul me-2"></i>Daftar Rak Buku
            </h5>
            <span class="badge rounded-pill px-3 py-2"
                  style="background: #f0e8fa; color: #765d91;">
                {{ $raks->count() }} Rak
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr style="background: #f8f3fc;">
                        <th class="py-3">No</th>
                        <th>Kode Rak</th>
                        <th>Nama Rak</th>
                        <th>Lokasi</th>
                        <th>Jumlah Buku</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($raks as $rak)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="fw-semibold" style="color: #8969ad;">
                                    {{ $rak->kode_rak }}
                                </span>
                            </td>

                            <td class="fw-semibold">
                                {{ $rak->nama_rak }}
                            </td>

                            <td>
                                <i class="bi bi-geo-alt me-1 text-muted"></i>
                                {{ $rak->lokasi ?? '-' }}
                            </td>

                            <td>
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #f0e8fa; color: #765d91;">
                                    <i class="bi bi-book me-1"></i>
                                    {{ $rak->bukus_count }} Buku
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">

                                    <a href="{{ route('rak.show', $rak->id) }}"
                                       class="btn btn-sm rounded-3"
                                       style="background: #e8f4fc; color: #5b91b5;"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('rak.edit', $rak->id) }}"
                                       class="btn btn-sm rounded-3"
                                       style="background: #fff3df; color: #bd914c;"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('rak.destroy', $rak->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus rak ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm rounded-3"
                                                style="background: #fdebed; color: #c66d7b;"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-bookshelf fs-1 d-block mb-3"
                                   style="color: #c5afd9;"></i>
                                <h6 class="fw-semibold" style="color: #765d91;">
                                    Belum Ada Data Rak
                                </h6>
                                <p class="text-muted mb-3">
                                    Silakan tambahkan rak buku terlebih dahulu.
                                </p>
                                <a href="{{ route('rak.create') }}"
                                   class="btn btn-sm rounded-3 px-3"
                                   style="background: #a88bc5; color: white;">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Rak
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection

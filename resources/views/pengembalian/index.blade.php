@extends('layouts.app')

@section('title', 'Data Pengembalian')
@section('page-title', 'Data Pengembalian')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Data Pengembalian
            </h4>
            <p class="text-muted mb-0">
                Daftar buku yang sudah dikembalikan oleh anggota.
            </p>
        </div>

        <a href="{{ route('pengembalian.create') }}"
           class="btn rounded-3 px-4"
           style="background: #765d91; color: white;">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Pengembalian
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100"
                 style="background: #f5effa;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Pengembalian</p>
                        <h3 class="fw-bold mb-0" style="color: #765d91;">
                            {{ $pengembalians->count() }}
                        </h3>
                        <small class="text-muted">Transaksi pengembalian</small>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background: #e8dcf5; color: #765d91;">
                        <i class="bi bi-arrow-return-left fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100"
                 style="background: #eaf7ef;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Buku Dikembalikan</p>
                        <h3 class="fw-bold mb-0" style="color: #398456;">
                            {{ $pengembalians->sum('jumlah_dikembalikan') }}
                        </h3>
                        <small class="text-muted">Eksemplar buku</small>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background: #d9f0e1; color: #398456;">
                        <i class="bi bi-book-half fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100"
                 style="background: #edf4fc;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Pengembalian Terbaru</p>
                        <h5 class="fw-bold mb-0" style="color: #6687aa;">
                            {{ $pengembalians->isNotEmpty()
                                ? \Carbon\Carbon::parse($pengembalians->max('tanggal_kembali'))->format('d-m-Y')
                                : '-' }}
                        </h5>
                        <small class="text-muted">Tanggal terakhir tercatat</small>
                    </div>

                    <div class="rounded-3 p-3"
                         style="background: #dceafa; color: #6687aa;">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Pengembalian --}}
    <div class="rounded-4 p-3 mb-3"
         style="background: #faf7fc;">
        <h6 class="fw-bold mb-1" style="color: #765d91;">
            <i class="bi bi-list-ul me-2"></i>
            Daftar Pengembalian Buku
        </h6>
        <small class="text-muted">
            Informasi transaksi pengembalian buku perpustakaan.
        </small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr style="background: #f5effa; color: #765d91;">
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Kembali</th>
                    <th>Jumlah Dikembalikan</th>
                    <th>Petugas</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pengembalians as $pengembalian)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <div class="fw-semibold">
                                {{ $pengembalian->detailPeminjaman->peminjaman->anggota->nama ?? '-' }}
                            </div>
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                            </div>
                            <small class="text-muted">
                                {{ $pengembalian->detailPeminjaman->buku->kode_buku ?? '-' }}
                            </small>
                        </td>

                        <td>
                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                            {{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->format('d-m-Y') }}
                        </td>

                        <td>
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background: #eaf7ef; color: #398456;">
                                {{ $pengembalian->jumlah_dikembalikan }} Buku
                            </span>
                        </td>

                        <td>
                            {{ $pengembalian->petugas->name ?? '-' }}
                        </td>

                        <td class="text-center">
                            <a href="{{ route('pengembalian.show', $pengembalian->id) }}"
                               class="btn btn-sm rounded-3"
                               style="background: #eee5f7; color: #765d91;"
                               title="Detail Pengembalian">
                                <i class="bi bi-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-arrow-return-left display-5 d-block mb-2"
                               style="color: #c7b5dc;"></i>

                            <h6 class="fw-bold" style="color: #765d91;">
                                Belum Ada Data Pengembalian
                            </h6>

                            <p class="text-muted mb-0">
                                Data pengembalian buku akan muncul di sini.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

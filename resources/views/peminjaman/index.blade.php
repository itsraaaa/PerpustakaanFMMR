@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Peminjaman Buku')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            Data Peminjaman Buku
        </h4>
        <p class="text-muted mb-0">
            Kelola transaksi peminjaman buku anggota perpustakaan.
        </p>
    </div>

    <a href="{{ route('peminjaman.create') }}"
       class="btn rounded-3 px-4"
       style="background: #765d91; color: white;">
        <i class="bi bi-plus-circle me-1"></i>
        Tambah Peminjaman
    </a>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="rounded-4 p-3 h-100" style="background: #f5effa;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3"
                     style="background: #e4d5f5; color: #765d91;">
                    <i class="bi bi-journal-bookmark fs-4"></i>
                </div>
                <div>
                    <p class="text-muted mb-1">Total Transaksi</p>
                    <h4 class="fw-bold mb-0" style="color: #765d91;">
                        {{ $peminjamans->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="rounded-4 p-3 h-100" style="background: #fff5e8;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3"
                     style="background: #ffe7c2; color: #b98742;">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </div>
                <div>
                    <p class="text-muted mb-1">Sedang Dipinjam</p>
                    <h4 class="fw-bold mb-0" style="color: #b98742;">
                        {{ $peminjamans->whereIn('status', ['dipinjam', 'sebagian_kembali'])->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="rounded-4 p-3 h-100" style="background: #eaf7ef;">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3"
                     style="background: #d5efdf; color: #398456;">
                    <i class="bi bi-check-circle fs-4"></i>
                </div>
                <div>
                    <p class="text-muted mb-1">Selesai</p>
                    <h4 class="fw-bold mb-0" style="color: #398456;">
                        {{ $peminjamans->where('status', 'selesai')->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Tabel Peminjaman --}}
<div class="main-card">

    <div class="mb-3">
        <h5 class="fw-bold mb-1" style="color: #765d91;">
            <i class="bi bi-list-ul me-1"></i>
            Daftar Transaksi Peminjaman
        </h5>
        <p class="text-muted small mb-0">
            Berikut seluruh data transaksi peminjaman buku.
        </p>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr style="background: #f5effa; color: #765d91;">
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Petugas</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Jumlah Buku</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjamans as $peminjaman)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $peminjaman->anggota->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $peminjaman->petugas->name ?? '-' }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d-m-Y') }}
                        </td>

                        <td>
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background: #eee5f7; color: #765d91;">
                                {{ $peminjaman->detailPeminjamans->sum('jumlah') }} Buku
                            </span>
                        </td>

                        <td>
                            @if($peminjaman->status == 'dipinjam')
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #fff0d9; color: #b98742;">
                                    Dipinjam
                                </span>
                            @elseif($peminjaman->status == 'sebagian_kembali')
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #e3f0fa; color: #5684aa;">
                                    Sebagian Kembali
                                </span>
                            @elseif($peminjaman->status == 'selesai')
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #e3f5e9; color: #398456;">
                                    Selesai
                                </span>
                            @else
                                <span class="badge rounded-pill bg-secondary">
                                    {{ ucfirst($peminjaman->status) }}
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">

                                <a href="{{ route('peminjaman.show', $peminjaman->id) }}"
                                   class="btn btn-sm rounded-3"
                                   style="background: #e3f0fa; color: #5684aa;"
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('peminjaman.edit', $peminjaman->id) }}"
                                   class="btn btn-sm rounded-3"
                                   style="background: #fff0d9; color: #b98742;"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('peminjaman.destroy', $peminjaman->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi peminjaman ini?')">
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
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-journal-x display-5 d-block mb-2"
                               style="color: #c7b5dc;"></i>

                            <h6 class="fw-bold" style="color: #765d91;">
                                Belum Ada Peminjaman
                            </h6>

                            <p class="text-muted mb-0">
                                Belum ada transaksi peminjaman buku.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

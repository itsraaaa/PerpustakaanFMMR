
@extends('layouts.app')

@section('title', 'Data Denda')
@section('page-title', 'Data Denda')

@section('content')

<div class="main-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Data Denda
            </h4>
            <p class="text-muted mb-0">
                Daftar denda keterlambatan pengembalian buku.
            </p>
        </div>
    </div>

    {{-- Ringkasan Denda --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100" style="background: #f1eafa;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3" style="background: #e4d5f5; color: #765d91;">
                        <i class="bi bi-receipt fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Denda</p>
                        <h4 class="fw-bold mb-0" style="color: #765d91;">
                            {{ $dendas->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100" style="background: #e8f5ec;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3" style="background: #d4ebdc; color: #398456;">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Sudah Lunas</p>
                        <h4 class="fw-bold mb-0" style="color: #398456;">
                            {{ $dendas->where('status_pembayaran', 'lunas')->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100" style="background: #fff2df;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3" style="background: #ffe5bd; color: #b47b2d;">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Belum Bayar</p>
                        <h4 class="fw-bold mb-0" style="color: #b47b2d;">
                            {{ $dendas->where('status_pembayaran', 'belum_bayar')->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Denda --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0" style="color: #765d91;">
            <i class="bi bi-list-ul me-1"></i> Daftar Denda
        </h5>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr style="background: #f5effa; color: #765d91;">
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Judul Buku</th>
                    <th>Hari Terlambat</th>
                    <th>Total Denda</th>
                    <th>Status Pembayaran</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($dendas as $denda)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $denda->pengembalian->detailPeminjaman->peminjaman->anggota->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $denda->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                        </td>

                        <td>
                            {{ $denda->hari_terlambat }} hari
                        </td>

                        <td class="fw-semibold" style="color: #765d91;">
                            Rp{{ number_format($denda->total_denda, 0, ',', '.') }}
                        </td>

                        <td>
                            @if ($denda->status_pembayaran == 'lunas')
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #e3f5e9; color: #398456;">
                                    <i class="bi bi-check-circle me-1"></i> Lunas
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #fff0d9; color: #b47b2d;">
                                    <i class="bi bi-clock me-1"></i> Belum Bayar
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('denda.show', $denda->id) }}"
                                   class="btn btn-sm rounded-3"
                                   style="background: #e8e0f5; color: #765d91;"
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('denda.edit', $denda->id) }}"
                                   class="btn btn-sm rounded-3"
                                   style="background: #fff0d9; color: #b47b2d;"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-receipt display-5 d-block mb-2"
                               style="color: #c7b5dc;"></i>
                            <h6 class="fw-bold" style="color: #765d91;">
                                Belum Ada Data Denda
                            </h6>
                            <p class="text-muted mb-0">
                                Data denda akan muncul ketika terdapat keterlambatan pengembalian buku.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection

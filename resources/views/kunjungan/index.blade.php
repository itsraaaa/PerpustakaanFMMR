@extends('layouts.app')

@section('title', 'Data Kunjungan')
@section('page-title', 'Data Kunjungan')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Data Kunjungan
            </h4>
            <p class="text-muted mb-0">
                Daftar kunjungan anggota ke perpustakaan.
            </p>
        </div>

        <a href="{{ route('kunjungan.create') }}"
           class="btn rounded-3 px-4"
           style="background: #765d91; color: white;">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Kunjungan
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="rounded-4 p-3 h-100"
                 style="background: #f5effa;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3"
                         style="background: #e7d9f5; color: #765d91;">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Kunjungan</p>
                        <h4 class="fw-bold mb-0" style="color: #765d91;">
                            {{ $kunjungans->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Kunjungan --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr style="background: #f5effa; color: #765d91;">
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>NIS</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Keperluan</th>
                    <th>Petugas</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kunjungans as $kunjungan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $kunjungan->anggota->nama ?? '-' }}
                        </td>

                        <td>{{ $kunjungan->anggota->nis ?? '-' }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $kunjungan->keperluan ?? '-' }}
                        </td>

                        <td>
                            {{ $kunjungan->petugas->name ?? '-' }}
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('kunjungan.show', $kunjungan->id) }}"
                                   class="btn btn-sm rounded-3"
                                   style="background: #e3f0fa; color: #5684aa;"
                                   title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('kunjungan.edit', $kunjungan->id) }}"
                                   class="btn btn-sm rounded-3"
                                   style="background: #fff0d9; color: #b98742;"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-calendar2-x display-5 d-block mb-2"
                               style="color: #c7b5dc;"></i>

                            <h6 class="fw-bold" style="color: #765d91;">
                                Belum Ada Data Kunjungan
                            </h6>

                            <p class="text-muted mb-0">
                                Data kunjungan anggota belum tersedia.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection

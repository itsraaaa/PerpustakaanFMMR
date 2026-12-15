@extends('layouts.app')

@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')

@section('content')

<div class="container-fluid px-0">

    {{-- Header Halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #765d91;">
                Data Anggota Perpustakaan
            </h4>
            <p class="text-muted mb-0">
                Kelola data siswa yang terdaftar sebagai anggota perpustakaan.
            </p>
        </div>

        <a href="{{ route('anggota.create') }}"
           class="btn rounded-3 px-4"
           style="background-color: #b99bd5; color: white;">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Anggota
        </a>
    </div>

    {{-- Tabel Anggota --}}
    <div class="main-card bg-white rounded-4 shadow-sm p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0" style="color: #765d91;">
                <i class="bi bi-people me-2"></i>
                Daftar Anggota
            </h6>

            <span class="badge rounded-pill px-3 py-2"
                  style="background-color: #f0eafa; color: #765d91;">
                Total: {{ $anggotas->count() }} Anggota
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead style="background-color: #f5effa;">
                    <tr>
                        <th class="py-3">No</th>
                        <th class="py-3">NIS</th>
                        <th class="py-3">Nama Anggota</th>
                        <th class="py-3">Kelas</th>
                        <th class="py-3">No. HP</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($anggotas as $anggota)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $anggota->nis }}</td>

                            <td class="fw-semibold" style="color: #765d91;">
                                {{ $anggota->nama }}
                            </td>

                            <td>{{ $anggota->kelas }}</td>

                            <td>{{ $anggota->no_hp ?: '-' }}</td>

                            <td>
                                @if ($anggota->status === 'aktif')
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background-color: #e2f5e9; color: #39845a;">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background-color: #eeeeee; color: #666;">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 flex-wrap">

                                    <a href="{{ route('anggota.show', $anggota->id) }}"
                                       class="btn btn-sm rounded-3"
                                       style="background-color: #e9f2fc; color: #5683b5;"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('anggota.edit', $anggota->id) }}"
                                       class="btn btn-sm rounded-3"
                                       style="background-color: #fff2dc; color: #b78337;"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('anggota.destroy', $anggota->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm rounded-3"
                                                style="background-color: #fde8e8; color: #c65b5b;"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-people fs-1 d-block mb-2"
                                   style="color: #c8b5dc;"></i>

                                <h6 class="fw-semibold text-muted">
                                    Belum Ada Data Anggota
                                </h6>

                                <p class="text-muted small mb-0">
                                    Silakan tambahkan anggota perpustakaan terlebih dahulu.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection

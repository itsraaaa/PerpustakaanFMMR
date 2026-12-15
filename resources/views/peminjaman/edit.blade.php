@extends('layouts.app')

@section('title', 'Edit Peminjaman')
@section('page-title', 'Edit Peminjaman')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            Edit Data Peminjaman
        </h4>
        <p class="text-muted mb-0">
            Perbarui informasi transaksi peminjaman buku.
        </p>
    </div>

    <div class="rounded-4 p-3 mb-4" style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-info-circle fs-4" style="color: #765d91;"></i>
            <p class="small mb-0" style="color: #765d91;">
                Perubahan hanya dilakukan pada informasi transaksi. Daftar buku yang dipinjam tidak diubah melalui halaman ini.
            </p>
        </div>
    </div>

    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Informasi Anggota --}}
        <h5 class="fw-bold mb-3" style="color: #765d91;">
            <i class="bi bi-person-lines-fill me-2"></i>
            Informasi Peminjaman
        </h5>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Anggota <span class="text-danger">*</span>
                </label>

                <select name="anggota_id"
                        class="form-select rounded-3 @error('anggota_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Anggota --</option>

                    @foreach ($anggotas as $anggota)
                        <option value="{{ $anggota->id }}"
                            {{ old('anggota_id', $peminjaman->anggota_id) == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nis }} - {{ $anggota->nama }}
                        </option>
                    @endforeach
                </select>

                @error('anggota_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Petugas
                </label>

                <input type="text"
                       class="form-control rounded-3"
                       value="{{ $peminjaman->petugas->name ?? '-' }}"
                       disabled>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Tanggal Pinjam <span class="text-danger">*</span>
                </label>

                <input type="date"
                       name="tanggal_pinjam"
                       class="form-control rounded-3 @error('tanggal_pinjam') is-invalid @enderror"
                       value="{{ old('tanggal_pinjam', \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('Y-m-d')) }}"
                       required>

                @error('tanggal_pinjam')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Tanggal Jatuh Tempo <span class="text-danger">*</span>
                </label>

                <input type="date"
                       name="tanggal_jatuh_tempo"
                       class="form-control rounded-3 @error('tanggal_jatuh_tempo') is-invalid @enderror"
                       value="{{ old('tanggal_jatuh_tempo', \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('Y-m-d')) }}"
                       required>

                @error('tanggal_jatuh_tempo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        {{-- Daftar Buku --}}
        <hr class="my-4" style="border-color: #eee5f7;">

        <h5 class="fw-bold mb-3" style="color: #765d91;">
            <i class="bi bi-book me-2"></i>
            Buku yang Dipinjam
        </h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr style="background: #f5effa; color: #765d91;">
                        <th>No</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Jumlah</th>
                        <th>Sudah Dikembalikan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peminjaman->detailPeminjamans as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->buku->kode_buku ?? '-' }}</td>
                            <td class="fw-semibold">
                                {{ $detail->buku->judul ?? '-' }}
                            </td>
                            <td>{{ $detail->jumlah }} Buku</td>
                            <td>{{ $detail->jumlah_dikembalikan }} Buku</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                Belum ada detail buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Keterangan --}}
        <div class="mb-4 mt-3">
            <label class="form-label fw-semibold">
                Keterangan
            </label>

            <textarea name="keterangan"
                      class="form-control rounded-3 @error('keterangan') is-invalid @enderror"
                      rows="3"
                      placeholder="Masukkan keterangan jika ada">{{ old('keterangan', $peminjaman->keterangan) }}</textarea>

            @error('keterangan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <hr class="my-4" style="border-color: #eee5f7;">

        {{-- Tombol --}}
        <div class="d-flex gap-2 flex-wrap">
            <button type="submit"
                    class="btn rounded-3 px-4"
                    style="background: #765d91; color: white;">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('peminjaman.index') }}"
               class="btn btn-light rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection

@extends('layouts.app')

@section('title', 'Detail Anggota')
@section('page-title', 'Detail Anggota')

@section('content')

<div class="main-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-person-vcard fs-3" style="color: #a78bca;"></i>
                <h4 class="fw-bold mb-0" style="color: #765d91;">
                    Detail Anggota
                </h4>
            </div>
            <p class="text-muted mb-0">
                Informasi lengkap anggota perpustakaan.
            </p>
        </div>

        <a href="{{ route('anggota.index') }}"
           class="btn btn-light rounded-3 px-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <div class="p-4 rounded-4 mb-4"
         style="background: #faf7fc; border: 1px solid #eee5f5;">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 65px; height: 65px; background: #eee5f5;">
                <i class="bi bi-person-fill fs-2" style="color: #9275b5;"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-1" style="color: #765d91;">
                    {{ $anggota->nama }}
                </h5>
                <p class="text-muted mb-0">
                    NIS: {{ $anggota->nis }}
                </p>
            </div>
        </div>

        <div class="row">

            <div class="col-md-6 mb-4">
                <label class="text-muted small mb-1">NIS</label>
                <div class="fw-semibold">
                    {{ $anggota->nis }}
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <label class="text-muted small mb-1">Nama Lengkap</label>
                <div class="fw-semibold">
                    {{ $anggota->nama }}
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <label class="text-muted small mb-1">Kelas</label>
                <div class="fw-semibold">
                    {{ $anggota->kelas }}
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <label class="text-muted small mb-1">Nomor HP</label>
                <div class="fw-semibold">
                    {{ $anggota->no_hp ?: '-' }}
                </div>
            </div>

            <div class="col-12 mb-4">
                <label class="text-muted small mb-1">Alamat</label>
                <div class="fw-semibold">
                    {{ $anggota->alamat ?: 'Belum ada alamat.' }}
                </div>
            </div>

            <div class="col-md-6">
                <label class="text-muted small mb-2">Status Anggota</label>
                <div>
                    @if($anggota->status == 'aktif')
                        <span class="badge rounded-pill px-3 py-2"
                              style="background: #e4f4e9; color: #398653;">
                            <i class="bi bi-check-circle me-1"></i>
                            Aktif
                        </span>
                    @else
                        <span class="badge rounded-pill px-3 py-2"
                              style="background: #eeeeee; color: #777;">
                            <i class="bi bi-x-circle me-1"></i>
                            Nonaktif
                        </span>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">

        <a href="{{ route('anggota.edit', ['anggotum' => $anggota->id]) }}"
           class="btn btn-primary rounded-3 px-4">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Anggota
        </a>

        <a href="{{ route('anggota.index') }}"
           class="btn btn-light rounded-3 px-4">
            <i class="bi bi-list me-1"></i>
            Kembali ke Daftar
        </a>

    </div>

</div>

@endsection

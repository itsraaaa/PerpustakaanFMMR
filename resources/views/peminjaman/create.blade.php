@extends('layouts.app')

@section('title', 'Tambah Peminjaman')
@section('page-title', 'Tambah Peminjaman')

@section('content')

<div class="main-card">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="color: #765d91;">
            Tambah Peminjaman Buku
        </h4>
        <p class="text-muted mb-0">
            Masukkan data anggota dan buku yang akan dipinjam.
        </p>
    </div>

    <div class="rounded-4 p-3 mb-4" style="background: #f5effa;">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-info-circle fs-4" style="color: #765d91;"></i>
            <p class="small mb-0" style="color: #765d91;">
                Pastikan anggota masih aktif dan buku memiliki stok yang tersedia.
            </p>
        </div>
    </div>

    {{-- Pesan Error --}}
    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Periksa kembali data peminjaman:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf

        {{-- Informasi Peminjaman --}}
        <h5 class="fw-bold mb-3" style="color: #765d91;">
            <i class="bi bi-person-lines-fill me-2"></i>
            Informasi Peminjaman
        </h5>

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Anggota <span class="text-danger">*</span>
                </label>

                <select name="anggota_id"
                        class="form-select rounded-3 @error('anggota_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Anggota --</option>

                    @foreach($anggotas as $anggota)
                        <option value="{{ $anggota->id }}"
                            {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nis }} - {{ $anggota->nama }} ({{ $anggota->kelas }})
                        </option>
                    @endforeach
                </select>

                @error('anggota_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Tanggal Pinjam <span class="text-danger">*</span>
                </label>

                <input type="date"
                       name="tanggal_pinjam"
                       class="form-control rounded-3"
                       value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Tanggal Jatuh Tempo <span class="text-danger">*</span>
                </label>

                <input type="date"
                       name="tanggal_jatuh_tempo"
                       class="form-control rounded-3"
                       value="{{ old('tanggal_jatuh_tempo', date('Y-m-d', strtotime('+7 days'))) }}"
                       required>
            </div>

        </div>

        <hr style="border-color: #eee5f7;" class="my-4">

        {{-- Buku yang Dipinjam --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1" style="color: #765d91;">
                    <i class="bi bi-book me-2"></i>
                    Buku yang Dipinjam
                </h5>
                <small class="text-muted">
                    Pilih buku dan jumlah yang ingin dipinjam.
                </small>
            </div>

            <button type="button"
                    id="tambah-buku"
                    class="btn rounded-3"
                    style="background: #eee5f7; color: #765d91;">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Buku
            </button>
        </div>

        @php
            $bukuLama = old('buku', [
                ['buku_id' => '', 'jumlah' => 1]
            ]);

            // Menyesuaikan input lama dari format sebelumnya
            foreach ($bukuLama as $key => $item) {
                if (!is_array($item)) {
                    $bukuLama[$key] = [
                        'buku_id' => '',
                        'jumlah' => old('jumlah.' . $key, 1)
                    ];
                }
            }

            if (empty($bukuLama)) {
                $bukuLama = [
                    ['buku_id' => '', 'jumlah' => 1]
                ];
            }
        @endphp

        <div id="daftar-buku">

            @foreach($bukuLama as $index => $item)

                <div class="row buku-item rounded-4 p-3 mb-3 mx-0"
                     data-index="{{ $index }}"
                     style="background: #faf7fc; border: 1px solid #eee5f7;">

                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">
                            Pilih Buku <span class="text-danger">*</span>
                        </label>

                        <select name="buku[{{ $index }}][buku_id]"
                                class="form-select rounded-3 @error('buku.' . $index . '.buku_id') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Buku --</option>

                            @foreach($bukus as $buku)
                                <option value="{{ $buku->id }}"
                                    {{ ($item['buku_id'] ?? '') == $buku->id ? 'selected' : '' }}>
                                    {{ $buku->kode_buku }} - {{ $buku->judul }}
                                    (Stok: {{ $buku->stok_tersedia }})
                                </option>
                            @endforeach

                        </select>

                        @error('buku.' . $index . '.buku_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">
                            Jumlah <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="buku[{{ $index }}][jumlah]"
                               class="form-control rounded-3 @error('buku.' . $index . '.jumlah') is-invalid @enderror"
                               value="{{ $item['jumlah'] ?? 1 }}"
                               min="1"
                               required>

                        @error('buku.' . $index . '.jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-1 d-flex align-items-end mb-3">
                        <button type="button"
                                class="btn rounded-3 hapus-buku"
                                style="background: #fde8e8; color: #c65c5c;"
                                title="Hapus Buku">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>

                </div>

            @endforeach

        </div>

        {{-- Keterangan --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">
                Keterangan
            </label>

            <textarea name="keterangan"
                      class="form-control rounded-3"
                      rows="3"
                      placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
        </div>

        <hr style="border-color: #eee5f7;" class="my-4">

        {{-- Tombol --}}
        <div class="d-flex gap-2 flex-wrap">

            <button type="submit"
                    class="btn rounded-3 px-4"
                    style="background: #765d91; color: white;">
                <i class="bi bi-save me-1"></i>
                Simpan Peminjaman
            </button>

            <a href="{{ route('peminjaman.index') }}"
               class="btn btn-light rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

        </div>

    </form>
</div>

{{-- JavaScript Tambah dan Hapus Buku --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const daftarBuku = document.getElementById('daftar-buku');
    const tombolTambah = document.getElementById('tambah-buku');

    let nextIndex = 0;

    // Menentukan index berikutnya
    daftarBuku.querySelectorAll('.buku-item').forEach(function (item) {
        const index = parseInt(item.dataset.index);

        if (!isNaN(index) && index >= nextIndex) {
            nextIndex = index + 1;
        }
    });

    // Mengatur tombol hapus
    function perbaruiTombolHapus() {
        const semuaItem = daftarBuku.querySelectorAll('.buku-item');

        semuaItem.forEach(function (item) {
            const tombolHapus = item.querySelector('.hapus-buku');
            tombolHapus.disabled = semuaItem.length === 1;
        });
    }

    // Tambah buku
    tombolTambah.addEventListener('click', function () {

        const itemPertama = daftarBuku.querySelector('.buku-item');
        const itemBaru = itemPertama.cloneNode(true);

        const select = itemBaru.querySelector('select');
        const inputJumlah = itemBaru.querySelector('input[type="number"]');

        // Mengubah nama input sesuai format controller
        select.name = `buku[${nextIndex}][buku_id]`;
        inputJumlah.name = `buku[${nextIndex}][jumlah]`;

        // Reset pilihan dan jumlah
        select.value = '';
        inputJumlah.value = 1;

        // Menghapus pesan error dari salinan
        select.classList.remove('is-invalid');
        inputJumlah.classList.remove('is-invalid');

        itemBaru.querySelectorAll('.invalid-feedback').forEach(function (error) {
            error.remove();
        });

        itemBaru.dataset.index = nextIndex;

        nextIndex++;

        daftarBuku.appendChild(itemBaru);

        perbaruiTombolHapus();
    });

    // Hapus buku
    daftarBuku.addEventListener('click', function (event) {

        const tombolHapus = event.target.closest('.hapus-buku');

        if (tombolHapus) {
            const semuaItem = daftarBuku.querySelectorAll('.buku-item');

            if (semuaItem.length > 1) {
                tombolHapus.closest('.buku-item').remove();
            }

            perbaruiTombolHapus();
        }
    });

    perbaruiTombolHapus();

});
</script>

@endsection

<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Menampilkan monitoring dan laporan
    public function index(Request $request)
    {
        return $this->tampilkanLaporan($request, false);
    }

    // Membuka laporan dalam mode cetak / PDF
    public function exportPdf(Request $request)
    {
        return $this->tampilkanLaporan($request, true);
    }

    // Mengambil data laporan
    private function tampilkanLaporan(Request $request, bool $modeCetak)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $tanggalMulai = $validated['tanggal_mulai']
            ?? now()->startOfMonth()->toDateString();

        $tanggalAkhir = $validated['tanggal_akhir']
            ?? now()->toDateString();

        // Monitoring peminjaman aktif
        $peminjamanAktif = Peminjaman::with([
            'anggota',
            'petugas',
            'detailPeminjamans.buku'
        ])
            ->whereIn('status', ['dipinjam', 'sebagian_kembali'])
            ->latest('tanggal_pinjam')
            ->get();

        // Monitoring peminjaman terlambat
        $peminjamanTerlambat = Peminjaman::with([
            'anggota',
            'petugas',
            'detailPeminjamans.buku'
        ])
            ->whereIn('status', ['dipinjam', 'sebagian_kembali'])
            ->whereDate('tanggal_jatuh_tempo', '<', now()->toDateString())
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        // Rekap peminjaman berdasarkan periode
        $peminjamans = Peminjaman::with([
            'anggota',
            'petugas',
            'detailPeminjamans.buku'
        ])
            ->whereDate('tanggal_pinjam', '>=', $tanggalMulai)
            ->whereDate('tanggal_pinjam', '<=', $tanggalAkhir)
            ->latest('tanggal_pinjam')
            ->get();

        // Rekap pengembalian berdasarkan periode
        $pengembalians = Pengembalian::with([
            'detailPeminjaman.peminjaman.anggota',
            'detailPeminjaman.buku',
            'petugas',
            'denda'
        ])
            ->whereDate('tanggal_kembali', '>=', $tanggalMulai)
            ->whereDate('tanggal_kembali', '<=', $tanggalAkhir)
            ->latest('tanggal_kembali')
            ->get();

        // Jumlah data
        $totalPeminjaman = $peminjamans->count();
        $totalPengembalian = $pengembalians->count();
        $totalAktif = $peminjamanAktif->count();
        $totalTerlambat = $peminjamanTerlambat->count();

        return view('laporan.index', compact(
            'peminjamanAktif',
            'peminjamanTerlambat',
            'peminjamans',
            'pengembalians',
            'tanggalMulai',
            'tanggalAkhir',
            'totalPeminjaman',
            'totalPengembalian',
            'totalAktif',
            'totalTerlambat',
            'modeCetak'
        ));
    }
}

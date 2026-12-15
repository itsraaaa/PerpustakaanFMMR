<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\DetailPeminjaman;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Denda;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    // Menampilkan semua data pengembalian
    public function index()
    {
        $pengembalians = Pengembalian::with([
            'detailPeminjaman.peminjaman.anggota',
            'detailPeminjaman.buku',
            'petugas',
            'denda'
        ])->latest()->get();

        return view('pengembalian.index', compact('pengembalians'));
    }

    // Form tambah pengembalian
    public function create()
    {
        $detailPeminjamans = DetailPeminjaman::with([
            'peminjaman.anggota',
            'buku'
        ])
            ->whereColumn('jumlah_dikembalikan', '<', 'jumlah')
            ->get();

        return view('pengembalian.create', compact('detailPeminjamans'));
    }

    // Menyimpan data pengembalian
    public function store(Request $request)
    {
        $validated = $request->validate([
            'detail_peminjaman_id' => 'required|exists:detail_peminjamans,id',
            'tanggal_kembali' => 'required|date',
            'jumlah_dikembalikan' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {

            $detail = DetailPeminjaman::whereKey(
                $validated['detail_peminjaman_id']
            )->lockForUpdate()->firstOrFail();

            $peminjaman = Peminjaman::whereKey($detail->peminjaman_id)
                ->lockForUpdate()
                ->firstOrFail();

            $sisa = $detail->jumlah - $detail->jumlah_dikembalikan;

            if ($validated['jumlah_dikembalikan'] > $sisa) {
                throw ValidationException::withMessages([
                    'jumlah_dikembalikan' => 'Jumlah pengembalian melebihi sisa buku yang dipinjam.'
                ]);
            }

            $buku = Buku::whereKey($detail->buku_id)
                ->lockForUpdate()
                ->firstOrFail();

            $tanggalKembali = Carbon::parse($validated['tanggal_kembali']);
            $jatuhTempo = Carbon::parse($peminjaman->tanggal_jatuh_tempo);

            if (
                $tanggalKembali->lt(
                    Carbon::parse($peminjaman->tanggal_pinjam)->startOfDay()
                )
            ) {
                throw ValidationException::withMessages([
                    'tanggal_kembali' => 'Tanggal pengembalian tidak boleh sebelum tanggal peminjaman.'
                ]);
            }

            // Menyimpan data pengembalian
            $pengembalian = Pengembalian::create([
                'detail_peminjaman_id' => $detail->id,
                'petugas_id' => Auth::id(),
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'jumlah_dikembalikan' => $validated['jumlah_dikembalikan'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Memperbarui jumlah buku yang dikembalikan
            $detail->increment(
                'jumlah_dikembalikan',
                $validated['jumlah_dikembalikan']
            );

            // Mengembalikan stok buku
            $buku->increment(
                'stok_tersedia',
                $validated['jumlah_dikembalikan']
            );

            // Memeriksa apakah semua buku sudah dikembalikan
            $selesai = !$peminjaman->detailPeminjamans()
                ->whereColumn('jumlah_dikembalikan', '<', 'jumlah')
                ->exists();

            $peminjaman->update([
                'status' => $selesai ? 'selesai' : 'sebagian_kembali'
            ]);

            // Menghitung keterlambatan
            $hariTerlambat = max(
                0,
                (int) $jatuhTempo->startOfDay()->diffInDays(
                    $tanggalKembali->copy()->startOfDay(),
                    false
                )
            );

            // Menghitung dan menyimpan denda
            if ($hariTerlambat > 0) {
                $pengaturan = Pengaturan::first();
                $tarif = $pengaturan?->denda_per_hari ?? 1000;

                Denda::create([
                    'pengembalian_id' => $pengembalian->id,
                    'hari_terlambat' => $hariTerlambat,
                    'tarif_per_hari' => $tarif,
                    'total_denda' => $hariTerlambat
                        * $tarif
                        * $validated['jumlah_dikembalikan'],
                    'status_pembayaran' => 'belum_bayar',
                    'tanggal_bayar' => null,
                ]);
            }
        });

        return redirect()->route('pengembalian.index')
            ->with('success', 'Pengembalian buku berhasil dicatat.');
    }

    // Menampilkan detail pengembalian
    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load([
            'detailPeminjaman.peminjaman.anggota',
            'detailPeminjaman.peminjaman.petugas',
            'detailPeminjaman.buku',
            'petugas',
            'denda'
        ]);

        return view('pengembalian.show', compact('pengembalian'));
    }

    // Form edit pengembalian
    public function edit(Pengembalian $pengembalian)
    {
        return view('pengembalian.edit', compact('pengembalian'));
    }

    // Memperbarui keterangan pengembalian
    public function update(Request $request, Pengembalian $pengembalian)
    {
        $validated = $request->validate([
            'keterangan' => 'nullable|string',
        ]);

        $pengembalian->update($validated);

        return redirect()->route('pengembalian.index')
            ->with('success', 'Data pengembalian berhasil diperbarui.');
    }

    // Menghapus pengembalian tidak diizinkan
    public function destroy(Pengembalian $pengembalian)
    {
        return redirect()->route('pengembalian.index')
            ->with('error', 'Riwayat pengembalian tidak dapat dihapus agar stok dan riwayat transaksi tetap aman.');
    }
}

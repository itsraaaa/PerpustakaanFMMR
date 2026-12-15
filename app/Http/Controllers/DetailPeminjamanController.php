<?php

namespace App\Http\Controllers;

use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DetailPeminjamanController extends Controller
{
    // Menampilkan semua detail peminjaman
    public function index()
    {
        $details = DetailPeminjaman::with([
            'peminjaman.anggota',
            'buku',
        ])->latest()->get();

        return view('detail-peminjaman.index', compact('details'));
    }

    // Form tambah detail peminjaman
    public function create()
    {
        $peminjamans = Peminjaman::with('anggota')
            ->where('status', '!=', 'selesai')
            ->get();

        $bukus = Buku::where('stok_tersedia', '>', 0)->get();

        return view('detail-peminjaman.create', compact(
            'peminjamans',
            'bukus'
        ));
    }

    // Menyimpan detail peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id' => 'required|exists:peminjamans,id',
            'buku_id' => 'required|exists:bukus,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {

            $peminjaman = Peminjaman::where('id', $validated['peminjaman_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status === 'selesai') {
                throw ValidationException::withMessages([
                    'peminjaman_id' => 'Peminjaman yang sudah selesai tidak dapat ditambahkan.',
                ]);
            }

            $buku = Buku::where('id', $validated['buku_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($buku->stok_tersedia < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok buku tidak mencukupi.',
                ]);
            }

            $detail = DetailPeminjaman::where(
                'peminjaman_id',
                $validated['peminjaman_id']
            )->where('buku_id', $validated['buku_id'])
                ->lockForUpdate()
                ->first();

            if ($detail) {

                if ($detail->jumlah_dikembalikan > 0) {
                    throw ValidationException::withMessages([
                        'buku_id' => 'Buku sudah memiliki riwayat pengembalian.',
                    ]);
                }

                $detail->increment('jumlah', $validated['jumlah']);

            } else {

                DetailPeminjaman::create([
                    'peminjaman_id' => $validated['peminjaman_id'],
                    'buku_id' => $validated['buku_id'],
                    'jumlah' => $validated['jumlah'],
                    'jumlah_dikembalikan' => 0,
                ]);
            }

            $buku->decrement('stok_tersedia', $validated['jumlah']);
        });

        return redirect()
            ->route('detail-peminjaman.index')
            ->with('success', 'Detail peminjaman berhasil ditambahkan.');
    }

    // Menampilkan detail peminjaman
    public function show(DetailPeminjaman $detailPeminjaman)
    {
        $detailPeminjaman->load([
            'peminjaman.anggota',
            'peminjaman.petugas',
            'buku',
            'pengembalians',
        ]);

        return view('detail-peminjaman.show', compact('detailPeminjaman'));
    }

    // Form edit detail peminjaman
    public function edit(DetailPeminjaman $detailPeminjaman)
    {
        $detailPeminjaman->load([
            'peminjaman',
            'buku',
        ]);

        return view('detail-peminjaman.edit', compact('detailPeminjaman'));
    }

    // Memperbarui detail peminjaman
    public function update(Request $request, DetailPeminjaman $detailPeminjaman)
    {
        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($detailPeminjaman, $validated) {

            $detail = DetailPeminjaman::where('id', $detailPeminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($detail->jumlah_dikembalikan > 0) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Detail yang sudah memiliki riwayat pengembalian tidak dapat diubah.',
                ]);
            }

            $selisih = $validated['jumlah'] - $detail->jumlah;

            $buku = Buku::where('id', $detail->buku_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($selisih > 0 && $buku->stok_tersedia < $selisih) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok buku tidak mencukupi.',
                ]);
            }

            if ($selisih > 0) {
                $buku->decrement('stok_tersedia', $selisih);
            } elseif ($selisih < 0) {
                $buku->increment('stok_tersedia', abs($selisih));
            }

            $detail->update($validated);
        });

        return redirect()
            ->route('detail-peminjaman.index')
            ->with('success', 'Detail peminjaman berhasil diperbarui.');
    }

    // Menghapus detail peminjaman
    public function destroy(DetailPeminjaman $detailPeminjaman)
    {
        DB::transaction(function () use ($detailPeminjaman) {

            $detail = DetailPeminjaman::where('id', $detailPeminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($detail->jumlah_dikembalikan > 0 ||
                $detail->pengembalians()->exists()) {
                throw ValidationException::withMessages([
                    'detail' => 'Detail yang sudah memiliki riwayat pengembalian tidak dapat dihapus.',
                ]);
            }

            $buku = Buku::where('id', $detail->buku_id)
                ->lockForUpdate()
                ->firstOrFail();

            $buku->increment('stok_tersedia', $detail->jumlah);

            $detail->delete();
        });

        return redirect()
            ->route('detail-peminjaman.index')
            ->with('success', 'Detail peminjaman berhasil dihapus.');
    }
}

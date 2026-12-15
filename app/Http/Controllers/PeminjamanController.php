<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with([
            'anggota',
            'petugas',
            'detailPeminjamans.buku'
        ])->latest()->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $anggotas = Anggota::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        $bukus = Buku::where('stok_tersedia', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('peminjaman.create', compact('anggotas', 'bukus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable|string',
            'buku' => 'required|array|min:1',
            'buku.*.buku_id' => 'required|exists:bukus,id|distinct',
            'buku.*.jumlah' => 'required|integer|min:1',
        ]);

        $pengaturan = Pengaturan::first();
        $maksimalPinjam = $pengaturan?->maksimal_pinjam ?? 3;

        $totalBuku = collect($validated['buku'])->sum('jumlah');

        if ($totalBuku > $maksimalPinjam) {
            return back()->withInput()->withErrors([
                'buku' => "Maksimal peminjaman adalah {$maksimalPinjam} buku."
            ]);
        }

        DB::transaction(function () use ($validated) {
            $anggota = Anggota::whereKey($validated['anggota_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($anggota->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'anggota_id' => 'Anggota tidak aktif dan tidak dapat melakukan peminjaman.'
                ]);
            }

            $peminjaman = Peminjaman::create([
                'anggota_id' => $anggota->id,
                'petugas_id' => Auth::id(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'status' => 'dipinjam',
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            foreach ($validated['buku'] as $item) {
                $buku = Buku::whereKey($item['buku_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($buku->stok_tersedia < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'buku' => "Stok buku {$buku->judul} tidak mencukupi."
                    ]);
                }

                $buku->decrement('stok_tersedia', $item['jumlah']);

                $peminjaman->detailPeminjamans()->create([
                    'buku_id' => $buku->id,
                    'jumlah' => $item['jumlah'],
                    'jumlah_dikembalikan' => 0,
                ]);
            }
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load([
            'anggota',
            'petugas',
            'detailPeminjamans.buku',
            'detailPeminjamans.pengembalians'
        ]);

        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjaman->load([
            'anggota',
            'petugas',
            'detailPeminjamans.buku'
        ]);

        $anggotas = Anggota::where('status', 'aktif')
            ->orWhere('id', $peminjaman->anggota_id)
            ->orderBy('nama')
            ->get();

        return view('peminjaman.edit', compact(
            'peminjaman',
            'anggotas'
        ));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable|string',
        ]);

        $anggotaAktif = Anggota::where('id', $validated['anggota_id'])
            ->where('status', 'aktif')
            ->exists();

        if (!$anggotaAktif && $validated['anggota_id'] != $peminjaman->anggota_id) {
            return back()->withInput()->withErrors([
                'anggota_id' => 'Anggota yang dipilih tidak aktif.'
            ]);
        }

        $peminjaman->update($validated);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->load('detailPeminjamans.pengembalians');

        foreach ($peminjaman->detailPeminjamans as $detail) {
            if (
                $detail->jumlah_dikembalikan > 0 ||
                $detail->pengembalians->isNotEmpty()
            ) {
                return redirect()->route('peminjaman.index')
                    ->with('error', 'Peminjaman yang sudah memiliki riwayat pengembalian tidak dapat dihapus.');
            }
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->load('detailPeminjamans');

            foreach ($peminjaman->detailPeminjamans as $detail) {
                $buku = Buku::whereKey($detail->buku_id)
                    ->lockForUpdate()
                    ->first();

                if ($buku) {
                    $buku->increment('stok_tersedia', $detail->jumlah);
                }
            }

            $peminjaman->detailPeminjamans()->delete();
            $peminjaman->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}

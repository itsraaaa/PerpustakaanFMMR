<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    // Menampilkan daftar denda
    public function index()
    {
        $dendas = Denda::with([
            'pengembalian.detailPeminjaman.peminjaman.anggota',
            'pengembalian.detailPeminjaman.buku',
            'pengembalian.petugas',
        ])->latest()->get();

        return view('denda.index', compact('dendas'));
    }

    // Form tambah denda tidak digunakan
    public function create()
    {
        return redirect()
            ->route('denda.index');
    }

    // Denda dibuat otomatis saat pengembalian terlambat
    public function store(Request $request)
    {
        return redirect()
            ->route('denda.index')
            ->with('error', 'Denda dibuat otomatis saat pengembalian terlambat.');
    }

    // Menampilkan detail denda
    public function show(Denda $denda)
    {
        $denda->load([
            'pengembalian.detailPeminjaman.peminjaman.anggota',
            'pengembalian.detailPeminjaman.buku',
            'pengembalian.petugas',
        ]);

        return view('denda.show', compact('denda'));
    }

    // Form edit denda
    public function edit(Denda $denda)
    {
        return view('denda.edit', compact('denda'));
    }

    // Memperbarui status pembayaran
    public function update(Request $request, Denda $denda)
    {
        $validated = $request->validate([
            'status_pembayaran' => 'required|in:belum_bayar,lunas',
            'tanggal_bayar' => 'nullable|date|required_if:status_pembayaran,lunas',
        ]);

        if ($validated['status_pembayaran'] === 'belum_bayar') {
            $validated['tanggal_bayar'] = null;
        }

        $denda->update($validated);

        return redirect()
            ->route('denda.index')
            ->with('success', 'Status pembayaran denda berhasil diperbarui.');
    }

    // Data denda tidak boleh dihapus
    public function destroy(Denda $denda)
    {
        return redirect()
            ->route('denda.index')
            ->with('error', 'Data denda tidak dapat dihapus agar riwayat pembayaran tetap tersimpan.');
    }
}

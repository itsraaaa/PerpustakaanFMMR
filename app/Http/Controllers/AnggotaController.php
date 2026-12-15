<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    // Menampilkan semua anggota
    public function index()
    {
        $anggotas = Anggota::withCount([
            'peminjamans',
            'kunjungans',
        ])
            ->orderBy('nama')
            ->get();

        return view('anggota.index', compact('anggotas'));
    }

    // Form tambah anggota
    public function create()
    {
        return view('anggota.create');
    }

    // Menyimpan anggota baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:255|unique:anggotas,nis',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Anggota::create($validated);

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    // Menampilkan detail anggota
    public function show(Anggota $anggotum)
    {
        $anggotum->load([
            'peminjamans.detailPeminjamans.buku',
            'peminjamans.petugas',
            'kunjungans.petugas',
        ]);

        $anggota = $anggotum;

        return view('anggota.show', compact('anggota'));
    }

    // Form edit anggota
    public function edit(Anggota $anggotum)
    {
        $anggota = $anggotum;

        return view('anggota.edit', compact('anggota'));
    }

    // Memperbarui data anggota
    public function update(Request $request, Anggota $anggotum)
    {
        $validated = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:255',
                Rule::unique('anggotas', 'nis')->ignore($anggotum->id),
            ],
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $anggotum->update($validated);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    // Menghapus anggota
    public function destroy(Anggota $anggotum)
    {
        if (
            $anggotum->peminjamans()->exists() ||
            $anggotum->kunjungans()->exists()
        ) {
            return redirect()->route('anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat transaksi atau kunjungan.');
        }

        $anggotum->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}

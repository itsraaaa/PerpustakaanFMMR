<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KunjunganController extends Controller
{
    // Menampilkan semua data kunjungan
    public function index()
    {
        $kunjungans = Kunjungan::with([
            'anggota',
            'petugas',
        ])->latest()->get();

        return view('kunjungan.index', compact('kunjungans'));
    }

    // Form tambah kunjungan
    public function create()
    {
        $anggotas = Anggota::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('kunjungan.create', compact('anggotas'));
    }

    // Menyimpan kunjungan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'tanggal_kunjungan' => 'required|date',
            'keperluan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Kunjungan::create([
            'anggota_id' => $validated['anggota_id'],
            'petugas_id' => Auth::id(),
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'keperluan' => $validated['keperluan'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    // Menampilkan detail kunjungan
    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load([
            'anggota',
            'petugas',
        ]);

        return view('kunjungan.show', compact('kunjungan'));
    }

    // Form edit kunjungan
    public function edit(Kunjungan $kunjungan)
    {
        $anggotas = Anggota::where('status', 'aktif')
            ->orWhere('id', $kunjungan->anggota_id)
            ->orderBy('nama')
            ->get();

        return view('kunjungan.edit', compact(
            'kunjungan',
            'anggotas'
        ));
    }

    // Memperbarui data kunjungan
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'tanggal_kunjungan' => 'required|date',
            'keperluan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $kunjungan->update($validated);

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    // Menghapus data kunjungan
    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }
}

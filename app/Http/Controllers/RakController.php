<?php

namespace App\Http\Controllers;

use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RakController extends Controller
{
    // Menampilkan semua data rak
    public function index()
    {
        $raks = Rak::withCount('bukus')
            ->latest()
            ->get();

        return view('rak.index', compact('raks'));
    }

    // Form tambah rak
    public function create()
    {
        return view('rak.create');
    }

    // Menyimpan rak baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rak' => 'required|string|max:50|unique:raks,kode_rak',
            'nama_rak' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Rak::create($validated);

        return redirect()->route('rak.index')
            ->with('success', 'Rak berhasil ditambahkan.');
    }

    // Menampilkan detail rak
    public function show(Rak $rak)
    {
        $rak->load('bukus.kategori');

        return view('rak.show', compact('rak'));
    }

    // Form edit rak
    public function edit(Rak $rak)
    {
        return view('rak.edit', compact('rak'));
    }

    // Memperbarui data rak
    public function update(Request $request, Rak $rak)
    {
        $validated = $request->validate([
            'kode_rak' => [
                'required',
                'string',
                'max:50',
                Rule::unique('raks', 'kode_rak')->ignore($rak->id),
            ],
            'nama_rak' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $rak->update($validated);

        return redirect()->route('rak.index')
            ->with('success', 'Data rak berhasil diperbarui.');
    }

    // Menghapus rak
    public function destroy(Rak $rak)
    {
        if ($rak->bukus()->exists()) {
            return redirect()->route('rak.index')
                ->with('error', 'Rak tidak dapat dihapus karena masih digunakan oleh buku.');
        }

        $rak->delete();

        return redirect()->route('rak.index')
            ->with('success', 'Rak berhasil dihapus.');
    }
}

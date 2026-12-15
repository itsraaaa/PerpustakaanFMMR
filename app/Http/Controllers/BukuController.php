<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // Menampilkan daftar buku
    public function index()
    {
        $bukus = Buku::with(['kategori', 'rak'])
            ->latest()
            ->get();

        return view('buku.index', compact('bukus'));
    }

    // Form tambah buku
    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $raks = Rak::orderBy('nama_rak')->get();

        return view('buku.create', compact('kategoris', 'raks'));
    }

    // Menyimpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'rak_id' => 'required|exists:raks,id',
            'kode_buku' => 'required|string|max:50|unique:bukus,kode_buku',
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|min:1900|max:' . date('Y'),
            'isbn' => 'nullable|string|max:255|unique:bukus,isbn',
            'jumlah_stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        // Stok tersedia otomatis sama dengan jumlah stok awal
        $validated['stok_tersedia'] = $validated['jumlah_stok'];

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')
                ->store('cover-buku', 'public');
        }

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // Menampilkan detail buku
    public function show(Buku $buku)
    {
        $buku->load(['kategori', 'rak']);

        return view('buku.show', compact('buku'));
    }

    // Form edit buku
    public function edit(Buku $buku)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $raks = Rak::orderBy('nama_rak')->get();

        return view('buku.edit', compact('buku', 'kategoris', 'raks'));
    }

    // Memperbarui data buku
    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'rak_id' => 'required|exists:raks,id',
            'kode_buku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('bukus', 'kode_buku')->ignore($buku->id),
            ],
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|min:1900|max:' . date('Y'),
            'isbn' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('bukus', 'isbn')->ignore($buku->id),
            ],
            'jumlah_stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        // Menghitung jumlah buku yang sedang dipinjam
        $sedangDipinjam = $buku->jumlah_stok - $buku->stok_tersedia;

        if ($validated['jumlah_stok'] < $sedangDipinjam) {
            return back()->withInput()->withErrors([
                'jumlah_stok' => 'Jumlah stok tidak boleh lebih kecil dari jumlah buku yang sedang dipinjam.'
            ]);
        }

        // Menghitung stok tersedia berdasarkan stok baru
        $validated['stok_tersedia'] =
            $validated['jumlah_stok'] - $sedangDipinjam;

        if ($request->hasFile('cover')) {
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }

            $validated['cover'] = $request->file('cover')
                ->store('cover-buku', 'public');
        }

        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // Menghapus buku
    public function destroy(Buku $buku)
    {
        if ($buku->detailPeminjamans()->exists()) {
            return redirect()->route('buku.index')
                ->with('error', 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}

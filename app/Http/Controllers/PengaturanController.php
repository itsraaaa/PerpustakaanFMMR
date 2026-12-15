<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();

        return view('pengaturan.index', compact('pengaturan'));
    }

    public function create()
    {
        return redirect()->route('pengaturan.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'maksimal_pinjam' => 'required|integer|min:1',
            'lama_pinjam' => 'required|integer|min:1',
            'denda_per_hari' => 'required|numeric|min:0',
        ]);

        $pengaturan = Pengaturan::first();

        if ($pengaturan) {
            $pengaturan->update($validated);
        } else {
            Pengaturan::create($validated);
        }

        return redirect()->route('pengaturan.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function show(Pengaturan $pengaturan)
    {
        return redirect()->route('pengaturan.index');
    }

    public function edit(Pengaturan $pengaturan)
    {
        return view('pengaturan.edit', compact('pengaturan'));
    }

    public function update(Request $request, Pengaturan $pengaturan)
    {
        $validated = $request->validate([
            'maksimal_pinjam' => 'required|integer|min:1',
            'lama_pinjam' => 'required|integer|min:1',
            'denda_per_hari' => 'required|numeric|min:0',
        ]);

        $pengaturan->update($validated);

        return redirect()->route('pengaturan.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function destroy(Pengaturan $pengaturan)
    {
        return redirect()->route('pengaturan.index')
            ->with('error', 'Data pengaturan tidak dapat dihapus.');
    }
}

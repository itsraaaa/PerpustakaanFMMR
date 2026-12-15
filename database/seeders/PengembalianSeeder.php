<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Buku;
use Carbon\Carbon;

class PengembalianSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = User::where('role', 'petugas')->firstOrFail();

        $detail = DetailPeminjaman::with('peminjaman')
            ->whereHas('peminjaman', function ($query) {
                $query->where('keterangan', 'Peminjaman buku pelajaran.');
            })
            ->whereHas('buku', function ($query) {
                $query->where('kode_buku', 'BK001');
            })
            ->firstOrFail();

        DB::transaction(function () use ($detail, $petugas) {
            // Cegah pengembalian dummy dibuat berulang.
            if (Pengembalian::where('detail_peminjaman_id', $detail->id)->exists()) {
                return;
            }

            $jumlahKembali = 1;

            $pengembalian = Pengembalian::create([
                'detail_peminjaman_id' => $detail->id,
                'petugas_id' => $petugas->id,
                'tanggal_kembali' => now()->subDay()->toDateString(),
                'jumlah_dikembalikan' => $jumlahKembali,
                'keterangan' => 'Buku dikembalikan dalam kondisi baik.',
            ]);

            $detail->increment('jumlah_dikembalikan', $jumlahKembali);

            Buku::whereKey($detail->buku_id)
                ->increment('stok_tersedia', $jumlahKembali);

            $peminjaman = Peminjaman::findOrFail($detail->peminjaman_id);

            $peminjaman->update([
                'status' => $detail->fresh()->jumlah_dikembalikan >= $detail->jumlah
                    ? 'selesai'
                    : 'sebagian_kembali',
            ]);
        });
    }
}

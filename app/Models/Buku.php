<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = [
        'kategori_id',
        'rak_id',
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'jumlah_stok',
        'stok_tersedia',
        'cover',
        'deskripsi',
    ];

    // Relasi ke Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Relasi ke Rak
    public function rak()
    {
        return $this->belongsTo(Rak::class);
    }

    // Relasi ke Detail Peminjaman
    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }
}

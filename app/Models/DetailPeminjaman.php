<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    use HasFactory;

    protected $table = 'detail_peminjamans';

    protected $fillable = [
        'peminjaman_id',
        'buku_id',
        'jumlah',
        'jumlah_dikembalikan',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'jumlah_dikembalikan' => 'integer',
    ];

    // Relasi ke Peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    // Relasi ke Buku
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    // Relasi ke Pengembalian
    public function pengembalians()
    {
        return $this->hasMany(Pengembalian::class);
    }
}

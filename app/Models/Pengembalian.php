<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalians';

    protected $fillable = [
        'detail_peminjaman_id',
        'petugas_id',
        'tanggal_kembali',
        'jumlah_dikembalikan',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_kembali' => 'date',
        'jumlah_dikembalikan' => 'integer',
    ];

    public function detailPeminjaman()
    {
        return $this->belongsTo(DetailPeminjaman::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function denda()
    {
        return $this->hasOne(Denda::class);
    }
}
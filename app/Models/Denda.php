<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Denda extends Model
{
    use HasFactory;

    protected $table = 'dendas';

    protected $fillable = [
        'pengembalian_id',
        'hari_terlambat',
        'tarif_per_hari',
        'total_denda',
        'status_pembayaran',
        'tanggal_bayar',
    ];

    // Relasi ke Pengembalian
    public function pengembalian()
    {
        return $this->belongsTo(Pengembalian::class);
    }
}

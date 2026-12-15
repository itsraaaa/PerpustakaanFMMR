<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'pengaturans';

    protected $fillable = [
        'maksimal_pinjam',
        'lama_pinjam',
        'denda_per_hari',
    ];

    protected $casts = [
        'maksimal_pinjam' => 'integer',
        'lama_pinjam' => 'integer',
        'denda_per_hari' => 'decimal:2',
    ];
}
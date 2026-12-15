<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke Anggota
    public function anggota()
    {
        return $this->hasOne(Anggota::class);
    }

    // Relasi sebagai petugas peminjaman
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'petugas_id');
    }

    // Relasi sebagai petugas pengembalian
    public function pengembalians()
    {
        return $this->hasMany(Pengembalian::class, 'petugas_id');
    }

    // Relasi sebagai petugas kunjungan
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class, 'petugas_id');
    }
}
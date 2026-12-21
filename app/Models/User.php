<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'nomor_telepon',
        'path_foto_profil',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'user_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }

    public function pengajuanPemesanan()
    {
        return $this->hasMany(
            PengajuanPemesanan::class,
            'diajukan_oleh'
        );
    }

    public function keputusanPengajuan()
    {
        return $this->hasMany(
            PengajuanPemesanan::class,
            'diputuskan_oleh'
        );
    }

    public function tautanHasil()
    {
        return $this->hasMany(
            TautanHasil::class,
            'ditambahkan_oleh'
        );
    }

    public function riwayatAktivitas()
    {
        return $this->hasMany(
            RiwayatPemesanan::class,
            'aktor_id'
        );
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function isPelanggan(): bool
    {
        return $this->peran === 'pelanggan';
    }
}

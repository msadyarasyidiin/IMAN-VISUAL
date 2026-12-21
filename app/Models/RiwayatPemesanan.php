<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPemesanan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_pemesanan';

    const UPDATED_AT = null;

    protected $fillable = [
        'pemesanan_id',
        'aktor_id',
        'jenis_aktivitas',
        'status_sebelum',
        'status_sesudah',
        'deskripsi',
        'mode_demo',
    ];

    protected function casts(): array
    {
        return [
            'mode_demo' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function pemesanan()
    {
        return $this->belongsTo(
            Pemesanan::class,
            'pemesanan_id'
        );
    }

    public function aktor()
    {
        return $this->belongsTo(
            User::class,
            'aktor_id'
        );
    }
}

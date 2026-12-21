<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketFotografi extends Model
{
    use HasFactory;

    protected $table = 'paket_fotografi';

    protected $fillable = [
        'nama',
        'slug',
        'kategori',
        'deskripsi',
        'harga',
        'durasi_menit',
        'path_sampul',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'durasi_menit' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function portofolio()
    {
        return $this->hasMany(
            Portofolio::class,
            'paket_id'
        );
    }

    public function pemesanan()
    {
        return $this->hasMany(
            Pemesanan::class,
            'paket_id'
        );
    }
}

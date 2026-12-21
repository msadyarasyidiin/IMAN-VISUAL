<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'pemesanan_id',
        'kode_pembayaran',
        'jenis_pembayaran',
        'metode',
        'jumlah',
        'status',
        'simulasi',
        'dibayar_pada',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'simulasi' => 'boolean',
            'dibayar_pada' => 'datetime',
        ];
    }

    public function pemesanan()
    {
        return $this->belongsTo(
            Pemesanan::class,
            'pemesanan_id'
        );
    }

    public function pengembalianDana()
    {
        return $this->hasMany(
            PengembalianDana::class,
            'pembayaran_id'
        );
    }
}

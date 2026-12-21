<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalTersedia extends Model
{
    use HasFactory;

    protected $table = 'jadwal_tersedia';

    protected $fillable = [
        'mulai_pada',
        'selesai_pada',
        'tersedia',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'mulai_pada' => 'datetime',
            'selesai_pada' => 'datetime',
            'tersedia' => 'boolean',
        ];
    }

    public function pemesanan()
    {
        return $this->hasMany(
            Pemesanan::class,
            'jadwal_id'
        );
    }
}

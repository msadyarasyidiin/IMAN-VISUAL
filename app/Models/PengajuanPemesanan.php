<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanPemesanan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_pemesanan';

    protected $fillable = [
        'pemesanan_id',
        'diajukan_oleh',
        'jenis_pengajuan',
        'alasan',
        'usulan_mulai_pada',
        'usulan_selesai_pada',
        'status',
        'diputuskan_oleh',
        'catatan_keputusan',
        'diputuskan_pada',
    ];

    protected function casts(): array
    {
        return [
            'usulan_mulai_pada' => 'datetime',
            'usulan_selesai_pada' => 'datetime',
            'diputuskan_pada' => 'datetime',
        ];
    }

    public function pemesanan()
    {
        return $this->belongsTo(
            Pemesanan::class,
            'pemesanan_id'
        );
    }

    public function pengaju()
    {
        return $this->belongsTo(
            User::class,
            'diajukan_oleh'
        );
    }

    public function pemberiKeputusan()
    {
        return $this->belongsTo(
            User::class,
            'diputuskan_oleh'
        );
    }

    public function pengembalianDana()
    {
        return $this->hasMany(
            PengembalianDana::class,
            'pengajuan_id'
        );
    }
}

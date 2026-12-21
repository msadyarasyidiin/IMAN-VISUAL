<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengembalianDana extends Model
{
    use HasFactory;

    protected $table = 'pengembalian_dana';

    protected $fillable = [
        'pemesanan_id',
        'pembayaran_id',
        'pengajuan_id',
        'kode_pengembalian',
        'persentase_refund',
        'jumlah',
        'status',
        'alasan',
        'simulasi',
        'diproses_pada',
    ];

    protected function casts(): array
    {
        return [
            'persentase_refund' => 'integer',
            'jumlah' => 'decimal:2',
            'simulasi' => 'boolean',
            'diproses_pada' => 'datetime',
        ];
    }

    public function pemesanan()
    {
        return $this->belongsTo(
            Pemesanan::class,
            'pemesanan_id'
        );
    }

    public function pembayaran()
    {
        return $this->belongsTo(
            Pembayaran::class,
            'pembayaran_id'
        );
    }

    public function pengajuan()
    {
        return $this->belongsTo(
            PengajuanPemesanan::class,
            'pengajuan_id'
        );
    }
}

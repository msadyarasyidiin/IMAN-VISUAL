<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    use HasFactory;

    protected $table = 'portofolio';

    protected $fillable = [
        'paket_id',
        'judul',
        'kategori',
        'deskripsi',
        'path_foto',
        'unggulan',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'unggulan' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function paket()
    {
        return $this->belongsTo(
            PaketFotografi::class,
            'paket_id'
        );
    }
}

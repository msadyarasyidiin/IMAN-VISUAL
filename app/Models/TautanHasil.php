<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TautanHasil extends Model
{
    use HasFactory;

    protected $table = 'tautan_hasil';

    protected $fillable = [
        'pemesanan_id',
        'ditambahkan_oleh',
        'label',
        'url',
        'email_penerima',
        'dipublikasikan_pada',
    ];

    protected function casts(): array
    {
        return [
            'dipublikasikan_pada' => 'datetime',
        ];
    }

    public function pemesanan()
    {
        return $this->belongsTo(
            Pemesanan::class,
            'pemesanan_id'
        );
    }

    public function admin()
    {
        return $this->belongsTo(
            User::class,
            'ditambahkan_oleh'
        );
    }
}

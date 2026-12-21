<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';

    protected $fillable = [
        'kode_pemesanan',
        'user_id',
        'paket_id',
        'jadwal_id',
        'mulai_pada',
        'selesai_pada',
        'lokasi',
        'catatan_pelanggan',
        'email_akun_google',
        'nama_paket_saat_pesan',
        'harga_saat_pesan',
        'jumlah_dp',
        'jumlah_pelunasan',
        'status_pemesanan',
        'status_sesi',
        'batas_bayar_dp',
        'batas_persetujuan',
        'jumlah_ubah_jadwal',
        'mode_demo',
        'sesi_dimulai_pada',
        'sesi_selesai_pada',
    ];

    protected function casts(): array
    {
        return [
            'mulai_pada' => 'datetime',
            'selesai_pada' => 'datetime',
            'harga_saat_pesan' => 'decimal:2',
            'jumlah_dp' => 'decimal:2',
            'jumlah_pelunasan' => 'decimal:2',
            'batas_bayar_dp' => 'datetime',
            'batas_persetujuan' => 'datetime',
            'jumlah_ubah_jadwal' => 'integer',
            'mode_demo' => 'boolean',
            'sesi_dimulai_pada' => 'datetime',
            'sesi_selesai_pada' => 'datetime',
        ];
    }

    public function pelanggan()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    public function paket()
    {
        return $this->belongsTo(
            PaketFotografi::class,
            'paket_id'
        );
    }

    public function jadwal()
    {
        return $this->belongsTo(
            JadwalTersedia::class,
            'jadwal_id'
        );
    }

    public function pembayaran()
    {
        return $this->hasMany(
            Pembayaran::class,
            'pemesanan_id'
        );
    }

    public function pengajuan()
    {
        return $this->hasMany(
            PengajuanPemesanan::class,
            'pemesanan_id'
        );
    }

    public function pengembalianDana()
    {
        return $this->hasMany(
            PengembalianDana::class,
            'pemesanan_id'
        );
    }

    public function tautanHasil()
    {
        return $this->hasMany(
            TautanHasil::class,
            'pemesanan_id'
        );
    }

    public function notifikasi()
    {
        return $this->hasMany(
            Notifikasi::class,
            'pemesanan_id'
        );
    }

    public function riwayat()
    {
        return $this->hasMany(
            RiwayatPemesanan::class,
            'pemesanan_id'
        );
    }
}

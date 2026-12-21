<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();

            $table->string('kode_pemesanan', 30)->unique();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('paket_id')
                ->constrained('paket_fotografi')
                ->restrictOnDelete();

            $table->foreignId('jadwal_id')
                ->constrained('jadwal_tersedia')
                ->restrictOnDelete();

            $table->dateTime('mulai_pada');
            $table->dateTime('selesai_pada');

            $table->string('lokasi', 255);
            $table->text('catatan_pelanggan')->nullable();
            $table->string('email_akun_google', 255)->nullable();

            $table->string('nama_paket_saat_pesan', 150);
            $table->decimal('harga_saat_pesan', 12, 2);
            $table->decimal('jumlah_dp', 12, 2);
            $table->decimal('jumlah_pelunasan', 12, 2);

            $table->string('status_pemesanan', 30)
                ->default('menunggu_dp');

            $table->string('status_sesi', 30)
                ->default('belum_dimulai');

            $table->dateTime('batas_bayar_dp')->nullable();
            $table->dateTime('batas_persetujuan')->nullable();

            $table->unsignedInteger('jumlah_ubah_jadwal')
                ->default(0);

            $table->boolean('mode_demo')->default(false);

            $table->dateTime('sesi_dimulai_pada')->nullable();
            $table->dateTime('sesi_selesai_pada')->nullable();

            $table->timestamps();

            $table->index([
                'mulai_pada',
                'selesai_pada',
            ]);

            $table->index([
                'user_id',
                'status_pemesanan',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};

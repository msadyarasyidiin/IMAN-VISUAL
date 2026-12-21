<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_pemesanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan')
                ->restrictOnDelete();

            $table->foreignId('diajukan_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('jenis_pengajuan', 20);
            $table->text('alasan');

            $table->dateTime('usulan_mulai_pada')->nullable();
            $table->dateTime('usulan_selesai_pada')->nullable();

            $table->string('status', 20)
                ->default('menunggu');

            $table->foreignId('diputuskan_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('catatan_keputusan')->nullable();
            $table->dateTime('diputuskan_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pemesanan');
    }
};

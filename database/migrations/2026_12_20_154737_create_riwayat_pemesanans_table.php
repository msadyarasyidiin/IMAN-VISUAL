<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pemesanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan')
                ->restrictOnDelete();

            $table->foreignId('aktor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('jenis_aktivitas', 50);

            $table->string('status_sebelum', 30)
                ->nullable();

            $table->string('status_sesudah', 30)
                ->nullable();

            $table->text('deskripsi')->nullable();

            $table->boolean('mode_demo')->default(false);

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pemesanan');
    }
};

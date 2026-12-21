<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian_dana', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan')
                ->restrictOnDelete();

            $table->foreignId('pembayaran_id')
                ->constrained('pembayaran')
                ->restrictOnDelete();

            $table->foreignId('pengajuan_id')
                ->nullable()
                ->constrained('pengajuan_pemesanan')
                ->nullOnDelete();

            $table->string('kode_pengembalian', 40)
                ->unique();

            $table->unsignedInteger('persentase_refund');
            $table->decimal('jumlah', 12, 2);

            $table->string('status', 20)
                ->default('menunggu');

            $table->text('alasan')->nullable();

            $table->boolean('simulasi')->default(true);

            $table->dateTime('diproses_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian_dana');
    }
};

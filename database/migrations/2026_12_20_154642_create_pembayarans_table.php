<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan')
                ->restrictOnDelete();

            $table->string('kode_pembayaran', 40)->unique();
            $table->string('jenis_pembayaran', 20);
            $table->string('metode', 30);
            $table->decimal('jumlah', 12, 2);

            $table->string('status', 20)
                ->default('menunggu');

            $table->boolean('simulasi')->default(true);

            $table->dateTime('dibayar_pada')->nullable();

            $table->timestamps();

            $table->index([
                'pemesanan_id',
                'jenis_pembayaran',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};

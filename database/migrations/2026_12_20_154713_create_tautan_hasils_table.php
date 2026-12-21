<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tautan_hasil', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanan')
                ->restrictOnDelete();

            $table->foreignId('ditambahkan_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('label', 150);
            $table->string('url', 2048);

            $table->string('email_penerima', 255)
                ->nullable();

            $table->dateTime('dipublikasikan_pada')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tautan_hasil');
    }
};

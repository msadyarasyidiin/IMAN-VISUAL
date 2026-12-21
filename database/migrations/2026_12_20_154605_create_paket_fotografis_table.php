<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_fotografi', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('slug', 180)->unique();
            $table->string('kategori', 50);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->unsignedInteger('durasi_menit');
            $table->string('path_sampul', 255)->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_fotografi');
    }
};

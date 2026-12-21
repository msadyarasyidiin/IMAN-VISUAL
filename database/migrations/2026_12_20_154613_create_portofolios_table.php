<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portofolio', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paket_id')
                ->nullable()
                ->constrained('paket_fotografi')
                ->nullOnDelete();

            $table->string('judul', 180);
            $table->string('kategori', 50);
            $table->text('deskripsi')->nullable();
            $table->string('path_foto', 255);
            $table->boolean('unggulan')->default(false);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portofolio');
    }
};

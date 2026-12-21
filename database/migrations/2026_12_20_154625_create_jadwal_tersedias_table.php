<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_tersedia', function (Blueprint $table) {
            $table->id();
            $table->dateTime('mulai_pada');
            $table->dateTime('selesai_pada');
            $table->boolean('tersedia')->default(true);
            $table->string('catatan', 255)->nullable();
            $table->timestamps();

            $table->index([
                'mulai_pada',
                'selesai_pada',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_tersedia');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nomor_telepon', 30)
                ->nullable()
                ->after('email');

            $table->string('path_foto_profil', 255)
                ->nullable()
                ->after('nomor_telepon');

            $table->string('peran', 20)
                ->default('customer')
                ->after('path_foto_profil');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nomor_telepon',
                'path_foto_profil',
                'peran',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelurahan', function (Blueprint $table) {
            $table->id('id_kelurahan');
            $table->string('nama_kelurahan', 150)->unique();
            $table->integer('target_umkm')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelurahan');
    }
};
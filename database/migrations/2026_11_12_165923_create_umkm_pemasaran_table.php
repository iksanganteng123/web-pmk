<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm_pemasaran', function (Blueprint $table) {
            $table->unsignedBigInteger('umkm_id');
            $table->unsignedBigInteger('pemasaran_id');

            // Primary key gabungan
            $table->primary(['umkm_id', 'pemasaran_id']);

            // Relasi ke tabel UMKM
            $table->foreign('umkm_id', 'fk_up_umkm')
                ->references('id_umkm')
                ->on('umkm')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // Relasi ke tabel pemasaran
            $table->foreign('pemasaran_id', 'fk_up_pemasaran')
                ->references('id_pemasaran')
                ->on('pemasaran')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm_pemasaran');
    }
};
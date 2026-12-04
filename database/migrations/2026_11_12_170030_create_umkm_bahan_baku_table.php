<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm_bahan_baku', function (Blueprint $table) {
            $table->unsignedBigInteger('umkm_id');
            $table->unsignedBigInteger('bahan_baku_id');

            // Primary key gabungan
            $table->primary(['umkm_id', 'bahan_baku_id']);

            // Relasi ke tabel UMKM
            $table->foreign('umkm_id', 'fk_ubb_umkm')
                ->references('id_umkm')
                ->on('umkm')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // Relasi ke tabel bahan baku
            $table->foreign('bahan_baku_id', 'fk_ubb_bahan_baku')
                ->references('id_bahan_baku')
                ->on('bahan_baku')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm_bahan_baku');
    }
};
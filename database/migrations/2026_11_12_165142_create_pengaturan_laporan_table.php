<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_laporan', function (Blueprint $table) {
            $table->id('id_pengaturan');
            $table->string('judul_laporan', 255);
            $table->string('nama_instansi', 200);
            $table->string('alamat_instansi', 255);
            $table->string('penandatangan', 150);
            $table->boolean('tampilkan_target')->default(true);

            $table->timestamp('updated_at')
                ->nullable()
                ->useCurrent()
                ->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_laporan');
    }
};
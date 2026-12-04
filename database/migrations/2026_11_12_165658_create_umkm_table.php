<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id('id_umkm');

            $table->unsignedBigInteger('kelurahan_id');

            $table->string('nama_usaha', 200);
            $table->string('nama_pemilik', 150);
            $table->string('no_hp', 25)->nullable();
            $table->text('alamat')->nullable();
            $table->string('nib', 50)->nullable();
            $table->string('kbli', 50)->nullable();

            $table->decimal('modal_usaha', 15, 2)->default(0);
            $table->decimal('omzet', 15, 2)->default(0);
            $table->decimal('nilai_investasi', 15, 2)->default(0);

            $table->integer('tenaga_kerja_laki')->default(0);
            $table->integer('tenaga_kerja_perempuan')->default(0);

            $table->timestamp('created_at')
                ->nullable()
                ->useCurrent();

            $table->timestamp('updated_at')
                ->nullable()
                ->useCurrent()
                ->useCurrentOnUpdate();

            // Relasi ke tabel kelurahan
            $table->foreign('kelurahan_id', 'fk_umkm_kelurahan')
                ->references('id_kelurahan')
                ->on('kelurahan')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
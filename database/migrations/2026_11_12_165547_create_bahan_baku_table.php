<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->id('id_bahan_baku');
            $table->string('nama_bahan_baku', 150);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_baku');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menyesuaikan nama kolom dengan SQL SIP-UMKM
            $table->renameColumn('id', 'id_user');
            $table->renameColumn('name', 'nama');

            // Menghapus kolom bawaan Laravel yang tidak ada di SQL
            $table->dropColumn([
                'email_verified_at',
                'remember_token',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            // Menyesuaikan panjang email
            $table->string('email', 150)->change();

            // Menambahkan kolom sesuai struktur database
            $table->string('role', 50)->after('password');
            $table->boolean('aktif')->default(true)->after('role');

            // Menyesuaikan timestamp
            $table->timestamp('created_at')
                ->nullable()
                ->useCurrent()
                ->change();

            $table->timestamp('updated_at')
                ->nullable()
                ->useCurrent()
                ->useCurrentOnUpdate()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'aktif']);

            $table->string('email', 255)->change();

            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();

            $table->renameColumn('nama', 'name');
            $table->renameColumn('id_user', 'id');
        });
    }
};
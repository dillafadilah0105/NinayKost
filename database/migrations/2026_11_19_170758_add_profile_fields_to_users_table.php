<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hak akses pengguna
            $table->string('role', 20)
                ->default('tenant')
                ->index();

            // Informasi profil
            $table->string('phone', 25)->nullable();
            $table->string('photo_path')->nullable();

            // Informasi kost
            $table->string('kost_name')->nullable();
            $table->text('address')->nullable();

            // Status akun
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);

            $table->dropColumn([
                'role',
                'phone',
                'photo_path',
                'kost_name',
                'address',
                'is_active',
            ]);
        });
    }
};
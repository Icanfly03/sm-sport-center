<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menggabungkan login Admin & Pelanggan menjadi satu tabel users,
     * dibedakan lewat kolom role. Menggantikan desain awal (2 tabel terpisah:
     * admin & pelanggan) dengan pendekatan standar Laravel.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pelanggan'])->default('pelanggan')->after('email');
            $table->string('no_hp', 20)->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'no_hp']);
        });
    }
};

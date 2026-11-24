<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Tambah kolom google_id setelah kolom email
            $table->string('google_id')->nullable()->unique()->after('email');

            // 2. Ubah kolom password menjadi nullable (opsional untuk akun SSO Google)
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('google_id');
            // Kembalikan password menjadi wajib diisi jika migrasi di-rollback
            $table->string('password')->nullable(false)->change();
        });
    }
};
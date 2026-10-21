<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // Kolom Profil Tambahan untuk Forj
            $table->string('avatar_path')->nullable();
            $table->decimal('bodyweight', 5, 2)->nullable()->comment('Berat badan saat ini dalam kg');
            $table->decimal('height', 5, 2)->nullable()->comment('Tinggi badan dalam cm');
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->unsignedTinyInteger('age')->nullable()->comment('Umur user');
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
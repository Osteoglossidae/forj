<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('exercises')->cascadeOnDelete();
            
            $table->decimal('weight', 6, 2)->comment('Beban yang diangkat dalam kg');
            $table->unsignedSmallInteger('reps')->comment('Jumlah repetisi yang berhasil');
            $table->decimal('bodyweight_at_lift', 5, 2)->nullable()->comment('Berat badan saat angkatan dilakukan');
            
            // 1RM dihitung otomatis di backend saat create, disimpan di sini untuk indexing query leaderboard cepat
            $table->decimal('calculated_1rm', 6, 2);
            
            $table->string('youtube_url')->nullable()->comment('Link video YouTube bukti angkatan');
            $table->date('achieved_at')->useCurrent()->comment('Tanggal angkatan dicapai');
            $table->timestamps();

            // Index gabungan untuk mempercepat query leaderboard (filter exercise + sort calculated_1rm)
            $table->index(['exercise_id', 'calculated_1rm']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_records');
    }
};
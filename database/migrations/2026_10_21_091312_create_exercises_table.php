<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            
            // Jika user_id = null, artinya latihan bawaan sistem (Squat, Bench, Deadlift)
            // Jika user_id terisi, artinya latihan custom buatan user tersebut
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
                
            $table->string('name');
            $table->string('slug')->unique(); // contoh: bench-press, squat, deadlift
            $table->boolean('is_custom')->default(false);
            $table->timestamps();
            
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercises');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('image_path');
            $table->decimal('bodyweight', 5, 2)->comment('Berat badan saat foto diambil (kg)');
            $table->enum('phase', ['bulking', 'cutting', 'maintenance'])->default('maintenance');
            $table->text('notes')->nullable()->comment('Catatan progres');
            $table->date('logged_at')->comment('Tanggal pengambilan foto');
            $table->timestamps();

            $table->index(['user_id', 'logged_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_galleries');
    }
};

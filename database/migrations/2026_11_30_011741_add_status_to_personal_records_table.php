<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personal_records', function (Blueprint $table) {
            // Status: pending (menunggu review), approved (tampil di leaderboard), rejected (ditolak)
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->after('youtube_url');
        });

        // Update data angkatan lama yang sudah ada di database menjadi 'approved' agar leaderboard tidak kosong
        DB::table('personal_records')->update(['status' => 'approved']);
    }

    public function down(): void
    {
        Schema::table('personal_records', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
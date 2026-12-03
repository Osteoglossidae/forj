<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CopyMysqlToNeon extends Command
{
    protected $signature = 'app:copy-mysql-to-neon';
    protected $description = 'Menyalin semua data dari MySQL lokal ke PostgreSQL Neon';

    public function handle(): int
    {
        // 1. Konfigurasi koneksi ke MySQL lokal (sesuaikan jika nama DB/password berbeda)
        Config::set('database.connections.mysql_local', [
            'driver' => 'mysql',
            'host' => '127.0.0.1',
            'port' => '3306',
            'database' => 'forj',      // <-- Pastikan sesuai nama DB MySQL lokalmu
            'username' => 'root',
            'password' => '',          // <-- Isi jika MySQL lokalmu pakai password
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ]);

        // Urutan tabel wajib berurutan agar Foreign Key aman
        $tables = [
            'users',
            'exercises',
            'personal_records',
            'progress_galleries',
            'notifications',
        ];

        foreach ($tables as $table) {
            if (!Schema::connection('mysql_local')->hasTable($table) || !Schema::connection('pgsql')->hasTable($table)) {
                $this->warn("Melewati tabel {$table} (tidak ditemukan).");
                continue;
            }

            $rows = DB::connection('mysql_local')->table($table)->get();

            if ($rows->isEmpty()) {
                $this->info("Tabel {$table}: kosong.");
                continue;
            }

            // Deteksi kolom boolean di PostgreSQL (MySQL pakai 0/1, Postgres wajib true/false)
            $pgColumns = collect(Schema::connection('pgsql')->getColumns($table));
            $boolCols = $pgColumns->whereIn('type_name', ['bool', 'boolean'])->pluck('name')->all();

            $dataToInsert = $rows->map(function ($row) use ($boolCols) {
                $arr = (array) $row;
                foreach ($boolCols as $col) {
                    if (array_key_exists($col, $arr) && $arr[$col] !== null) {
                        $arr[$col] = (bool) $arr[$col];
                    }
                }
                return $arr;
            })->all();

            // Masukkan data per 100 baris agar ringan
            foreach (array_chunk($dataToInsert, 100) as $chunk) {
                DB::connection('pgsql')->table($table)->insertOrIgnore($chunk);
            }

            // Reset ID auto-increment sequence di PostgreSQL (kecuali tabel UUID seperti notifications)
            $hasAutoId = $pgColumns->where('name', 'id')->whereIn('type_name', ['int4', 'int8', 'int2'])->isNotEmpty();
            if ($hasAutoId) {
                DB::connection('pgsql')->statement(
                    "SELECT setval(pg_get_serial_sequence('{$table}', 'id'), COALESCE((SELECT MAX(id) FROM {$table}), 1), true)"
                );
            }

            $this->info("✅ Berhasil menyalin " . count($dataToInsert) . " baris ke tabel {$table}.");
        }

        $this->newLine();
        $this->info('🎉 Semua data dari MySQL berhasil dipindahkan ke Neon!');

        return self::SUCCESS;
    }
}
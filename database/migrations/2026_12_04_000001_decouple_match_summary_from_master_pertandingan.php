<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_wasit', function (Blueprint $table) {
            $table->foreignId('pertandingan_id')->nullable()->change();

            if (! Schema::hasColumn('laporan_wasit', 'nama_tim_a')) {
                $table->string('nama_tim_a', 150)->nullable()->after('wasit_pengganti');
            }
            if (! Schema::hasColumn('laporan_wasit', 'nama_tim_b')) {
                $table->string('nama_tim_b', 150)->nullable()->after('nama_tim_a');
            }
        });

        Schema::table('detail_gol', function (Blueprint $table) {
            $table->foreignId('tim_id')->nullable()->change();

            if (! Schema::hasColumn('detail_gol', 'nama_tim')) {
                $table->string('nama_tim', 150)->nullable()->after('tim_id');
            }
        });

        Schema::table('kartu_pertandingan', function (Blueprint $table) {
            $table->foreignId('tim_id')->nullable()->change();

            if (! Schema::hasColumn('kartu_pertandingan', 'nama_tim')) {
                $table->string('nama_tim', 150)->nullable()->after('tim_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kartu_pertandingan', function (Blueprint $table) {
            if (Schema::hasColumn('kartu_pertandingan', 'nama_tim')) {
                $table->dropColumn('nama_tim');
            }
        });

        Schema::table('detail_gol', function (Blueprint $table) {
            if (Schema::hasColumn('detail_gol', 'nama_tim')) {
                $table->dropColumn('nama_tim');
            }
        });

        Schema::table('laporan_wasit', function (Blueprint $table) {
            $cols = array_values(array_filter([
                Schema::hasColumn('laporan_wasit', 'nama_tim_a') ? 'nama_tim_a' : null,
                Schema::hasColumn('laporan_wasit', 'nama_tim_b') ? 'nama_tim_b' : null,
            ]));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};

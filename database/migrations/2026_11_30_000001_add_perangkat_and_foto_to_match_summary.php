<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_wasit', function (Blueprint $table) {
            if (! Schema::hasColumn('laporan_wasit', 'asisten_wasit_1')) {
                $table->string('asisten_wasit_1', 150)->nullable()->after('wasit_id');
            }
            if (! Schema::hasColumn('laporan_wasit', 'asisten_wasit_2')) {
                $table->string('asisten_wasit_2', 150)->nullable()->after('asisten_wasit_1');
            }
            if (! Schema::hasColumn('laporan_wasit', 'wasit_pengganti')) {
                $table->string('wasit_pengganti', 150)->nullable()->after('asisten_wasit_2');
            }
        });

        if (! Schema::hasTable('foto_match_summary')) {
            Schema::create('foto_match_summary', function (Blueprint $table) {
                $table->id();
                $table->foreignId('laporan_wasit_id')->constrained('laporan_wasit')->cascadeOnDelete();
                $table->string('nama_file', 255);
                $table->string('path_file', 255);
                $table->unsignedBigInteger('ukuran_file')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_match_summary');

        Schema::table('laporan_wasit', function (Blueprint $table) {
            $table->dropColumn(['asisten_wasit_1', 'asisten_wasit_2', 'wasit_pengganti']);
        });
    }
};

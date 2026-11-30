<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_khusus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('penugasan_id')->nullable()->constrained('penugasan')->nullOnDelete();
            $table->foreignId('pertandingan_id')->constrained('pertandingan')->restrictOnDelete();
            $table->string('jenis_kejadian', 150);
            $table->date('tanggal_laporan');
            $table->text('kronologi');
            $table->text('tindakan');
            $table->enum('status_laporan', ['Dilaporkan', 'Ditinjau', 'Selesai'])->default('Dilaporkan');
            $table->timestamps();

            $table->index(['tanggal_laporan', 'status_laporan']);
        });

        Schema::create('lampiran_laporan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_khusus_id')->constrained('laporan_khusus')->cascadeOnDelete();
            $table->string('nama_file', 255);
            $table->string('path_file', 255);
            $table->string('jenis_file', 50);
            $table->unsignedBigInteger('ukuran_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran_laporan');
        Schema::dropIfExists('laporan_khusus');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kompetisi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kompetisi', 150);
            $table->string('musim', 30);
            $table->string('tingkat', 50)->default('Kabupaten');
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('stadion', function (Blueprint $table) {
            $table->id();
            $table->string('nama_stadion', 150);
            $table->text('alamat')->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->unsignedInteger('kapasitas')->nullable();
            $table->timestamps();
        });

        Schema::create('tim', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tim', 150);
            $table->string('asal_daerah', 100);
            $table->string('singkatan', 15)->nullable();
            $table->timestamps();
        });

        Schema::create('pemain', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tim_id')->constrained('tim')->cascadeOnDelete();
            $table->string('nama_pemain', 150);
            $table->string('npg', 10);
            $table->enum('posisi', ['GK', 'DF', 'MF', 'FW'])->nullable();
            $table->timestamps();

            $table->index(['tim_id', 'npg']);
        });

        Schema::create('pertandingan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kompetisi_id')->constrained('kompetisi')->restrictOnDelete();
            $table->foreignId('stadion_id')->constrained('stadion')->restrictOnDelete();
            $table->foreignId('tim_a_id')->constrained('tim')->restrictOnDelete();
            $table->foreignId('tim_b_id')->constrained('tim')->restrictOnDelete();
            $table->string('nomor_pertandingan', 50)->unique();
            $table->string('grup', 50)->nullable();
            $table->date('tanggal_pertandingan');
            $table->time('jam_kick_off');
            $table->time('estimasi_selesai');
            $table->timestamps();

            $table->index(['tanggal_pertandingan', 'jam_kick_off']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertandingan');
        Schema::dropIfExists('pemain');
        Schema::dropIfExists('tim');
        Schema::dropIfExists('stadion');
        Schema::dropIfExists('kompetisi');
    }
};

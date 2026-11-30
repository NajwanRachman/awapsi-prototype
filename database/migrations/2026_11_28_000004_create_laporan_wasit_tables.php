<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_wasit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_id')->unique()->constrained('penugasan')->restrictOnDelete();
            $table->foreignId('pertandingan_id')->constrained('pertandingan')->restrictOnDelete();
            $table->foreignId('wasit_id')->constrained('wasit')->restrictOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unsignedTinyInteger('skor_babak_pertama_a')->default(0);
            $table->unsignedTinyInteger('skor_babak_pertama_b')->default(0);
            $table->unsignedTinyInteger('skor_babak_kedua_a')->default(0);
            $table->unsignedTinyInteger('skor_babak_kedua_b')->default(0);
            $table->unsignedTinyInteger('skor_extra_time_a')->nullable();
            $table->unsignedTinyInteger('skor_extra_time_b')->nullable();
            $table->unsignedTinyInteger('skor_penalty_a')->nullable();
            $table->unsignedTinyInteger('skor_penalty_b')->nullable();
            $table->unsignedTinyInteger('skor_akhir_a')->default(0);
            $table->unsignedTinyInteger('skor_akhir_b')->default(0);
            $table->unsignedTinyInteger('tambahan_waktu_babak_1')->default(0);
            $table->unsignedTinyInteger('tambahan_waktu_babak_2')->default(0);

            $table->text('sikap_pemain_a')->nullable();
            $table->text('sikap_pemain_b')->nullable();
            $table->text('sikap_penonton')->nullable();
            $table->text('kejadian')->nullable();

            $table->enum('status_laporan', ['Draft', 'Terkirim', 'Perlu Revisi', 'Terdokumentasi'])->default('Draft');
            $table->text('catatan_revisi')->nullable();
            $table->dateTime('tanggal_pengiriman')->nullable();
            $table->dateTime('tanggal_dokumentasi')->nullable();
            $table->timestamps();

            $table->index('status_laporan');
        });

        Schema::create('pemain_pertandingan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_wasit_id')->constrained('laporan_wasit')->cascadeOnDelete();
            $table->foreignId('pemain_id')->constrained('pemain')->restrictOnDelete();
            $table->foreignId('tim_id')->constrained('tim')->restrictOnDelete();
            $table->enum('status_pemain', ['Starter', 'Cadangan'])->default('Starter');
            $table->timestamps();
        });

        Schema::create('detail_gol', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_wasit_id')->constrained('laporan_wasit')->cascadeOnDelete();
            $table->foreignId('pemain_id')->constrained('pemain')->restrictOnDelete();
            $table->foreignId('tim_id')->constrained('tim')->restrictOnDelete();
            $table->unsignedSmallInteger('menit');
            $table->unsignedTinyInteger('detik')->nullable();
            $table->enum('jenis_gol', ['Normal', 'Penalti', 'Bunuh Diri'])->default('Normal');
            $table->timestamps();
        });

        Schema::create('pergantian_pemain', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_wasit_id')->constrained('laporan_wasit')->cascadeOnDelete();
            $table->foreignId('tim_id')->constrained('tim')->restrictOnDelete();
            $table->foreignId('pemain_masuk_id')->constrained('pemain')->restrictOnDelete();
            $table->foreignId('pemain_keluar_id')->constrained('pemain')->restrictOnDelete();
            $table->unsignedSmallInteger('menit');
            $table->timestamps();
        });

        Schema::create('kartu_pertandingan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_wasit_id')->constrained('laporan_wasit')->cascadeOnDelete();
            $table->foreignId('pemain_id')->constrained('pemain')->restrictOnDelete();
            $table->foreignId('tim_id')->constrained('tim')->restrictOnDelete();
            $table->enum('jenis_kartu', ['Kuning', 'Merah']);
            $table->unsignedSmallInteger('menit');
            $table->string('alasan', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kartu_pertandingan');
        Schema::dropIfExists('pergantian_pemain');
        Schema::dropIfExists('detail_gol');
        Schema::dropIfExists('pemain_pertandingan');
        Schema::dropIfExists('laporan_wasit');
    }
};

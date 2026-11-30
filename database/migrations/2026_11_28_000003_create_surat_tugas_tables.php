<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('nomor_surat', 100)->unique()->nullable();
            $table->date('tanggal_pembuatan');
            $table->date('tanggal_penetapan')->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->string('tempat_penugasan', 150);
            $table->text('tujuan_penugasan');
            $table->string('nama_penandatangan', 150)->nullable();
            $table->string('file_surat', 255)->nullable();
            $table->enum('status_surat', ['Draft', 'Diajukan', 'Perlu Revisi', 'Disetujui', 'Terbit'])->default('Draft');
            $table->boolean('pernah_diajukan')->default(false);
            $table->timestamps();

            $table->index(['status_surat', 'tanggal_pembuatan']);
        });

        Schema::create('verifikasi_surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_tugas_id')->constrained('surat_tugas')->cascadeOnDelete();
            $table->foreignId('verified_by')->constrained('users')->restrictOnDelete();
            $table->enum('status_verifikasi', ['Disetujui', 'Perlu Revisi']);
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal_verifikasi');
            $table->timestamps();
        });

        Schema::create('penugasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_tugas_id')->constrained('surat_tugas')->cascadeOnDelete();
            $table->foreignId('pertandingan_id')->constrained('pertandingan')->restrictOnDelete();
            $table->foreignId('wasit_id')->constrained('wasit')->restrictOnDelete();
            $table->enum('peran_wasit', ['Wasit Utama', 'Asisten Wasit 1', 'Asisten Wasit 2', 'Wasit Cadangan']);
            $table->timestamps();

            $table->unique(['pertandingan_id', 'wasit_id']);
            $table->unique(['pertandingan_id', 'peran_wasit']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan');
        Schema::dropIfExists('verifikasi_surat');
        Schema::dropIfExists('surat_tugas');
    }
};

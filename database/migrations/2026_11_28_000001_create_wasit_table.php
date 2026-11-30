<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wasit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nomor_lisensi', 50)->unique();
            $table->enum('jenjang', ['C3', 'C2', 'C1'])->default('C3');
            $table->string('no_telepon', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('status_ketersediaan', ['tersedia', 'berhalangan'])->default('tersedia');
            $table->string('catatan_ketersediaan', 255)->nullable();
            $table->timestamps();

            $table->index(['jenjang', 'status_ketersediaan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wasit');
    }
};

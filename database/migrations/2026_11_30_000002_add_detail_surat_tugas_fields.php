<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_tugas', function (Blueprint $table) {
            if (! Schema::hasColumn('surat_tugas', 'dasar')) {
                $table->text('dasar')->nullable()->after('nomor_surat');
            }
            if (! Schema::hasColumn('surat_tugas', 'memperhatikan')) {
                $table->text('memperhatikan')->nullable()->after('dasar');
            }
            if (! Schema::hasColumn('surat_tugas', 'nama_pertandingan')) {
                $table->string('nama_pertandingan', 200)->nullable()->after('memperhatikan');
            }
            if (! Schema::hasColumn('surat_tugas', 'tanggal_mulai')) {
                $table->date('tanggal_mulai')->nullable()->after('nama_pertandingan');
            }
            if (! Schema::hasColumn('surat_tugas', 'tanggal_selesai')) {
                $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
            }
            if (! Schema::hasColumn('surat_tugas', 'nama_sekretaris')) {
                $table->string('nama_sekretaris', 150)->nullable()->after('nama_penandatangan');
            }
        });

        // Isi default wajar untuk data surat yang sudah ada agar konsisten
        DB::table('surat_tugas')->whereNull('nama_sekretaris')->update([
            'nama_sekretaris' => 'Ahmad Djohara',
        ]);
        DB::table('surat_tugas')->whereNull('tanggal_mulai')->update([
            'tanggal_mulai' => DB::raw('tanggal_pembuatan'),
            'tanggal_selesai' => DB::raw('tanggal_pembuatan'),
            'nama_pertandingan' => DB::raw('tujuan_penugasan'),
        ]);
    }

    public function down(): void
    {
        Schema::table('surat_tugas', function (Blueprint $table) {
            $table->dropColumn([
                'dasar',
                'memperhatikan',
                'nama_pertandingan',
                'tanggal_mulai',
                'tanggal_selesai',
                'nama_sekretaris',
            ]);
        });
    }
};

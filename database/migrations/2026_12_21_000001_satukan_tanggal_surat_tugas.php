<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $lama = DB::table('surat_tugas')
            ->select('id', 'tanggal_penetapan')
            ->whereNotNull('tanggal_penetapan')
            ->where(function ($query) {
                $query->whereNull('tanggal_terbit')
                    ->orWhereColumn('tanggal_penetapan', '<>', 'tanggal_terbit');
            });

        if ($lama->exists()) {
            Schema::create('arsip_penetapan_surat', function (Blueprint $table) {
                $table->unsignedBigInteger('surat_tugas_id')->primary();
                $table->date('tanggal_penetapan');
            });
            DB::table('arsip_penetapan_surat')->insertUsing(['surat_tugas_id', 'tanggal_penetapan'], $lama);
        }

        DB::table('surat_tugas')->where('status_surat', 'Terbit')
            ->whereNull('tanggal_terbit')
            ->update(['tanggal_terbit' => DB::raw('tanggal_penetapan')]);

        Schema::table('surat_tugas', function (Blueprint $table) {
            $table->dropColumn('tanggal_penetapan');
        });
    }

    public function down(): void
    {
        Schema::table('surat_tugas', function (Blueprint $table) {
            $table->date('tanggal_penetapan')->nullable();
        });
        DB::table('surat_tugas')->update(['tanggal_penetapan' => DB::raw('tanggal_terbit')]);

        if (Schema::hasTable('arsip_penetapan_surat')) {
            foreach (DB::table('arsip_penetapan_surat')->cursor() as $arsip) {
                DB::table('surat_tugas')->where('id', $arsip->surat_tugas_id)
                    ->update(['tanggal_penetapan' => $arsip->tanggal_penetapan]);
            }
            Schema::drop('arsip_penetapan_surat');
        }
    }
};

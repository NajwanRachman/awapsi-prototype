<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Sesuaikan tabel kartu_pertandingan: simpan nama_pemain & nomor_punggung manual, hapus pemain_id
        Schema::table('kartu_pertandingan', function (Blueprint $table) {
            if (! Schema::hasColumn('kartu_pertandingan', 'nama_pemain')) {
                $table->string('nama_pemain', 150)->default('')->after('tim_id');
            }
            if (! Schema::hasColumn('kartu_pertandingan', 'nomor_punggung')) {
                $table->string('nomor_punggung', 10)->nullable()->after('nama_pemain');
            }
            $table->string('alasan', 255)->nullable()->change();
        });

        if (Schema::hasTable('pemain') && Schema::hasColumn('kartu_pertandingan', 'pemain_id')) {
            $kartuRows = DB::table('kartu_pertandingan')
                ->leftJoin('pemain', 'kartu_pertandingan.pemain_id', '=', 'pemain.id')
                ->select('kartu_pertandingan.id', 'pemain.nama_pemain', 'pemain.npg')
                ->get();

            foreach ($kartuRows as $row) {
                DB::table('kartu_pertandingan')
                    ->where('id', $row->id)
                    ->update([
                        'nama_pemain' => $row->nama_pemain ?? 'Pemain',
                        'nomor_punggung' => $row->npg,
                    ]);
            }

            Schema::table('kartu_pertandingan', function (Blueprint $table) {
                $table->dropConstrainedForeignId('pemain_id');
            });
        }

        // 2. Sesuaikan tabel detail_gol: jadikan pencetak gol opsional teks manual, hapus pemain_id
        Schema::table('detail_gol', function (Blueprint $table) {
            if (! Schema::hasColumn('detail_gol', 'nama_pencetak_gol')) {
                $table->string('nama_pencetak_gol', 150)->nullable()->after('tim_id');
            }
        });

        if (Schema::hasTable('pemain') && Schema::hasColumn('detail_gol', 'pemain_id')) {
            $golRows = DB::table('detail_gol')
                ->leftJoin('pemain', 'detail_gol.pemain_id', '=', 'pemain.id')
                ->select('detail_gol.id', 'pemain.nama_pemain')
                ->get();

            foreach ($golRows as $row) {
                DB::table('detail_gol')
                    ->where('id', $row->id)
                    ->update(['nama_pencetak_gol' => $row->nama_pemain]);
            }

            Schema::table('detail_gol', function (Blueprint $table) {
                $table->dropConstrainedForeignId('pemain_id');
            });
        }

        // 3. Hapus tabel yang bergantung penuh pada master pemain
        Schema::dropIfExists('pemain_pertandingan');
        Schema::dropIfExists('pergantian_pemain');

        // 4. Hapus tabel master pemain
        Schema::dropIfExists('pemain');
    }

    public function down(): void
    {
        // Tidak mengembalikan tabel pemain yang telah dihapus secara sengaja.
    }
};

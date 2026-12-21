<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Backfill nama_tim pada detail_gol dan kartu_pertandingan jika ada data lama yang hanya memiliki tim_id
        if (Schema::hasTable('tim')) {
            if (Schema::hasColumn('detail_gol', 'tim_id') && Schema::hasColumn('detail_gol', 'nama_tim')) {
                $golRows = DB::table('detail_gol')
                    ->leftJoin('tim', 'detail_gol.tim_id', '=', 'tim.id')
                    ->whereNull('detail_gol.nama_tim')
                    ->select('detail_gol.id', 'tim.nama_tim as tim_nama')
                    ->get();
                foreach ($golRows as $row) {
                    if ($row->tim_nama) {
                        DB::table('detail_gol')->where('id', $row->id)->update(['nama_tim' => $row->tim_nama]);
                    }
                }
            }

            if (Schema::hasColumn('kartu_pertandingan', 'tim_id') && Schema::hasColumn('kartu_pertandingan', 'nama_tim')) {
                $kartuRows = DB::table('kartu_pertandingan')
                    ->leftJoin('tim', 'kartu_pertandingan.tim_id', '=', 'tim.id')
                    ->whereNull('kartu_pertandingan.nama_tim')
                    ->select('kartu_pertandingan.id', 'tim.nama_tim as tim_nama')
                    ->get();
                foreach ($kartuRows as $row) {
                    if ($row->tim_nama) {
                        DB::table('kartu_pertandingan')->where('id', $row->id)->update(['nama_tim' => $row->tim_nama]);
                    }
                }
            }
        }

        // 2. Pindahkan referensi laporan_khusus ke surat_tugas_id
        Schema::table('laporan_khusus', function (Blueprint $table) {
            if (! Schema::hasColumn('laporan_khusus', 'surat_tugas_id')) {
                $table->foreignId('surat_tugas_id')->nullable()->after('user_id')->constrained('surat_tugas')->nullOnDelete();
            }
        });

        if (Schema::hasColumn('laporan_khusus', 'penugasan_id')) {
            $lkRows = DB::table('laporan_khusus')->whereNull('surat_tugas_id')->get();
            foreach ($lkRows as $lk) {
                $suratId = null;
                if ($lk->penugasan_id) {
                    $suratId = DB::table('penugasan')->where('id', $lk->penugasan_id)->value('surat_tugas_id');
                } elseif (isset($lk->pertandingan_id) && $lk->pertandingan_id && Schema::hasColumn('penugasan', 'pertandingan_id')) {
                    $suratId = DB::table('penugasan')->where('pertandingan_id', $lk->pertandingan_id)->value('surat_tugas_id');
                }
                if ($suratId) {
                    DB::table('laporan_khusus')->where('id', $lk->id)->update(['surat_tugas_id' => $suratId]);
                }
            }

            $this->dropForeignAndColumn('laporan_khusus', 'penugasan_id');
        }

        if (Schema::hasColumn('laporan_khusus', 'pertandingan_id')) {
            $this->dropForeignAndColumn('laporan_khusus', 'pertandingan_id');
        }

        // 3. Hapus kolom tim_id dari detail_gol & kartu_pertandingan
        if (Schema::hasColumn('detail_gol', 'tim_id')) {
            $this->dropForeignAndColumn('detail_gol', 'tim_id');
        }

        if (Schema::hasColumn('kartu_pertandingan', 'tim_id')) {
            $this->dropForeignAndColumn('kartu_pertandingan', 'tim_id');
        }

        // 4. Hapus kolom pertandingan_id dari laporan_wasit & penugasan (termasuk composite unique index di penugasan)
        if (Schema::hasColumn('laporan_wasit', 'pertandingan_id')) {
            $this->dropForeignAndColumn('laporan_wasit', 'pertandingan_id');
        }

        // Hapus foreign key pertandingan_id terlebih dahulu agar index unique tidak terkunci oleh constraint FK
        $this->dropForeignOnly('penugasan', 'pertandingan_id');

        if (Schema::hasIndex('penugasan', 'penugasan_pertandingan_id_wasit_id_unique')) {
            Schema::table('penugasan', fn (Blueprint $table) => $table->dropUnique('penugasan_pertandingan_id_wasit_id_unique'));
        }
        if (Schema::hasIndex('penugasan', 'penugasan_pertandingan_id_peran_wasit_unique')) {
            Schema::table('penugasan', fn (Blueprint $table) => $table->dropUnique('penugasan_pertandingan_id_peran_wasit_unique'));
        }

        if (Schema::hasColumn('penugasan', 'pertandingan_id')) {
            $this->dropForeignAndColumn('penugasan', 'pertandingan_id');
        }

        // 5. Hapus tabel pertandingan karena seluruh ketergantungan sudah dipindahkan ke surat_tugas
        Schema::dropIfExists('pertandingan');
    }

    private function dropForeignOnly(string $tableName, string $columnName): void
    {
        $hasFk = collect(Schema::getForeignKeys($tableName))
            ->contains(fn ($fk) => in_array($columnName, $fk['columns'] ?? [], true));

        if ($hasFk) {
            Schema::table($tableName, function (Blueprint $table) use ($columnName) {
                $table->dropForeign([$columnName]);
            });
        }
    }

    private function dropForeignAndColumn(string $tableName, string $columnName): void
    {
        $this->dropForeignOnly($tableName, $columnName);

        if (Schema::hasColumn($tableName, $columnName)) {
            Schema::table($tableName, function (Blueprint $table) use ($columnName) {
                $table->dropColumn($columnName);
            });
        }
    }

    public function down(): void
    {
        // Perubahan ini menghapus ketergantungan permanen pada tabel pertandingan.
    }
};

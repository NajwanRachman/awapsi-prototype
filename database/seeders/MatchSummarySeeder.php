<?php

namespace Database\Seeders;

use App\Models\DetailGol;
use App\Models\KartuPertandingan;
use App\Models\LaporanWasit;
use App\Models\Penugasan;
use App\Models\User;
use Illuminate\Database\Seeder;

class MatchSummarySeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::where('email', 'manager@awapsi.test')->first();

        // 1. Surat 001 -> Status Terdokumentasi
        $penugasan1 = Penugasan::with('suratTugas.penugasan.wasit.user')
            ->whereHas('suratTugas', fn ($q) => $q->where('nomor_surat', '001/ST-WASIT/AWAPSI-KBD/XI/2026'))
            ->where('peran_wasit', 'Wasit Utama')
            ->first();

        if ($penugasan1) {
            $perangkat1 = $penugasan1->suratTugas?->penugasan ?? collect();
            $b1A = 1;
            $b2A = 1;
            $b1B = 0;
            $b2B = 1;

            $lw1 = LaporanWasit::updateOrCreate(
                ['penugasan_id' => $penugasan1->id],
                [
                    'wasit_id' => $penugasan1->wasit_id,
                    'asisten_wasit_1' => $perangkat1->firstWhere('peran_wasit', 'Asisten Wasit 1')?->wasit?->user?->name,
                    'asisten_wasit_2' => $perangkat1->firstWhere('peran_wasit', 'Asisten Wasit 2')?->wasit?->user?->name,
                    'wasit_pengganti' => $perangkat1->firstWhere('peran_wasit', 'Wasit Cadangan')?->wasit?->user?->name,
                    'nama_tim_a' => 'Persikab Kab. Bandung',
                    'nama_tim_b' => 'Bandung United',
                    'reviewed_by' => $manager->id,
                    'skor_babak_pertama_a' => $b1A,
                    'skor_babak_pertama_b' => $b1B,
                    'skor_babak_kedua_a' => $b2A,
                    'skor_babak_kedua_b' => $b2B,
                    'skor_akhir_a' => $b1A + $b2A,
                    'skor_akhir_b' => $b1B + $b2B,
                    'tambahan_waktu_babak_1' => 2,
                    'tambahan_waktu_babak_2' => 4,
                    'sikap_pemain_a' => 'Baik dan sportif sepanjang pertandingan.',
                    'sikap_pemain_b' => 'Cukup kooperatif meski ada protes ringan pada menit 78.',
                    'sikap_penonton' => 'Tertib dan kondusif.',
                    'kejadian' => 'Pertandingan berjalan lancar sesuai jadwal.',
                    'status_laporan' => 'Terdokumentasi',
                    'tanggal_pengiriman' => now()->subDays(9),
                    'tanggal_dokumentasi' => now()->subDays(8),
                ]
            );

            if ($lw1->kartuPertandingan()->count() === 0) {
                KartuPertandingan::create([
                    'laporan_wasit_id' => $lw1->id,
                    'nama_tim' => 'Bandung United',
                    'nama_pemain' => 'Raka Pratama',
                    'nomor_punggung' => '4',
                    'jenis_kartu' => 'Kuning',
                    'menit' => 55,
                    'alasan' => 'Pelanggaran keras di area penalti',
                ]);
                KartuPertandingan::create([
                    'laporan_wasit_id' => $lw1->id,
                    'nama_tim' => 'Persikab Kab. Bandung',
                    'nama_pemain' => 'Dika Setiawan',
                    'nomor_punggung' => '5',
                    'jenis_kartu' => 'Kuning',
                    'menit' => 72,
                    'alasan' => 'Menghambat serangan balik',
                ]);
            }

            if ($lw1->detailGol()->count() === 0) {
                DetailGol::create([
                    'laporan_wasit_id' => $lw1->id,
                    'nama_tim' => 'Persikab Kab. Bandung',
                    'nama_pencetak_gol' => 'Bagas Saputra',
                    'menit' => 23,
                    'jenis_gol' => 'Normal',
                ]);
            }
        }

        // 2. Surat 002 -> Status Terkirim (dengan kartu merah manual)
        $penugasan2 = Penugasan::with('suratTugas.penugasan.wasit.user')
            ->whereHas('suratTugas', fn ($q) => $q->where('nomor_surat', '002/ST-WASIT/AWAPSI-KBD/XI/2026'))
            ->where('peran_wasit', 'Wasit Utama')
            ->first();

        if ($penugasan2) {
            $perangkat2 = $penugasan2->suratTugas?->penugasan ?? collect();
            $b1A = 0;
            $b2A = 1;
            $b1B = 1;
            $b2B = 0;

            $lw2 = LaporanWasit::updateOrCreate(
                ['penugasan_id' => $penugasan2->id],
                [
                    'wasit_id' => $penugasan2->wasit_id,
                    'asisten_wasit_1' => $perangkat2->firstWhere('peran_wasit', 'Asisten Wasit 1')?->wasit?->user?->name,
                    'asisten_wasit_2' => $perangkat2->firstWhere('peran_wasit', 'Asisten Wasit 2')?->wasit?->user?->name,
                    'wasit_pengganti' => $perangkat2->firstWhere('peran_wasit', 'Wasit Cadangan')?->wasit?->user?->name,
                    'nama_tim_a' => 'PSKC Cimahi',
                    'nama_tim_b' => 'Perses Sumedang',
                    'skor_babak_pertama_a' => $b1A,
                    'skor_babak_pertama_b' => $b1B,
                    'skor_babak_kedua_a' => $b2A,
                    'skor_babak_kedua_b' => $b2B,
                    'skor_akhir_a' => $b1A + $b2A,
                    'skor_akhir_b' => $b1B + $b2B,
                    'tambahan_waktu_babak_1' => 1,
                    'tambahan_waktu_babak_2' => 3,
                    'sikap_pemain_a' => 'Sportif.',
                    'sikap_pemain_b' => 'Agak emosional pada akhir babak kedua.',
                    'sikap_penonton' => 'Tertib.',
                    'status_laporan' => 'Terkirim',
                    'tanggal_pengiriman' => now()->subDays(6),
                ]
            );

            if ($lw2->kartuPertandingan()->count() === 0) {
                KartuPertandingan::create([
                    'laporan_wasit_id' => $lw2->id,
                    'nama_tim' => 'Perses Sumedang',
                    'nama_pemain' => 'Fajar Hidayat',
                    'nomor_punggung' => '17',
                    'jenis_kartu' => 'Merah',
                    'menit' => 88,
                    'alasan' => 'Pelanggaran keras terhadap lawan',
                ]);
            }
        }

        // 3. Surat 004 ("Persib Bandung vs Persija Jakarta") -> Status Perlu Revisi
        $penugasan3 = Penugasan::with('suratTugas.penugasan.wasit.user')
            ->whereHas('suratTugas', fn ($q) => $q->where('nomor_surat', '004/ST-WASIT/AWAPSI-KBD/XI/2026'))
            ->where('peran_wasit', 'Wasit Utama')
            ->first();

        if ($penugasan3) {
            $perangkat3 = $penugasan3->suratTugas?->penugasan ?? collect();
            $b1A = 2;
            $b2A = 1;
            $b1B = 0;
            $b2B = 0;

            LaporanWasit::updateOrCreate(
                ['penugasan_id' => $penugasan3->id],
                [
                    'wasit_id' => $penugasan3->wasit_id,
                    'asisten_wasit_1' => $perangkat3->firstWhere('peran_wasit', 'Asisten Wasit 1')?->wasit?->user?->name,
                    'asisten_wasit_2' => $perangkat3->firstWhere('peran_wasit', 'Asisten Wasit 2')?->wasit?->user?->name,
                    'wasit_pengganti' => $perangkat3->firstWhere('peran_wasit', 'Wasit Cadangan')?->wasit?->user?->name,
                    'nama_tim_a' => 'Persib Bandung',
                    'nama_tim_b' => 'Persija Jakarta',
                    'reviewed_by' => $manager->id,
                    'skor_babak_pertama_a' => $b1A,
                    'skor_babak_pertama_b' => $b1B,
                    'skor_babak_kedua_a' => $b2A,
                    'skor_babak_kedua_b' => $b2B,
                    'skor_akhir_a' => $b1A + $b2A,
                    'skor_akhir_b' => $b1B + $b2B,
                    'tambahan_waktu_babak_1' => 2,
                    'tambahan_waktu_babak_2' => 2,
                    'status_laporan' => 'Perlu Revisi',
                    'catatan_revisi' => 'Mohon lengkapi catatan kartu kuning yang terjadi di menit ke-60.',
                    'tanggal_pengiriman' => now()->subDays(1),
                ]
            );
        }
    }
}

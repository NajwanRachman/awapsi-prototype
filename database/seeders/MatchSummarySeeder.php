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
        $penugasan1 = Penugasan::whereHas('suratTugas', fn ($q) => $q->where('nomor_surat', '001/ST-WASIT/AWAPSI-KBD/XI/2026'))
            ->where('peran_wasit', 'Wasit Utama')
            ->first();

        if ($penugasan1) {
            $lw1 = LaporanWasit::updateOrCreate(
                ['penugasan_id' => $penugasan1->id],
                [
                    'wasit_id' => $penugasan1->wasit_id,
                    'asisten_wasit_1' => 'Budi Santoso Wijaya',
                    'asisten_wasit_2' => 'Candra Kusuma Putra',
                    'wasit_pengganti' => 'Dani Hermawan',
                    'nama_tim_a' => 'Persikab Kab. Bandung',
                    'nama_tim_b' => 'Bandung United',
                    'reviewed_by' => $manager->id,
                    'skor_babak_pertama_a' => 1,
                    'skor_babak_pertama_b' => 0,
                    'skor_babak_kedua_a' => 2,
                    'skor_babak_kedua_b' => 1,
                    'skor_akhir_a' => 2,
                    'skor_akhir_b' => 1,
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
        $penugasan2 = Penugasan::whereHas('suratTugas', fn ($q) => $q->where('nomor_surat', '002/ST-WASIT/AWAPSI-KBD/XI/2026'))
            ->where('peran_wasit', 'Wasit Utama')
            ->first();

        if ($penugasan2) {
            $lw2 = LaporanWasit::updateOrCreate(
                ['penugasan_id' => $penugasan2->id],
                [
                    'wasit_id' => $penugasan2->wasit_id,
                    'asisten_wasit_1' => 'Andi Nugraha',
                    'asisten_wasit_2' => 'Eko Prasetyo',
                    'nama_tim_a' => 'PSKC Cimahi',
                    'nama_tim_b' => 'Perses Sumedang',
                    'skor_babak_pertama_a' => 0,
                    'skor_babak_pertama_b' => 1,
                    'skor_babak_kedua_a' => 1,
                    'skor_babak_kedua_b' => 1,
                    'skor_akhir_a' => 1,
                    'skor_akhir_b' => 1,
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
        $penugasan3 = Penugasan::whereHas('suratTugas', fn ($q) => $q->where('nomor_surat', '004/ST-WASIT/AWAPSI-KBD/XI/2026'))
            ->where('peran_wasit', 'Wasit Utama')
            ->first();

        if ($penugasan3) {
            LaporanWasit::updateOrCreate(
                ['penugasan_id' => $penugasan3->id],
                [
                    'wasit_id' => $penugasan3->wasit_id,
                    'asisten_wasit_1' => 'Dani Hermawan',
                    'asisten_wasit_2' => 'Gilang Ramadhan',
                    'nama_tim_a' => 'Persib Bandung',
                    'nama_tim_b' => 'Persija Jakarta',
                    'reviewed_by' => $manager->id,
                    'skor_babak_pertama_a' => 2,
                    'skor_babak_pertama_b' => 0,
                    'skor_babak_kedua_a' => 3,
                    'skor_babak_kedua_b' => 0,
                    'skor_akhir_a' => 3,
                    'skor_akhir_b' => 0,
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

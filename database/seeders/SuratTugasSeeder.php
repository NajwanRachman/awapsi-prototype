<?php

namespace Database\Seeders;

use App\Models\Penugasan;
use App\Models\Pertandingan;
use App\Models\SuratTugas;
use App\Models\User;
use App\Models\VerifikasiSurat;
use App\Models\Wasit;
use Illuminate\Database\Seeder;

class SuratTugasSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::where('email', 'manager@awapsi.test')->first();
        $ketua = User::where('email', 'ketua@awapsi.test')->first();
        $wasitList = Wasit::orderBy('id')->get();
        $pertandinganList = Pertandingan::orderBy('id')->get();

        // 1. Surat Terbit (Pertandingan 1 - sudah berlangsung, Match Summary Terdokumentasi)
        $st1 = SuratTugas::updateOrCreate(
            ['nomor_surat' => '001/ST-WASIT/AWAPSI-KBD/XI/2026'],
            [
                'created_by' => $manager->id,
                'tanggal_pembuatan' => now()->subDays(14)->toDateString(),
                'tanggal_penetapan' => now()->subDays(13)->toDateString(),
                'tanggal_terbit' => now()->subDays(12)->toDateString(),
                'tempat_penugasan' => 'Stadion Si Jalak Harupat, Kutawaringin',
                'tujuan_penugasan' => 'Penugasan Perangkat Pertandingan Liga Askab PSSI Kab. Bandung Pekan 1',
                'nama_penandatangan' => $ketua->name,
                'status_surat' => 'Terbit',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st1->id, 'status_verifikasi' => 'Disetujui'],
            ['verified_by' => $ketua->id, 'catatan' => 'Susunan perangkat pertandingan sesuai jenjang C1/C2.', 'tanggal_verifikasi' => now()->subDays(13)]
        );
        $this->assignWasit($st1->id, $pertandinganList[0]->id, [$wasitList[0], $wasitList[1], $wasitList[2], $wasitList[3]]);

        // 2. Surat Terbit (Pertandingan 2 & 3 - sudah berlangsung, untuk testing Match Summary Terkirim & Perlu Revisi)
        $st2 = SuratTugas::updateOrCreate(
            ['nomor_surat' => '002/ST-WASIT/AWAPSI-KBD/XI/2026'],
            [
                'created_by' => $manager->id,
                'tanggal_pembuatan' => now()->subDays(10)->toDateString(),
                'tanggal_penetapan' => now()->subDays(9)->toDateString(),
                'tanggal_terbit' => now()->subDays(8)->toDateString(),
                'tempat_penugasan' => 'Stadion Sabilulungan & Lapangan Gelora Majalaya',
                'tujuan_penugasan' => 'Penugasan Perangkat Pertandingan Liga Askab PSSI Kab. Bandung Pekan 2',
                'nama_penandatangan' => $ketua->name,
                'status_surat' => 'Terbit',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st2->id, 'status_verifikasi' => 'Disetujui'],
            ['verified_by' => $ketua->id, 'catatan' => 'Disetujui untuk segera diterbitkan.', 'tanggal_verifikasi' => now()->subDays(9)]
        );
        $this->assignWasit($st2->id, $pertandinganList[1]->id, [$wasitList[1], $wasitList[0], $wasitList[4], $wasitList[5]]);
        $this->assignWasit($st2->id, $pertandinganList[2]->id, [$wasitList[2], $wasitList[3], $wasitList[6], $wasitList[7]]);

        // 3. Surat Terbit (Pertandingan 4 - belum ada Match Summary / masih Draft)
        $st3 = SuratTugas::updateOrCreate(
            ['nomor_surat' => '003/ST-WASIT/AWAPSI-KBD/XI/2026'],
            [
                'created_by' => $manager->id,
                'tanggal_pembuatan' => now()->subDays(5)->toDateString(),
                'tanggal_penetapan' => now()->subDays(4)->toDateString(),
                'tanggal_terbit' => now()->subDays(3)->toDateString(),
                'tempat_penugasan' => 'Lapangan Trikora Baleendah',
                'tujuan_penugasan' => 'Penugasan Perangkat Pertandingan Piala Bupati Bandung U-21',
                'nama_penandatangan' => $ketua->name,
                'status_surat' => 'Terbit',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st3->id, 'status_verifikasi' => 'Disetujui'],
            ['verified_by' => $ketua->id, 'catatan' => 'Lengkap dan disetujui.', 'tanggal_verifikasi' => now()->subDays(4)]
        );
        $this->assignWasit($st3->id, $pertandinganList[3]->id, [$wasitList[0], $wasitList[4], $wasitList[5], $wasitList[6]]);

        // 4. Surat Disetujui (siap diterbitkan oleh Manager)
        $st4 = SuratTugas::updateOrCreate(
            ['tujuan_penugasan' => 'Penugasan Liga Askab Pekan 3 - Stadion Si Jalak Harupat'],
            [
                'created_by' => $manager->id,
                'tanggal_pembuatan' => now()->subDay()->toDateString(),
                'tanggal_penetapan' => now()->toDateString(),
                'tempat_penugasan' => 'Stadion Si Jalak Harupat, Kutawaringin',
                'nama_penandatangan' => $ketua->name,
                'status_surat' => 'Disetujui',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st4->id, 'status_verifikasi' => 'Disetujui'],
            ['verified_by' => $ketua->id, 'catatan' => 'Sudah sesuai, silakan diterbitkan.', 'tanggal_verifikasi' => now()]
        );
        $this->assignWasit($st4->id, $pertandinganList[4]->id, [$wasitList[0], $wasitList[2], $wasitList[4], $wasitList[6]]);

        // 5. Surat Diajukan (menunggu verifikasi Ketua)
        $st5 = SuratTugas::updateOrCreate(
            ['tujuan_penugasan' => 'Penugasan Liga Askab Pekan 3 - Lapangan Pakutandang Ciparay'],
            [
                'created_by' => $manager->id,
                'tanggal_pembuatan' => now()->toDateString(),
                'tempat_penugasan' => 'Lapangan Pakutandang Ciparay',
                'status_surat' => 'Diajukan',
                'pernah_diajukan' => true,
            ]
        );
        $this->assignWasit($st5->id, $pertandinganList[5]->id, [$wasitList[1], $wasitList[3], $wasitList[5], $wasitList[7]]);

        // 6. Surat Perlu Revisi (dikembalikan Ketua ke Manager)
        $st6 = SuratTugas::updateOrCreate(
            ['tujuan_penugasan' => 'Penugasan Semifinal 1 Piala Bupati Bandung U-21'],
            [
                'created_by' => $manager->id,
                'tanggal_pembuatan' => now()->subDays(2)->toDateString(),
                'tempat_penugasan' => 'Stadion Sabilulungan, Soreang',
                'status_surat' => 'Perlu Revisi',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st6->id, 'status_verifikasi' => 'Perlu Revisi'],
            ['verified_by' => $ketua->id, 'catatan' => 'Untuk laga semifinal U-21 mohon tugaskan minimal wasit berjenjang C1 atau C2 sebagai Wasit Utama.', 'tanggal_verifikasi' => now()->subDay()]
        );
        $this->assignWasit($st6->id, $pertandinganList[6]->id, [$wasitList[5], $wasitList[6], $wasitList[7], $wasitList[3]]);

        // 7. Surat Draft (belum pernah diajukan, bisa diubah atau dihapus Manager)
        $st7 = SuratTugas::updateOrCreate(
            ['tujuan_penugasan' => 'Draft Penugasan Semifinal 2 Piala Bupati Bandung U-21'],
            [
                'created_by' => $manager->id,
                'tanggal_pembuatan' => now()->toDateString(),
                'tempat_penugasan' => 'Lapangan Gelora Majalaya',
                'status_surat' => 'Draft',
                'pernah_diajukan' => false,
            ]
        );
        $this->assignWasit($st7->id, $pertandinganList[7]->id, [$wasitList[0], $wasitList[1], $wasitList[2], $wasitList[4]]);
    }

    private function assignWasit(int $suratId, int $pertandinganId, array $wasitQuad): void
    {
        $peran = ['Wasit Utama', 'Asisten Wasit 1', 'Asisten Wasit 2', 'Wasit Cadangan'];
        foreach ($peran as $idx => $role) {
            Penugasan::updateOrCreate(
                ['pertandingan_id' => $pertandinganId, 'peran_wasit' => $role],
                [
                    'surat_tugas_id' => $suratId,
                    'wasit_id' => $wasitQuad[$idx]->id,
                ]
            );
        }
    }
}

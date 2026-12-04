<?php

namespace Database\Seeders;

use App\Models\Penugasan;
use App\Models\SuratTugas;
use App\Models\User;
use App\Models\VerifikasiSurat;
use App\Models\Wasit;
use App\Services\SuratTugasService;
use Illuminate\Database\Seeder;

class SuratTugasSeeder extends Seeder
{
    public function run(): void
    {
        $manager = User::where('email', 'manager@awapsi.test')->first();
        $ketua = User::where('email', 'ketua@awapsi.test')->first();
        $wasitList = Wasit::orderBy('id')->get();
        $service = app(SuratTugasService::class);

        $dasarDefault = 'AWAPSI / PSSI Kabupaten Bandung merupakan organisasi yang berwenang mengelola penugasan perangkat pertandingan sepakbola di Kabupaten Bandung guna meningkatkan prestasi dan tata kelola administrasi yang berkualitas.';
        $memperhatikanDefault = "1. Statuta PSSI Edisi Tahun 2025.\n2. Peraturan Organisasi PSSI Edisi Tahun 2025.";
        $peranQuad = ['Wasit Utama', 'Asisten Wasit 1', 'Asisten Wasit 2', 'Wasit Cadangan'];
        $itemsQuad = collect($peranQuad)->map(fn ($p) => ['peran_wasit' => $p])->all();

        // 1. Surat Terbit (Pertandingan 1)
        $tgl1 = now()->subDays(10)->toDateString();
        $st1 = SuratTugas::updateOrCreate(
            ['nomor_surat' => '001/ST-WASIT/AWAPSI-KBD/XI/2026'],
            [
                'created_by' => $manager->id,
                'dasar' => $dasarDefault,
                'memperhatikan' => $memperhatikanDefault,
                'nama_pertandingan' => 'Liga Askab PSSI Kab. Bandung Pekan 1',
                'tanggal_mulai' => $tgl1,
                'tanggal_selesai' => $tgl1,
                'tanggal_pembuatan' => now()->subDays(14)->toDateString(),
                'tanggal_penetapan' => now()->subDays(13)->toDateString(),
                'tanggal_terbit' => now()->subDays(12)->toDateString(),
                'tempat_penugasan' => 'Stadion Si Jalak Harupat, Kutawaringin',
                'tujuan_penugasan' => $service->generateTujuanUntuk('Liga Askab PSSI Kab. Bandung Pekan 1', $tgl1, $tgl1, 'Stadion Si Jalak Harupat, Kutawaringin', $itemsQuad),
                'nama_penandatangan' => $ketua->name,
                'nama_sekretaris' => 'Ahmad Djohara',
                'status_surat' => 'Terbit',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st1->id, 'status_verifikasi' => 'Disetujui'],
            ['verified_by' => $ketua->id, 'catatan' => 'Susunan perangkat pertandingan sesuai jenjang C1/C2.', 'tanggal_verifikasi' => now()->subDays(13)]
        );
        $this->assignWasit($st1->id, [$wasitList[0], $wasitList[1], $wasitList[2], $wasitList[3]]);

        // 2. Surat Terbit (Pertandingan 2 & 3)
        $tgl2Mulai = now()->subDays(7)->toDateString();
        $tgl2Selesai = now()->subDays(4)->toDateString();
        $st2 = SuratTugas::updateOrCreate(
            ['nomor_surat' => '002/ST-WASIT/AWAPSI-KBD/XI/2026'],
            [
                'created_by' => $manager->id,
                'dasar' => $dasarDefault,
                'memperhatikan' => $memperhatikanDefault,
                'nama_pertandingan' => 'Liga Askab PSSI Kab. Bandung Pekan 2',
                'tanggal_mulai' => $tgl2Mulai,
                'tanggal_selesai' => $tgl2Selesai,
                'tanggal_pembuatan' => now()->subDays(10)->toDateString(),
                'tanggal_penetapan' => now()->subDays(9)->toDateString(),
                'tanggal_terbit' => now()->subDays(8)->toDateString(),
                'tempat_penugasan' => 'Stadion Sabilulungan & Lapangan Gelora Majalaya',
                'tujuan_penugasan' => $service->generateTujuanUntuk('Liga Askab PSSI Kab. Bandung Pekan 2', $tgl2Mulai, $tgl2Selesai, 'Stadion Sabilulungan & Lapangan Gelora Majalaya', $itemsQuad),
                'nama_penandatangan' => $ketua->name,
                'nama_sekretaris' => 'Ahmad Djohara',
                'status_surat' => 'Terbit',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st2->id, 'status_verifikasi' => 'Disetujui'],
            ['verified_by' => $ketua->id, 'catatan' => 'Disetujui untuk segera diterbitkan.', 'tanggal_verifikasi' => now()->subDays(9)]
        );
        $this->assignWasit($st2->id, [$wasitList[1], $wasitList[0], $wasitList[4], $wasitList[5]]);

        // 3. Surat Terbit (Pertandingan 4)
        $tgl3 = now()->subDays(2)->toDateString();
        $st3 = SuratTugas::updateOrCreate(
            ['nomor_surat' => '003/ST-WASIT/AWAPSI-KBD/XI/2026'],
            [
                'created_by' => $manager->id,
                'dasar' => $dasarDefault,
                'memperhatikan' => $memperhatikanDefault,
                'nama_pertandingan' => 'Piala Bupati Bandung U-21',
                'tanggal_mulai' => $tgl3,
                'tanggal_selesai' => $tgl3,
                'tanggal_pembuatan' => now()->subDays(5)->toDateString(),
                'tanggal_penetapan' => now()->subDays(4)->toDateString(),
                'tanggal_terbit' => now()->subDays(3)->toDateString(),
                'tempat_penugasan' => 'Lapangan Trikora Baleendah',
                'tujuan_penugasan' => $service->generateTujuanUntuk('Piala Bupati Bandung U-21', $tgl3, $tgl3, 'Lapangan Trikora Baleendah', $itemsQuad),
                'nama_penandatangan' => $ketua->name,
                'nama_sekretaris' => 'Ahmad Djohara',
                'status_surat' => 'Terbit',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st3->id, 'status_verifikasi' => 'Disetujui'],
            ['verified_by' => $ketua->id, 'catatan' => 'Lengkap dan disetujui.', 'tanggal_verifikasi' => now()->subDays(4)]
        );
        $this->assignWasit($st3->id, [$wasitList[0], $wasitList[4], $wasitList[5], $wasitList[6]]);

        // 3b. Surat Terbit Input Manual Murni ("Persib Bandung vs Persija Jakarta")
        $tgl3b = now()->subDay()->toDateString();
        $stManual = SuratTugas::updateOrCreate(
            ['nomor_surat' => '004/ST-WASIT/AWAPSI-KBD/XI/2026'],
            [
                'created_by' => $manager->id,
                'dasar' => $dasarDefault,
                'memperhatikan' => $memperhatikanDefault,
                'nama_pertandingan' => 'Persib Bandung vs Persija Jakarta',
                'tanggal_mulai' => $tgl3b,
                'tanggal_selesai' => $tgl3b,
                'tanggal_pembuatan' => now()->subDays(4)->toDateString(),
                'tanggal_penetapan' => now()->subDays(3)->toDateString(),
                'tanggal_terbit' => now()->subDays(2)->toDateString(),
                'tempat_penugasan' => 'Stadion Si Jalak Harupat, Kutawaringin',
                'tujuan_penugasan' => $service->generateTujuanUntuk('Persib Bandung vs Persija Jakarta', $tgl3b, $tgl3b, 'Stadion Si Jalak Harupat, Kutawaringin', $itemsQuad),
                'nama_penandatangan' => $ketua->name,
                'nama_sekretaris' => 'Ahmad Djohara',
                'status_surat' => 'Terbit',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $stManual->id, 'status_verifikasi' => 'Disetujui'],
            ['verified_by' => $ketua->id, 'catatan' => 'Disetujui untuk pertandingan persahabatan.', 'tanggal_verifikasi' => now()->subDays(3)]
        );
        $this->assignWasit($stManual->id, [$wasitList[2], $wasitList[3], $wasitList[6], $wasitList[7]]);

        // 4. Surat Disetujui (siap diterbitkan)
        $tgl4 = now()->addDays(2)->toDateString();
        $st4 = SuratTugas::updateOrCreate(
            ['nama_pertandingan' => 'Liga Askab Pekan 3 - Si Jalak Harupat'],
            [
                'created_by' => $manager->id,
                'dasar' => $dasarDefault,
                'memperhatikan' => $memperhatikanDefault,
                'tanggal_mulai' => $tgl4,
                'tanggal_selesai' => $tgl4,
                'tanggal_pembuatan' => now()->subDay()->toDateString(),
                'tanggal_penetapan' => now()->toDateString(),
                'tempat_penugasan' => 'Stadion Si Jalak Harupat, Kutawaringin',
                'tujuan_penugasan' => $service->generateTujuanUntuk('Liga Askab Pekan 3 - Si Jalak Harupat', $tgl4, $tgl4, 'Stadion Si Jalak Harupat, Kutawaringin', $itemsQuad),
                'nama_penandatangan' => $ketua->name,
                'nama_sekretaris' => 'Ahmad Djohara',
                'status_surat' => 'Disetujui',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st4->id, 'status_verifikasi' => 'Disetujui'],
            ['verified_by' => $ketua->id, 'catatan' => 'Sudah sesuai, silakan diterbitkan.', 'tanggal_verifikasi' => now()]
        );
        $this->assignWasit($st4->id, [$wasitList[0], $wasitList[2], $wasitList[4], $wasitList[6]]);

        // 5. Surat Diajukan
        $tgl5 = now()->addDays(3)->toDateString();
        $st5 = SuratTugas::updateOrCreate(
            ['nama_pertandingan' => 'Liga Askab Pekan 3 - Pakutandang Ciparay'],
            [
                'created_by' => $manager->id,
                'dasar' => $dasarDefault,
                'memperhatikan' => $memperhatikanDefault,
                'tanggal_mulai' => $tgl5,
                'tanggal_selesai' => $tgl5,
                'tanggal_pembuatan' => now()->toDateString(),
                'tempat_penugasan' => 'Lapangan Pakutandang Ciparay',
                'tujuan_penugasan' => $service->generateTujuanUntuk('Liga Askab Pekan 3 - Pakutandang Ciparay', $tgl5, $tgl5, 'Lapangan Pakutandang Ciparay', $itemsQuad),
                'nama_sekretaris' => 'Ahmad Djohara',
                'status_surat' => 'Diajukan',
                'pernah_diajukan' => true,
            ]
        );
        $this->assignWasit($st5->id, [$wasitList[1], $wasitList[3], $wasitList[5], $wasitList[7]]);

        // 6. Surat Perlu Revisi
        $tgl6 = now()->addDays(5)->toDateString();
        $st6 = SuratTugas::updateOrCreate(
            ['nama_pertandingan' => 'Semifinal 1 Piala Bupati Bandung U-21'],
            [
                'created_by' => $manager->id,
                'dasar' => $dasarDefault,
                'memperhatikan' => $memperhatikanDefault,
                'tanggal_mulai' => $tgl6,
                'tanggal_selesai' => $tgl6,
                'tanggal_pembuatan' => now()->subDays(2)->toDateString(),
                'tempat_penugasan' => 'Stadion Sabilulungan, Soreang',
                'tujuan_penugasan' => $service->generateTujuanUntuk('Semifinal 1 Piala Bupati Bandung U-21', $tgl6, $tgl6, 'Stadion Sabilulungan, Soreang', $itemsQuad),
                'nama_sekretaris' => 'Ahmad Djohara',
                'status_surat' => 'Perlu Revisi',
                'pernah_diajukan' => true,
            ]
        );
        VerifikasiSurat::updateOrCreate(
            ['surat_tugas_id' => $st6->id, 'status_verifikasi' => 'Perlu Revisi'],
            ['verified_by' => $ketua->id, 'catatan' => 'Untuk laga semifinal U-21 mohon tugaskan minimal wasit berjenjang C1 atau C2 sebagai Wasit Utama.', 'tanggal_verifikasi' => now()->subDay()]
        );
        $this->assignWasit($st6->id, [$wasitList[5], $wasitList[6], $wasitList[7], $wasitList[3]]);

        // 7. Surat Draft
        $tgl7 = now()->addDays(6)->toDateString();
        $st7 = SuratTugas::updateOrCreate(
            ['nama_pertandingan' => 'Semifinal 2 Piala Bupati Bandung U-21'],
            [
                'created_by' => $manager->id,
                'dasar' => $dasarDefault,
                'memperhatikan' => $memperhatikanDefault,
                'tanggal_mulai' => $tgl7,
                'tanggal_selesai' => $tgl7,
                'tanggal_pembuatan' => now()->toDateString(),
                'tempat_penugasan' => 'Lapangan Gelora Majalaya',
                'tujuan_penugasan' => $service->generateTujuanUntuk('Semifinal 2 Piala Bupati Bandung U-21', $tgl7, $tgl7, 'Lapangan Gelora Majalaya', $itemsQuad),
                'nama_sekretaris' => 'Ahmad Djohara',
                'status_surat' => 'Draft',
                'pernah_diajukan' => false,
            ]
        );
        $this->assignWasit($st7->id, [$wasitList[0], $wasitList[1], $wasitList[2], $wasitList[4]]);
    }

    private function assignWasit(int $suratId, array $wasitQuad): void
    {
        $peran = ['Wasit Utama', 'Asisten Wasit 1', 'Asisten Wasit 2', 'Wasit Cadangan'];
        foreach ($peran as $idx => $role) {
            Penugasan::updateOrCreate(
                ['surat_tugas_id' => $suratId, 'peran_wasit' => $role],
                [
                    'wasit_id' => $wasitQuad[$idx]->id,
                ]
            );
        }
    }
}

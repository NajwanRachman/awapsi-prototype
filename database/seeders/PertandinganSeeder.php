<?php

namespace Database\Seeders;

use App\Models\Kompetisi;
use App\Models\Pertandingan;
use App\Models\Stadion;
use App\Models\Tim;
use Illuminate\Database\Seeder;

class PertandinganSeeder extends Seeder
{
    public function run(): void
    {
        $kompetisi1 = Kompetisi::where('nama_kompetisi', 'Liga Askab PSSI Kabupaten Bandung')->first();
        $kompetisi2 = Kompetisi::where('nama_kompetisi', 'Piala Bupati Bandung U-21')->first();
        $stadionList = Stadion::orderBy('id')->get();
        $timList = Tim::orderBy('id')->get();

        $matches = [
            ['PTG-2026-001', $kompetisi1->id, $stadionList[0]->id, $timList[0]->id, $timList[1]->id, 'Grup A', now()->subDays(10)->toDateString(), '15:00:00', '17:00:00'],
            ['PTG-2026-002', $kompetisi1->id, $stadionList[1]->id, $timList[2]->id, $timList[3]->id, 'Grup A', now()->subDays(7)->toDateString(), '15:00:00', '17:00:00'],
            ['PTG-2026-003', $kompetisi1->id, $stadionList[2]->id, $timList[4]->id, $timList[5]->id, 'Grup B', now()->subDays(4)->toDateString(), '15:30:00', '17:30:00'],
            ['PTG-2026-004', $kompetisi2->id, $stadionList[3]->id, $timList[6]->id, $timList[7]->id, 'Grup B', now()->subDays(2)->toDateString(), '14:00:00', '16:00:00'],
            ['PTG-2026-005', $kompetisi1->id, $stadionList[0]->id, $timList[0]->id, $timList[2]->id, 'Grup A', now()->addDays(2)->toDateString(), '15:00:00', '17:00:00'],
            ['PTG-2026-006', $kompetisi1->id, $stadionList[4]->id, $timList[1]->id, $timList[3]->id, 'Grup A', now()->addDays(3)->toDateString(), '15:00:00', '17:00:00'],
            ['PTG-2026-007', $kompetisi2->id, $stadionList[1]->id, $timList[4]->id, $timList[6]->id, 'Semifinal 1', now()->addDays(5)->toDateString(), '15:30:00', '17:30:00'],
            ['PTG-2026-008', $kompetisi2->id, $stadionList[2]->id, $timList[5]->id, $timList[7]->id, 'Semifinal 2', now()->addDays(6)->toDateString(), '15:30:00', '17:30:00'],
        ];

        foreach ($matches as [$nomor, $kompId, $stadId, $timA, $timB, $grup, $tgl, $kickOff, $selesai]) {
            Pertandingan::updateOrCreate(
                ['nomor_pertandingan' => $nomor],
                [
                    'kompetisi_id' => $kompId,
                    'stadion_id' => $stadId,
                    'tim_a_id' => $timA,
                    'tim_b_id' => $timB,
                    'grup' => $grup,
                    'tanggal_pertandingan' => $tgl,
                    'jam_kick_off' => $kickOff,
                    'estimasi_selesai' => $selesai,
                ]
            );
        }
    }
}

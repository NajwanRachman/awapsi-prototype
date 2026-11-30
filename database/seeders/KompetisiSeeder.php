<?php

namespace Database\Seeders;

use App\Models\Kompetisi;
use Illuminate\Database\Seeder;

class KompetisiSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_kompetisi' => 'Liga Askab PSSI Kabupaten Bandung',
                'musim' => '2026/2027',
                'tingkat' => 'Kabupaten',
                'status' => 'aktif',
            ],
            [
                'nama_kompetisi' => 'Piala Bupati Bandung U-21',
                'musim' => '2026',
                'tingkat' => 'Kabupaten',
                'status' => 'aktif',
            ],
        ];

        foreach ($items as $item) {
            Kompetisi::updateOrCreate(
                ['nama_kompetisi' => $item['nama_kompetisi'], 'musim' => $item['musim']],
                $item
            );
        }
    }
}

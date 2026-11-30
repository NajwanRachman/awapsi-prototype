<?php

namespace Database\Seeders;

use App\Models\Tim;
use Illuminate\Database\Seeder;

class TimSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_tim' => 'Persikab Muda', 'asal_daerah' => 'Soreang', 'singkatan' => 'PKM'],
            ['nama_tim' => 'PS Soreang Putra', 'asal_daerah' => 'Soreang', 'singkatan' => 'PSS'],
            ['nama_tim' => 'Rancaekek FC', 'asal_daerah' => 'Rancaekek', 'singkatan' => 'RFC'],
            ['nama_tim' => 'Majalaya United', 'asal_daerah' => 'Majalaya', 'singkatan' => 'MJU'],
            ['nama_tim' => 'Baleendah Putra', 'asal_daerah' => 'Baleendah', 'singkatan' => 'BLP'],
            ['nama_tim' => 'Banjaran FC', 'asal_daerah' => 'Banjaran', 'singkatan' => 'BFC'],
            ['nama_tim' => 'Ciparay Putra', 'asal_daerah' => 'Ciparay', 'singkatan' => 'CPP'],
            ['nama_tim' => 'Dayeuhkolot United', 'asal_daerah' => 'Dayeuhkolot', 'singkatan' => 'DKU'],
        ];

        foreach ($items as $item) {
            Tim::updateOrCreate(['nama_tim' => $item['nama_tim']], $item);
        }
    }
}

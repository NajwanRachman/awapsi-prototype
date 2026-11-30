<?php

namespace Database\Seeders;

use App\Models\Stadion;
use Illuminate\Database\Seeder;

class StadionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_stadion' => 'Stadion Si Jalak Harupat', 'kecamatan' => 'Kutawaringin', 'alamat' => 'Jl. Raya Soreang - Cipatik, Kutawaringin, Kab. Bandung', 'kapasitas' => 27000],
            ['nama_stadion' => 'Stadion Sabilulungan', 'kecamatan' => 'Soreang', 'alamat' => 'Kompleks Pemda Kab. Bandung, Soreang', 'kapasitas' => 5000],
            ['nama_stadion' => 'Lapangan Gelora Majalaya', 'kecamatan' => 'Majalaya', 'alamat' => 'Jl. Laswi No. 45, Majalaya, Kab. Bandung', 'kapasitas' => 2500],
            ['nama_stadion' => 'Lapangan Trikora Baleendah', 'kecamatan' => 'Baleendah', 'alamat' => 'Jl. Adipati Agung, Baleendah, Kab. Bandung', 'kapasitas' => 2000],
            ['nama_stadion' => 'Lapangan Pakutandang Ciparay', 'kecamatan' => 'Ciparay', 'alamat' => 'Jl. Raya Laswi, Ciparay, Kab. Bandung', 'kapasitas' => 1800],
        ];

        foreach ($items as $item) {
            Stadion::updateOrCreate(['nama_stadion' => $item['nama_stadion']], $item);
        }
    }
}

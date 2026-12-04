<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Master Data Seeders
            UserSeeder::class,
            WasitSeeder::class,

            // Transaction Seeders (Berbasis Surat Penugasan Manual)
            SuratTugasSeeder::class,
            MatchSummarySeeder::class,
            LaporanKhususSeeder::class,
        ]);
    }
}

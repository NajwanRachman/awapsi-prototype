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
            KompetisiSeeder::class,
            StadionSeeder::class,
            TimSeeder::class,
            PertandinganSeeder::class,

            // Transaction Seeders
            SuratTugasSeeder::class,
            MatchSummarySeeder::class,
            LaporanKhususSeeder::class,
        ]);
    }
}

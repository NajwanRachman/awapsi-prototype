<?php

namespace Database\Seeders;

use App\Models\LaporanKhusus;
use App\Models\Penugasan;
use App\Models\Pertandingan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LaporanKhususSeeder extends Seeder
{
    public function run(): void
    {
        $wasit2 = User::where('email', 'wasit2@awapsi.test')->first();
        $manager = User::where('email', 'manager@awapsi.test')->first();
        $pertandinganList = Pertandingan::orderBy('id')->get();

        $penugasan2 = Penugasan::where('pertandingan_id', $pertandinganList[1]->id)
            ->where('peran_wasit', 'Wasit Utama')->first();

        LaporanKhusus::updateOrCreate(
            ['pertandingan_id' => $pertandinganList[1]->id, 'jenis_kejadian' => 'Kericuhan Suporter'],
            [
                'user_id' => $wasit2->id,
                'penugasan_id' => $penugasan2?->id,
                'tanggal_laporan' => now()->subDays(6)->toDateString(),
                'kronologi' => 'Pada menit ke-82 terjadi pelemparan botol air mineral dari tribun timur setelah keputusan pelanggaran di dekat kotak penalti. Pertandingan dihentikan sementara selama 5 menit.',
                'tindakan' => 'Wasit utama menghentikan pertandingan sementara, berkoordinasi dengan panitia pelaksana dan aparat keamanan untuk mensterilkan area pinggir lapangan sebelum melanjutkan laga.',
                'status_laporan' => 'Ditinjau',
            ]
        );

        LaporanKhusus::updateOrCreate(
            ['pertandingan_id' => $pertandinganList[2]->id, 'jenis_kejadian' => 'Protes Keras Ofisial Tim'],
            [
                'user_id' => $manager->id,
                'penugasan_id' => null,
                'tanggal_laporan' => now()->subDays(3)->toDateString(),
                'kronologi' => 'Setelah peluit akhir dibunyikan, salah satu ofisial tim tamu memasuki lapangan tanpa izin dan melontarkan protes keras kepada asisten wasit 1.',
                'tindakan' => 'Petugas keamanan mengawal perangkat pertandingan menuju ruang ganti dan kejadian dicatat untuk diteruskan ke Komisi Disiplin Askab.',
                'status_laporan' => 'Dilaporkan',
            ]
        );
    }
}

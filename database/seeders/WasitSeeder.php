<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wasit;
use Illuminate\Database\Seeder;

class WasitSeeder extends Seeder
{
    public function run(): void
    {
        $kecamatan = [
            1 => ['C1', 'Soreang', '081220001001', '1988-03-14', 'tersedia', null],
            2 => ['C1', 'Baleendah', '081220001002', '1989-07-22', 'tersedia', null],
            3 => ['C2', 'Banjaran', '081220001003', '1991-01-10', 'tersedia', null],
            4 => ['C2', 'Ciparay', '081220001004', '1992-05-19', 'tersedia', null],
            5 => ['C2', 'Majalaya', '081220001005', '1993-09-08', 'tersedia', null],
            6 => ['C3', 'Rancaekek', '081220001006', '1995-11-25', 'tersedia', null],
            7 => ['C3', 'Dayeuhkolot', '081220001007', '1996-02-17', 'tersedia', null],
            8 => ['C3', 'Cileunyi', '081220001008', '1994-06-30', 'tersedia', null],
            9 => ['C2', 'Katapang', '081220001009', '1990-08-12', 'berhalangan', 'Sedang mengikuti penyegaran wasit tingkat provinsi'],
            10 => ['C3', 'Bojongsoang', '081220001010', '1997-12-03', 'berhalangan', 'Izin keluarga / tugas dinas luar kota'],
        ];

        for ($i = 1; $i <= 10; $i++) {
            $user = User::where('email', "wasit{$i}@awapsi.test")->first();
            if (! $user) {
                continue;
            }

            [$jenjang, $daerah, $telp, $tglLahir, $status, $catatan] = $kecamatan[$i];

            Wasit::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nomor_lisensi' => sprintf('AWAPSI-KBD-%s-%03d', $jenjang, $i),
                    'jenjang' => $jenjang,
                    'no_telepon' => $telp,
                    'alamat' => "Jl. Raya {$daerah} No. " . (10 + $i) . ", Kabupaten Bandung",
                    'tanggal_lahir' => $tglLahir,
                    'status_ketersediaan' => $status,
                    'catatan_ketersediaan' => $catatan,
                ]
            );
        }
    }
}

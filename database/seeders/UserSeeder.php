<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        User::updateOrCreate(
            ['email' => 'ketua@awapsi.test'],
            [
                'name' => 'Angga Nugraha',
                'password' => $password,
                'role' => 'ketua',
                'status_akun' => 'aktif',
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@awapsi.test'],
            [
                'name' => 'Rizky Pratama Nugraha',
                'password' => $password,
                'role' => 'manager',
                'status_akun' => 'aktif',
            ]
        );

        $namaWasit = [
            1 => 'Ahmad Fauzi Ramadhan',
            2 => 'Budi Santoso Wijaya',
            3 => 'Candra Kusuma Putra',
            4 => 'Dani Hermawan',
            5 => 'Eko Prasetyo',
            6 => 'Fajar Maulana',
            7 => 'Gilang Permana',
            8 => 'Hendra Gunawan',
            9 => 'Irfan Hakim',
            10 => 'Joko Susilo',
        ];

        foreach ($namaWasit as $i => $nama) {
            User::updateOrCreate(
                ['email' => "wasit{$i}@awapsi.test"],
                [
                    'name' => $nama,
                    'password' => $password,
                    'role' => 'wasit',
                    'status_akun' => 'aktif',
                ]
            );
        }
    }
}

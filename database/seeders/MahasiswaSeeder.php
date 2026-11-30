<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $datas = [
            [
                'nama' => 'Ahnaf Fathi',
                'nim' => '13242520046',
                'prodi' => 'Teknologi Informasi',
                'email' => 'ahnaffathip@gmail.com',
                'nohp' => '82345321678',
                'foto' => 'foto.png',
            ],
            [
                'nama' => 'Budi Santoso',
                'nim' => '230002',
                'prodi' => 'Sistem Informasi',
                'email' => 'budi@gmail.com',
                'nohp' => '81234567891',
                'foto' => 'budi.jpg',
            ],
            [
                'nama' => 'Ahmad',
                'nim' => '230003',
                'prodi' => 'Manajemen',
                'email' => 'Ahmad@gmail.com',
                'nohp' => '83123234345',
                'foto' => 'Ahmad.jpg',
            ],
        ];

        foreach ($datas as $data) {
            DB::table('mahasiswas')->updateOrInsert(
                ['nim' => $data['nim']],
                $data
            );
        }
    }
}

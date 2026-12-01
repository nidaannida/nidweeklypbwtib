<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
            [
                'nama' => 'Annida',
                'nim' => '13242520044',
                'prodi' => 'Teknologi Informasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ghalih',
                'nim' => '13242520045',
                'prodi' => 'Teknologi Informasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ahsan',
                'nim' => '13242520046',
                'prodi' => 'Teknologi Informasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

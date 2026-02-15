<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('matakuliah')->insert([
            [
                'kode_mk'   => 'TI101',
                'nama_mk'   => 'Pengantar Teknologi Informasi',
                'sks'       => 2,
                'semester'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk'   => 'TI102',
                'nama_mk'   => 'Algoritma dan Pemrograman',
                'sks'       => 3,
                'semester'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk'   => 'TI201',
                'nama_mk'   => 'Struktur Data',
                'sks'       => 3,
                'semester'  => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk'   => 'TI202',
                'nama_mk'   => 'Basis Data',
                'sks'       => 3,
                'semester'  => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk'   => 'TI301',
                'nama_mk'   => 'Pemrograman Web',
                'sks'       => 3,
                'semester'  => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk'   => 'TI302',
                'nama_mk'   => 'Rekayasa Perangkat Lunak',
                'sks'       => 3,
                'semester'  => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk'   => 'TI401',
                'nama_mk'   => 'Jaringan Komputer',
                'sks'       => 3,
                'semester'  => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk'   => 'TI402',
                'nama_mk'   => 'Kecerdasan Buatan',
                'sks'       => 3,
                'semester'  => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}

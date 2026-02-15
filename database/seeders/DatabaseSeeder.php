<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Golongan;
use App\Models\Jadwal_akademik;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\Pengampu;
use App\Models\Presensi_akademik;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(MatakuliahSeeder::class);

        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        $userDosen = User::create([
            'name' => 'Budi Santoso',
            'email' => 'dosen@mail.com',
            'password' => Hash::make('123456'),
            'role' => 'dosen'
        ]);

        $userMhs = User::create([
            'name' => 'Andi Wijaya',
            'email' => 'mhs@mail.com',
            'password' => Hash::make('123456'),
            'role' => 'mahasiswa'
        ]);

        /*
        |--------------------------------------------------------------------------
        | GOLONGAN
        |--------------------------------------------------------------------------
        */

        $golA = Golongan::create([
            'nama_gol' => 'A'
        ]);

        /*
        |--------------------------------------------------------------------------
        | RUANGAN
        |--------------------------------------------------------------------------
        */

        $ruang1 = Ruangan::create([
            'nama_ruang' => 'Lab 1'
        ]);

        /*
        |--------------------------------------------------------------------------
        | DOSEN
        |--------------------------------------------------------------------------
        */

        $dosen = Dosen::create([
            'nip' => '98768001',
            'nama_dosen' => 'Budi Santoso',
            'alamat' => 'Jember',
            'no_telp' => '08123456789',
            'user_id' => $userDosen->id
        ]);

        /*
        |--------------------------------------------------------------------------
        | MAHASISWA
        |--------------------------------------------------------------------------
        */

        $mahasiswa = Mahasiswa::create([
            'nim' => 'M001',
            'Nama' => 'Andi Wijaya',
            'Alamat' => 'Jember',
            'NoHp' => '08122222222',
            'Semester' => 1,
            'user_id' => $userMhs->id,
            'id_gol' => $golA->id_gol
        ]);

        /*
        |--------------------------------------------------------------------------
        | MATA KULIAH
        |--------------------------------------------------------------------------
        */

        $mk1 = Matakuliah::create([
            'kode_mk' => 'TIK001',
            'nama_mk' => 'Pemrograman Web',
            'sks' => 3,
            'semester' => 1
        ]);

        /*
        |--------------------------------------------------------------------------
        | PENGAMPU
        |--------------------------------------------------------------------------
        */

        Pengampu::create([
            'nip' => $dosen->nip,
            'kode_mk' => $mk1->kode_mk
        ]);

        /*
        |--------------------------------------------------------------------------
        | JADWAL AKADEMIK
        |--------------------------------------------------------------------------
        */

        Jadwal_akademik::create([
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'kode_mk' => $mk1->kode_mk,
            'id_ruang' => $ruang1->id_ruang,
            'id_gol' => $golA->id_gol,
            'nip' => $dosen->nip
        ]);

        /*
        |--------------------------------------------------------------------------
        | KRS
        |--------------------------------------------------------------------------
        */

        Krs::create([
            'nim' => $mahasiswa->nim,
            'kode_mk' => $mk1->kode_mk
        ]);

        /*
        |--------------------------------------------------------------------------
        | PRESENSI AKADEMIK
        |--------------------------------------------------------------------------
        */

        Presensi_akademik::create([
            'hari' => 'Senin',
            'tanggal' => now()->toDateString(),
            'status' => 'Hadir',
            'nim' => $mahasiswa->nim,
            'kode_mk' => $mk1->kode_mk,
            'nip' => $dosen->nip,
            'keterangan' => null,
            'bukti' => null
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal_akademik extends Model
{
    protected $table = 'jadwal_akademik';
    protected $fillable = [
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kode_mk',
        'id_ruang',
        'id_gol',
        'nip'
    ];
    // relasi dengan matakuliah
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class, 'kode_mk', 'kode_mk');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'id_ruang', 'id_ruang');
    }

    public function golongan()
    {
        return $this->belongsTo(Golongan::class, 'id_gol', 'id_gol');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip', 'nip');
    }
}

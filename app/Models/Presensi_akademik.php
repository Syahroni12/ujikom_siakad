<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi_akademik extends Model
{
    protected $table = 'presensi_akademik';
    protected $fillable = [
        'nim',
        'kode_mk',
        'tanggal',
        'status',
        'hari',
        'keterangan',
        "nip",
        'bukti',

    ];

    // relasi dengan mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }

    // relasi dengan matakuliah
    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class, 'kode_mk', 'kode_mk');
    }

    // relasi dengan dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'nip', 'nip');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = "matakuliah";
    protected $primaryKey = 'kode_mk';
    public $incrementing = false;   // <- penting
    protected $keyType = 'string';


    protected $fillable = [
        "kode_mk",
        "nama_mk",
        "sks",
        "semester",
    ];

    public function pengampu()
    {
        return $this->hasMany(Pengampu::class, 'kode_mk', 'kode_mk');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal_akademik::class, 'kode_mk', 'kode_mk');
    }
}

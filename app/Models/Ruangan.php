<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';
    protected $primaryKey = 'id_ruang';
    protected $guarded = ['id_ruang'];


    // Define relationship with JadwalKuliah model
    public function jadwalKuliahs()
    {
        return $this->hasMany(Jadwal_akademik::class, 'id_ruang', 'id_ruang');
    }
}

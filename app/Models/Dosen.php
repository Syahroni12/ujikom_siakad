<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'nip';
    public $incrementing = false;   // <- penting
    protected $keyType = 'string';
    protected $fillable = [
        'nip',
        'nama_dosen',
        'alamat',
        'no_telp',
        'user_id',
    ];

    // relasi dengan user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // relasi dengan pengampu
    public function pengampu()
    {
        return $this->hasMany(Pengampu::class, 'nip', 'nip');
    }

    // relasi dengan jadwal akademik
    public function jadwal()
    {
        return $this->hasMany(Jadwal_akademik::class, 'nip', 'nip');
    }
}

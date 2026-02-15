<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim';
    // protected $guarded = ['nim'];

    public $incrementing = false;   // <- penting
    protected $keyType = 'string';
    protected $fillable = [
        'nim',
        'Nama',
        'Alamat',
        'NoHp',
        'Semester',
        'email',
        'id_gol',
        'user_id',
    ];

    // relasi dengan golongan
    public function golongan()
    {
        return $this->belongsTo(Golongan::class, 'id_gol', 'id_gol');
    }
    // relasi dengan user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function krs()
    {
        return $this->hasMany(Krs::class, 'nim', 'nim');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'npm',
        'nama',
        'email',
        'no_hp',
        'alamat',
    ];

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }
}
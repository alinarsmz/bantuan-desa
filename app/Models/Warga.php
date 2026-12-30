<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    protected $fillable = ['nik', 'nama', 'rt_rw', 'dusun', 'desa'];
    
    public function riwayatBantuan()
    {
        return $this->hasMany(RiwayatBantuan::class);
    }
}
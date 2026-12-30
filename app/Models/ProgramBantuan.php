<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramBantuan extends Model
{
    protected $fillable = ['nama_program', 'tahap', 'tahun'];
    
    public function riwayatBantuan()
    {
        return $this->hasMany(RiwayatBantuan::class);
    }
}
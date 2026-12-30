<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatBantuan extends Model
{
    protected $fillable = ['warga_id', 'program_bantuan_id', 'status', 'tanggal_penerimaan'];
    
    protected $casts = [
        'tanggal_penerimaan' => 'date',
    ];
    
    public function warga()
    {
        return $this->belongsTo(Warga::class);
    }
    
    public function programBantuan()
    {
        return $this->belongsTo(ProgramBantuan::class);
    }
}
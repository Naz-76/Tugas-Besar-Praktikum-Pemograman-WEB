<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penimbangan extends Model
{
    protected $table = 'penimbangans';
    
    protected $fillable = [
        'balita_id',
        'tgl_timbang',
        'berat_badan',
        'tinggi_badan',
        'keterangan',
    ];

    public function balita(){
        return $this->belongsTo(Balita::class);
    }
}

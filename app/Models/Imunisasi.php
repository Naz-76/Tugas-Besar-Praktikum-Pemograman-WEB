<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imunisasi extends Model
{
    protected $fillable = ['balita_id', 'vaksin_id', 'tgl_imunisasi', 'dosis_ke', 'keterangan'];

    public function balita() {
        return $this->belongsTo(Balita::class);
    }

    public function vaksin() {
        return $this->belongsTo(Vaksin::class);
    }
}

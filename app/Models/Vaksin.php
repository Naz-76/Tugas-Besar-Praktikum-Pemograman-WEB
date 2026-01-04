<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vaksin extends Model
{
    protected $table = 'vaksins';
    
    protected $fillable = [
        'nama_vaksin',
        'stok',
    ];

    // app/Models/Vaksin.php
    public static function getTotalStokVaksin()
    {
        return self::sum('stok');
    }

    public function imunisasi()
    {
        // Artinya: Satu jenis vaksin bisa tercatat di banyak data imunisasi
        return $this->hasMany(Imunisasi::class, 'vaksin_id');
    }

    use SoftDeletes;
    
}

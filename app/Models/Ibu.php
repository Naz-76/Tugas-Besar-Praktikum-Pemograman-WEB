<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ibu extends Model
{
    protected $table = 'ibus';
    
    protected $fillable = [
        'user_id',
        'nik_ibu',
        'nama_ibu',
        'no_hp',
        'alamat',
    ];

    public function balitas(){
        return $this->hasMany(Balita::class);
    }
    public static function getTotalIbu()
    {
        return self::count();
    }
}

<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;


class Balita extends Model
{   
    protected $table = 'balitas';
    
    protected $fillable = [
        'user_id',
        'nik_balita',
        'tempat_lahir',
        'nama_balita',
        'tgl_lahir',
        'jenis_kelamin',
        'foto_anak',
    ];

    public function ibu()
    {
        // Pastikan 'user_id' adalah nama kolom di tabel balitas yang menyimpan ID Ibu
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pemeriksaans(){
        return $this->hasMany(Pemeriksaan::class);
        }
    
    public function getUsiaAttribute()
    {
        $tgl_lahir = \Carbon\Carbon::parse($this->attributes['tgl_lahir'])->startOfDay();
        $sekarang = \Carbon\Carbon::now()->startOfDay();

        // Hitung total selisih bulan secara bulat (Integer)
        // diffInMonths secara default mengembalikan angka bulat di versi Laravel baru
        $totalBulan = (int) $tgl_lahir->diffInMonths($sekarang);

        // Hitung tahun dan sisa bulan
        $tahun = floor($totalBulan / 12);
        $bulan = $totalBulan % 12;

        if ($tahun > 0) {
            return $tahun . " Tahun " . $bulan . " Bulan";
        } else {
            return $bulan . " Bulan";
        }
    }

    // app/Models/Balita.php
    public static function getTotalBalita()
    {
        return self::count();
    }

    // Tambahan: Hitung Balita Laki-laki saja
    public static function getTotalLaki()
    {
        return self::where('jenis_kelamin', 'L')->count();
    }
    // Tambahan: Hitung Balita Perempuan saja
    public static function getTotalPerempuan()
    {
        return self::where('jenis_kelamin', 'P')->count();    
    }

    public function penimbanganTerakhir()
    {
        return $this->hasOne(Penimbangan::class)->latestOfMany();
    }

        public function penimbangan() {
        return $this->hasMany(Penimbangan::class, 'balita_id')->orderBy('tgl_timbang', 'desc');
    }

    public function imunisasi() {
        return $this->hasMany(Imunisasi::class, 'balita_id')->orderBy('tgl_imunisasi', 'desc');
    }

    
}

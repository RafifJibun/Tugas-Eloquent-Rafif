<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan'; // ← TAMBAHIN DI SINI

    // Hanya kolom nama dan posisi yang diizinkan untuk diisi
    protected $fillable = ['nama', 'posisi'];

     public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

}
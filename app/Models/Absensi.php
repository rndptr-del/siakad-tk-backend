<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'mapel_id',
        'tanggal',
        'status', // hadir, izin, sakit, alpa
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}

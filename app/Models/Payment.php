<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'order_id',
        'amount',
        'status'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}

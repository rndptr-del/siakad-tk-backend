<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin, guru, orangtua
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi ke Guru (jika role = guru)
    public function guru()
    {
        return $this->hasOne(Guru::class);
    }

    // Relasi ke Siswa (jika role = orangtua)
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'wali_id');
    }
}

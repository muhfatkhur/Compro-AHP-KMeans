<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pelanggan extends Authenticatable
{
    use Notifiable;

    protected $table = 'pelanggan';
    
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_lengkap',
        'no_wa',
        'password',
        'usia',
        'jenis_kelamin'
    ];

    protected $hidden = [
        'password',
    ];
}
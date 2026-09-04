<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $fillable = [
        'pelanggan_id',
        'kode_tiket',
        'judul_kendala',
        'pesan_pelanggan',
        'gambar_kendala',
        'balasan_admin',
        'status'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'id');
    }
}
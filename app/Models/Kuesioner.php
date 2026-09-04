<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuesioner extends Model
{
    protected $table = 'kuesioner';

    protected $fillable = [
        'pelanggan_id',
        'frekuensi_servis',
        'rata_pengeluaran',
        'skor_kepuasan',
        'sumber_informasi',
        'jenis_layanan_favorit'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    
    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'deskripsi',
        'kapasitas',
        'daya',
        'material',
        'ukuran_roll',
        'dimensi',
        'harga',
        'gambar'
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
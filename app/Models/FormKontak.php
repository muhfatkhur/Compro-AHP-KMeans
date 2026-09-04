<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormKontak extends Model
{
    use HasFactory;

    protected $table = 'form_kontak';
    protected $primaryKey = 'id_kontak';
    public $timestamps = false;
    protected $fillable = ['pelanggan_id_pelanggan', 'pesan', 'tanggal_kirim', 'sumber_pengunjung'];
}
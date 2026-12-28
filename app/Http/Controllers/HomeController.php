<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\FormKontak;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function beranda(): View
    {
        $dataLayanan = Layanan::orderBy('id', 'desc')->get();
        $dataProduk = Penjualan::with('kategori')->orderBy('id', 'desc')->get();
        $dataKategori = Kategori::orderBy('nama_kategori', 'asc')->get();
        return view('beranda', compact('dataLayanan', 'dataProduk', 'dataKategori'));
    }

    public function layanan(): View
    {
        $dataLayanan = Layanan::orderBy('id', 'desc')->get();
        return view('layanan', compact('dataLayanan'));
    }

    public function produk(): View
    {
        $dataProduk = Penjualan::with('kategori')->orderBy('id', 'desc')->get();
        $dataKategori = Kategori::orderBy('nama_kategori', 'asc')->get();
        
        return view('produk', compact('dataProduk', 'dataKategori'));
    }

    public function tentang(): View
    {
        return view('tentang');
    }

    public function kontak(): View
    {
        return view('kontak');
    }

    public function simpanKontak(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'keluhan' => 'required|string'
        ]);

        $pelanggan = Pelanggan::firstOrCreate(
            ['kontak' => $request->no_wa],
            ['nama' => $request->nama]
        );

        FormKontak::create([
            'pelanggan_id_pelanggan' => $pelanggan->id_pelanggan,
            'pesan' => $request->keluhan,
            'tanggal_kirim' => now()->toDateString(),
            'sumber_pengunjung' => 'Website'
        ]);

        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim! Tim mekanik kami akan segera menghubungi nomor WhatsApp Anda.');
    }

    public function simpanKuisioner(Request $request)
    {
        $request->validate([
            'no_wa' => 'required|string|max:20',
            'sumber_info' => 'required|string',
            'skor_x' => 'required|integer|min:1|max:4',
            'skor_y' => 'required|integer|min:1|max:4'
        ]);

        $cekPelanggan = DB::table('pelanggan')->where('kontak', $request->no_wa)->exists();
        $status = $cekPelanggan ? 'Pelanggan Lama' : 'Prospek Baru';

        DB::table('kuisioner')->insert([
            'no_wa' => $request->no_wa,
            'sumber_info' => $request->sumber_info,
            'skor_x' => $request->skor_x,
            'skor_y' => $request->skor_y,
            'status_pengunjung' => $status,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Terima kasih atas partisipasi Anda dalam mengisi kuisioner.');
    }
}
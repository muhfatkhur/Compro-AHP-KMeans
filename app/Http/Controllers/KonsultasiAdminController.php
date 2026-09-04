<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KonsultasiAdminController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $query = Konsultasi::with('pelanggan');

        if ($request->has('cari') && $request->cari != '') {
            $keyword = $request->cari;
            $query->where('pesan_pelanggan', 'like', "%{$keyword}%")
                  ->orWhere('judul_kendala', 'like', "%{$keyword}%")
                  ->orWhereHas('pelanggan', function($q) use ($keyword) {
                      $q->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('no_wa', 'like', "%{$keyword}%");
                  });
        }

        $dataKonsultasi = $query->orderBy('created_at', 'desc')->get();

        return view('admin.konsultasi', compact('dataKonsultasi'));
    }

    public function balas(Request $request, $id)
    {
        $request->validate([
            'balasan_admin' => 'required|string',
        ]);

        $tiket = Konsultasi::findOrFail($id);
        $tiket->balasan_admin = $request->balasan_admin;
        
        $tiket->status = 'selesai'; 
        
        $tiket->save();

        return redirect()->back()->with('success', 'Balasan  berhasil dikirim ');
    }

    public function destroy($id)
    {
        Konsultasi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data konsultasi berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\Kuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(): View
    {
        $pelangganId = Auth::guard('pelanggan')->id();
        
        $dataKonsultasi = Konsultasi::where('pelanggan_id', $pelangganId)
                                    ->orderBy('created_at', 'desc')
                                    ->get();

        $totalTiket = $dataKonsultasi->count();
        $tiketPending = $dataKonsultasi->whereIn('status', ['pending', 'dibalas'])->count();
        $tiketSelesai = $dataKonsultasi->where('status', 'selesai')->count();
        
        $wajibSurvei = false;
        
        $tiketSelesaiTerakhir = $dataKonsultasi->where('status', 'selesai')->sortByDesc('updated_at')->first();
        
        if ($tiketSelesaiTerakhir) {
            $kuesioner = Kuesioner::where('pelanggan_id', $pelangganId)->first();
            
            if (!$kuesioner) {
                $wajibSurvei = true;
            } else {
                if ($tiketSelesaiTerakhir->updated_at > $kuesioner->updated_at) {
                    $wajibSurvei = true;
                }
            }
        }

        return view('kustomer.dashboard', compact('dataKonsultasi', 'totalTiket', 'tiketPending', 'tiketSelesai', 'wajibSurvei'));
    }

    public function konsultasi(): View
    {
        $pelangganId = Auth::guard('pelanggan')->id();
        
        $dataKonsultasi = Konsultasi::where('pelanggan_id', $pelangganId)
                                    ->orderBy('created_at', 'desc')
                                    ->get();
        
        $wajibSurvei = false;
        
        $tiketSelesaiTerakhir = $dataKonsultasi->where('status', 'selesai')->sortByDesc('updated_at')->first();
        
        if ($tiketSelesaiTerakhir) {
            $kuesioner = Kuesioner::where('pelanggan_id', $pelangganId)->first();
            
            if (!$kuesioner) {
                $wajibSurvei = true;
            } else {
                if ($tiketSelesaiTerakhir->updated_at > $kuesioner->updated_at) {
                    $wajibSurvei = true;
                }
            }
        }

        return view('konsultasi', compact('dataKonsultasi', 'wajibSurvei'));
    }

    public function simpanKonsultasi(Request $request)
    {
        $request->validate([
            'judul_kendala' => 'required|string|max:255',
            'pesan_pelanggan' => 'required|string',
            'gambar_kendala' => 'nullable|image|mimes:jpeg,png,jpg|max:5120'
        ]);

        $imagePath = null;
        if ($request->hasFile('gambar_kendala')) {
            $imagePath = $request->file('gambar_kendala')->store('konsultasi', 'public');
        }

        Konsultasi::create([
            'pelanggan_id' => Auth::guard('pelanggan')->id(),
            'kode_tiket' => 'TKT-' . strtoupper(substr(uniqid(), -6)),
            'judul_kendala' => $request->judul_kendala,
            'pesan_pelanggan' => $request->pesan_pelanggan,
            'gambar_kendala' => $imagePath,
            'status' => 'pending'
        ]);

        return redirect()->route('customer.konsultasi')->with('success', 'Konsultasi berhasil dibuat! Tim kami akan segera meninjau kendala Anda.');
    }

    public function simpanSurvei(Request $request)
    {
        $request->validate([
            'frekuensi_servis' => 'required|integer',
            'rata_pengeluaran' => 'required|integer',
            'skor_kepuasan' => 'required|integer',
            'sumber_informasi' => 'required|string',
            'jenis_layanan_favorit' => 'required|string'
        ]);

        Kuesioner::updateOrCreate(
            ['pelanggan_id' => Auth::guard('pelanggan')->id()],
            [
                'frekuensi_servis' => $request->frekuensi_servis,
                'rata_pengeluaran' => $request->rata_pengeluaran,
                'skor_kepuasan' => $request->skor_kepuasan,
                'sumber_informasi' => $request->sumber_informasi,
                'jenis_layanan_favorit' => $request->jenis_layanan_favorit
            ]
        );

        return redirect()->back()->with('success', 'Terima kasih! Data survei kepuasan Anda berhasil diperbarui.');
    }
}
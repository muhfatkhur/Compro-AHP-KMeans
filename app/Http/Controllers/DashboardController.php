<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Konsultasi;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $totalPelanggan = DB::table('pelanggan')->count();
        $pelangganBaru = DB::table('pelanggan')
            ->whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)
            ->count();

        // [DINONAKTIFKAN] Modul Kuesioner, Sumber Info (dari Kuesioner), K-Means, dan AHP dihilangkan
        // $totalKuesioner = DB::table('kuesioner')->count();
        // $kuesionerBaru = DB::table('kuesioner')
        //     ->whereMonth('created_at', $bulanIni)
        //     ->whereYear('created_at', $tahunIni)
        //     ->count();
        // $kuesionerBelumDiproses = 0;
        // $sumberData = DB::table('kuesioner')
        //         ->select('sumber_informasi', DB::raw('count(*) as total'))
        //         ->groupBy('sumber_informasi')
        //         ->get();
        // $labelSumber = $sumberData->pluck('sumber_informasi')->toArray();
        // $dataSumber = $sumberData->pluck('total')->toArray();
        // $kuesionerBulanMentah = DB::table('kuesioner')
        //     ->select(DB::raw('MONTH(created_at) as bulan'), DB::raw('count(*) as total'))
        //     ->whereYear('created_at', $tahunIni)
        //     ->groupBy('bulan')
        //     ->get();
        // $dataKuesionerBulanan = array_fill(0, 12, 0);
        // foreach ($kuesionerBulanMentah as $kb) {
        //     if ($kb->bulan >= 1 && $kb->bulan <= 12) {
        //         $dataKuesionerBulanan[$kb->bulan - 1] = $kb->total;
        //     }
        // }
        $totalKuesioner = 0;
        $kuesionerBaru = 0;
        $kuesionerBelumDiproses = 0;
        $labelSumber = [];
        $dataSumber = [];
        $dataKuesionerBulanan = array_fill(0, 12, 0);

        $pelangganBulanMentah = DB::table('pelanggan')
            ->select(DB::raw('MONTH(created_at) as bulan'), DB::raw('count(*) as total'))
            ->whereYear('created_at', $tahunIni)
            ->groupBy('bulan')
            ->get();

        $dataPelangganBulanan = array_fill(0, 12, 0);
        foreach ($pelangganBulanMentah as $pb) {
            if ($pb->bulan >= 1 && $pb->bulan <= 12) {
                $dataPelangganBulanan[$pb->bulan - 1] = $pb->total;
            }
        }

        $totalProduk = DB::table('penjualan')->count();

        $tiketMasuk = Konsultasi::count();
        $tiketPending = Konsultasi::where('status', 'pending')->count();
        $tiketSelesai = Konsultasi::where('status', 'selesai')->count();

        $pesanTerbaru = DB::table('kontak')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'pelangganBaru',
            'totalKuesioner',
            'kuesionerBaru',
            'kuesionerBelumDiproses',
            'totalProduk',
            'tiketMasuk',
            'tiketPending',
            'tiketSelesai',
            'pesanTerbaru',
            'labelSumber',
            'dataSumber',
            'dataKuesionerBulanan',
            'dataPelangganBulanan'
        ));
    }
}
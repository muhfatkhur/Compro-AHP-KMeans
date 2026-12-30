<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Konsultasi;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $range = (int) $request->query('range', 30);
        if (!in_array($range, [7, 30], true)) {
            $range = 30;
        }

        $startDate = Carbon::now()->subDays($range - 1)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // [DINONAKTIFKAN] Modul Kuesioner, K-Means, dan AHP dihilangkan
        $totalPelanggan = DB::table('pelanggan')->count();
        $totalProduk = DB::table('penjualan')->count();
        $totalLayanan = DB::table('layanan')->count();
        $totalPesan = Schema::hasTable('kontak') ? DB::table('kontak')->count() : 0;

        $tiketMasuk = Konsultasi::count();
        $tiketPending = Konsultasi::where('status', 'pending')->count();
        $tiketSelesai = Konsultasi::where('status', 'selesai')->count();

        $pesanTerbaru = Schema::hasTable('kontak')
            ? DB::table('kontak')->orderBy('id', 'desc')->limit(5)->get()
            : collect([]);

        $analyticsReady = Schema::hasTable('analytics_events');
        $kunjunganTotal = 0;
        $pengunjungUnik = 0;
        $klikWaTotal = 0;
        $chartLabels = [];
        $chartViews = [];
        $chartWa = [];
        $topWaLabels = collect([]);
        $topReferrers = collect([]);

        for ($i = $range - 1; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $key = $day->format('Y-m-d');
            $chartLabels[$key] = $range === 7 ? $day->format('d M') : $day->format('d/m');
            $chartViews[$key] = 0;
            $chartWa[$key] = 0;
        }

        if ($analyticsReady) {
            $daily = DB::table('analytics_events')
                ->select(
                    DB::raw('DATE(created_at) as tgl'),
                    'event_type',
                    DB::raw('COUNT(*) as total')
                )
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('tgl', 'event_type')
                ->get();

            foreach ($daily as $row) {
                $tgl = (string) $row->tgl;
                if (!array_key_exists($tgl, $chartLabels)) {
                    continue;
                }
                if ($row->event_type === 'page_view') {
                    $chartViews[$tgl] = (int) $row->total;
                    $kunjunganTotal += (int) $row->total;
                } elseif ($row->event_type === 'wa_click') {
                    $chartWa[$tgl] = (int) $row->total;
                    $klikWaTotal += (int) $row->total;
                }
            }

            $pengunjungUnik = (int) DB::table('analytics_events')
                ->where('event_type', 'page_view')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereNotNull('visitor_hash')
                ->distinct()
                ->count('visitor_hash');

            $topWaLabels = DB::table('analytics_events')
                ->select('label', DB::raw('COUNT(*) as total'))
                ->where('event_type', 'wa_click')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereNotNull('label')
                ->groupBy('label')
                ->orderByDesc('total')
                ->limit(5)
                ->get();

            $topReferrers = DB::table('analytics_events')
                ->select(
                    DB::raw("COALESCE(NULLIF(referrer_host, ''), 'Langsung') as source"),
                    DB::raw('COUNT(*) as total')
                )
                ->where('event_type', 'page_view')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('source')
                ->orderByDesc('total')
                ->limit(4)
                ->get();
        }

        $chartLabels = array_values($chartLabels);
        $chartViews = array_values($chartViews);
        $chartWa = array_values($chartWa);

        $conversionRate = $kunjunganTotal > 0
            ? round(($klikWaTotal / $kunjunganTotal) * 100, 1)
            : 0;

        return view('admin.dashboard', compact(
            'range',
            'analyticsReady',
            'kunjunganTotal',
            'pengunjungUnik',
            'klikWaTotal',
            'conversionRate',
            'totalPesan',
            'totalProduk',
            'totalLayanan',
            'totalPelanggan',
            'tiketMasuk',
            'tiketPending',
            'tiketSelesai',
            'pesanTerbaru',
            'chartLabels',
            'chartViews',
            'chartWa',
            'topWaLabels',
            'topReferrers'
        ));
    }
}

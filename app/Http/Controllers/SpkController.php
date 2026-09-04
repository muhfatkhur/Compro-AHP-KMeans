<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SpkController extends Controller
{
    public function kmeans()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $dataKuesioner = DB::table('kuesioner')
            ->leftJoin('pelanggan', 'kuesioner.pelanggan_id', '=', 'pelanggan.id')
            ->select('kuesioner.*', 'pelanggan.nama_lengkap', 'pelanggan.no_wa')
            ->orderBy('kuesioner.id', 'desc')
            ->get();

        $clusterCounts = [
            'Sultan' => $dataKuesioner->where('cluster', 'Sultan')->count(),
            'Standar' => $dataKuesioner->where('cluster', 'Standar')->count(),
            'Kritis' => $dataKuesioner->where('cluster', 'Kritis')->count(),
        ];

        return view('admin.kmeans', compact('dataKuesioner', 'clusterCounts'));
    }

    public function hitungKmeans(Request $request)
    {
        $dataset = DB::table('kuesioner')->get();
        $totalData = $dataset->count();

        if ($totalData === 0) {
            return redirect()->route('admin.kmeans')->with('error', 'Tidak ada data untuk diproses.');
        }

        $k = $totalData < 3 ? $totalData : 3;
        $centroids = [];
        $samples = [];

        foreach ($dataset as $row) {
            $samples[$row->id] = [
                'f' => (float)$row->frekuensi_servis,
                'p' => (float)$row->rata_pengeluaran,
                'k' => (float)$row->skor_kepuasan
            ];
        }

        $keys = array_keys($samples);
        for ($i = 0; $i < $k; $i++) {
            $centroids[$i] = $samples[$keys[$i]];
        }

        for ($iter = 0; $iter < 10; $iter++) {
            $clusters = array_fill(0, $k, []);
            $assignments = [];

            foreach ($samples as $id => $attributes) {
                $minDist = INF;
                $bestCluster = 0;

                for ($i = 0; $i < $k; $i++) {
                    $dist = sqrt(
                        pow($attributes['f'] - $centroids[$i]['f'], 2) +
                        pow($attributes['p'] - $centroids[$i]['p'], 2) +
                        pow($attributes['k'] - $centroids[$i]['k'], 2)
                    );

                    if ($dist < $minDist) {
                        $minDist = $dist;
                        $bestCluster = $i;
                    }
                }

                $clusters[$bestCluster][$id] = $attributes;
                $assignments[$id] = $bestCluster;
            }

            foreach ($clusters as $i => $clusterRows) {
                if (empty($clusterRows)) {
                    continue;
                }

                $sumF = 0;
                $sumP = 0;
                $sumK = 0;
                $count = count($clusterRows);

                foreach ($clusterRows as $attributes) {
                    $sumF += $attributes['f'];
                    $sumP += $attributes['p'];
                    $sumK += $attributes['k'];
                }

                $centroids[$i] = [
                    'f' => $sumF / $count,
                    'p' => $sumP / $count,
                    'k' => $sumK / $count
                ];
            }
        }

        $centroidScores = [];
        foreach ($centroids as $index => $centroid) {
            $centroidScores[$index] = $centroid['f'] + $centroid['p'] + $centroid['k'];
        }

        asort($centroidScores);
        $sortedIndices = array_keys($centroidScores);

        $labelMap = [];
        $labelNames = ['Kritis', 'Standar', 'Sultan'];

        if ($totalData == 2) {
            $labelNames = ['Kritis', 'Sultan'];
        } elseif ($totalData == 1) {
            $labelNames = ['Sultan']; 
        }

        foreach ($sortedIndices as $rank => $originalIndex) {
            $labelMap[$originalIndex] = $labelNames[$rank] ?? 'Standar';
        }

        DB::beginTransaction();
        try {
            foreach ($assignments as $id => $clusterNum) {
                $kategori = $labelMap[$clusterNum];
                DB::table('kuesioner')->where('id', $id)->update(['cluster' => $kategori]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.kmeans')->with('error', 'Gagal memproses data: ' . $e->getMessage());
        }

        return redirect()->route('admin.kmeans')->with('success', 'Engine K-Means berhasil dijalankan dan data telah dikelompokkan.');
    }

    public function ahp()
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $dataAhp = DB::table('kuesioner')
            ->leftJoin('pelanggan', 'kuesioner.pelanggan_id', '=', 'pelanggan.id')
            ->select('kuesioner.*', 'pelanggan.nama_lengkap', 'pelanggan.no_wa')
            ->orderBy('kuesioner.skor_ahp', 'desc')
            ->get();

        foreach ($dataAhp as $item) {
            if ($item->skor_ahp >= 3) { 
                $item->status_ahp = 'Kustomer VVIP';
                $item->tindakan = 'Prioritaskan antrian servis mesin. Tawarkan voucher diskon suku cadang eksklusif untuk menjaga loyalitas tinggi.';
                $item->warna = 'emerald';
            } elseif ($item->skor_ahp >= 1.5) { 
                $item->status_ahp = 'Kustomer Reguler';
                $item->tindakan = 'Tawarkan promo bundling servis rutin via WhatsApp untuk menstimulasi peningkatan pengeluaran dan kunjungan.';
                $item->warna = 'indigo';
            } else {
                $item->status_ahp = 'Kustomer Pasif';
                $item->tindakan = 'Kirimkan pesan follow-up kepuasan pelanggan atau diskon khusus comeback agar kustomer aktif kembali.';
                $item->warna = 'rose';
            }
        }

        return view('admin.ahp', compact('dataAhp'));
    }

    public function hitungAhp(Request $request)
    {
        $dataset = DB::table('kuesioner')->get();

        if ($dataset->isEmpty()) {
            return redirect()->route('admin.ahp')->with('error', 'Data alternatif kosong. Komputasi matriks AHP dibatalkan.');
        }

        $bobotPengeluaran = 0.50;
        $bobotKepuasan = 0.30;
        $bobotFrekuensi = 0.20;

        DB::beginTransaction();
        try {
            foreach ($dataset as $data) {
                $nilaiFrekuensi = (float) $data->frekuensi_servis;
                $nilaiPengeluaran = (float) $data->rata_pengeluaran;
                $nilaiKepuasan = (float) $data->skor_kepuasan;

                $skorAkhir = ($nilaiFrekuensi * $bobotFrekuensi) +
                             ($nilaiPengeluaran * $bobotPengeluaran) +
                             ($nilaiKepuasan * $bobotKepuasan);

                DB::table('kuesioner')->where('id', $data->id)->update([
                    'skor_ahp' => $skorAkhir
                ]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.ahp')->with('error', 'Gagal memproses AHP: ' . $e->getMessage());
        }

        return redirect()->route('admin.ahp')->with('success', 'Matriks perbandingan AHP berhasil dihitung dan ranking prioritas diperbarui.');
    }
}
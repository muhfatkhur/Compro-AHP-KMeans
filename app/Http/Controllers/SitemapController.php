<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $baseUrl = rtrim(config('app.url') ?: url('/'), '/');
        if (str_contains($baseUrl, 'localhost') || str_contains($baseUrl, '127.0.0.1')) {
            $baseUrl = rtrim(url('/'), '/');
        }

        $today = now()->toDateString();
        $produkLastMod = $today;
        $layananLastMod = $today;

        try {
            if (Schema::hasTable('penjualan')) {
                $maxP = DB::table('penjualan')->max('updated_at');
                if ($maxP) {
                    $produkLastMod = date('Y-m-d', strtotime((string) $maxP));
                }
            }
            if (Schema::hasTable('layanan')) {
                $maxL = DB::table('layanan')->max('updated_at');
                if ($maxL) {
                    $layananLastMod = date('Y-m-d', strtotime((string) $maxL));
                }
            }
        } catch (\Throwable $e) {
            // Fall back to today's date if DB unavailable
        }

        $urls = [
            ['loc' => $baseUrl . '/', 'lastmod' => max($produkLastMod, $layananLastMod), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => $baseUrl . '/produk', 'lastmod' => $produkLastMod, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/layanan', 'lastmod' => $layananLastMod, 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/tentang-kami', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/kontak', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}


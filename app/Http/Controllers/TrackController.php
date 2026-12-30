<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrackController extends Controller
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|facebookexternalhit|bingpreview|lighthouse|headless|curl|wget|python-requests/i';

    public function store(Request $request): Response
    {
        if (Auth::check()) {
            return response()->noContent();
        }

        $userAgent = (string) $request->userAgent();
        if ($userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent)) {
            return response()->noContent();
        }

        $raw = $request->json()->all();
        if (empty($raw)) {
            $decoded = json_decode($request->getContent(), true);
            $raw = is_array($decoded) ? $decoded : $request->all();
        }

        $eventType = (string) ($raw['event_type'] ?? '');
        if ($eventType !== 'wa_click') {
            return response()->noContent();
        }

        $pagePath = trim((string) ($raw['page_path'] ?? '/'));
        if ($pagePath === '' || !str_starts_with($pagePath, '/')) {
            $pagePath = '/';
        }

        $label = trim((string) ($raw['label'] ?? ''));
        $label = $label !== '' ? mb_substr($label, 0, 160) : 'WhatsApp Umum';

        $visitorHash = hash(
            'sha256',
            date('Y-m-d') . '|' . $request->ip() . '|' . $userAgent . '|' . config('app.key')
        );

        try {
            DB::table('analytics_events')->insert([
                'event_type' => 'wa_click',
                'page_path' => mb_substr($pagePath, 0, 120),
                'label' => $label,
                'referrer_host' => null,
                'visitor_hash' => $visitorHash,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Silently ignore if analytics table has not been migrated yet
        }

        return response()->noContent();
    }
}


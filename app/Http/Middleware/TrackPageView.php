<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|mediapartners|facebookexternalhit|whatsapp|bingpreview|lighthouse|headless|uptime|curl|wget|python-requests/i';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if (
                !$request->isMethod('GET') ||
                $response->getStatusCode() !== 200 ||
                $request->ajax() ||
                $request->expectsJson() ||
                Auth::check()
            ) {
                return $response;
            }

            $userAgent = (string) $request->userAgent();
            if ($userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent)) {
                return $response;
            }

            $path = '/' . ltrim($request->path(), '/');
            if ($path === '//') {
                $path = '/';
            }

            $referrerHost = null;
            $referer = (string) $request->headers->get('referer', '');
            if ($referer !== '') {
                $parsedHost = parse_url($referer, PHP_URL_HOST);
                $currentHost = $request->getHost();
                if ($parsedHost && strcasecmp($parsedHost, $currentHost) !== 0) {
                    $referrerHost = mb_substr(strtolower($parsedHost), 0, 120);
                }
            }

            $visitorHash = hash(
                'sha256',
                date('Y-m-d') . '|' . $request->ip() . '|' . $userAgent . '|' . config('app.key')
            );

            DB::table('analytics_events')->insert([
                'event_type' => 'page_view',
                'page_path' => mb_substr($path, 0, 120),
                'label' => null,
                'referrer_host' => $referrerHost,
                'visitor_hash' => $visitorHash,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Never interrupt public page rendering if analytics table is unavailable
        }

        return $response;
    }
}


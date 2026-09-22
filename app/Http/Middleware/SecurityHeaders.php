<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $isWww = str_starts_with($host, 'www.');
        $cleanHost = $isWww ? substr($host, 4) : $host;
        $isLocal = app()->isLocal() || app()->runningUnitTests() || app()->environment('testing') || in_array($host, ['localhost', '127.0.0.1'], true);
        $isHttp = ! $request->isSecure() && ! $isLocal;

        if ($isWww || $isHttp) {
            $targetUrl = 'https://' . $cleanHost . $request->getRequestUri();
            return redirect()->to($targetUrl, 301);
        }

        $response = $next($request);

        // Add Security Headers
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        $response->headers->set('Content-Security-Policy', "default-src 'self' https: data: blob:; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.googletagmanager.com https://www.google-analytics.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: blob: https:; connect-src 'self' blob: https://www.google-analytics.com https://analytics.google.com https://www.googletagmanager.com; frame-ancestors 'self';");
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), interest-cohort=()');

        return $response;
    }
}

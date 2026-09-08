<?php

namespace App\Http\Controllers\TikTok;

use App\Http\Controllers\Controller;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TikTokMoneyCalculatorController extends Controller
{
    public function calculate(Request $request): JsonResponse
    {
        $username = $this->normalizeUsername((string) $request->input('username', ''));

        if (! $this->isValidUsername($username)) {
            return response()->json([
                'ok' => false,
                'error' => 'invalid_username',
                'message' => 'Username must be 2-24 characters: letters, numbers, . or _',
            ], 422);
        }

        $headers = [
            'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
            'accept-language' => 'en-US,en;q=0.9',
        ];

        $profileUrl = 'https://www.tiktok.com/@'.rawurlencode($username).'?lang=en';

        try {
            [$response] = $this->fetchWithRedirects($profileUrl, $headers, 2);
            $status = $response->status();

            if ($status === 404) {
                return response()->json([
                    'ok' => false,
                    'error' => 'not_found',
                    'message' => 'TikTok username not found.',
                ], 404);
            }

            if ($status === 429 || $status === 403) {
                return response()->json([
                    'ok' => false,
                    'error' => 'blocked',
                    'message' => 'TikTok blocked this request. Please try again later.',
                    'fallback' => 'manual',
                ], 429);
            }

            $html = substr((string) $response->body(), 0, 1_500_000);
            $lower = strtolower($html);
            if (str_contains($lower, 'captcha') || str_contains($lower, 'verify to continue')) {
                return response()->json([
                    'ok' => false,
                    'error' => 'captcha',
                    'message' => 'TikTok requires verification. Please try again later.',
                    'fallback' => 'manual',
                ], 429);
            }

            $stats = $this->extractStats($html);
            if ($stats === null) {
                return response()->json([
                    'ok' => false,
                    'error' => 'parse_failed',
                    'message' => 'Could not read TikTok profile stats.',
                ], 502);
            }

            $followers = $stats['followers'];
            $estimatedViewsLow = max(1000, (int) round($followers * 0.10));
            $estimatedViewsHigh = max(5000, (int) round($followers * 0.30));

            $videosPerMonth = 30;
            $monthlyViewsLow = $estimatedViewsLow * $videosPerMonth;
            $monthlyViewsHigh = $estimatedViewsHigh * $videosPerMonth;

            $rpmLow = 0.02;
            $rpmHigh = 0.04;

            $monthlyEarningsLow = ($monthlyViewsLow / 1000) * $rpmLow;
            $monthlyEarningsHigh = ($monthlyViewsHigh / 1000) * $rpmHigh;

            return response()->json([
                'ok' => true,
                'username' => $username,
                'stats' => $stats,
                'assumptions' => [
                    'estimated_views_per_video_low' => $estimatedViewsLow,
                    'estimated_views_per_video_high' => $estimatedViewsHigh,
                    'videos_per_month' => $videosPerMonth,
                    'rpm_low_usd_per_1k_views' => $rpmLow,
                    'rpm_high_usd_per_1k_views' => $rpmHigh,
                ],
                'estimate' => [
                    'monthly_earnings_low' => round($monthlyEarningsLow, 2),
                    'monthly_earnings_high' => round($monthlyEarningsHigh, 2),
                    'per_1m_views_low' => 20,
                    'per_1m_views_high' => 40,
                ],
            ]);
        } catch (\Throwable) {
            return response()->json([
                'ok' => false,
                'error' => 'network_error',
                'message' => 'Network error. Please try again.',
            ], 502);
        }
    }

    private function extractStats(string $html): ?array
    {
        $followerCount = $this->matchInt($html, '/"followerCount"\s*:\s*(\d+)/');
        $followingCount = $this->matchInt($html, '/"followingCount"\s*:\s*(\d+)/');
        $heartCount = $this->matchInt($html, '/"heartCount"\s*:\s*(\d+)/');
        $videoCount = $this->matchInt($html, '/"videoCount"\s*:\s*(\d+)/');

        if ($followerCount === null) {
            return null;
        }

        return [
            'followers' => $followerCount,
            'following' => $followingCount ?? 0,
            'likes' => $heartCount ?? 0,
            'videos' => $videoCount ?? 0,
        ];
    }

    private function matchInt(string $text, string $pattern): ?int
    {
        if (preg_match($pattern, $text, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    private function normalizeUsername(string $value): string
    {
        $value = trim($value);
        $value = ltrim($value, '@');
        $value = preg_replace('/\s+/', '', $value) ?? '';

        return $value;
    }

    private function isValidUsername(string $username): bool
    {
        if ($username === '') {
            return false;
        }

        return preg_match('/^[A-Za-z0-9._]{2,24}$/', $username) === 1;
    }

    private function fetchWithRedirects(string $url, array $headers, int $maxRedirects): array
    {
        $currentUrl = $url;

        for ($i = 0; $i <= $maxRedirects; $i += 1) {
            $response = Http::withHeaders(array_merge($headers, [
                'accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'cache-control' => 'no-cache',
                'pragma' => 'no-cache',
            ]))
                ->withOptions(['allow_redirects' => false])
                ->timeout(12)
                ->get($currentUrl);

            $status = $response->status();
            $isRedirect = $status >= 300 && $status < 400;
            $location = (string) $response->header('location', '');

            if (! $isRedirect || $location === '') {
                return [$response, $currentUrl];
            }

            $currentUrl = (string) UriResolver::resolve(
                new Uri($currentUrl),
                new Uri($location)
            );
        }

        $response = Http::withHeaders($headers)
            ->withOptions(['allow_redirects' => false])
            ->timeout(12)
            ->get($currentUrl);

        return [$response, $currentUrl];
    }
}

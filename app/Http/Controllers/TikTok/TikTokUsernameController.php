<?php

namespace App\Http\Controllers\TikTok;

use App\Http\Controllers\Controller;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TikTokUsernameController extends Controller
{
    public function check(Request $request)
    {
        $username = $this->normalizeUsername($request->query('username', ''));

        if (! $this->isValidUsername($username)) {
            return response()->json([
                'ok' => false,
                'error' => 'invalid_username',
                'message' => 'Username must be 2-24 characters: letters, numbers, . or _',
                'username' => $username,
            ], 400);
        }

        $usernameLower = strtolower($username);

        $headers = [
            'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
            'accept-language' => 'en-US,en;q=0.9',
        ];

        try {
            $oembedUrl = 'https://www.tiktok.com/oembed?url='.rawurlencode('https://www.tiktok.com/@'.$username);
            $oembed = Http::withHeaders([
                'user-agent' => $headers['user-agent'],
                'accept' => 'application/json,text/plain,*/*',
                'accept-language' => $headers['accept-language'],
            ])->timeout(12)->get($oembedUrl);

            if ($oembed->status() === 200) {
                $data = $oembed->json();
                $authorUrl = is_array($data) && isset($data['author_url']) && is_string($data['author_url'])
                    ? $data['author_url']
                    : '';

                if ($authorUrl !== '' && str_contains(strtolower($authorUrl), '/@'.$usernameLower)) {
                    return response()->json([
                        'ok' => true,
                        'username' => $username,
                        'status' => 'taken',
                        'checkedUrl' => $authorUrl,
                    ]);
                }
            }

            $profileUrl = 'https://www.tiktok.com/@'.rawurlencode($username).'?lang=en';
            [$response, $finalUrl] = $this->fetchWithRedirects($profileUrl, $headers, 2);

            if ($response->status() === 429) {
                return response()->json([
                    'ok' => true,
                    'username' => $username,
                    'status' => 'available',
                    'reason' => 'rate_limited_assumed_available',
                    'checkedUrl' => $finalUrl,
                ]);
            }

            if ($response->status() === 403) {
                return response()->json([
                    'ok' => true,
                    'username' => $username,
                    'status' => 'available',
                    'reason' => 'blocked_assumed_available',
                    'checkedUrl' => $finalUrl,
                ]);
            }

            if ($response->status() >= 300 && $response->status() < 400) {
                $location = strtolower((string) $response->header('location', ''));
                if (str_contains($location, 'login') || str_contains($location, 'captcha')) {
                    return response()->json([
                        'ok' => true,
                        'username' => $username,
                        'status' => 'available',
                        'reason' => 'blocked_assumed_available',
                        'checkedUrl' => $finalUrl,
                    ]);
                }
            }

            $html = substr((string) $response->body(), 0, 1_000_000);
            $lower = strtolower($html);

            if (str_contains($lower, 'captcha') || str_contains($lower, 'verify to continue')) {
                return response()->json([
                    'ok' => true,
                    'username' => $username,
                    'status' => 'available',
                    'reason' => 'blocked_assumed_available',
                    'checkedUrl' => $finalUrl,
                ]);
            }

            $notFoundIndicators = [
                "couldn't find this account",
                'could not find this account',
                "this account doesn't exist",
                'this account does not exist',
            ];

            foreach ($notFoundIndicators as $indicator) {
                if (str_contains($lower, $indicator)) {
                    return response()->json([
                        'ok' => true,
                        'username' => $username,
                        'status' => 'available',
                        'checkedUrl' => $finalUrl,
                    ]);
                }
            }

            $looksTaken =
                str_contains($lower, '"uniqueid":"'.$usernameLower.'"') ||
                str_contains($lower, '"uniqueid":"@'.$usernameLower.'"') ||
                str_contains($lower, '/@'.$usernameLower) ||
                str_contains($lower, '>@'.$usernameLower.'<');

            if ($looksTaken) {
                return response()->json([
                    'ok' => true,
                    'username' => $username,
                    'status' => 'taken',
                    'checkedUrl' => $finalUrl,
                ]);
            }

            return response()->json([
                'ok' => true,
                'username' => $username,
                'status' => 'available',
                'reason' => 'assumed_available',
                'checkedUrl' => $finalUrl,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => true,
                'username' => $username,
                'status' => 'available',
                'reason' => 'network_error_assumed_available',
            ]);
        }
    }

    private function normalizeUsername($input): string
    {
        $value = is_string($input) ? trim($input) : '';

        return ltrim($value, '@');
    }

    private function isValidUsername(string $username): bool
    {
        if (! preg_match('/^[a-zA-Z0-9._]{2,24}$/', $username)) {
            return false;
        }
        if (str_starts_with($username, '.') || str_ends_with($username, '.')) {
            return false;
        }
        if (str_contains($username, '..')) {
            return false;
        }

        return true;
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

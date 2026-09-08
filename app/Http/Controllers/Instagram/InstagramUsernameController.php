<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InstagramUsernameController extends Controller
{
    public function check(Request $request)
    {
        $username = $this->normalizeUsername($request->query('username', ''));

        if (! $this->isValidUsername($username)) {
            return response()->json([
                'ok' => false,
                'error' => 'invalid_username',
                'message' => 'Username must be 1-30 characters: letters, numbers, . or _',
                'username' => $username,
            ], 400);
        }

        $usernameLower = strtolower($username);

        $headers = [
            'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
            'accept-language' => 'en-US,en;q=0.9',
        ];

        try {
            $apiResponse = Http::withHeaders([
                'user-agent' => $headers['user-agent'],
                'accept' => '*/*',
                'accept-language' => $headers['accept-language'],
                'x-ig-app-id' => '936619743392459',
                'x-requested-with' => 'XMLHttpRequest',
                'referer' => 'https://www.instagram.com/',
            ])->timeout(12)->get('https://i.instagram.com/api/v1/users/web_profile_info/', [
                'username' => $username,
            ]);

            if ($apiResponse->status() === 200) {
                $data = $apiResponse->json();
                $foundUsername = strtolower((string) data_get($data, 'data.user.username', ''));
                if ($foundUsername === $usernameLower) {
                    return response()->json([
                        'ok' => true,
                        'username' => $username,
                        'status' => 'taken',
                        'checkedUrl' => 'https://www.instagram.com/'.$username.'/',
                    ]);
                }
            }

            if ($apiResponse->status() === 404) {
                return response()->json([
                    'ok' => true,
                    'username' => $username,
                    'status' => 'available',
                    'checkedUrl' => 'https://www.instagram.com/'.$username.'/',
                ]);
            }

            if ($apiResponse->status() === 400) {
                $bodyLower = strtolower((string) $apiResponse->body());
                if (str_contains($bodyLower, 'user not found')) {
                    return response()->json([
                        'ok' => true,
                        'username' => $username,
                        'status' => 'available',
                        'checkedUrl' => 'https://www.instagram.com/'.$username.'/',
                    ]);
                }
            }

            $profileUrl = 'https://www.instagram.com/'.rawurlencode($username).'/';
            [$response, $finalUrl] = $this->fetchWithRedirects($profileUrl, $headers, 2);

            if (in_array($response->status(), [403, 429], true)) {
                return response()->json([
                    'ok' => true,
                    'username' => $username,
                    'status' => 'unknown',
                    'reason' => 'blocked',
                    'checkedUrl' => $finalUrl,
                ]);
            }

            if ($response->status() === 404) {
                return response()->json([
                    'ok' => true,
                    'username' => $username,
                    'status' => 'available',
                    'checkedUrl' => $finalUrl,
                ]);
            }

            $html = substr((string) $response->body(), 0, 1_000_000);
            $lower = strtolower($html);

            if (str_contains($lower, 'captcha') || str_contains($lower, 'verify')) {
                return response()->json([
                    'ok' => true,
                    'username' => $username,
                    'status' => 'unknown',
                    'reason' => 'blocked',
                    'checkedUrl' => $finalUrl,
                ]);
            }

            $notFoundIndicators = [
                "sorry, this page isn't available",
                'page isn\'t available',
                'the link you followed may be broken',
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
                str_contains($lower, '"username":"'.$usernameLower.'"') ||
                str_contains($lower, '/'.$usernameLower.'/') ||
                str_contains($lower, '(@'.$usernameLower.')') ||
                str_contains($lower, 'instagram.com/'.$usernameLower) ||
                str_contains($lower, '<meta property="og:url" content="https://www.instagram.com/'.$usernameLower.'/');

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
                'status' => 'unknown',
                'reason' => 'unconfirmed',
                'checkedUrl' => $finalUrl,
            ]);
        } catch (\Throwable) {
            return response()->json([
                'ok' => true,
                'username' => $username,
                'status' => 'unknown',
                'reason' => 'network_error',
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
        if (! preg_match('/^[a-zA-Z0-9._]{1,30}$/', $username)) {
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

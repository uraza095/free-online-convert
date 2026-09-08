<?php

namespace App\Http\Controllers\TikTok;

use App\Http\Controllers\Controller;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TikTokTranscriptionController extends Controller
{
    public function transcribe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'string', 'max:800'],
        ]);

        $url = trim($validated['url']);
        if (! $this->looksLikeTikTokUrl($url)) {
            return response()->json([
                'ok' => false,
                'error' => 'invalid_url',
                'message' => 'Please enter a valid TikTok video URL.',
            ], 422);
        }

        $apiKey = config('services.openai.key');
        $model = config('services.openai.audio_model', 'whisper-1');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured.',
            ], 500);
        }

        $headers = [
            'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
            'accept-language' => 'en-US,en;q=0.9',
        ];

        try {
            [$pageResponse, $finalUrl] = $this->fetchWithRedirects($url, $headers, 2);

            if (in_array($pageResponse->status(), [403, 429], true)) {
                return response()->json([
                    'ok' => false,
                    'error' => 'blocked',
                    'message' => 'TikTok blocked this request. Please try again later.',
                ], 429);
            }

            $html = substr((string) $pageResponse->body(), 0, 1_500_000);
            $lower = strtolower($html);
            if (str_contains($lower, 'captcha') || str_contains($lower, 'verify to continue')) {
                return response()->json([
                    'ok' => false,
                    'error' => 'captcha',
                    'message' => 'TikTok requires verification. Please try again later.',
                ], 429);
            }

            $videoUrl = $this->extractVideoUrl($html);
            if ($videoUrl === null) {
                return response()->json([
                    'ok' => false,
                    'error' => 'video_url_not_found',
                    'message' => 'Could not extract the video from this URL.',
                    'checkedUrl' => $finalUrl,
                ], 502);
            }

            $tmpDir = storage_path('app/tmp');
            if (! is_dir($tmpDir)) {
                @mkdir($tmpDir, 0777, true);
            }

            $tmpPath = $tmpDir.DIRECTORY_SEPARATOR.'tiktok_transcribe_'.Str::random(16).'.mp4';

            $videoResponse = Http::withHeaders([
                'user-agent' => $headers['user-agent'],
                'accept' => '*/*',
                'accept-language' => $headers['accept-language'],
                'referer' => $finalUrl,
            ])
                ->timeout(30)
                ->withOptions(['allow_redirects' => true])
                ->get($videoUrl);

            if (! $videoResponse->ok()) {
                return response()->json([
                    'ok' => false,
                    'error' => 'video_download_failed',
                    'message' => 'Failed to download the video.',
                ], 502);
            }

            $contentLength = (int) ($videoResponse->header('content-length') ?? 0);
            if ($contentLength > 0 && $contentLength > 25_000_000) {
                return response()->json([
                    'ok' => false,
                    'error' => 'video_too_large',
                    'message' => 'Video is too large to transcribe.',
                ], 413);
            }

            file_put_contents($tmpPath, $videoResponse->body());
            $fileSize = @filesize($tmpPath) ?: 0;
            if ($fileSize > 25_000_000) {
                @unlink($tmpPath);

                return response()->json([
                    'ok' => false,
                    'error' => 'video_too_large',
                    'message' => 'Video is too large to transcribe.',
                ], 413);
            }

            $openAi = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(60)
                ->attach('file', fopen($tmpPath, 'r'), basename($tmpPath))
                ->post('https://api.openai.com/v1/audio/transcriptions', [
                    'model' => $model,
                ]);

            @unlink($tmpPath);

            if (! $openAi->ok()) {
                return response()->json([
                    'ok' => false,
                    'error' => 'openai_request_failed',
                    'message' => 'Failed to transcribe the video.',
                ], 502);
            }

            $text = (string) data_get($openAi->json(), 'text', '');
            $text = trim($text);

            if ($text === '') {
                return response()->json([
                    'ok' => false,
                    'error' => 'empty_transcript',
                    'message' => 'No transcript was returned.',
                ], 502);
            }

            return response()->json([
                'ok' => true,
                'transcript' => $text,
            ]);
        } catch (\Throwable) {
            return response()->json([
                'ok' => false,
                'error' => 'network_error',
                'message' => 'Network error. Please try again.',
            ], 502);
        }
    }

    private function looksLikeTikTokUrl(string $url): bool
    {
        if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://')) {
            return false;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if (! is_string($host) || $host === '') {
            return false;
        }

        $host = strtolower($host);

        return str_ends_with($host, 'tiktok.com') || str_ends_with($host, 'tiktokcdn.com');
    }

    private function extractVideoUrl(string $html): ?string
    {
        $candidates = [];

        if (preg_match_all('/"downloadAddr"\s*:\s*"([^"]+)"/', $html, $m1) === 1) {
            $candidates = array_merge($candidates, $m1[1]);
        }

        if (preg_match_all('/"playAddr"\s*:\s*"([^"]+)"/', $html, $m2) === 1) {
            $candidates = array_merge($candidates, $m2[1]);
        }

        foreach ($candidates as $raw) {
            $url = $this->unescapeJsonString($raw);
            if ($url !== null && str_starts_with($url, 'http')) {
                return $url;
            }
        }

        return null;
    }

    private function unescapeJsonString(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        $wrapped = '"'.str_replace('"', '\\"', $value).'"';
        $decoded = json_decode($wrapped, true);

        return is_string($decoded) ? $decoded : null;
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

<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleIndexingService
{
    protected ?string $keyFilePath;

    public function __construct(?string $keyFilePath = null)
    {
        $this->keyFilePath = $keyFilePath ?: storage_path('app/google-service-account.json');
    }

    public function isConfigured(): bool
    {
        return is_file((string) $this->keyFilePath);
    }

    /**
     * Submit a URL to Google for instant crawling/indexing.
     * 
     * @param string $url The canonical URL on your domain.
     * @param string $type 'URL_UPDATED' or 'URL_DELETED'
     * @return array ['ok' => bool, 'message' => string, 'data' => ?array]
     */
    public function publishUrl(string $url, string $type = 'URL_UPDATED'): array
    {
        if (! $this->isConfigured()) {
            return [
                'ok' => false,
                'message' => 'Service account JSON key not found at storage/app/google-service-account.json',
            ];
        }

        try {
            $accessToken = $this->getAccessToken();
            if (! $accessToken) {
                return [
                    'ok' => false,
                    'message' => 'Failed to generate OAuth2 access token with Google. Check that your service account JSON key is valid.',
                ];
            }

            $endpoint = 'https://indexing.googleapis.com/v3/urlNotifications:publish';

            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->post($endpoint, [
                    'url' => $url,
                    'type' => $type,
                ]);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'message' => 'Successfully submitted to Google Indexing API.',
                    'data' => $response->json(),
                ];
            }

            $errorMsg = $response->json('error.message') ?? $response->body();

            return [
                'ok' => false,
                'message' => 'Google API returned status ' . $response->status() . ': ' . $errorMsg,
                'status' => $response->status(),
            ];
        } catch (\Throwable $e) {
            Log::error('Google Indexing API Exception: ' . $e->getMessage());
            return [
                'ok' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check the current indexing notification metadata for a URL.
     */
    public function getUrlStatus(string $url): array
    {
        if (! $this->isConfigured()) {
            return [
                'ok' => false,
                'message' => 'Service account JSON key not found at storage/app/google-service-account.json',
            ];
        }

        try {
            $accessToken = $this->getAccessToken();
            if (! $accessToken) {
                return [
                    'ok' => false,
                    'message' => 'Failed to generate OAuth2 access token with Google.',
                ];
            }

            $endpoint = 'https://indexing.googleapis.com/v3/urlNotifications/metadata?url=' . urlencode($url);

            $response = Http::withToken($accessToken)->get($endpoint);

            return [
                'ok' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate OAuth2 Access Token via JWT bearer grant without external SDK.
     */
    protected function getAccessToken(): ?string
    {
        $json = json_decode((string) file_get_contents((string) $this->keyFilePath), true);
        if (! is_array($json) || empty($json['private_key']) || empty($json['client_email'])) {
            return null;
        }

        $now = time();
        $header = [
            'alg' => 'RS256',
            'typ' => 'JWT',
        ];

        $payload = [
            'iss' => $json['client_email'],
            'scope' => 'https://www.googleapis.com/auth/indexing',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => $now + 3600,
            'iat' => $now,
        ];

        $jwt = $this->generateJwt($header, $payload, $json['private_key']);
        if (! $jwt) {
            return null;
        }

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        return $response->json('access_token');
    }

    protected function generateJwt(array $header, array $payload, string $privateKey): ?string
    {
        $base64UrlHeader = $this->base64UrlEncode((string) json_encode($header));
        $base64UrlPayload = $this->base64UrlEncode((string) json_encode($payload));

        $signatureInput = $base64UrlHeader . '.' . $base64UrlPayload;
        $signature = '';

        $pKeyResource = openssl_pkey_get_private($privateKey);
        if (! $pKeyResource) {
            return null;
        }

        if (! openssl_sign($signatureInput, $signature, $pKeyResource, OPENSSL_ALGO_SHA256)) {
            return null;
        }

        return $signatureInput . '.' . $this->base64UrlEncode($signature);
    }

    protected function base64UrlEncode(string $data): string
    {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }
}

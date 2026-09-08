<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiProductDescriptionGeneratorController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $platforms = [
            'shopify',
            'daraz',
            'amazon',
            'facebook-marketplace',
            'general',
        ];

        $tones = [
            'professional',
            'persuasive',
            'friendly',
            'luxury',
            'minimal',
        ];

        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:200'],
            'product_details' => ['required', 'string', 'max:2500'],
            'target_audience' => ['nullable', 'string', 'max:400'],
            'platform' => ['required', 'string', 'in:'.implode(',', $platforms)],
            'tone' => ['required', 'string', 'in:'.implode(',', $tones)],
        ]);

        $apiKey = config('services.openai.key');
        $model = config('services.openai.model', 'gpt-4o-mini');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured.',
            ], 500);
        }

        $productName = trim($validated['product_name']);
        $productDetails = trim($validated['product_details']);
        $targetAudience = trim((string) ($validated['target_audience'] ?? ''));
        $platform = $validated['platform'];
        $tone = $validated['tone'];

        $prompt = implode("\n", [
            'Act as an ecommerce copywriter for online sellers.',
            'Product name: '.$productName,
            'Product details: '.$productDetails,
            'Target audience: '.($targetAudience !== '' ? $targetAudience : 'General buyers'),
            'Listing platform: '.$platform,
            'Tone: '.$tone,
            '',
            'Return ONLY valid JSON with this exact structure:',
            '{',
            '  "headline": "string",',
            '  "short_description": "string",',
            '  "long_description": "string",',
            '  "key_features": ["string"],',
            '  "ad_copies": ["string"],',
            '  "hashtags": ["string"],',
            '  "seo": {',
            '    "title": "string",',
            '    "meta_description": "string",',
            '    "keywords": ["string"]',
            '  }',
            '}',
            '',
            'Rules:',
            '- short_description: 1 concise paragraph for product cards or quick listings.',
            '- long_description: persuasive and marketplace-ready.',
            '- key_features: exactly 5 items.',
            '- ad_copies: exactly 3 items suitable for ads or promotions.',
            '- hashtags: exactly 10 items and include # prefix.',
            '- seo.keywords: exactly 8 items.',
            '- Optimize wording for search discoverability without keyword stuffing.',
            '- Avoid markdown and do not wrap JSON in code fences.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You create high-converting ecommerce copy and always return clean JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.8,
                'max_tokens' => 1800,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate the product description package.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $payload = $this->parsePayload($content);

        if ($payload === null) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse the generated product content.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'result' => $payload,
        ]);
    }

    private function parsePayload(string $content): ?array
    {
        $decoded = $this->decodeJsonObject($content);
        if (! is_array($decoded)) {
            return null;
        }

        $headline = $this->sanitizeText((string) ($decoded['headline'] ?? ''), 180);
        $shortDescription = $this->sanitizeText((string) ($decoded['short_description'] ?? ''), 400);
        $longDescription = $this->sanitizeText((string) ($decoded['long_description'] ?? ''), 2200);
        $keyFeatures = $this->sanitizeStringList($decoded['key_features'] ?? [], 5, 180);
        $adCopies = $this->sanitizeStringList($decoded['ad_copies'] ?? [], 3, 260);
        $hashtags = $this->sanitizeHashtags($decoded['hashtags'] ?? [], 10);

        $seo = is_array($decoded['seo'] ?? null) ? $decoded['seo'] : [];
        $seoTitle = $this->sanitizeText((string) ($seo['title'] ?? ''), 160);
        $seoMetaDescription = $this->sanitizeText((string) ($seo['meta_description'] ?? ''), 220);
        $seoKeywords = $this->sanitizeStringList($seo['keywords'] ?? [], 8, 80);

        if (
            $headline === '' ||
            $shortDescription === '' ||
            $longDescription === '' ||
            $keyFeatures === [] ||
            $adCopies === [] ||
            $hashtags === [] ||
            $seoTitle === '' ||
            $seoMetaDescription === '' ||
            $seoKeywords === []
        ) {
            return null;
        }

        return [
            'headline' => $headline,
            'short_description' => $shortDescription,
            'long_description' => $longDescription,
            'key_features' => $keyFeatures,
            'ad_copies' => $adCopies,
            'hashtags' => $hashtags,
            'seo' => [
                'title' => $seoTitle,
                'meta_description' => $seoMetaDescription,
                'keywords' => $seoKeywords,
            ],
        ];
    }

    private function decodeJsonObject(string $content): ?array
    {
        $content = trim($content);
        if ($content === '') {
            return null;
        }

        $decoded = json_decode($content, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $start = strpos($content, '{');
        $end = strrpos($content, '}');
        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $jsonChunk = substr($content, $start, $end - $start + 1);
        $decoded = json_decode($jsonChunk, true);

        return is_array($decoded) ? $decoded : null;
    }

    private function sanitizeHashtags(mixed $items, int $limit): array
    {
        if (! is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            if (! is_string($item)) {
                continue;
            }

            $tag = $this->sanitizeText($item, 60);
            if ($tag === '') {
                continue;
            }

            if (! str_starts_with($tag, '#')) {
                $tag = '#'.ltrim($tag, "# \t");
            }

            $clean[] = $tag;
        }

        return array_slice(array_values(array_unique($clean)), 0, $limit);
    }

    private function sanitizeStringList(mixed $items, int $limit, int $maxLength): array
    {
        if (! is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            if (! is_string($item)) {
                continue;
            }

            $candidate = $this->sanitizeText($item, $maxLength);
            if ($candidate !== '') {
                $clean[] = $candidate;
            }
        }

        return array_slice(array_values(array_unique($clean)), 0, $limit);
    }

    private function sanitizeText(string $value, int $maxLength): string
    {
        $value = trim($value);
        $value = preg_replace('/\r\n|\r/', "\n", $value) ?? '';
        $value = preg_replace('/[ \t]+/', ' ', $value) ?? '';
        $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? '';
        $value = trim($value, " \t\n\r\0\x0B\"'");

        if ($value === '') {
            return '';
        }

        if (mb_strlen($value) > $maxLength) {
            $value = trim(mb_substr($value, 0, $maxLength));
        }

        return $value;
    }
}

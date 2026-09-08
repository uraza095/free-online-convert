<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InstagramHashtagGeneratorController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $languages = [
            'english',
            'spanish',
            'french',
            'chinese',
            'hindi',
            'arabic',
            'russian',
            'german',
            'japanese',
            'indonesian',
            'vietnamese',
            'thai',
            'korean',
        ];

        $validated = $request->validate([
            'topic' => ['required', 'string', 'max:600'],
            'language' => ['required', 'string', 'in:'.implode(',', $languages)],
            'count' => ['nullable', 'integer', 'min:10', 'max:50'],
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

        $count = (int) ($validated['count'] ?? 25);
        $topic = trim($validated['topic']);
        $language = $validated['language'];

        $prompt = implode("\n", [
            'Generate '.$count.' Instagram hashtags for this post topic:',
            $topic,
            '',
            'Language: '.$language,
            '',
            'Rules:',
            '- Return ONLY valid JSON (no markdown).',
            '- Output must be an array of strings.',
            '- Each item must start with # and contain only letters, numbers, and underscores (no spaces).',
            '- Include a mix of broad, mid, and niche tags (avoid only ultra-generic tags).',
            '- Avoid duplicates.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(25)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You generate high-quality Instagram hashtags. Follow the requested output format strictly.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.9,
                'max_tokens' => 600,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate hashtags.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $hashtags = $this->parseHashtags($content);

        if ($hashtags === []) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse generated hashtags.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'hashtags' => array_slice($hashtags, 0, $count),
        ]);
    }

    private function parseHashtags(string $content): array
    {
        $content = trim($content);
        if ($content === '') {
            return [];
        }

        $decoded = json_decode($content, true);
        if (is_array($decoded)) {
            $items = array_values($decoded);
            $clean = [];
            foreach ($items as $item) {
                if (! is_string($item)) {
                    continue;
                }
                $candidate = $this->sanitizeHashtag($item);
                if ($candidate !== null) {
                    $clean[] = $candidate;
                }
            }

            return array_values(array_unique($clean));
        }

        $lines = preg_split('/\r\n|\r|\n/', $content) ?: [];
        $clean = [];
        foreach ($lines as $line) {
            $line = trim($line);
            $line = preg_replace('/^[\-\*\d\.\)\s]+/', '', $line) ?? '';
            $candidate = $this->sanitizeHashtag($line);
            if ($candidate !== null) {
                $clean[] = $candidate;
            }
        }

        return array_values(array_unique($clean));
    }

    private function sanitizeHashtag(string $value): ?string
    {
        $candidate = trim($value);

        if ($candidate === '') {
            return null;
        }

        if ($candidate[0] !== '#') {
            $candidate = '#'.$candidate;
        }

        $candidate = preg_replace('/\s+/', '', $candidate) ?? '';
        $candidate = preg_replace('/[^#a-zA-Z0-9_]/', '', $candidate) ?? '';

        if (! preg_match('/^#[a-zA-Z0-9_]{2,40}$/', $candidate)) {
            return null;
        }

        return $candidate;
    }
}

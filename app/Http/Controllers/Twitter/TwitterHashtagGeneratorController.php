<?php

namespace App\Http\Controllers\Twitter;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TwitterHashtagGeneratorController extends Controller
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
            'count' => ['nullable', 'integer', 'min:5', 'max:25'],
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

        $count = (int) ($validated['count'] ?? 12);
        $topic = trim($validated['topic']);
        $language = $validated['language'];

        $prompt = implode("\n", [
            'Generate '.$count.' Twitter/X hashtags.',
            '',
            'Topic: '.$topic,
            'Language: '.$language,
            '',
            'Rules:',
            '- Return ONLY valid JSON (no markdown).',
            '- Output must be an array of strings.',
            '- Each hashtag must start with #.',
            '- No spaces in hashtags.',
            '- Keep them relevant and not spammy.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You generate relevant Twitter hashtags and follow output format strictly.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 400,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate hashtags.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $tags = $this->parseItems($content);

        if ($tags === []) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse generated hashtags.',
            ], 502);
        }

        $tags = array_map(function ($t) {
            $t = trim((string) $t);
            if ($t !== '' && ! str_starts_with($t, '#')) {
                $t = '#'.$t;
            }
            $t = preg_replace('/\s+/', '', $t) ?? '';

            return $t;
        }, $tags);

        $tags = array_values(array_filter(array_unique($tags), fn ($t) => is_string($t) && $t !== '#'));

        return response()->json([
            'ok' => true,
            'hashtags' => array_slice($tags, 0, $count),
        ]);
    }

    private function parseItems(string $content): array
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
                $candidate = $this->sanitizeItem($item);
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
            $candidate = $this->sanitizeItem($line);
            if ($candidate !== null) {
                $clean[] = $candidate;
            }
        }

        return array_values(array_unique($clean));
    }

    private function sanitizeItem(string $value): ?string
    {
        $candidate = trim($value);
        $candidate = preg_replace('/\s+/', ' ', $candidate) ?? '';
        $candidate = trim($candidate, " \t\n\r\0\x0B\"'");

        if ($candidate === '') {
            return null;
        }

        if (mb_strlen($candidate) > 80) {
            $candidate = trim(mb_substr($candidate, 0, 80));
        }

        return $candidate;
    }
}

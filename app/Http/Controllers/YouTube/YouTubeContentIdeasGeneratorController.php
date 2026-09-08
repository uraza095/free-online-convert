<?php

namespace App\Http\Controllers\YouTube;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class YouTubeContentIdeasGeneratorController extends Controller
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
            'count' => ['nullable', 'integer', 'min:5', 'max:30'],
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

        $count = (int) ($validated['count'] ?? 15);
        $topic = trim($validated['topic']);
        $language = $validated['language'];

        $prompt = implode("\n", [
            'Generate '.$count.' YouTube video content ideas for this topic:',
            $topic,
            '',
            'Language: '.$language,
            '',
            'Rules:',
            '- Return ONLY valid JSON (no markdown).',
            '- Output must be an array of strings.',
            '- Each idea should be one sentence, practical, and specific.',
            '- Avoid repeating the same concept.',
            '- No hashtags.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You generate creative, practical YouTube video ideas.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.9,
                'max_tokens' => 700,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate content ideas.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $ideas = $this->parseItems($content);

        if ($ideas === []) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse generated ideas.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'ideas' => array_slice($ideas, 0, $count),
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

        if (mb_strlen($candidate) > 200) {
            $candidate = trim(mb_substr($candidate, 0, 200));
        }

        return $candidate;
    }
}

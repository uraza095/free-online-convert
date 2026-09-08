<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InstagramCaptionGeneratorController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $tones = [
            'formal',
            'friendly',
            'casual',
            'professional',
            'diplomatic',
            'confident',
            'middle school',
            'high school',
            'academic',
            'simplified',
            'bold',
            'empathetic',
            'luxury',
            'engaging',
            'direct',
            'persuasive',
        ];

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
            'topic' => ['required', 'string', 'max:800'],
            'tone' => ['required', 'string', 'in:'.implode(',', $tones)],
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
        $tone = $validated['tone'];
        $language = $validated['language'];

        $prompt = implode("\n", [
            'Generate '.$count.' Instagram caption options for this post:',
            $topic,
            '',
            'Tone: '.$tone,
            'Language: '.$language,
            '',
            'Rules:',
            '- Return ONLY valid JSON (no markdown).',
            '- Output must be an array of strings.',
            '- Captions must NOT include hashtags (hashtags are handled separately).',
            '- Vary length: some short, some medium, some longer.',
            '- Use emojis only if it fits the tone; avoid excessive emojis.',
            '- End with a question or CTA when appropriate.',
            '- All captions must be unique.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You generate high-quality Instagram captions. Follow the requested output format strictly.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.9,
                'max_tokens' => 900,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate captions.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $captions = $this->parseCaptions($content);

        if ($captions === []) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse generated captions.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'captions' => array_slice($captions, 0, $count),
        ]);
    }

    private function parseCaptions(string $content): array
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
                $candidate = $this->sanitizeCaption($item);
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
            $candidate = $this->sanitizeCaption($line);
            if ($candidate !== null) {
                $clean[] = $candidate;
            }
        }

        return array_values(array_unique($clean));
    }

    private function sanitizeCaption(string $value): ?string
    {
        $candidate = trim($value);
        $candidate = preg_replace('/\s+/', ' ', $candidate) ?? '';
        $candidate = trim($candidate);

        if ($candidate === '') {
            return null;
        }

        if (mb_strlen($candidate) > 2200) {
            $candidate = trim(mb_substr($candidate, 0, 2200));
        }

        return $candidate;
    }
}

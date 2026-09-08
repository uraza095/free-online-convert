<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiVideoScriptGeneratorController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $platforms = [
            'tiktok',
            'youtube-shorts',
            'youtube',
            'instagram-reels',
        ];

        $tones = [
            'viral',
            'educational',
            'storytelling',
            'persuasive',
            'entertaining',
            'bold',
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

        $durations = [
            '15',
            '30',
            '60',
            '90',
        ];

        $validated = $request->validate([
            'topic' => ['required', 'string', 'max:700'],
            'platform' => ['required', 'string', 'in:'.implode(',', $platforms)],
            'tone' => ['required', 'string', 'in:'.implode(',', $tones)],
            'language' => ['required', 'string', 'in:'.implode(',', $languages)],
            'duration' => ['required', 'string', 'in:'.implode(',', $durations)],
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

        $topic = trim($validated['topic']);
        $platform = $validated['platform'];
        $tone = $validated['tone'];
        $language = $validated['language'];
        $duration = $validated['duration'];

        $prompt = implode("\n", [
            'Create a creator-ready short-form video package.',
            'Topic: '.$topic,
            'Platform: '.$platform,
            'Tone: '.$tone,
            'Language: '.$language,
            'Target duration: '.$duration.' seconds',
            '',
            'Return ONLY valid JSON with this exact shape:',
            '{',
            '  "title": "string",',
            '  "hooks": ["string"],',
            '  "captions": ["string"],',
            '  "trend_suggestions": ["string"],',
            '  "script": {',
            '    "summary": "string",',
            '    "voiceover": "string",',
            '    "cta": "string",',
            '    "scene_breakdown": [',
            '      {',
            '        "timestamp": "string",',
            '        "visual": "string",',
            '        "voiceover": "string",',
            '        "on_screen_text": "string"',
            '      }',
            '    ]',
            '  }',
            '}',
            '',
            'Rules:',
            '- hooks: exactly 5 items, high-retention and punchy.',
            '- captions: exactly 3 items, concise and platform-ready.',
            '- trend_suggestions: exactly 5 items tied to the topic and current creator-style angles.',
            '- scene_breakdown: 4 to 8 scenes, ordered, and practical to shoot.',
            '- voiceover should be a finished creator script, not bullet fragments.',
            '- Avoid markdown and do not wrap the JSON in code fences.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You create viral video scripts for modern content creators and always return clean JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.9,
                'max_tokens' => 1800,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate the video script package.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $payload = $this->parsePayload($content);

        if ($payload === null) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse the generated script package.',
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

        $title = $this->sanitizeText((string) ($decoded['title'] ?? ''), 180);
        $hooks = $this->sanitizeStringList($decoded['hooks'] ?? [], 5, 140);
        $captions = $this->sanitizeStringList($decoded['captions'] ?? [], 3, 220);
        $trendSuggestions = $this->sanitizeStringList($decoded['trend_suggestions'] ?? [], 5, 180);

        $script = is_array($decoded['script'] ?? null) ? $decoded['script'] : [];
        $summary = $this->sanitizeText((string) ($script['summary'] ?? ''), 300);
        $voiceover = $this->sanitizeText((string) ($script['voiceover'] ?? ''), 3000);
        $cta = $this->sanitizeText((string) ($script['cta'] ?? ''), 200);
        $sceneBreakdown = $this->sanitizeSceneBreakdown($script['scene_breakdown'] ?? []);

        if ($title === '' || $hooks === [] || $captions === [] || $trendSuggestions === [] || $voiceover === '' || $sceneBreakdown === []) {
            return null;
        }

        return [
            'title' => $title,
            'hooks' => $hooks,
            'captions' => $captions,
            'trend_suggestions' => $trendSuggestions,
            'script' => [
                'summary' => $summary,
                'voiceover' => $voiceover,
                'cta' => $cta,
                'scene_breakdown' => $sceneBreakdown,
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

    private function sanitizeSceneBreakdown(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $timestamp = $this->sanitizeText((string) ($item['timestamp'] ?? ''), 40);
            $visual = $this->sanitizeText((string) ($item['visual'] ?? ''), 260);
            $voiceover = $this->sanitizeText((string) ($item['voiceover'] ?? ''), 400);
            $onScreenText = $this->sanitizeText((string) ($item['on_screen_text'] ?? ''), 180);

            if ($timestamp === '' || $visual === '' || $voiceover === '') {
                continue;
            }

            $clean[] = [
                'timestamp' => $timestamp,
                'visual' => $visual,
                'voiceover' => $voiceover,
                'on_screen_text' => $onScreenText,
            ];
        }

        return array_slice($clean, 0, 8);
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

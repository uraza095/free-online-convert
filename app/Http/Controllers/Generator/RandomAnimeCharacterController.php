<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RandomAnimeCharacterController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'characterType' => ['required', 'string', 'in:any,protagonist,antagonist,supporting'],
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

        $characterType = $validated['characterType'];
        $requestedType = $characterType === 'any' ? 'any anime character type' : $characterType;

        $prompt = implode("\n", [
            'Generate one original anime character profile.',
            'Return ONLY valid JSON with no markdown.',
            'Use this exact JSON shape:',
            '{"name":"","type":"","age":0,"hair_color":"","eye_color":"","personality":"","special_ability":"","quick_insights":["","",""]}',
            '',
            'Rules:',
            '- The character must be suitable for manga, anime, or game concepting.',
            '- Type must be one of: Protagonist, Antagonist, Supporting Character.',
            '- If a specific type is requested, honor it exactly.',
            '- Name should sound like a natural Japanese anime-style name.',
            '- Age must be an integer between 14 and 40.',
            '- Hair color and eye color should be short phrases.',
            '- Personality should be a short descriptive phrase.',
            '- Special ability should be a concise power or standout talent.',
            '- quick_insights must contain exactly 3 short useful creative notes.',
            '',
            'Requested type: '.$requestedType,
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(60)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You create structured anime character profiles for creative tools.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 1,
                'max_tokens' => 500,
                'response_format' => [
                    'type' => 'json_object',
                ],
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate anime character.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $payload = json_decode($content, true);

        if (! is_array($payload)) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse anime character data.',
            ], 502);
        }

        $quickInsights = array_values(array_filter(array_map(function ($item) {
            return is_string($item) ? trim($item) : null;
        }, is_array($payload['quick_insights'] ?? null) ? $payload['quick_insights'] : [])));

        return response()->json([
            'ok' => true,
            'character' => [
                'name' => $this->cleanText((string) ($payload['name'] ?? '')),
                'type' => $this->normalizeType((string) ($payload['type'] ?? '')),
                'age' => $this->clampAge((int) ($payload['age'] ?? 18)),
                'hair_color' => $this->cleanText((string) ($payload['hair_color'] ?? 'Black')),
                'eye_color' => $this->cleanText((string) ($payload['eye_color'] ?? 'Brown')),
                'personality' => $this->cleanText((string) ($payload['personality'] ?? 'Calm and determined')),
                'special_ability' => $this->cleanText((string) ($payload['special_ability'] ?? 'Shadow manipulation')),
                'quick_insights' => array_slice($quickInsights, 0, 3),
            ],
        ]);
    }

    private function cleanText(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('/\s+/', ' ', $value) ?? '';

        return trim($value);
    }

    private function clampAge(int $age): int
    {
        return max(14, min(40, $age));
    }

    private function normalizeType(string $value): string
    {
        $value = strtolower(trim($value));

        return match ($value) {
            'protagonist' => 'Protagonist',
            'antagonist' => 'Antagonist',
            'supporting', 'supporting character' => 'Supporting Character',
            default => 'Protagonist',
        };
    }
}

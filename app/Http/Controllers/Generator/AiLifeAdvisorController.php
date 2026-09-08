<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiLifeAdvisorController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $urgencyLevels = [
            'low',
            'medium',
            'high',
        ];

        $adviceStyles = [
            'balanced',
            'direct',
            'practical',
            'empathetic',
            'strategic',
        ];

        $validated = $request->validate([
            'problem' => ['required', 'string', 'max:2000'],
            'context' => ['nullable', 'string', 'max:2000'],
            'urgency' => ['required', 'string', 'in:'.implode(',', $urgencyLevels)],
            'style' => ['required', 'string', 'in:'.implode(',', $adviceStyles)],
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

        $problem = trim($validated['problem']);
        $context = trim((string) ($validated['context'] ?? ''));
        $urgency = $validated['urgency'];
        $style = $validated['style'];

        $prompt = implode("\n", [
            'Act as a thoughtful life advisor who gives practical, structured guidance.',
            'Problem: '.$problem,
            'Urgency: '.$urgency,
            'Advice style: '.$style,
            'Extra context: '.($context !== '' ? $context : 'None provided'),
            '',
            'Return ONLY valid JSON with this exact structure:',
            '{',
            '  "headline": "string",',
            '  "situation_summary": "string",',
            '  "recommended_action": "string",',
            '  "why_this_path": "string",',
            '  "options": [',
            '    {',
            '      "option": "string",',
            '      "pros": ["string"],',
            '      "cons": ["string"],',
            '      "best_when": "string"',
            '    }',
            '  ],',
            '  "next_steps": ["string"],',
            '  "future_outcomes": [',
            '    {',
            '      "path": "string",',
            '      "short_term": "string",',
            '      "long_term": "string"',
            '    }',
            '  ],',
            '  "reflection_questions": ["string"]',
            '}',
            '',
            'Rules:',
            '- recommended_action must be decisive but realistic.',
            '- options: exactly 3 options.',
            '- each options.pros and options.cons array: 2 to 4 items.',
            '- next_steps: exactly 5 practical steps.',
            '- future_outcomes: exactly 3 path simulations.',
            '- reflection_questions: exactly 4 thoughtful prompts.',
            '- Keep the advice actionable, nuanced, and non-judgmental.',
            '- Avoid therapy disclaimers, legal disclaimers, and markdown.',
            '- Do not wrap the JSON in code fences.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You provide structured, practical life guidance and always return clean JSON.',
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
                'message' => 'Failed to generate structured life advice.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $payload = $this->parsePayload($content);

        if ($payload === null) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse the advice response.',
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
        $situationSummary = $this->sanitizeText((string) ($decoded['situation_summary'] ?? ''), 500);
        $recommendedAction = $this->sanitizeText((string) ($decoded['recommended_action'] ?? ''), 700);
        $whyThisPath = $this->sanitizeText((string) ($decoded['why_this_path'] ?? ''), 700);
        $nextSteps = $this->sanitizeStringList($decoded['next_steps'] ?? [], 5, 220);
        $reflectionQuestions = $this->sanitizeStringList($decoded['reflection_questions'] ?? [], 4, 220);
        $options = $this->sanitizeOptions($decoded['options'] ?? []);
        $futureOutcomes = $this->sanitizeFutureOutcomes($decoded['future_outcomes'] ?? []);

        if (
            $headline === '' ||
            $situationSummary === '' ||
            $recommendedAction === '' ||
            $whyThisPath === '' ||
            $options === [] ||
            $nextSteps === [] ||
            $futureOutcomes === [] ||
            $reflectionQuestions === []
        ) {
            return null;
        }

        return [
            'headline' => $headline,
            'situation_summary' => $situationSummary,
            'recommended_action' => $recommendedAction,
            'why_this_path' => $whyThisPath,
            'options' => $options,
            'next_steps' => $nextSteps,
            'future_outcomes' => $futureOutcomes,
            'reflection_questions' => $reflectionQuestions,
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

    private function sanitizeOptions(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $option = $this->sanitizeText((string) ($item['option'] ?? ''), 180);
            $bestWhen = $this->sanitizeText((string) ($item['best_when'] ?? ''), 240);
            $pros = $this->sanitizeStringList($item['pros'] ?? [], 4, 180);
            $cons = $this->sanitizeStringList($item['cons'] ?? [], 4, 180);

            if ($option === '' || $bestWhen === '' || $pros === [] || $cons === []) {
                continue;
            }

            $clean[] = [
                'option' => $option,
                'pros' => $pros,
                'cons' => $cons,
                'best_when' => $bestWhen,
            ];
        }

        return array_slice($clean, 0, 3);
    }

    private function sanitizeFutureOutcomes(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $path = $this->sanitizeText((string) ($item['path'] ?? ''), 180);
            $shortTerm = $this->sanitizeText((string) ($item['short_term'] ?? ''), 320);
            $longTerm = $this->sanitizeText((string) ($item['long_term'] ?? ''), 320);

            if ($path === '' || $shortTerm === '' || $longTerm === '') {
                continue;
            }

            $clean[] = [
                'path' => $path,
                'short_term' => $shortTerm,
                'long_term' => $longTerm,
            ];
        }

        return array_slice($clean, 0, 3);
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

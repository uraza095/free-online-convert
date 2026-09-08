<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiBusinessIdeaValidatorController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $stages = [
            'idea',
            'prototype',
            'mvp',
            'launched',
        ];

        $industries = [
            'saas',
            'ecommerce',
            'education',
            'health',
            'finance',
            'ai',
            'marketplace',
            'consumer-app',
            'services',
            'other',
        ];

        $validated = $request->validate([
            'idea' => ['required', 'string', 'max:2500'],
            'target_customer' => ['nullable', 'string', 'max:500'],
            'industry' => ['required', 'string', 'in:'.implode(',', $industries)],
            'stage' => ['required', 'string', 'in:'.implode(',', $stages)],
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

        $idea = trim($validated['idea']);
        $targetCustomer = trim((string) ($validated['target_customer'] ?? ''));
        $industry = $validated['industry'];
        $stage = $validated['stage'];

        $prompt = implode("\n", [
            'Act as a startup advisor and business idea validator.',
            'Business idea: '.$idea,
            'Target customer: '.($targetCustomer !== '' ? $targetCustomer : 'Not provided'),
            'Industry: '.$industry,
            'Stage: '.$stage,
            '',
            'Return ONLY valid JSON with this exact structure:',
            '{',
            '  "headline": "string",',
            '  "idea_summary": "string",',
            '  "market_fit_score": "string",',
            '  "market_fit_analysis": "string",',
            '  "strengths": ["string"],',
            '  "risks": ["string"],',
            '  "improvements": ["string"],',
            '  "competitor_analysis": [',
            '    {',
            '      "competitor_type": "string",',
            '      "threat": "string",',
            '      "differentiation": "string"',
            '    }',
            '  ],',
            '  "idea_library": ["string"],',
            '  "pitch_deck_outline": ["string"],',
            '  "investor_ready_export": {',
            '    "one_liner": "string",',
            '    "problem": "string",',
            '    "solution": "string",',
            '    "traction_hint": "string"',
            '  }',
            '}',
            '',
            'Rules:',
            '- market_fit_score should be a score like "7/10" with realistic judgment.',
            '- strengths: exactly 4 items.',
            '- risks: exactly 4 items.',
            '- improvements: exactly 5 items.',
            '- competitor_analysis: exactly 3 items.',
            '- idea_library: exactly 4 adjacent or related business ideas.',
            '- pitch_deck_outline: exactly 8 slide titles with short detail in each line.',
            '- investor_ready_export should sound concise and pitch-ready.',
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
                        'content' => 'You analyze startup ideas and always return clean JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.8,
                'max_tokens' => 1900,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to validate the business idea.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $payload = $this->parsePayload($content);

        if ($payload === null) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse the business idea analysis.',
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
        $ideaSummary = $this->sanitizeText((string) ($decoded['idea_summary'] ?? ''), 700);
        $marketFitScore = $this->sanitizeText((string) ($decoded['market_fit_score'] ?? ''), 40);
        $marketFitAnalysis = $this->sanitizeText((string) ($decoded['market_fit_analysis'] ?? ''), 700);
        $strengths = $this->sanitizeStringList($decoded['strengths'] ?? [], 4, 220);
        $risks = $this->sanitizeStringList($decoded['risks'] ?? [], 4, 220);
        $improvements = $this->sanitizeStringList($decoded['improvements'] ?? [], 5, 220);
        $competitorAnalysis = $this->sanitizeCompetitors($decoded['competitor_analysis'] ?? []);
        $ideaLibrary = $this->sanitizeStringList($decoded['idea_library'] ?? [], 4, 180);
        $pitchDeckOutline = $this->sanitizeStringList($decoded['pitch_deck_outline'] ?? [], 8, 240);

        $export = is_array($decoded['investor_ready_export'] ?? null) ? $decoded['investor_ready_export'] : [];
        $oneLiner = $this->sanitizeText((string) ($export['one_liner'] ?? ''), 220);
        $problem = $this->sanitizeText((string) ($export['problem'] ?? ''), 320);
        $solution = $this->sanitizeText((string) ($export['solution'] ?? ''), 320);
        $tractionHint = $this->sanitizeText((string) ($export['traction_hint'] ?? ''), 240);

        if (
            $headline === '' ||
            $ideaSummary === '' ||
            $marketFitScore === '' ||
            $marketFitAnalysis === '' ||
            $strengths === [] ||
            $risks === [] ||
            $improvements === [] ||
            $competitorAnalysis === [] ||
            $ideaLibrary === [] ||
            $pitchDeckOutline === [] ||
            $oneLiner === '' ||
            $problem === '' ||
            $solution === '' ||
            $tractionHint === ''
        ) {
            return null;
        }

        return [
            'headline' => $headline,
            'idea_summary' => $ideaSummary,
            'market_fit_score' => $marketFitScore,
            'market_fit_analysis' => $marketFitAnalysis,
            'strengths' => $strengths,
            'risks' => $risks,
            'improvements' => $improvements,
            'competitor_analysis' => $competitorAnalysis,
            'idea_library' => $ideaLibrary,
            'pitch_deck_outline' => $pitchDeckOutline,
            'investor_ready_export' => [
                'one_liner' => $oneLiner,
                'problem' => $problem,
                'solution' => $solution,
                'traction_hint' => $tractionHint,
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

    private function sanitizeCompetitors(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $competitorType = $this->sanitizeText((string) ($item['competitor_type'] ?? ''), 140);
            $threat = $this->sanitizeText((string) ($item['threat'] ?? ''), 220);
            $differentiation = $this->sanitizeText((string) ($item['differentiation'] ?? ''), 220);

            if ($competitorType === '' || $threat === '' || $differentiation === '') {
                continue;
            }

            $clean[] = [
                'competitor_type' => $competitorType,
                'threat' => $threat,
                'differentiation' => $differentiation,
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

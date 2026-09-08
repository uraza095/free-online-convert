<?php

namespace App\Http\Controllers\YouTube;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class YouTubeSeoDescriptionGeneratorController extends Controller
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
        $tone = $validated['tone'];
        $language = $validated['language'];

        $prompt = implode("\n", [
            'Write a YouTube SEO description for a video.',
            '',
            'Topic: '.$topic,
            'Tone: '.$tone,
            'Language: '.$language,
            '',
            'Rules:',
            '- Output ONLY plain text (no markdown code fences).',
            '- First 2 lines must be highly compelling and include the main keyword.',
            '- Include a short summary, then 4-7 bullet-style lines (use hyphens) with key takeaways.',
            '- Add a short CTA to like/subscribe/comment.',
            '- End with 5-10 relevant hashtags on one line.',
            '- Do not include links.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(35)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a YouTube SEO copywriter. You write descriptions that are readable, keyword-rich, and formatted for YouTube.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.75,
                'max_tokens' => 900,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate description.',
            ], 502);
        }

        $description = (string) data_get($response->json(), 'choices.0.message.content', '');
        $description = trim($description);

        if ($description === '') {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Empty description received.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'description' => $description,
        ]);
    }
}

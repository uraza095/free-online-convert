<?php

namespace App\Http\Controllers\YouTube;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class YouTubeVideoOutlineGeneratorController extends Controller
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
            'title' => ['required', 'string', 'max:300'],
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

        $title = trim($validated['title']);
        $language = $validated['language'];

        $prompt = implode("\n", [
            'Create a detailed YouTube video outline for a video.',
            '',
            'Video title: '.$title,
            'Language: '.$language,
            'Target duration: 8-10 minutes',
            '',
            'Rules:',
            '- Output ONLY plain text (no markdown code fences).',
            '- Use timestamps like 0:00, 0:30, 1:15, etc.',
            '- Include: Hook, Intro, Main Sections, B-roll / visuals suggestions, and Outro + CTA.',
            '- Keep sections practical and specific to the title.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(40)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a YouTube producer. You create clear, structured video outlines with timestamps.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 1200,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate outline.',
            ], 502);
        }

        $outline = (string) data_get($response->json(), 'choices.0.message.content', '');
        $outline = trim($outline);

        if ($outline === '') {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Empty outline received.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'outline' => $outline,
        ]);
    }
}

<?php

namespace App\Http\Controllers\TikTok;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TikTokScriptWriterController extends Controller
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

        $lengths = [
            '30 to 60 seconds',
            '30 seconds',
            '60 seconds',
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
            'topic' => ['required', 'string', 'max:600'],
            'tone' => ['required', 'string', 'in:'.implode(',', $tones)],
            'length' => ['required', 'string', 'in:'.implode(',', $lengths)],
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
        $length = $validated['length'];
        $language = $validated['language'];

        $prompt = implode("\n", [
            'Write a TikTok video script.',
            '',
            'Topic: '.$topic,
            'Tone: '.$tone,
            'Length: '.$length,
            'Language: '.$language,
            '',
            'Requirements:',
            '- Output only the script text (no JSON, no markdown fences).',
            '- Include a strong hook in the first line.',
            '- Break into short lines for easy reading.',
            '- Include on-screen text cues like: [On-screen text: ...] when helpful.',
            '- Include simple scene/beat cues like: [Cut], [B-roll], [Demo] when helpful.',
            '- End with a clear call-to-action.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(35)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You write concise, high-performing TikTok scripts.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.8,
                'max_tokens' => 900,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate script.',
            ], 502);
        }

        $script = (string) data_get($response->json(), 'choices.0.message.content', '');
        $script = trim($script);

        if ($script === '') {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Empty script received.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'script' => $script,
        ]);
    }
}

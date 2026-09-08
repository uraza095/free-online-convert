<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InstagramReelScriptWriterController extends Controller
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
            'topic' => ['required', 'string', 'max:800'],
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
            'Write a high-converting Instagram Reel script.',
            '',
            'Topic: '.$topic,
            'Tone: '.$tone,
            'Estimated Length: '.$length,
            'Language: '.$language,
            '',
            'Requirements:',
            '- Output only the script (no markdown fences, no intro text).',
            '- Start with a strong hook in the first 1-2 lines.',
            '- Use short lines for easy reading and filming.',
            '- Include on-screen text cues like: [On-screen text: ...].',
            '- Include simple scene/beat cues like: [Cut], [B-roll], [Demo] when helpful.',
            '- Include a clear CTA at the end.',
            '- Keep it aligned to Instagram Reels pacing.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(40)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a social media strategist specializing in Instagram Reels.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.75,
                'max_tokens' => 1000,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate script. Please try again.',
            ], 502);
        }

        $script = (string) data_get($response->json(), 'choices.0.message.content', '');
        $script = trim($script);

        return response()->json([
            'ok' => true,
            'script' => $script,
        ]);
    }
}

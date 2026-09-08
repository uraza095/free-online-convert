<?php

namespace App\Http\Controllers\YouTube;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class YouTubeScriptWriterController extends Controller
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
            'Write a full YouTube video script.',
            '',
            'Topic: '.$topic,
            'Tone: '.$tone,
            'Language: '.$language,
            'Target duration: 6-8 minutes',
            '',
            'Rules:',
            '- Output ONLY plain text (no markdown code fences).',
            '- Include a strong Hook (first 10 seconds), then Intro, then structured sections, then Outro + CTA.',
            '- Add short on-screen prompts and B-roll ideas in brackets like [ON SCREEN: ...] and [B-ROLL: ...].',
            '- Use short paragraphs and natural spoken language.',
            '- Avoid repeating the same phrases.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(40)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a YouTube scriptwriter. You write engaging, clear scripts with strong pacing and simple visuals notes.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.8,
                'max_tokens' => 1400,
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

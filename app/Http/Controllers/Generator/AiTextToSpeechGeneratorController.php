<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AiTextToSpeechGeneratorController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $voices = [
            'alloy',
            'echo',
            'fable',
            'onyx',
            'nova',
            'shimmer',
        ];

        $models = [
            'tts-1',
            'tts-1-hd',
        ];

        $formats = [
            'mp3',
            'opus',
            'aac',
            'flac',
            'wav',
            'pcm',
        ];

        $validated = $request->validate([
            'text' => ['required', 'string', 'max:2000'],
            'voice' => ['required', 'string', 'in:'.implode(',', $voices)],
            'model' => ['required', 'string', 'in:'.implode(',', $models)],
            'format' => ['required', 'string', 'in:'.implode(',', $formats)],
            'speed' => ['required', 'numeric', 'min:0.25', 'max:4.0'],
        ]);

        $apiKey = config('services.openai.key');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured.',
            ], 500);
        }

        try {
            $response = Http::withToken($apiKey)
                ->timeout(60)
                ->post('https://api.openai.com/v1/audio/speech', [
                    'model' => $validated['model'],
                    'input' => $validated['text'],
                    'voice' => $validated['voice'],
                    'response_format' => $validated['format'],
                    'speed' => (float) $validated['speed'],
                ]);

            if (! $response->ok()) {
                $error = $response->json('error.message') ?? 'Failed to generate audio from OpenAI.';
                return response()->json([
                    'ok' => false,
                    'error' => 'openai_request_failed',
                    'message' => $error,
                ], 502);
            }

            $extension = $validated['format'];
            $filename = 'tts_' . Str::random(16) . '.' . $extension;
            $path = 'audio/tts/' . $filename;

            Storage::disk('public')->put($path, $response->body());

            return response()->json([
                'ok' => true,
                'url' => '/storage/' . $path,
                'filename' => $filename,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => 'server_error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }
}

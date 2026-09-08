<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RandomAnimeCharacterImageController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'max:40'],
            'age' => ['required', 'integer', 'min:14', 'max:40'],
            'hair_color' => ['required', 'string', 'max:60'],
            'eye_color' => ['required', 'string', 'max:60'],
            'personality' => ['required', 'string', 'max:120'],
            'special_ability' => ['required', 'string', 'max:140'],
        ]);

        $apiKey = config('services.openai.key');
        $imageModel = config('services.openai.image_model', 'gpt-image-1');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured.',
            ], 500);
        }

        $prompt = implode(' ', [
            'Create a polished original anime character portrait.',
            'Bust-up character art, clean detailed anime style, vibrant colors, high quality.',
            'Character name:',
            $validated['name'].'.',
            'Type:',
            $validated['type'].'.',
            'Age:',
            $validated['age'].'.',
            'Hair color:',
            $validated['hair_color'].'.',
            'Eye color:',
            $validated['eye_color'].'.',
            'Personality:',
            $validated['personality'].'.',
            'Special ability theme:',
            $validated['special_ability'].'.',
            'One character only, centered composition, expressive pose, fantasy anime background.',
            'No text, no watermark, no logo, no extra people.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(120)
            ->post('https://api.openai.com/v1/images/generations', [
                'model' => $imageModel,
                'prompt' => $prompt,
                'size' => '1024x1536',
                'quality' => 'medium',
                'output_format' => 'png',
                'moderation' => 'auto',
                'n' => 1,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_image_request_failed',
                'message' => (string) data_get($response->json(), 'error.message', 'Failed to generate anime character image.'),
            ], 502);
        }

        $imageBase64 = (string) data_get($response->json(), 'data.0.b64_json', '');
        if ($imageBase64 === '') {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_image_response',
                'message' => 'No image data returned from OpenAI.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'image_data_url' => 'data:image/png;base64,'.$imageBase64,
            'revised_prompt' => data_get($response->json(), 'data.0.revised_prompt'),
        ]);
    }
}

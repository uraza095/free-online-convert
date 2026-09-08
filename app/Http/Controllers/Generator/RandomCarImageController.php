<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RandomCarImageController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'make' => ['required', 'string', 'max:80'],
            'model' => ['required', 'string', 'max:120'],
            'year' => ['required', 'integer', 'min:1950', 'max:2026'],
            'type' => ['required', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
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

        $prompt = implode(' ', array_filter([
            'Generate a realistic high-quality automotive photo of a',
            $validated['year'],
            $validated['make'],
            $validated['model'].'.',
            'Vehicle type:',
            $validated['type'].'.',
            isset($validated['country']) && $validated['country'] !== '' ? 'Brand origin: '.$validated['country'].'.' : null,
            'Show a single car only.',
            'Front three-quarter angle.',
            'Clean studio or outdoor editorial lighting.',
            'Highly detailed, photoreal, premium car photography style.',
            'No people, no license plate text, no watermark, no logo overlay, no captions.',
        ]));

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(120)
            ->post('https://api.openai.com/v1/images/generations', [
                'model' => $imageModel,
                'prompt' => $prompt,
                'size' => '1536x1024',
                'quality' => 'medium',
                'output_format' => 'png',
                'moderation' => 'auto',
                'n' => 1,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_image_request_failed',
                'message' => (string) data_get($response->json(), 'error.message', 'Failed to generate car image.'),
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

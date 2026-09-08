<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InstagramPostGeneratorController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $styles = [
            'editorial',
            'minimal',
            'luxury',
            'modern',
            'playful',
            'bold',
            'cinematic',
            'illustration',
        ];

        $moods = [
            'clean',
            'energetic',
            'elegant',
            'cozy',
            'premium',
            'dramatic',
            'bright',
            'trendy',
        ];

        $formats = [
            'square',
            'portrait',
            'landscape',
        ];

        $validated = $request->validate([
            'details' => ['required', 'string', 'max:1500'],
            'style' => ['required', 'string', 'in:'.implode(',', $styles)],
            'mood' => ['required', 'string', 'in:'.implode(',', $moods)],
            'format' => ['required', 'string', 'in:'.implode(',', $formats)],
            'brand_colors' => ['nullable', 'string', 'max:160'],
            'text_overlay' => ['nullable', 'string', 'max:120'],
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

        $format = $validated['format'];
        $size = match ($format) {
            'portrait' => '1024x1536',
            'landscape' => '1536x1024',
            default => '1024x1024',
        };

        $promptParts = [
            'Create a polished, scroll-stopping Instagram post image.',
            'Main image details: '.trim($validated['details']),
            'Visual style: '.$validated['style'].'.',
            'Mood: '.$validated['mood'].'.',
            'Canvas format: '.$format.'.',
            'The image should feel professionally art-directed and optimized for an Instagram feed.',
            'Use a clean composition with strong focal hierarchy and premium social media aesthetics.',
            'No watermark, no logo, and no platform UI elements.',
        ];

        $brandColors = trim((string) ($validated['brand_colors'] ?? ''));
        if ($brandColors !== '') {
            $promptParts[] = 'Preferred brand colors: '.$brandColors.'.';
        }

        $textOverlay = trim((string) ($validated['text_overlay'] ?? ''));
        if ($textOverlay !== '') {
            $promptParts[] = 'Include this short headline as part of the design if it can be rendered cleanly and legibly: "'.$textOverlay.'".';
            $promptParts[] = 'Keep any text minimal, centered or well-aligned, and visually integrated into the design.';
        } else {
            $promptParts[] = 'Do not add any text overlay unless it is essential to the composition.';
        }

        $prompt = implode(' ', $promptParts);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(180)
            ->post('https://api.openai.com/v1/images/generations', [
                'model' => $imageModel,
                'prompt' => $prompt,
                'size' => $size,
                'quality' => 'high',
                'output_format' => 'png',
                'n' => 1,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_image_generation_failed',
                'message' => (string) data_get($response->json(), 'error.message', 'Failed to generate Instagram post image.'),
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
            'format' => $format,
            'size' => $size,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Images;

use App\Http\Controllers\Controller;
use App\Models\ImageStyleCategory;
use App\Models\Tool;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ImageStyleGeneratorController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = ImageStyleCategory::query()
            ->with(['tools' => function ($query): void {
                $query
                    ->with('platform')
                    ->where('is_active', true)
                    ->whereHas('platform', fn ($platformQuery) => $platformQuery->where('key', 'images'))
                    ->orderBy('sort_order')
                    ->orderBy('label');
            }])
            ->orderBy('tool_name')
            ->get()
            ->map(function (ImageStyleCategory $category): array {
                return [
                    'id' => $category->id,
                    'name' => $category->tool_name,
                    'url' => $category->tool_url,
                    'tools' => $category->tools->map(fn (Tool $tool): array => [
                        'id' => $tool->id,
                        'slug' => $tool->slug,
                        'label' => $tool->label,
                        'description' => $tool->description ?: $tool->page_intro,
                        'feature_image_url' => $this->publicImageUrl($tool->feature_image_path),
                        'tool_url' => url($tool->slug),
                    ])->values(),
                ];
            })
            ->filter(fn (array $category): bool => $category['tools']->isNotEmpty())
            ->values();

        if ($categories->isEmpty()) {
            $imagePlatform = collect(config('social_tools', []))
                ->first(fn ($platform): bool => ($platform['key'] ?? null) === 'images');

            $configuredTools = is_array($imagePlatform['tools'] ?? null) ? $imagePlatform['tools'] : [];
            $configuredSlugs = array_values(array_filter(array_map(
                fn ($tool): string => (string) ($tool['slug'] ?? ''),
                $configuredTools,
            )));

            $toolRecordsBySlug = Tool::query()
                ->whereIn('slug', $configuredSlugs)
                ->get()
                ->keyBy('slug');

            $fallbackTools = collect($configuredTools)
                ->map(function (array $configuredTool) use ($toolRecordsBySlug): array {
                    $slug = (string) ($configuredTool['slug'] ?? '');
                    $tool = $toolRecordsBySlug->get($slug);

                    return [
                        'id' => $tool?->id,
                        'slug' => $slug,
                        'label' => (string) ($tool?->label ?? ($configuredTool['label'] ?? 'Untitled Tool')),
                        'description' => $tool?->description ?: $tool?->page_intro,
                        'feature_image_url' => $this->publicImageUrl($tool?->feature_image_path),
                        'tool_url' => url($slug),
                    ];
                })
                ->filter(fn (array $tool): bool => $tool['slug'] !== '')
                ->values();

            if ($fallbackTools->isNotEmpty()) {
                $categories = collect([[
                    'id' => null,
                    'name' => (string) ($imagePlatform['label'] ?? 'Image Style Prompt'),
                    'url' => url('/image-style-prompt'),
                    'tools' => $fallbackTools,
                ]]);
            }
        }

        return response()->json([
            'ok' => true,
            'categories' => $categories,
        ]);
    }

    private function publicImageUrl(?string $path): ?string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (! str_starts_with($path, 'public/')) {
            $path = 'public/'.$path;
        }

        return url($path);
    }

    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tool_slug' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:10240'],
        ]);

        $tool = Tool::query()
            ->with('platform')
            ->where('slug', $validated['tool_slug'])
            ->first();

        if (! $tool || ($tool->platform?->key !== 'images')) {
            return response()->json([
                'ok' => false,
                'error' => 'invalid_image_tool',
                'message' => 'The selected image tool could not be found.',
            ], 404);
        }

        $adminPrompt = trim((string) $tool->image_prompt);
        if ($adminPrompt === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_admin_prompt',
                'message' => 'This image style prompt does not have an admin prompt yet.',
            ], 422);
        }

        $apiKey = config('services.openai.key');
        $imageModel = config('services.openai.image_model', 'gpt-image-1');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured.',
            ], 500);
        }

        $sourceImage = $request->file('image');
        if (! $sourceImage) {
            return response()->json([
                'ok' => false,
                'error' => 'missing_image',
                'message' => 'Please upload an image.',
            ], 422);
        }

        $prompt = trim(implode(' ', array_filter([
            $adminPrompt,
            'Use the uploaded image as the source image.',
            'Preserve the exact same person, face, identity, hairstyle, body shape, pose, skin tone, framing, and overall likeness from the uploaded photo.',
            'Preserve the original gender presentation and sex characteristics of the uploaded subject.',
            'If the uploaded subject is a woman, keep the subject clearly as a woman in the final image.',
            'If the uploaded subject is a man, keep the subject clearly as a man in the final image.',
            'Do not change the character into another person.',
            'Do not invent a new face, new hairstyle, new body, or different facial structure.',
            'Do not masculinize or feminize the uploaded subject.',
            'Ignore any style instruction that changes the subject into a different gender, different person, or different identity.',
            'Only restyle the original uploaded subject into the requested visual style.',
            'Keep the uploaded subject clearly recognizable as the same person from the source image.',
            'Return one final high-quality edited image only.',
            'No text, no watermark, no logo.',
        ])));

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(180)
            ->attach(
                'image',
                file_get_contents($sourceImage->getRealPath()),
                $sourceImage->getClientOriginalName(),
            )
            ->post('https://api.openai.com/v1/images/edits', [
                'model' => $imageModel,
                'prompt' => $prompt,
                'size' => '1024x1536',
                'quality' => 'high',
                'output_format' => 'png',
                'n' => 1,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_image_edit_failed',
                'message' => (string) data_get($response->json(), 'error.message', 'Failed to generate styled image.'),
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

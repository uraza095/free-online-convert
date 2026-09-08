<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RandomAddressController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'country' => ['required', 'string', 'max:80'],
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

        $country = trim($validated['country']);

        $prompt = implode("\n", [
            'Generate one fictional but realistic postal address for testing.',
            'Return ONLY valid JSON with no markdown.',
            'Use this exact JSON shape:',
            '{"address":"","city":"","state":"","country":"","zipcode":""}',
            '',
            'Rules:',
            '- The address must match the selected country.',
            '- The data must look realistic but should be fictional/sample data for demos and forms.',
            '- address should be a street address line only.',
            '- city should be a real-looking city/locality name.',
            '- state should be the state, province, region, county, or equivalent administrative area.',
            '- country must match the selected country name.',
            '- zipcode must match the country postal style.',
            '- Keep every field short and clean.',
            '',
            'Selected country: '.$country,
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(60)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You generate clean structured sample address data for form testing.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.9,
                'max_tokens' => 250,
                'response_format' => [
                    'type' => 'json_object',
                ],
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate address.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $payload = json_decode($content, true);

        if (! is_array($payload)) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse generated address.',
            ], 502);
        }

        $address = [
            'address' => $this->cleanText((string) ($payload['address'] ?? '')),
            'city' => $this->cleanText((string) ($payload['city'] ?? '')),
            'state' => $this->cleanText((string) ($payload['state'] ?? '')),
            'country' => $this->cleanText((string) ($payload['country'] ?? $country)),
            'zipcode' => $this->cleanText((string) ($payload['zipcode'] ?? '')),
        ];

        if ($address['address'] === '' || $address['city'] === '' || $address['state'] === '' || $address['country'] === '' || $address['zipcode'] === '') {
            return response()->json([
                'ok' => false,
                'error' => 'incomplete_openai_response',
                'message' => 'Generated address is incomplete.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'address' => $address,
        ]);
    }

    private function cleanText(string $value): string
    {
        $value = trim($value);
        $value = preg_replace('/\s+/', ' ', $value) ?? '';

        return trim($value);
    }
}

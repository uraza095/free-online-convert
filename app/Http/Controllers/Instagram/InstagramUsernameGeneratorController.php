<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InstagramUsernameGeneratorController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'account_type' => ['required', 'string', 'in:Personal,Business'],
            'account_category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:400'],
            'language' => ['required', 'string', 'max:40'],
            'count' => ['nullable', 'integer', 'min:5', 'max:50'],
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

        $count = (int) ($validated['count'] ?? 20);
        $accountType = $validated['account_type'];
        $category = $validated['account_category'];
        $description = $validated['description'];
        $language = $validated['language'];

        $prompt = implode("\n", [
            'Generate '.$count.' Instagram username ideas.',
            '',
            'Account type: '.$accountType,
            'Account category: '.$category,
            'Description: '.$description,
            'Language style: '.$language,
            '',
            'Rules:',
            '- Return ONLY valid JSON (no markdown).',
            '- Output must be an array of strings.',
            '- Each username must be 3-30 characters.',
            '- Only use letters (a-z), numbers (0-9), underscores (_), and dots (.). No spaces.',
            '- Do not start or end with a dot. No double dots.',
            '- Keep them easy to read and brandable.',
            '- All usernames must be unique.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(25)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You generate brandable Instagram usernames. Follow the requested output format strictly.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.9,
                'max_tokens' => 900,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate usernames.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $usernames = $this->parseUsernames($content);

        if ($usernames === []) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse generated usernames.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'usernames' => array_slice($usernames, 0, $count),
        ]);
    }

    private function parseUsernames(string $content): array
    {
        $content = trim($content);
        if ($content === '') {
            return [];
        }

        $decoded = json_decode($content, true);
        if (is_array($decoded)) {
            $items = array_values($decoded);
            $clean = [];
            foreach ($items as $item) {
                if (! is_string($item)) {
                    continue;
                }
                $candidate = $this->sanitizeUsername($item);
                if ($candidate !== null) {
                    $clean[] = $candidate;
                }
            }

            return array_values(array_unique($clean));
        }

        $lines = preg_split('/\r\n|\r|\n/', $content) ?: [];
        $clean = [];
        foreach ($lines as $line) {
            $line = trim($line);
            $line = preg_replace('/^[\-\*\d\.\)\s]+/', '', $line) ?? '';
            $candidate = $this->sanitizeUsername($line);
            if ($candidate !== null) {
                $clean[] = $candidate;
            }
        }

        return array_values(array_unique($clean));
    }

    private function sanitizeUsername(string $value): ?string
    {
        $candidate = strtolower(trim($value));
        $candidate = ltrim($candidate, '@');
        $candidate = preg_replace('/\s+/', '', $candidate) ?? '';

        if (! preg_match('/^[a-z0-9._]{3,30}$/', $candidate)) {
            return null;
        }
        if (str_starts_with($candidate, '.') || str_ends_with($candidate, '.')) {
            return null;
        }
        if (str_contains($candidate, '..')) {
            return null;
        }

        return $candidate;
    }
}

<?php

namespace App\Http\Controllers\TikTok;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TikTokEngagementInsightsController extends Controller
{
    public function analyze(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => ['nullable', 'string', 'max:80'],
            'followers' => ['nullable', 'integer', 'min:0', 'max:2000000000'],
            'avg_views' => ['nullable', 'integer', 'min:0', 'max:2000000000'],
            'avg_likes' => ['nullable', 'integer', 'min:0', 'max:2000000000'],
            'avg_comments' => ['nullable', 'integer', 'min:0', 'max:2000000000'],
            'avg_shares' => ['nullable', 'integer', 'min:0', 'max:2000000000'],
            'language' => ['nullable', 'string', 'max:40'],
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

        $username = trim((string) ($validated['username'] ?? ''));
        $followers = (int) ($validated['followers'] ?? 0);
        $avgViews = (int) ($validated['avg_views'] ?? 0);
        $avgLikes = (int) ($validated['avg_likes'] ?? 0);
        $avgComments = (int) ($validated['avg_comments'] ?? 0);
        $avgShares = (int) ($validated['avg_shares'] ?? 0);
        $language = trim((string) ($validated['language'] ?? 'English'));

        $payload = [
            'username' => $username === '' ? null : $username,
            'followers' => $followers,
            'avg_views' => $avgViews,
            'avg_likes' => $avgLikes,
            'avg_comments' => $avgComments,
            'avg_shares' => $avgShares,
            'language' => $language,
        ];

        $prompt = implode("\n", [
            'Analyze TikTok engagement based on these numbers.',
            'Return ONLY valid JSON (no markdown).',
            '',
            'Input JSON:',
            json_encode($payload, JSON_UNESCAPED_SLASHES),
            '',
            'Compute:',
            '- engagements = avg_likes + avg_comments + avg_shares',
            '- engagement_rate_by_views_percent = engagements / avg_views * 100 (if avg_views > 0)',
            '- engagement_rate_by_followers_percent = engagements / followers * 100 (if followers > 0)',
            '',
            'Output JSON schema:',
            '{',
            '  "summary": string,',
            '  "engagement_rate_by_views_percent": number|null,',
            '  "engagement_rate_by_followers_percent": number|null,',
            '  "strengths": string[],',
            '  "improvements": string[],',
            '  "next_video_ideas": string[]',
            '}',
            '',
            'Constraints:',
            '- Keep arrays to max 5 items each.',
            '- Write in the provided language.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You analyze social media metrics and give actionable recommendations. Follow output format strictly.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.6,
                'max_tokens' => 650,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to analyze engagement.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $decoded = json_decode($content, true);

        if (! is_array($decoded)) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse AI response.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'analysis' => $decoded,
        ]);
    }
}

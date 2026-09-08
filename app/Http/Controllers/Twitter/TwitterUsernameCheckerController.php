<?php

namespace App\Http\Controllers\Twitter;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TwitterUsernameCheckerController extends Controller
{
    public function check(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:30'],
        ]);

        $username = trim($validated['username']);
        $username = ltrim($username, '@');
        $username = preg_replace('/[^A-Za-z0-9_]/', '', $username) ?? '';

        if ($username === '') {
            return response()->json([
                'ok' => false,
                'error' => 'invalid_username',
                'message' => 'Please enter a valid Twitter username.',
            ], 422);
        }

        try {
            $res = Http::withHeaders([
                'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                'accept' => 'application/json',
            ])
                ->timeout(12)
                ->get('https://cdn.syndication.twimg.com/widgets/followbutton/info.json', [
                    'screen_names' => $username,
                ]);

            if (! $res->ok()) {
                return response()->json([
                    'ok' => false,
                    'error' => 'twitter_request_failed',
                    'message' => 'Failed to check username.',
                ], 502);
            }

            $data = $res->json();
            $exists = is_array($data) && count($data) > 0;

            return response()->json([
                'ok' => true,
                'username' => $username,
                'exists' => $exists,
            ]);
        } catch (\Throwable) {
            return response()->json([
                'ok' => false,
                'error' => 'network_error',
                'message' => 'Network error. Please try again.',
            ], 502);
        }
    }
}

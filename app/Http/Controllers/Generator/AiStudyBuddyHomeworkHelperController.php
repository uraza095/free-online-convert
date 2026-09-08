<?php

namespace App\Http\Controllers\Generator;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiStudyBuddyHomeworkHelperController extends Controller
{
    public function generate(Request $request): JsonResponse
    {
        $subjects = [
            'general',
            'math',
            'science',
            'physics',
            'chemistry',
            'biology',
            'english',
            'history',
            'economics',
            'computer-science',
        ];

        $levels = [
            'school',
            'college',
            'university',
        ];

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:2500'],
            'subject' => ['required', 'string', 'in:'.implode(',', $subjects)],
            'level' => ['required', 'string', 'in:'.implode(',', $levels)],
            'exam_days_left' => ['nullable', 'integer', 'min:0', 'max:365'],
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

        $question = trim($validated['question']);
        $subject = $validated['subject'];
        $level = $validated['level'];
        $examDaysLeft = array_key_exists('exam_days_left', $validated) ? (string) $validated['exam_days_left'] : 'not provided';

        $prompt = implode("\n", [
            'Act as a friendly AI study buddy and homework helper.',
            'Student question or concept: '.$question,
            'Subject: '.$subject,
            'Level: '.$level,
            'Exam days left: '.$examDaysLeft,
            '',
            'Return ONLY valid JSON with this exact structure:',
            '{',
            '  "headline": "string",',
            '  "simple_explanation": "string",',
            '  "step_by_step_help": ["string"],',
            '  "practice_problems": [',
            '    {',
            '      "question": "string",',
            '      "answer": "string"',
            '    }',
            '  ],',
            '  "flashcards": [',
            '    {',
            '      "front": "string",',
            '      "back": "string"',
            '    }',
            '  ],',
            '  "common_mistakes": ["string"],',
            '  "exam_countdown_tip": "string",',
            '  "peer_comparison_tip": "string"',
            '}',
            '',
            'Rules:',
            '- simple_explanation should be easy to understand for the selected level.',
            '- step_by_step_help: exactly 5 steps.',
            '- practice_problems: exactly 4 items with short answers.',
            '- flashcards: exactly 5 items.',
            '- common_mistakes: exactly 3 items.',
            '- exam_countdown_tip should mention the time left if provided.',
            '- peer_comparison_tip should motivate the student without being negative.',
            '- Avoid markdown and do not wrap JSON in code fences.',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You explain concepts simply for students and always return clean JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 1800,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to generate the study helper response.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $payload = $this->parsePayload($content);

        if ($payload === null) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse the study helper response.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'result' => $payload,
        ]);
    }

    private function parsePayload(string $content): ?array
    {
        $decoded = $this->decodeJsonObject($content);
        if (! is_array($decoded)) {
            return null;
        }

        $headline = $this->sanitizeText((string) ($decoded['headline'] ?? ''), 180);
        $simpleExplanation = $this->sanitizeText((string) ($decoded['simple_explanation'] ?? ''), 900);
        $stepByStepHelp = $this->sanitizeStringList($decoded['step_by_step_help'] ?? [], 5, 220);
        $practiceProblems = $this->sanitizePracticeProblems($decoded['practice_problems'] ?? []);
        $flashcards = $this->sanitizeFlashcards($decoded['flashcards'] ?? []);
        $commonMistakes = $this->sanitizeStringList($decoded['common_mistakes'] ?? [], 3, 220);
        $examCountdownTip = $this->sanitizeText((string) ($decoded['exam_countdown_tip'] ?? ''), 300);
        $peerComparisonTip = $this->sanitizeText((string) ($decoded['peer_comparison_tip'] ?? ''), 300);

        if (
            $headline === '' ||
            $simpleExplanation === '' ||
            $stepByStepHelp === [] ||
            $practiceProblems === [] ||
            $flashcards === [] ||
            $commonMistakes === [] ||
            $examCountdownTip === '' ||
            $peerComparisonTip === ''
        ) {
            return null;
        }

        return [
            'headline' => $headline,
            'simple_explanation' => $simpleExplanation,
            'step_by_step_help' => $stepByStepHelp,
            'practice_problems' => $practiceProblems,
            'flashcards' => $flashcards,
            'common_mistakes' => $commonMistakes,
            'exam_countdown_tip' => $examCountdownTip,
            'peer_comparison_tip' => $peerComparisonTip,
        ];
    }

    private function decodeJsonObject(string $content): ?array
    {
        $content = trim($content);
        if ($content === '') {
            return null;
        }

        $decoded = json_decode($content, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $start = strpos($content, '{');
        $end = strrpos($content, '}');
        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $jsonChunk = substr($content, $start, $end - $start + 1);
        $decoded = json_decode($jsonChunk, true);

        return is_array($decoded) ? $decoded : null;
    }

    private function sanitizePracticeProblems(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $question = $this->sanitizeText((string) ($item['question'] ?? ''), 260);
            $answer = $this->sanitizeText((string) ($item['answer'] ?? ''), 260);

            if ($question === '' || $answer === '') {
                continue;
            }

            $clean[] = [
                'question' => $question,
                'answer' => $answer,
            ];
        }

        return array_slice($clean, 0, 4);
    }

    private function sanitizeFlashcards(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $front = $this->sanitizeText((string) ($item['front'] ?? ''), 180);
            $back = $this->sanitizeText((string) ($item['back'] ?? ''), 240);

            if ($front === '' || $back === '') {
                continue;
            }

            $clean[] = [
                'front' => $front,
                'back' => $back,
            ];
        }

        return array_slice($clean, 0, 5);
    }

    private function sanitizeStringList(mixed $items, int $limit, int $maxLength): array
    {
        if (! is_array($items)) {
            return [];
        }

        $clean = [];
        foreach ($items as $item) {
            if (! is_string($item)) {
                continue;
            }

            $candidate = $this->sanitizeText($item, $maxLength);
            if ($candidate !== '') {
                $clean[] = $candidate;
            }
        }

        return array_slice(array_values(array_unique($clean)), 0, $limit);
    }

    private function sanitizeText(string $value, int $maxLength): string
    {
        $value = trim($value);
        $value = preg_replace('/\r\n|\r/', "\n", $value) ?? '';
        $value = preg_replace('/[ \t]+/', ' ', $value) ?? '';
        $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? '';
        $value = trim($value, " \t\n\r\0\x0B\"'");

        if ($value === '') {
            return '';
        }

        if (mb_strlen($value) > $maxLength) {
            $value = trim(mb_substr($value, 0, $maxLength));
        }

        return $value;
    }
}

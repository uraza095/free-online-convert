<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminPlatformController extends Controller
{
    private const REMOVED_PLATFORM_KEYS = [
        'discord',
        'linkedin',
        'reddit',
        'snapchat',
        'twitch',
        'images',
    ];

    public function index(Request $request): View
    {
        $this->ensureConfiguredPlatformsExist();

        $search = trim((string) $request->query('q', ''));
        $sort = trim((string) $request->query('sort', 'sort_order'));
        $direction = strtolower((string) $request->query('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = Platform::query()
            ->whereNotIn('key', self::REMOVED_PLATFORM_KEYS)
            ->withCount('tools');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('label', 'like', '%'.$search.'%')
                    ->orWhere('key', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        if ($sort === 'views') {
            $query->orderBy('views', $direction);
        } elseif ($sort === 'tools_count') {
            $query->orderBy('tools_count', $direction);
        } elseif ($sort === 'label') {
            $query->orderBy('label', $direction);
        } else {
            $query->orderBy('sort_order', $direction)->orderBy('label');
        }

        $categories = $query
            ->paginate(20)
            ->withQueryString();

        return view('admin.categories.index', [
            'categories' => $categories,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function edit(Platform $category): View
    {
        $category->load(['tools' => function ($q) {
            $q->orderBy('sort_order')->orderBy('label');
        }]);

        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(Request $request, Platform $category): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'page_title' => ['nullable', 'string', 'max:255'],
            'page_intro' => ['nullable', 'string', 'max:5000'],
            'intro_content' => ['nullable', 'string'],
            'description' => ['nullable', 'string', 'max:5000'],
            'rich_content' => ['nullable', 'string'],
            'faq_content' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:1000'],
            'seo_keywords' => ['nullable', 'string', 'max:1000'],
            'seo_canonical_url' => ['nullable', 'string', 'max:255'],
            'seo_robots' => ['nullable', 'string', 'max:100'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:1000'],
            'og_image_url' => ['nullable', 'string', 'max:500'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string', 'max:1000'],
            'twitter_image_url' => ['nullable', 'string', 'max:500'],
            'schema_markup' => ['nullable', 'string'],
        ]);

        $category->update([
            'label' => $validated['label'],
            'page_title' => $validated['page_title'] ?? null,
            'page_intro' => $validated['page_intro'] ?? null,
            'intro_content' => $validated['intro_content'] ?? null,
            'description' => $validated['description'] ?? null,
            'rich_content' => $validated['rich_content'] ?? null,
            'faq_content' => $validated['faq_content'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'seo_title' => $validated['seo_title'] ?? null,
            'seo_description' => $validated['seo_description'] ?? null,
            'seo_keywords' => $validated['seo_keywords'] ?? null,
            'seo_canonical_url' => $validated['seo_canonical_url'] ?? null,
            'seo_robots' => $validated['seo_robots'] ?? null,
            'og_title' => $validated['og_title'] ?? null,
            'og_description' => $validated['og_description'] ?? null,
            'og_image_url' => $validated['og_image_url'] ?? null,
            'twitter_title' => $validated['twitter_title'] ?? null,
            'twitter_description' => $validated['twitter_description'] ?? null,
            'twitter_image_url' => $validated['twitter_image_url'] ?? null,
            'schema_markup' => $validated['schema_markup'] ?? null,
        ]);

        \Illuminate\Support\Facades\Cache::forget('global_platforms_data');
        \Illuminate\Support\Facades\Cache::forget('nav_platforms_data');

        return redirect()
            ->route('admin.categories.edit', $category)
            ->with('status', 'Category updated successfully.');
    }

    public function generateSchema(Request $request, \App\Services\SchemaGeneratorService $schemaService): JsonResponse
    {
        $categoryId = $request->input('category_id');
        if ($categoryId) {
            $category = Platform::find($categoryId);
            if (! $category) {
                return response()->json(['ok' => false, 'message' => 'Category not found.'], 404);
            }
        } else {
            $category = new Platform([
                'label' => (string) $request->input('label', 'Sample Category'),
                'key' => (string) $request->input('key', 'sample-category'),
                'description' => (string) $request->input('description', ''),
                'page_title' => (string) $request->input('page_title', ''),
                'page_intro' => (string) $request->input('page_intro', ''),
                'seo_title' => (string) $request->input('seo_title', ''),
                'seo_description' => (string) $request->input('seo_description', ''),
                'seo_canonical_url' => (string) $request->input('seo_canonical_url', ''),
                'faq_content' => (string) $request->input('faq_content', ''),
            ]);
        }

        $schema = $schemaService->generateCategorySchema($category);

        if ($request->boolean('save') && isset($category->id)) {
            $category->update(['schema_markup' => $schema]);
        }

        return response()->json([
            'ok' => true,
            'schema' => $schema,
        ]);
    }

    public function bulkGenerateSchema(Request $request, \App\Services\SchemaGeneratorService $schemaService): JsonResponse
    {
        $overwrite = $request->boolean('overwrite', true);
        $count = $schemaService->generateAllCategoriesSchema($overwrite);

        return response()->json([
            'ok' => true,
            'message' => "Schema markup generated and saved for {$count} categories successfully.",
            'count' => $count,
        ]);
    }

    public function generateSeo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'category_id' => ['nullable', 'integer'],
        ]);

        $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        $model = config('services.openai.model', 'gpt-4o-mini');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured.',
            ], 500);
        }

        $label = trim($validated['label']);
        $description = trim((string) ($validated['description'] ?? ''));
        $categoryId = $validated['category_id'] ?? null;

        $toolsListContext = '';
        if ($categoryId) {
            $tools = Tool::query()
                ->where('platform_id', $categoryId)
                ->where('is_active', true)
                ->limit(15)
                ->get(['label', 'slug']);
            if ($tools->isNotEmpty()) {
                $toolsListContext = 'Included tools in this category: ' . $tools->pluck('label')->implode(', ');
            }
        }

        $prompt = implode("\n", [
            'You are an expert SEO specialist and web marketer.',
            'Generate high-ranking, search-optimized SEO metadata and social sharing fields for a tool category / hub page on a free online tools website.',
            '',
            'Category Name: ' . $label,
            'Category Description: ' . ($description !== '' ? $description : 'A comprehensive suite of free, fast, browser-based online tools.'),
            $toolsListContext,
            '',
            'Follow these strict SEO guidelines to rank highly in Google search results:',
            '1. SEO Title: 50-60 characters, click-worthy, includes primary search keywords for this category, ending with " - Free Online Convert". Example: "Online PDF Tools & Converters - 100% Free - Free Online Convert"',
            '2. SEO Description: 140-160 characters, starts with an action verb, highlights the key tools available, mentions privacy/browser-execution, and includes a strong call to action.',
            '3. SEO Keywords: 8-12 highly searched, relevant keywords separated by commas.',
            '4. Page Title: Catchy main heading for the category page.',
            '5. Page Intro: 2-3 engaging introductory sentences explaining what users can do in this category.',
            '6. Social Meta (Open Graph & Twitter): Optimized for high social CTR.',
            '',
            'Return ONLY a valid JSON object with the following exact keys (no markdown code blocks, no other text):',
            '{',
            '  "page_title": "string",',
            '  "page_intro": "string",',
            '  "seo_title": "string",',
            '  "seo_description": "string",',
            '  "seo_keywords": "string",',
            '  "og_title": "string",',
            '  "og_description": "string",',
            '  "twitter_title": "string",',
            '  "twitter_description": "string"',
            '}',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are an SEO assistant that always returns clean, valid JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to reach OpenAI API.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        $decoded = $this->decodeJsonObject($content);

        if (! is_array($decoded)) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse the AI-generated SEO analysis.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'result' => [
                'page_title' => trim((string) ($decoded['page_title'] ?? '')),
                'page_intro' => trim((string) ($decoded['page_intro'] ?? '')),
                'seo_title' => trim((string) ($decoded['seo_title'] ?? '')),
                'seo_description' => trim((string) ($decoded['seo_description'] ?? '')),
                'seo_keywords' => trim((string) ($decoded['seo_keywords'] ?? '')),
                'og_title' => trim((string) ($decoded['og_title'] ?? '')),
                'og_description' => trim((string) ($decoded['og_description'] ?? '')),
                'twitter_title' => trim((string) ($decoded['twitter_title'] ?? '')),
                'twitter_description' => trim((string) ($decoded['twitter_description'] ?? '')),
            ]
        ]);
    }

    public function generateContent(Request $request): JsonResponse
    {
        $categoryId = $request->input('category_id');
        $label = trim((string) $request->input('label', ''));

        $category = $categoryId ? Platform::query()->find($categoryId) : null;
        if (! $category && $label !== '') {
            $category = Platform::query()->where('label', $label)->first();
        }

        if (! $category) {
            return response()->json([
                'ok' => false,
                'error' => 'not_found',
                'message' => 'Category record not found.',
            ], 404);
        }

        $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        $model = config('services.openai.model', 'gpt-4o-mini');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured.',
            ], 500);
        }

        $tools = Tool::query()
            ->where('platform_id', $category->id)
            ->where('is_active', true)
            ->limit(20)
            ->get(['label', 'slug', 'description']);

        $toolsContext = $tools->map(fn ($t) => "- Tool: {$t->label} -> URL: /{$t->slug}")->implode("\n");

        $prompt = implode("\n", [
            'You are an expert SEO technical content writer and digital marketer.',
            "Write a comprehensive, in-depth, search-engine-optimized category guide / hub article (MINIMUM 600 WORDS) in clean HTML for the online tool category: \"{$category->label}\".",
            '',
            "Category Name: {$category->label}",
            "Category URL: /{$category->key}",
            '',
            'Available tools in this category to feature and cross-reference with clean internal links (<a href="/slug">Tool Name</a>):',
            $toolsContext,
            '',
            'STRICT WRITING & SEO GUIDELINES:',
            '1. LENGTH: Minimum 600 words of rich, informative, authoritative content.',
            '2. STRUCTURE: Use semantic HTML (<h2>, <h3>, <p>, <ul>, <li>, <strong>, <table> if applicable). Do NOT use <h1>.',
            '3. SECTIONS TO INCLUDE:',
            '   - <h2>Overview: Comprehensive Guide to ' . $category->label . '</h2>: Detail what this tool category is, why it matters, and who uses it.',
            '   - <h2>Key Features & Core Benefits</h2>: Fast browser-based calculations, privacy guarantees, zero software installs, cross-platform compatibility.',
            '   - <h2>Featured Tools & Popular Use Cases</h2>: Highlight 4 to 6 specific tools from the list above with descriptive context and natural hyperlinks to their paths.',
            '   - <h2>Industry Standards, Formulas & Accuracy</h2>: Explain the underlying technical precision and standards.',
            '   - <h2>Frequently Asked Questions about ' . $category->label . '</h2>: 3-4 Q&As with concise, accurate answers.',
            '4. INTERNAL LINKS: Seamlessly weave 4 to 8 internal links to tools using exact anchor tags e.g. <a href="/slug">Tool Name</a>.',
            '5. EXTERNAL CITATION & E-E-A-T: Include EXACTLY 1 authoritative external citation link to Wikipedia or an official international standard (e.g. <a href="https://en.wikipedia.org/wiki/..." target="_blank" rel="noopener noreferrer">topic</a>) to support factual trustworthiness and satisfy Google E-E-A-T citation checks.',
            '6. Clean markup: Return ONLY the raw HTML tags (e.g. <h2>...</h2><p>...</p>). No markdown code blocks (```html), no <html> or <body> wrapper.',
        ]);

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(70)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an SEO copywriter who writes comprehensive, long-form (600+ words) HTML guides with clean markup and internal links.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 3000,
                ]);

            if (! $response->ok()) {
                return response()->json([
                    'ok' => false,
                    'error' => 'api_error',
                    'message' => 'OpenAI API returned error: ' . $response->status(),
                ], 502);
            }

            $htmlContent = (string) data_get($response->json(), 'choices.0.message.content', '');
            $htmlContent = preg_replace('/^```(?:html)?\s*/i', '', $htmlContent);
            $htmlContent = preg_replace('/\s*```$/i', '', $htmlContent);
            $htmlContent = trim($htmlContent);

            return response()->json([
                'ok' => true,
                'html' => $htmlContent,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => 'exception',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function generateAllSeo(Request $request): JsonResponse
    {
        $categoryId = $request->input('category_id');
        $force = (bool) $request->input('force', false);
        $onlyMissing = (bool) $request->input('only_missing', true);

        if ($categoryId) {
            $category = Platform::query()->find($categoryId);
            if (! $category) {
                return response()->json(['ok' => false, 'message' => 'Category not found.'], 404);
            }

            $hasCompleteSeo = ! empty($category->seo_title)
                && ! empty($category->seo_description)
                && ! empty($category->rich_content)
                && strlen(strip_tags($category->rich_content)) >= 300;

            if ($onlyMissing && $hasCompleteSeo && ! $force) {
                return response()->json([
                    'ok' => true,
                    'skipped' => true,
                    'category_id' => $category->id,
                    'category_label' => $category->label,
                    'message' => "Skipped \"{$category->label}\" (Already has complete SEO content & rich guide).",
                ]);
            }

            $result = $this->generateCompleteSeoForCategory($category);
            return response()->json($result);
        }

        // Return queue list for client-side batch processing
        $query = Platform::query()
            ->whereNotIn('key', self::REMOVED_PLATFORM_KEYS)
            ->orderBy('sort_order')
            ->orderBy('label');

        if ($onlyMissing && ! $force) {
            $query->where(function ($q) {
                $q->whereNull('seo_title')
                  ->orWhere('seo_title', '')
                  ->orWhereNull('seo_description')
                  ->orWhere('seo_description', '')
                  ->orWhereNull('rich_content')
                  ->orWhere('rich_content', '');
            });
        }

        $categories = $query->get(['id', 'label', 'key']);

        return response()->json([
            'ok' => true,
            'categories' => $categories,
            'total' => $categories->count(),
            'filter_mode' => $onlyMissing ? 'only_missing' : 'all',
        ]);
    }

    private function generateCompleteSeoForCategory(Platform $category): array
    {
        $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        $model = config('services.openai.model', 'gpt-4o-mini');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return [
                'ok' => false,
                'category_id' => $category->id,
                'category_label' => $category->label,
                'error' => 'missing_key',
                'message' => 'OPENAI_API_KEY is not configured.',
            ];
        }

        $tools = Tool::query()
            ->where('platform_id', $category->id)
            ->where('is_active', true)
            ->limit(20)
            ->get(['label', 'slug', 'description']);

        $toolsContext = $tools->map(fn ($t) => "- Tool: {$t->label} -> URL: /{$t->slug}")->implode("\n");

        $prompt = implode("\n", [
            'You are a world-class SEO strategist and technical copywriter.',
            "Create complete, professional SEO metadata and a high-ranking 600+ word HTML guide for the category hub: \"{$category->label}\".",
            '',
            "Category Label: {$category->label}",
            "Category URL: /{$category->key}",
            "Current Description: {$category->description}",
            '',
            'Available tools in this category for internal linking:',
            $toolsContext,
            '',
            'INSTRUCTIONS & SEO BEST PRACTICES:',
            '1. seo_title: 50-60 characters, click-worthy with primary keywords, ending with " - Free Online Convert".',
            '2. seo_description: 140-160 characters, high CTR action-oriented summary with strong call-to-action.',
            '3. seo_keywords: 8-12 targeted keywords, comma-separated.',
            '4. page_title: Catchy title for the top of the category page.',
            '5. page_intro: 2-3 engaging introductory sentences.',
            '6. og_title, og_description, twitter_title, twitter_description: High-CTR social sharing metadata.',
            '7. rich_content: MINIMUM 600 WORDS of comprehensive, clean HTML (<h2>, <h3>, <p>, <ul>, <li>, <strong>, <table>) explaining the tools, benefits, industry applications, how-to-use tips, and 4-8 internal links e.g. <a href="/slug">Tool Name</a>. In addition, include EXACTLY 1 authoritative external citation link to a reputable source like Wikipedia or standard bodies (<a href="https://en.wikipedia.org/wiki/..." target="_blank" rel="noopener noreferrer">topic</a>) to bolster Google E-E-A-T and verify technical accuracy. No <h1>, no markdown, no <html> or <body> tags.',
            '',
            'Return ONLY a valid JSON object with the following exact keys (no markdown code blocks, no other text):',
            '{',
            '  "page_title": "string",',
            '  "page_intro": "string",',
            '  "seo_title": "string",',
            '  "seo_description": "string",',
            '  "seo_keywords": "string",',
            '  "og_title": "string",',
            '  "og_description": "string",',
            '  "twitter_title": "string",',
            '  "twitter_description": "string",',
            '  "rich_content": "<h2>...</h2><p>...</p>"',
            '}',
        ]);

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(90)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an SEO expert that responds ONLY with clean, valid JSON.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 3500,
                ]);

            if (! $response->ok()) {
                return [
                    'ok' => false,
                    'category_id' => $category->id,
                    'category_label' => $category->label,
                    'error' => 'api_error',
                    'message' => 'OpenAI API returned status ' . $response->status(),
                ];
            }

            $content = (string) data_get($response->json(), 'choices.0.message.content', '');
            $decoded = $this->decodeJsonObject($content);

            if (! is_array($decoded) || empty($decoded['seo_title'])) {
                return [
                    'ok' => false,
                    'category_id' => $category->id,
                    'category_label' => $category->label,
                    'error' => 'parse_error',
                    'message' => 'Failed to parse JSON response from OpenAI.',
                ];
            }

            $category->update([
                'page_title' => trim((string) ($decoded['page_title'] ?? $category->page_title)),
                'page_intro' => trim((string) ($decoded['page_intro'] ?? $category->page_intro)),
                'seo_title' => trim((string) ($decoded['seo_title'] ?? '')),
                'seo_description' => trim((string) ($decoded['seo_description'] ?? '')),
                'seo_keywords' => trim((string) ($decoded['seo_keywords'] ?? '')),
                'og_title' => trim((string) ($decoded['og_title'] ?? '')),
                'og_description' => trim((string) ($decoded['og_description'] ?? '')),
                'twitter_title' => trim((string) ($decoded['twitter_title'] ?? '')),
                'twitter_description' => trim((string) ($decoded['twitter_description'] ?? '')),
                'rich_content' => trim((string) ($decoded['rich_content'] ?? $category->rich_content)),
            ]);

            return [
                'ok' => true,
                'category_id' => $category->id,
                'category_label' => $category->label,
                'message' => 'SEO metadata & 600+ word rich guide generated successfully.',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'category_id' => $category->id,
                'category_label' => $category->label,
                'error' => 'exception',
                'message' => $e->getMessage(),
            ];
        }
    }

    private function ensureConfiguredPlatformsExist(): void
    {
        if (! Schema::hasTable('platforms')) {
            return;
        }

        $platforms = config('social_tools', []);
        if (! is_array($platforms)) {
            return;
        }

        foreach ($platforms as $configuredPlatform) {
            $platformKey = (string) ($configuredPlatform['key'] ?? '');
            if ($platformKey === '' || in_array($platformKey, self::REMOVED_PLATFORM_KEYS, true)) {
                continue;
            }

            $platform = Platform::query()->firstOrCreate(
                ['key' => $platformKey],
                [
                    'label' => (string) ($configuredPlatform['label'] ?? Str::headline($platformKey)),
                    'description' => (string) ($configuredPlatform['description'] ?? ''),
                    'sort_order' => (int) ($configuredPlatform['sort_order'] ?? 0),
                ],
            );

            if (Schema::hasTable('tools')) {
                $tools = $configuredPlatform['tools'] ?? [];
                if (is_array($tools)) {
                    $order = 0;
                    foreach ($tools as $configuredTool) {
                        $slug = (string) ($configuredTool['slug'] ?? '');
                        $label = (string) ($configuredTool['label'] ?? '');

                        if ($slug === '' || $label === '') {
                            continue;
                        }

                        Tool::query()->firstOrCreate(
                            ['slug' => $slug],
                            [
                                'platform_id' => $platform->id,
                                'label' => $label,
                                'description' => (string) ($configuredTool['description'] ?? ''),
                                'is_active' => true,
                                'sort_order' => $order++,
                            ],
                        );
                    }
                }
            }
        }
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
}

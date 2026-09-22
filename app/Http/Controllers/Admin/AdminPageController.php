<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\SchemaGeneratorService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class AdminPageController extends Controller
{
    private const DEFAULT_PAGES = [
        [
            'slug' => 'home',
            'name' => 'Home',
            'path' => '/',
            'description' => 'Free Online Convert provides fast, 100% private, and browser-based file conversion utilities, image tools, unit converters, and online calculators.',
            'seo_title' => 'Free Online Convert - Fast, Secure & Free Online File Converters, Tools & Calculators',
            'seo_description' => 'Free Online Convert provides fast, 100% private, and browser-based file conversion utilities, image tools, unit converters, and online calculators.',
            'seo_keywords' => 'online converters, free calculators, unit converter, image tools, pdf tools, privacy friendly tools, browser tools',
            'seo_robots' => 'index, follow',
            'sort_order' => 1,
        ],
        [
            'slug' => 'about',
            'name' => 'About Us',
            'path' => '/about',
            'description' => 'Learn about Free Online Convert, our mission to provide lightning-fast, private, and 100% free converters, calculators, and digital utilities.',
            'seo_title' => 'About Us - Free Online File Converters & Web Tools',
            'seo_description' => 'Learn about Free Online Convert, our mission to provide lightning-fast, private, and 100% free converters, calculators, and digital utilities.',
            'seo_keywords' => 'about free online convert, mission, private online tools, browser utility company, free file converters',
            'seo_robots' => 'index, follow',
            'sort_order' => 2,
        ],
        [
            'slug' => 'privacy-policy',
            'name' => 'Privacy Policy',
            'path' => '/privacy-policy',
            'description' => 'Official privacy policy explaining client-side browser processing, cookie disclosures, Google AdSense, and data handling practices.',
            'seo_title' => 'Privacy Policy - Free Online Convert',
            'seo_description' => 'Read our privacy policy. Free Online Convert processes data client-side in your browser, requires no user accounts, and respects your digital privacy.',
            'seo_keywords' => 'privacy policy, client side processing, cookie policy, google adsense disclosure, GDPR privacy',
            'seo_robots' => 'index, follow',
            'sort_order' => 3,
        ],
        [
            'slug' => 'terms-of-service',
            'name' => 'Terms of Service',
            'path' => '/terms-of-service',
            'description' => 'Terms of service and usage conditions for using Free Online Convert free online tools and utilities.',
            'seo_title' => 'Terms of Service - Free Online Convert',
            'seo_description' => 'Review the terms of service for Free Online Convert. Free, browser-based online tools, calculators, and converters provided as-is.',
            'seo_keywords' => 'terms of service, user agreement, website terms, legal terms, acceptable use policy',
            'seo_robots' => 'index, follow',
            'sort_order' => 4,
        ],
        [
            'slug' => 'editorial-policy',
            'name' => 'Editorial Policy',
            'path' => '/editorial-policy',
            'description' => 'Editorial standards, accuracy verification, and calculation methodology guidelines for Free Online Convert.',
            'seo_title' => 'Editorial Policy & Accuracy Standards - Free Online Convert',
            'seo_description' => 'Our editorial policy outlines how we ensure mathematical precision, verifiable calculations, and transparent methodology across all tools.',
            'seo_keywords' => 'editorial policy, calculation accuracy, verification standards, formula methodology, trusted tools',
            'seo_robots' => 'index, follow',
            'sort_order' => 5,
        ],
        [
            'slug' => 'contact',
            'name' => 'Contact Us',
            'path' => '/contact',
            'description' => 'Get in touch with the Free Online Convert team for questions, tool suggestions, feedback, or support inquiries.',
            'seo_title' => 'Contact Us - Free Online Convert Support & Inquiries',
            'seo_description' => 'Need help or have a tool suggestion? Contact the Free Online Convert team directly for fast support and feedback.',
            'seo_keywords' => 'contact free online convert, support, tool request, feedback, inquiries',
            'seo_robots' => 'index, follow',
            'sort_order' => 6,
        ],
        [
            'slug' => 'blogs',
            'name' => 'Blog',
            'path' => '/blogs',
            'description' => 'Guides, comprehensive tutorials, digital productivity insights, and latest tool updates from Free Online Convert.',
            'seo_title' => 'Free Online Convert Blog - Guides, Tutorials & News',
            'seo_description' => 'Explore step-by-step guides, math tips, SEO tricks, productivity hacks, and online tool tutorials on the Free Online Convert blog.',
            'seo_keywords' => 'tools blog, tutorials, productivity guides, online converters blog, calculators guide',
            'seo_robots' => 'index, follow',
            'sort_order' => 7,
        ],
    ];

    public function index(Request $request): View
    {
        $this->ensureDefaultPagesExist();

        $search = trim((string) $request->query('q', ''));
        $sort = trim((string) $request->query('sort', 'sort_order'));
        $direction = strtolower((string) $request->query('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = Page::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%')
                    ->orWhere('path', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($sort === 'views') {
            $query->orderBy('views', $direction);
        } elseif ($sort === 'name') {
            $query->orderBy('name', $direction);
        } else {
            $query->orderBy('sort_order', $direction)->orderBy('id');
        }

        $pages = $query->paginate(20)->withQueryString();

        return view('admin.pages.index', [
            'pages' => $pages,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'path' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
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

        $page->update([
            'name' => $validated['name'],
            'path' => $validated['path'],
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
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

        Cache::forget('page_' . $page->slug);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('status', 'Page updated successfully.');
    }

    public function generateSchema(Request $request, SchemaGeneratorService $schemaService): JsonResponse
    {
        $pageId = $request->input('page_id');
        if ($pageId) {
            $page = Page::find($pageId);
            if (! $page) {
                return response()->json(['ok' => false, 'message' => 'Page not found.'], 404);
            }
        } else {
            $page = new Page([
                'slug' => (string) $request->input('slug', 'page'),
                'name' => (string) $request->input('name', 'Page'),
                'path' => (string) $request->input('path', '/page'),
                'description' => (string) $request->input('description', ''),
                'seo_title' => (string) $request->input('seo_title', ''),
                'seo_description' => (string) $request->input('seo_description', ''),
                'seo_canonical_url' => (string) $request->input('seo_canonical_url', ''),
            ]);
        }

        $schema = $schemaService->generatePageSchema($page);

        if ($request->boolean('save') && isset($page->id)) {
            $page->update(['schema_markup' => $schema]);
            Cache::forget('page_' . $page->slug);
        }

        return response()->json([
            'ok' => true,
            'schema' => $schema,
        ]);
    }

    public function bulkGenerateSchema(Request $request, SchemaGeneratorService $schemaService): JsonResponse
    {
        $overwrite = $request->boolean('overwrite', true);
        $count = $schemaService->generateAllPagesSchema($overwrite);

        return response()->json([
            'ok' => true,
            'message' => "Schema markup generated and saved for {$count} pages successfully.",
            'count' => $count,
        ]);
    }

    public function generateSeo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'path' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'page_id' => ['nullable', 'integer'],
        ]);

        $name = trim($validated['name']);
        $slug = trim((string) ($validated['slug'] ?? ''));
        $path = trim((string) ($validated['path'] ?? ''));
        $description = trim((string) ($validated['description'] ?? ''));
        $pageId = $validated['page_id'] ?? null;

        $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        $model = config('services.openai.model', 'gpt-4o-mini');

        // AI Generation via OpenAI if available
        if (is_string($apiKey) && trim($apiKey) !== '') {
            $prompt = implode("\n", [
                'You are an expert SEO specialist and web copywriter.',
                'Generate high-ranking, search-optimized SEO metadata and social sharing tags for a static / authority page on a free online tools website (Free Online Convert).',
                '',
                'Page Name: ' . $name,
                'Page Slug: ' . ($slug ?: 'page'),
                'Page URL Path: ' . ($path ?: '/' . $slug),
                'Page Description/Purpose: ' . ($description !== '' ? $description : "Official {$name} page for Free Online Convert."),
                '',
                'Strict SEO Requirements:',
                '1. SEO Title: 50-60 characters, click-worthy, includes primary search keywords for this page, ending with " - Free Online Convert".',
                '2. SEO Description: 140-160 characters, starts with an active verb, clearly states the page purpose and value proposition, and includes a call to action.',
                '3. SEO Keywords: 6-10 highly relevant, comma-separated search terms.',
                '4. Social Meta (Open Graph & Twitter): Optimized for high engagement on social feeds.',
                '',
                'Return ONLY a valid JSON object with the following exact keys (no markdown code blocks, no backticks, no other text):',
                '{',
                '  "seo_title": "string",',
                '  "seo_description": "string",',
                '  "seo_keywords": "string",',
                '  "og_title": "string",',
                '  "og_description": "string",',
                '  "twitter_title": "string",',
                '  "twitter_description": "string"',
                '}',
            ]);

            try {
                $response = Http::withToken($apiKey)
                    ->acceptJson()
                    ->timeout(40)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => $model,
                        'messages' => [
                            ['role' => 'user', 'content' => $prompt],
                        ],
                        'temperature' => 0.4,
                    ]);

                if ($response->successful()) {
                    $content = $response->json('choices.0.message.content');
                    $content = preg_replace('/^```json\s*|\s*```$/i', '', trim($content));
                    $data = json_decode($content, true);

                    if (is_array($data) && ! empty($data['seo_title'])) {
                        if ($request->boolean('save') && $pageId) {
                            $pageModel = Page::find($pageId);
                            if ($pageModel) {
                                $pageModel->update([
                                    'seo_title' => $data['seo_title'] ?? null,
                                    'seo_description' => $data['seo_description'] ?? null,
                                    'seo_keywords' => $data['seo_keywords'] ?? null,
                                    'og_title' => $data['og_title'] ?? $data['seo_title'] ?? null,
                                    'og_description' => $data['og_description'] ?? $data['seo_description'] ?? null,
                                    'twitter_title' => $data['twitter_title'] ?? $data['seo_title'] ?? null,
                                    'twitter_description' => $data['twitter_description'] ?? $data['seo_description'] ?? null,
                                ]);
                                Cache::forget('page_' . $pageModel->slug);
                            }
                        }

                        return response()->json([
                            'ok' => true,
                            'data' => $data,
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                // Fall back to rule-based generation below
            }
        }

        // High-Quality Rule-Based SEO Fallback
        $fallback = $this->generateRuleBasedSeo($name, $slug, $description);

        if ($request->boolean('save') && $pageId) {
            $pageModel = Page::find($pageId);
            if ($pageModel) {
                $pageModel->update([
                    'seo_title' => $fallback['seo_title'],
                    'seo_description' => $fallback['seo_description'],
                    'seo_keywords' => $fallback['seo_keywords'],
                    'og_title' => $fallback['og_title'],
                    'og_description' => $fallback['og_description'],
                    'twitter_title' => $fallback['twitter_title'],
                    'twitter_description' => $fallback['twitter_description'],
                ]);
                Cache::forget('page_' . $pageModel->slug);
            }
        }

        return response()->json([
            'ok' => true,
            'data' => $fallback,
        ]);
    }

    /**
     * Single-page or per-page generation for bulk runner
     */
    public function generateAllSeo(Request $request): JsonResponse
    {
        $pageId = $request->input('page_id');
        $force = $request->boolean('force', true);

        if (! $pageId) {
            return response()->json(['ok' => false, 'message' => 'Page ID is required.'], 422);
        }

        $page = Page::find($pageId);
        if (! $page) {
            return response()->json(['ok' => false, 'message' => 'Page not found.'], 404);
        }

        if (! $force && ! empty($page->seo_title) && ! empty($page->seo_description) && ! empty($page->schema_markup)) {
            return response()->json([
                'ok' => true,
                'skipped' => true,
                'message' => "Page '{$page->name}' already has complete SEO and Schema.",
            ]);
        }

        $schemaService = app(SchemaGeneratorService::class);

        // 1. Generate Schema
        $schema = $schemaService->generatePageSchema($page);

        // 2. Generate SEO
        $seoData = $this->generateRuleBasedSeo($page->name, $page->slug, (string) $page->description);

        $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        if (is_string($apiKey) && trim($apiKey) !== '') {
            $model = config('services.openai.model', 'gpt-4o-mini');
            $prompt = implode("\n", [
                'Generate high-ranking SEO metadata for this page on Free Online Convert:',
                'Page Name: ' . $page->name,
                'Page Slug: ' . $page->slug,
                'Page Description: ' . ($page->description ?: $page->name),
                'Return ONLY valid JSON with keys: seo_title, seo_description, seo_keywords, og_title, og_description, twitter_title, twitter_description',
            ]);

            try {
                $response = Http::withToken($apiKey)
                    ->acceptJson()
                    ->timeout(30)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => $model,
                        'messages' => [['role' => 'user', 'content' => $prompt]],
                        'temperature' => 0.4,
                    ]);
                if ($response->successful()) {
                    $jsonContent = preg_replace('/^```json\s*|\s*```$/i', '', trim((string) $response->json('choices.0.message.content')));
                    $decoded = json_decode($jsonContent, true);
                    if (is_array($decoded) && ! empty($decoded['seo_title'])) {
                        $seoData = array_merge($seoData, $decoded);
                    }
                }
            } catch (\Throwable) {
                // keep rule-based seoData
            }
        }

        $page->update([
            'seo_title' => $seoData['seo_title'] ?? $page->seo_title,
            'seo_description' => $seoData['seo_description'] ?? $page->seo_description,
            'seo_keywords' => $seoData['seo_keywords'] ?? $page->seo_keywords,
            'seo_canonical_url' => $page->seo_canonical_url ?: $page->url,
            'seo_robots' => $page->seo_robots ?: 'index, follow',
            'og_title' => $seoData['og_title'] ?? $seoData['seo_title'] ?? $page->og_title,
            'og_description' => $seoData['og_description'] ?? $seoData['seo_description'] ?? $page->og_description,
            'twitter_title' => $seoData['twitter_title'] ?? $seoData['seo_title'] ?? $page->twitter_title,
            'twitter_description' => $seoData['twitter_description'] ?? $seoData['seo_description'] ?? $page->twitter_description,
            'schema_markup' => $schema,
        ]);

        Cache::forget('page_' . $page->slug);

        return response()->json([
            'ok' => true,
            'message' => "Generated SEO & Schema for '{$page->name}' successfully.",
            'page' => $page,
        ]);
    }

    /**
     * One-Click Instant Bulk SEO & Schema Generator for all pages.
     */
    public function bulkGenerateSeoAndSchema(Request $request, SchemaGeneratorService $schemaService): JsonResponse
    {
        $this->ensureDefaultPagesExist();

        $pages = Page::query()->where('is_active', true)->get();
        $updatedCount = 0;

        foreach ($pages as $page) {
            $schema = $schemaService->generatePageSchema($page);
            $seoData = $this->generateRuleBasedSeo($page->name, $page->slug, (string) $page->description);

            $page->update([
                'seo_title' => $seoData['seo_title'],
                'seo_description' => $seoData['seo_description'],
                'seo_keywords' => $seoData['seo_keywords'],
                'seo_canonical_url' => $page->seo_canonical_url ?: $page->url,
                'seo_robots' => $page->seo_robots ?: 'index, follow',
                'og_title' => $seoData['og_title'],
                'og_description' => $seoData['og_description'],
                'twitter_title' => $seoData['twitter_title'],
                'twitter_description' => $seoData['twitter_description'],
                'schema_markup' => $schema,
            ]);

            Cache::forget('page_' . $page->slug);
            $updatedCount++;
        }

        return response()->json([
            'ok' => true,
            'message' => "SEO metadata and Schema.org markup generated and saved for all {$updatedCount} pages successfully.",
            'count' => $updatedCount,
        ]);
    }

    /**
     * Rule-based SEO Generator for standard and custom pages.
     */
    private function generateRuleBasedSeo(string $name, string $slug, string $description): array
    {
        switch ($slug) {
            case 'home':
                $seoTitle = 'Free Online Convert - Fast, Secure & Free Online File Converters, Tools & Calculators';
                $seoDesc = 'Free Online Convert provides fast, 100% private, and browser-based file conversion utilities, image tools, unit converters, and online calculators.';
                $seoKeywords = 'online file converters, free calculators, unit converter, image tools, pdf tools, privacy friendly tools, browser tools';
                break;
            case 'about':
                $seoTitle = 'About Us - Free Online File Converters & Web Tools';
                $seoDesc = 'Learn about Free Online Convert, our mission to provide lightning-fast, private, and 100% free converters, calculators, and digital utilities.';
                $seoKeywords = 'about free online convert, mission, private online tools, browser utility company, free file converters';
                break;
            case 'privacy-policy':
                $seoTitle = 'Privacy Policy - Free Online Convert';
                $seoDesc = 'Read our privacy policy. Free Online Convert processes data client-side in your browser, requires no user accounts, and respects your digital privacy.';
                $seoKeywords = 'privacy policy, client side processing, cookie policy, google adsense disclosure, GDPR privacy';
                break;
            case 'terms-of-service':
                $seoTitle = 'Terms of Service - Free Online Convert';
                $seoDesc = 'Review the terms of service for Free Online Convert. Free, browser-based online tools, calculators, and converters provided as-is.';
                $seoKeywords = 'terms of service, user agreement, website terms, legal terms, acceptable use policy';
                break;
            case 'editorial-policy':
                $seoTitle = 'Editorial Policy & Accuracy Standards - Free Online Convert';
                $seoDesc = 'Our editorial policy outlines how we ensure mathematical precision, verifiable calculations, and transparent methodology across all tools.';
                $seoKeywords = 'editorial policy, calculation accuracy, verification standards, formula methodology, trusted tools';
                break;
            case 'contact':
                $seoTitle = 'Contact Us - Free Online Convert Support & Inquiries';
                $seoDesc = 'Need help or have a tool suggestion? Contact the Free Online Convert team directly for fast support and feedback.';
                $seoKeywords = 'contact free online convert, support, tool request, feedback, inquiries';
                break;
            case 'blogs':
                $seoTitle = 'Free Online Convert Blog - Guides, Tutorials & News';
                $seoDesc = 'Explore step-by-step guides, math tips, SEO tricks, productivity hacks, and online tool tutorials on the Free Online Convert blog.';
                $seoKeywords = 'tools blog, tutorials, productivity guides, online converters blog, calculators guide';
                break;
            default:
                $seoTitle = "{$name} - Free Online Convert";
                $seoDesc = $description !== ''
                    ? (mb_strlen($description) > 155 ? mb_substr($description, 0, 152) . '...' : $description)
                    : "Official {$name} page on Free Online Convert. Fast, private, and 100% free browser-based online utilities.";
                $seoKeywords = strtolower($name) . ', free online convert, web utilities, online tools, free calculators';
                break;
        }

        return [
            'seo_title' => $seoTitle,
            'seo_description' => $seoDesc,
            'seo_keywords' => $seoKeywords,
            'og_title' => $seoTitle,
            'og_description' => $seoDesc,
            'twitter_title' => $seoTitle,
            'twitter_description' => $seoDesc,
        ];
    }

    /**
     * Ensure default system pages exist in the database.
     */
    private function ensureDefaultPagesExist(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }

        $schemaService = app(SchemaGeneratorService::class);

        foreach (self::DEFAULT_PAGES as $pageData) {
            $page = Page::query()->firstOrCreate(
                ['slug' => $pageData['slug']],
                [
                    'name' => $pageData['name'],
                    'path' => $pageData['path'],
                    'description' => $pageData['description'],
                    'seo_title' => $pageData['seo_title'],
                    'seo_description' => $pageData['seo_description'],
                    'seo_keywords' => $pageData['seo_keywords'],
                    'seo_canonical_url' => url($pageData['path']),
                    'seo_robots' => $pageData['seo_robots'],
                    'og_title' => $pageData['seo_title'],
                    'og_description' => $pageData['seo_description'],
                    'twitter_title' => $pageData['seo_title'],
                    'twitter_description' => $pageData['seo_description'],
                    'sort_order' => $pageData['sort_order'],
                    'is_active' => true,
                ]
            );

            if (empty($page->schema_markup)) {
                $schema = $schemaService->generatePageSchema($page);
                $page->update(['schema_markup' => $schema]);
            }
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminBlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $sort = trim((string) $request->query('sort', 'created_at'));
        $direction = strtolower((string) $request->query('direction', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = Blog::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('slug', 'like', '%'.$search.'%')
                    ->orWhere('summary', 'like', '%'.$search.'%');
            });
        }

        if ($sort === 'views') {
            $query->orderBy('views', $direction);
        } elseif ($sort === 'title') {
            $query->orderBy('title', $direction);
        } else {
            $query->orderBy('created_at', $direction);
        }

        $blogs = $query->paginate(15)->withQueryString();

        return view('admin.blogs.index', [
            'blogs' => $blogs,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
            'pageTitle' => 'Blogs Management',
            'pageHeading' => 'Blogs Management',
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.form', [
            'blog' => new Blog(),
            'formAction' => route('admin.blogs.store'),
            'formMethod' => 'POST',
            'pageTitle' => 'Create Blog Post',
            'pageHeading' => 'Create Blog Post',
            'submitLabel' => 'Create Post',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blogs,slug',
            'description' => 'nullable|string',
            'summary' => 'nullable|string',
            'featured_image' => 'nullable|image|max:4096',
            'ai_featured_image' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $featuredImagePath = null;
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $this->storeBlogImage($request, 'featured_image');
        } elseif (!empty($validated['ai_featured_image']) && File::exists(public_path($validated['ai_featured_image']))) {
            $featuredImagePath = $validated['ai_featured_image'];
        }

        Blog::query()->create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'],
            'summary' => $validated['summary'],
            'featured_image' => $featuredImagePath,
            'meta_title' => $validated['meta_title'],
            'meta_description' => $validated['meta_description'],
            'meta_keywords' => $validated['meta_keywords'],
            'is_published' => $request->has('is_published') ? (bool) $request->input('is_published') : false,
        ]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog post created successfully.');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', [
            'blog' => $blog,
            'formAction' => route('admin.blogs.update', $blog),
            'formMethod' => 'PUT',
            'pageTitle' => 'Edit Blog Post: ' . $blog->title,
            'pageHeading' => 'Edit Blog Post',
            'submitLabel' => 'Save Changes',
        ]);
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blogs,slug,' . $blog->id,
            'description' => 'nullable|string',
            'summary' => 'nullable|string',
            'featured_image' => 'nullable|image|max:4096',
            'ai_featured_image' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $featuredImagePath = $blog->featured_image;
        if ($request->hasFile('featured_image')) {
            $this->deleteBlogImage($blog->featured_image);
            $featuredImagePath = $this->storeBlogImage($request, 'featured_image');
        } elseif (!empty($validated['ai_featured_image']) && File::exists(public_path($validated['ai_featured_image']))) {
            if ($blog->featured_image && $blog->featured_image !== $validated['ai_featured_image']) {
                $this->deleteBlogImage($blog->featured_image);
            }
            $featuredImagePath = $validated['ai_featured_image'];
        }

        $blog->update([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'],
            'summary' => $validated['summary'],
            'featured_image' => $featuredImagePath,
            'meta_title' => $validated['meta_title'],
            'meta_description' => $validated['meta_description'],
            'meta_keywords' => $validated['meta_keywords'],
            'is_published' => $request->has('is_published') ? (bool) $request->input('is_published') : false,
        ]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $this->deleteBlogImage($blog->featured_image);
        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog post deleted successfully.');
    }

    private function storeBlogImage(Request $request, string $fieldName): ?string
    {
        $file = $request->file($fieldName);
        if (!$file) {
            return null;
        }

        $directory = public_path('uploads/blog-images');
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $filename = Str::uuid()->toString() . ($extension !== '' ? '.' . $extension : '');
        $file->move($directory, $filename);

        return 'uploads/blog-images/' . $filename;
    }

    private function deleteBlogImage(?string $path): void
    {
        if ($path) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }

    public function generateBlog(Request $request): \Illuminate\Http\JsonResponse
    {
        $topic = trim((string) $request->input('topic', ''));
        if ($topic === '') {
            $topic = trim((string) $request->input('title', ''));
        }

        $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        $model = config('services.openai.model', 'gpt-4o-mini');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured in .env',
            ], 500);
        }

        // 1. Find topic-relevant tools first, supplemented by random tools for organic internal linking context
        $topicWords = array_values(array_filter(
            preg_split('/[\s,\-\_]+/', strtolower($topic)),
            fn ($w) => strlen($w) >= 3
        ));

        $relevantTools = collect();
        if (! empty($topicWords)) {
            $relevantTools = \App\Models\Tool::query()
                ->where('is_active', true)
                ->where(function ($q) use ($topicWords) {
                    foreach (array_slice($topicWords, 0, 5) as $w) {
                        $q->orWhere('label', 'like', "%{$w}%")
                          ->orWhere('slug', 'like', "%{$w}%");
                    }
                })
                ->limit(8)
                ->get(['id', 'label', 'slug']);
        }

        $otherTools = \App\Models\Tool::query()
            ->where('is_active', true)
            ->whereNotIn('id', $relevantTools->pluck('id'))
            ->inRandomOrder()
            ->limit(12)
            ->get(['id', 'label', 'slug']);

        $tools = $relevantTools->concat($otherTools)->unique('id')->values();
        $toolsContext = $tools->map(fn ($t) => "- Tool Name: \"{$t->label}\" -> URL: /{$t->slug}")->implode("\n");

        $wikiKeywords = ! empty($topicWords) ? implode(' ', array_slice($topicWords, 0, 3)) : 'File_format';
        $defaultWikiUrl = 'https://en.wikipedia.org/wiki/' . urlencode(ucwords($wikiKeywords));

        $prompt = implode("\n", [
            'You are an expert technical blogger, academic researcher, and SEO content strategist following professional editorial standards (such as the Cambridge International Writing Guide and Taylor & Francis Research standards).',
            ($topic !== '' 
                ? "Write an authoritative, rigorous, engaging, and search-engine-optimized article about: \"{$topic}\"." 
                : "Generate a trending, high-traffic, authoritative article related to online file conversion, PDF management, image optimization, developer utilities, or online calculators and write the complete article."),
            '',
            'Available internal tools on the site to cross-reference and link to with natural anchor text:',
            $toolsContext,
            '',
            'EDITORIAL & STRUCTURAL GUIDELINES (STRICT COMPLIANCE):',
            '1. Research: Base explanations on verified facts, real-world data, concrete technical statistics, and credible references.',
            '2. Outline: Follow a logical route with an Introduction, focused Body sections with descriptive subheadings, and a strong Conclusion.',
            '3. Headline (title): Write a catchy, compelling headline containing the primary keyword that STAYS STRICTLY UNDER 10 WORDS (and within 50-65 characters).',
            '4. Introduction: Hook the reader immediately with a relatable challenge, scenario, or surprising fact, clearly setting up the core argument and value proposition.',
            '5. Body Paragraphs: Break text up using clear semantic <h2> and <h3> subheadings. Keep paragraphs concise, focused, and punchy (3-4 sentences per paragraph) for optimal reading rhythm.',
            '6. Conclusion: Summarize the main takeaways, synthesize the key lessons, and leave the reader with a clear final impression and actionable recommendation.',
            '7. Flow and Tone: Ensure high rhythm, clarity, active voice, and a natural, authoritative tone.',
            '8. Grammar & Spelling: Ensure flawless grammar, exact punctuation, and clean typography.',
            '9. MANDATORY LINKS REQUIREMENT (CRITICAL - DO NOT OMIT):',
            '   a) INTERNAL LINKS (MANDATORY): You MUST include 3 to 6 internal links throughout the body content pointing to relevant tools from the list above.',
            '      Format strictly as: <a href="/slug">Tool Name or relevant keyword</a>. Example: <a href="/pdf-to-word">convert PDF to Word</a>.',
            '   b) EXTERNAL LINKS (MANDATORY): You MUST include 2 to 4 authoritative external links to reputable resources (such as Wikipedia, W3C, ISO, IETF RFCs, MDN, or official documentation).',
            '      Format strictly as: <a href="https://..." target="_blank" rel="noopener noreferrer">Source Name</a>. At least 1 link must point to a relevant Wikipedia article.',
            '10. Formatting (description): Complete semantic HTML (MINIMUM 900-1400 WORDS) using <h2>, <h3>, <p>, <ul>, <li>, <strong>, <blockquote>, and comparison <table> where relevant. Do NOT use <h1> in description.',
            '11. slug: URL-friendly slug formatted in lowercase with hyphens.',
            '12. summary (excerpt): Engaging 2-3 sentence teaser/excerpt (140-160 characters) summarizing the core value.',
            '13. meta_title: High-CTR SEO title strictly between 50-60 characters ending with " - Free Online Convert".',
            '14. meta_description: Action-oriented meta description strictly between 140-155 characters with a clear call-to-action.',
            '15. meta_keywords: 8-12 comma-separated high-intent search keywords.',
            '',
            'Return ONLY a single valid JSON object with these exact keys (no markdown code blocks, no backticks, no other text):',
            '{',
            '  "title": "string",',
            '  "slug": "string",',
            '  "summary": "string",',
            '  "description": "<h2>...</h2><p>...</p>",',
            '  "meta_title": "string",',
            '  "meta_description": "string",',
            '  "meta_keywords": "string"',
            '}',
        ]);

        try {
            $response = \Illuminate\Support\Facades\Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(90)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert SEO blog generation API that responds only with clean, valid JSON.',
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
                return response()->json([
                    'ok' => false,
                    'message' => 'OpenAI API returned status ' . $response->status(),
                ], 502);
            }

            $content = (string) data_get($response->json(), 'choices.0.message.content', '');
            $decoded = $this->decodeJsonObject($content);

            if (! is_array($decoded) || empty($decoded['title'])) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Failed to parse JSON response from OpenAI.',
                ], 502);
            }

            $description = trim((string) ($decoded['description'] ?? ''));
            $description = $this->ensureInternalAndExternalLinks($description, $tools, $topic);

            return response()->json([
                'ok' => true,
                'blog' => [
                    'title' => trim((string) ($decoded['title'] ?? '')),
                    'slug' => Str::slug((string) ($decoded['slug'] ?? $decoded['title'] ?? '')),
                    'summary' => trim((string) ($decoded['summary'] ?? '')),
                    'description' => $description,
                    'meta_title' => trim((string) ($decoded['meta_title'] ?? '')),
                    'meta_description' => trim((string) ($decoded['meta_description'] ?? '')),
                    'meta_keywords' => trim((string) ($decoded['meta_keywords'] ?? '')),
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function generateImage(Request $request): \Illuminate\Http\JsonResponse
    {
        $title = trim((string) $request->input('title', ''));
        if ($title === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Please provide a blog title to generate an image.',
            ], 422);
        }

        $provider = trim((string) $request->input('provider', 'free')); // 'free' (Pollinations AI) or 'openai'
        $imageBytes = null;
        $sourceUsed = 'Free AI (Pollinations)';

        // 1. If Free AI is requested (default) or OpenAI fails, use Pollinations.ai (100% Free, No API key needed, high-res SDXL/Flux)
        if ($provider === 'free' || $provider === 'pollinations') {
            try {
                $cleanTitle = preg_replace('/[^\w\s\-]/', '', $title);
                $seed = rand(10000, 999999);
                $prompt = urlencode("modern clean editorial illustration for {$cleanTitle}, high quality digital art, minimalist, vibrant colors, tech productivity aesthetic, 4k resolution, no text, no letters, no typography, no watermarks");
                $pollinationsUrl = "https://image.pollinations.ai/prompt/{$prompt}?width=1200&height=675&nologo=true&seed={$seed}&enhance=true";

                $res = \Illuminate\Support\Facades\Http::timeout(35)->get($pollinationsUrl);
                if ($res->ok() && strlen($res->body()) > 5000 && str_starts_with($res->header('Content-Type', ''), 'image/')) {
                    $imageBytes = $res->body();
                    $sourceUsed = 'Free AI (Pollinations Flux/SDXL)';
                }
            } catch (\Throwable $e) {
                // fallback below
            }
        }

        // 2. If provider is openai or free provider was temporarily unreachable, try OpenAI if API key exists
        $apiKey = config('services.openai.key') ?: env('OPENAI_API_KEY');
        $imageModel = config('services.openai.image_model', 'gpt-image-1');

        if (!$imageBytes && is_string($apiKey) && trim($apiKey) !== '') {
            try {
                $aiPrompt = implode(' ', [
                    'A modern, premium, editorial header illustration for an article titled:',
                    '"' . addslashes($title) . '".',
                    'Professional digital artwork, high resolution, clean tech and productivity aesthetic, vibrant yet balanced colors, minimalist composition.',
                    'No words, no letters, no text, no typography, no watermarks, no logos.'
                ]);

                $response = \Illuminate\Support\Facades\Http::withToken($apiKey)
                    ->acceptJson()
                    ->timeout(120)
                    ->post('https://api.openai.com/v1/images/generations', [
                        'model' => $imageModel,
                        'prompt' => $aiPrompt,
                        'size' => '1024x1024',
                        'n' => 1,
                    ]);

                if ($response->ok()) {
                    $b64 = (string) data_get($response->json(), 'data.0.b64_json', '');
                    if ($b64 !== '') {
                        $imageBytes = base64_decode($b64);
                        $sourceUsed = 'OpenAI';
                    } else {
                        $imgUrl = (string) data_get($response->json(), 'data.0.url', '');
                        if ($imgUrl !== '') {
                            $fetchRes = \Illuminate\Support\Facades\Http::timeout(30)->get($imgUrl);
                            if ($fetchRes->ok()) {
                                $imageBytes = $fetchRes->body();
                                $sourceUsed = 'OpenAI';
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                // OpenAI failed, fallback below
            }
        }

        // 3. Fallback: If still no image, try Pollinations with direct keyword prompt
        if (!$imageBytes) {
            try {
                $cleanTitle = urlencode(substr(preg_replace('/[^\w\s]/', '', $title), 0, 100));
                $directUrl = "https://image.pollinations.ai/prompt/{$cleanTitle}?width=1200&height=675&nologo=true";
                $resDirect = \Illuminate\Support\Facades\Http::timeout(25)->get($directUrl);
                if ($resDirect->ok() && strlen($resDirect->body()) > 5000) {
                    $imageBytes = $resDirect->body();
                    $sourceUsed = 'Free AI (Pollinations)';
                }
            } catch (\Throwable) {
                // fallback to Unsplash
            }
        }

        // 4. Ultimate Fallback: Unsplash curated high-res photo matching topic
        if (!$imageBytes) {
            try {
                $keywords = urlencode(implode(',', array_slice(array_filter(explode(' ', preg_replace('/[^a-zA-Z0-9\s]/', '', $title))), 0, 4)));
                $fallbackUrl = 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1200&q=80';
                if ($keywords !== '') {
                    $searchRes = \Illuminate\Support\Facades\Http::timeout(15)->get("https://source.unsplash.com/1200x675/?{$keywords}");
                    if ($searchRes->ok() && strlen($searchRes->body()) > 1000) {
                        $imageBytes = $searchRes->body();
                        $sourceUsed = 'Unsplash Free Photo';
                    }
                }
                if (!$imageBytes) {
                    $resFallback = \Illuminate\Support\Facades\Http::timeout(15)->get($fallbackUrl);
                    if ($resFallback->ok()) {
                        $imageBytes = $resFallback->body();
                        $sourceUsed = 'Unsplash Free Photo';
                    }
                }
            } catch (\Throwable) {
                // failed
            }
        }

        if (!$imageBytes) {
            return response()->json([
                'ok' => false,
                'message' => 'Unable to generate or retrieve an image at this time. Please try again or upload manually.',
            ], 502);
        }

        $directory = public_path('uploads/blog-images');
        if (!File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = Str::uuid()->toString() . '.png';
        $saved = File::put($directory . DIRECTORY_SEPARATOR . $filename, $imageBytes);

        if (!$saved) {
            return response()->json([
                'ok' => false,
                'message' => 'Failed to save generated image to disk.',
            ], 500);
        }

        $relativePath = 'uploads/blog-images/' . $filename;

        return response()->json([
            'ok' => true,
            'source' => $sourceUsed,
            'image_path' => $relativePath,
            'image_url' => asset($relativePath),
            'message' => "Image generated successfully for free ({$sourceUsed}).",
        ]);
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

    /**
     * Post-process generated article description to guarantee both internal and external links are present.
     */
    private function ensureInternalAndExternalLinks(string $html, \Illuminate\Support\Collection $tools, string $topic): string
    {
        if (trim($html) === '') {
            return $html;
        }

        // Count existing internal (<a href="/...") and external (<a href="http...") links
        preg_match_all('/<a\s+[^>]*href=["\'](\/[^"\']*)["\']/i', $html, $internalMatches);
        preg_match_all('/<a\s+[^>]*href=["\'](https?:\/\/[^"\']*)["\']/i', $html, $externalMatches);

        $internalCount = isset($internalMatches[0]) ? count($internalMatches[0]) : 0;
        $externalCount = isset($externalMatches[0]) ? count($externalMatches[0]) : 0;

        // 1. If internal links are missing or fewer than 3, naturally insert them
        if ($internalCount < 3 && $tools->isNotEmpty()) {
            foreach ($tools as $tool) {
                if ($internalCount >= 4) {
                    break;
                }

                $toolSlug = '/' . ltrim($tool->slug, '/');
                if (str_contains($html, $toolSlug)) {
                    continue;
                }

                $toolName = preg_quote($tool->label, '/');
                $replaced = false;

                // Attempt to linkify the exact tool name in text outside HTML tags
                $newHtml = preg_replace_callback(
                    '/(?!(?:[^<]+>|[^>]+<\/a>))\b(' . $toolName . ')\b/i',
                    function ($m) use ($toolSlug, &$replaced) {
                        if (! $replaced) {
                            $replaced = true;
                            return '<a href="' . $toolSlug . '">' . $m[1] . '</a>';
                        }
                        return $m[1];
                    },
                    $html,
                    1
                );

                if ($replaced && $newHtml !== null) {
                    $html = $newHtml;
                    $internalCount++;
                }
            }

            // If still fewer than 3, inject a curated helpful tools section before conclusion or at end
            if ($internalCount < 3) {
                $toolsToInject = $tools->take(4);
                $linksHtml = '<div class="article-tools-callout" style="background:#f8fafc; border-left:4px solid #2563eb; padding:16px 20px; border-radius:8px; margin:24px 0;">';
                $linksHtml .= '<h4 style="margin:0 0 8px; color:#0f172a; font-size:16px;">Helpful Free Tools & Utilities:</h4>';
                $linksHtml .= '<ul style="margin:0; padding-left:20px; color:#475569;">';
                foreach ($toolsToInject as $t) {
                    $linksHtml .= '<li>Explore our <a href="/' . ltrim($t->slug, '/') . '" style="color:#2563eb; font-weight:600;">' . e($t->label) . '</a> for fast, private processing.</li>';
                }
                $linksHtml .= '</ul></div>';

                if (stripos($html, '<h2') !== false) {
                    // Inject before the last <h2> (typically Conclusion)
                    $lastH2Pos = strripos($html, '<h2');
                    $html = substr($html, 0, $lastH2Pos) . $linksHtml . substr($html, $lastH2Pos);
                } else {
                    $html .= $linksHtml;
                }
            }
        }

        // 2. If external links are missing or fewer than 2, insert reputable external references
        if ($externalCount < 2) {
            $topicWords = array_values(array_filter(
                preg_split('/[\s,\-\_]+/', strtolower($topic)),
                fn ($w) => strlen($w) >= 3
            ));

            $wikiKeyword = ! empty($topicWords) ? ucwords(implode(' ', array_slice($topicWords, 0, 2))) : 'File_format';
            $wikiUrl = 'https://en.wikipedia.org/wiki/' . str_replace(' ', '_', $wikiKeyword);

            $extCallout = '<div class="article-references-box" style="background:#f1f5f9; padding:14px 18px; border-radius:8px; margin:24px 0; font-size:14px; color:#334155;">';
            $extCallout .= '<strong>External References & Standards:</strong>';
            $extCallout .= '<ul style="margin:8px 0 0; padding-left:20px;">';
            $extCallout .= '<li>Technical background and history on <a href="' . e($wikiUrl) . '" target="_blank" rel="noopener noreferrer" style="color:#2563eb; text-decoration:underline;">' . e($wikiKeyword) . ' (Wikipedia)</a>.</li>';
            $extCallout .= '<li>Open web standards and format guidelines documented at <a href="https://www.w3.org" target="_blank" rel="noopener noreferrer" style="color:#2563eb; text-decoration:underline;">World Wide Web Consortium (W3C)</a>.</li>';
            $extCallout .= '</ul></div>';

            $html .= $extCallout;
        }

        return $html;
    }
}

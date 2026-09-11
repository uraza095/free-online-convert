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
    public function index(): View
    {
        $blogs = Blog::query()->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.blogs.index', [
            'blogs' => $blogs,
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
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $featuredImagePath = null;
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $this->storeBlogImage($request, 'featured_image');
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
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $featuredImagePath = $blog->featured_image;
        if ($request->hasFile('featured_image')) {
            $this->deleteBlogImage($blog->featured_image);
            $featuredImagePath = $this->storeBlogImage($request, 'featured_image');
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

        // Retrieve other active tools for organic internal linking context
        $tools = \App\Models\Tool::query()
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(12)
            ->get(['id', 'label', 'slug']);

        $toolsContext = $tools->map(fn ($t) => "- {$t->label} (URL: /{$t->slug})")->implode("\n");

        $prompt = implode("\n", [
            'You are an expert SEO copywriter, technical blogger, and content strategist.',
            ($topic !== '' 
                ? "Write a complete, highly engaging, informative, and search-engine-optimized blog post about: \"{$topic}\"." 
                : "Generate a trending, high-traffic, informative blog post topic related to online file conversion, PDF management, image optimization, developer utilities, or online calculators and write the complete article."),
            '',
            'Available internal tools on the site to cross-reference and link to with natural anchor text:',
            $toolsContext,
            '',
            'STRICT REQUIREMENTS:',
            '1. title: Click-worthy, captivating, SEO-optimized title (50-60 characters).',
            '2. slug: URL-friendly slug formatted in lowercase with hyphens.',
            '3. summary (excerpt): An engaging 2-3 sentence teaser/excerpt (140-155 characters) summarizing the core value of the post.',
            '4. description (article body): Comprehensive, in-depth, high-value guide in clean semantic HTML (MINIMUM 800-1200 WORDS):',
            '   - Use <h2>, <h3>, <p>, <ul>, <li>, <strong>, <blockquote>, and <table> tags where appropriate.',
            '   - Do NOT use <h1> in description.',
            '   - Naturally include 3 to 5 internal hyperlinks (<a href="/slug">Tool Name</a>) pointing to the available tools provided in the context above.',
            '   - MANDATORY WIKIPEDIA REFERENCE: You MUST include EXACTLY 1 relevant, authoritative Wikipedia external link (<a href="https://en.wikipedia.org/wiki/..." target="_blank" rel="noopener noreferrer">Wikipedia Topic / Source</a>) directly related to the core subject, mathematics, standard, technology, or algorithm discussed in the article to establish research credibility and E-E-A-T signals.',
            '5. meta_title: High-CTR SEO title STRICTLY between 50-60 characters including primary keywords and site branding suffix (" - Free Online Convert"). NEVER exceed 60 characters.',
            '6. meta_description: Action-oriented meta description STRICTLY between 140-155 characters with a clear call-to-action.',
            '7. meta_keywords: 8-12 comma-separated high-intent search keywords.',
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

            return response()->json([
                'ok' => true,
                'blog' => [
                    'title' => trim((string) ($decoded['title'] ?? '')),
                    'slug' => Str::slug((string) ($decoded['slug'] ?? $decoded['title'] ?? '')),
                    'summary' => trim((string) ($decoded['summary'] ?? '')),
                    'description' => trim((string) ($decoded['description'] ?? '')),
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

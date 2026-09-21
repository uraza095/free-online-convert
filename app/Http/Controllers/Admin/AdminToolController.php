<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImageStyleCategory;
use App\Models\Platform;
use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminToolController extends Controller
{
    private const IMAGE_PLATFORM_KEY = 'images';

    public function index(Request $request): View
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        $search = trim((string) $request->query('q', ''));
        $category = $request->query('category');

        $removedPlatformKeys = [
            'discord',
            'linkedin',
            'reddit',
            'snapchat',
            'twitch',
        ];

        $removedToolSlugs = [
            'discord-server-name-generator',
            'youtube-transcript-generator',
            'youtube-video-summarizer',
            'linkedin-hashtag-generator',
            'linkedin-hook-generator',
            'linkedin-post-generator',
            'linkedin-story-post-generator',
            'reddit-username-generator',
            'snapchat-caption-generator',
            'snapchat-profile-picture-downloader',
            'snapchat-stories-viewer',
            'snapchat-story-downloader',
            'snapchat-username-generator',
            'twitter-gif-downloader',
            'twitter-photo-downloader',
            'twitter-post-viewer',
            'twitter-profile-viewer',
            'twitter-video-downloader',
            'twitch-bio-generator',
            'twitch-chat-generator',
            'twitch-name-generator',
            'twitch-stream-title-generator',
        ];

        $toolsQuery = Tool::query()->with('platform');

        $toolsQuery
            ->whereNotIn('slug', $removedToolSlugs)
            ->whereHas('platform', function ($platformQuery) use ($removedPlatformKeys) {
                $platformQuery->whereNotIn('key', $removedPlatformKeys);
            });

        if (is_numeric($category)) {
            $categoryId = (int) $category;
            if ($categoryId > 0) {
                $toolsQuery->where('platform_id', $categoryId);
            }
        }

        if ($search !== '') {
            $toolsQuery->where(function ($query) use ($search) {
                $query
                    ->where('slug', 'like', '%'.$search.'%')
                    ->orWhere('label', 'like', '%'.$search.'%')
                    ->orWhereHas('platform', function ($platformQuery) use ($search) {
                        $platformQuery->where('label', 'like', '%'.$search.'%');
                    });
            });
        }

        $sort = trim((string) $request->query('sort', 'default'));
        $direction = strtolower((string) $request->query('direction', 'desc')) === 'asc' ? 'asc' : 'desc';

        if ($sort === 'views') {
            $toolsQuery->orderBy('views', $direction);
        } elseif ($sort === 'label') {
            $toolsQuery->orderBy('label', $direction);
        } elseif ($sort === 'slug') {
            $toolsQuery->orderBy('slug', $direction);
        } else {
            $toolsQuery
                ->orderBy('platform_id')
                ->orderBy('sort_order')
                ->orderBy('label');
        }

        $tools = $toolsQuery
            ->paginate(20)
            ->withQueryString();

        $categories = Platform::query()
            ->whereNotIn('key', $removedPlatformKeys)
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get(['id', 'label']);

        return view('admin.tools.index', [
            'tools' => $tools,
            'search' => $search,
            'categories' => $categories,
            'selectedCategory' => is_numeric($category) ? (int) $category : null,
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function imageStylesIndex(Request $request): View
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        $search = trim((string) $request->query('q', ''));
        $platform = $this->getImagePlatform();

        $toolsQuery = Tool::query()
            ->with(['platform', 'imageStyleCategory'])
            ->where('platform_id', $platform->id);

        if ($search !== '') {
            $toolsQuery->where(function ($query) use ($search) {
                $query
                    ->where('slug', 'like', '%'.$search.'%')
                    ->orWhere('label', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        $tools = $toolsQuery
            ->orderBy('sort_order')
            ->orderBy('label')
            ->paginate(20)
            ->withQueryString();

        return view('admin.image-styles.index', [
            'tools' => $tools,
            'search' => $search,
        ]);
    }

    public function imageStyleCategoriesIndex(Request $request): View
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        $search = trim((string) $request->query('q', ''));

        $categoriesQuery = ImageStyleCategory::query()->withCount('tools');

        if ($search !== '') {
            $categoriesQuery->where(function ($query) use ($search) {
                $query
                    ->where('tool_name', 'like', '%'.$search.'%')
                    ->orWhere('tool_url', 'like', '%'.$search.'%');
            });
        }

        $categories = $categoriesQuery
            ->orderBy('tool_name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.image-style-categories.index', [
            'categories' => $categories,
            'search' => $search,
        ]);
    }

    public function imageStyleCategoriesCreate(): View
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        return view('admin.image-style-categories.form', [
            'category' => new ImageStyleCategory(),
            'formAction' => route('admin.image-style-categories.store'),
            'formMethod' => 'POST',
            'pageTitle' => 'Add Image Style Category',
            'pageHeading' => 'Add Image Style Category',
            'submitLabel' => 'Create Category',
        ]);
    }

    public function imageStylesCreate(): View
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        return view('admin.image-styles.form', [
            'tool' => new Tool([
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'imageStyleCategories' => $this->getImageStyleCategories(),
            'formAction' => route('admin.image-styles.store'),
            'formMethod' => 'POST',
            'pageTitle' => 'Add Image Style Prompt',
            'pageHeading' => 'Add Image Style Prompt',
            'submitLabel' => 'Create Prompt',
        ]);
    }

    public function edit(Tool $tool): View
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        $removedPlatformKeys = [
            'discord',
            'linkedin',
            'reddit',
            'snapchat',
            'twitch',
        ];

        $platforms = Platform::query()
            ->whereNotIn('key', $removedPlatformKeys)
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get();

        return view('admin.tools.edit', [
            'tool' => $tool->load('platform'),
            'platforms' => $platforms,
        ]);
    }

    public function imageStylesEdit(Tool $tool): View
    {
        $this->ensureConfiguredPlatformsAndToolsExist();
        $this->ensureImageStyleTool($tool);

        return view('admin.image-styles.form', [
            'tool' => $tool->load(['platform', 'imageStyleCategory']),
            'imageStyleCategories' => $this->getImageStyleCategories(),
            'formAction' => route('admin.image-styles.update', $tool),
            'formMethod' => 'PUT',
            'pageTitle' => 'Edit Image Style Prompt',
            'pageHeading' => 'Edit Image Style Prompt',
            'submitLabel' => 'Save Changes',
        ]);
    }

    public function imageStylesStore(Request $request): RedirectResponse
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        [$validated, $pageHowSteps, $pageFeatures, $pageFaqs] = $this->validateToolPayload($request, true, null, false, true, true);
        $platform = $this->getImagePlatform();
        $featureImagePath = $request->hasFile('feature_image') ? $this->storeFeatureImage($request) : null;

        $tool = Tool::query()->create([
            'platform_id' => $platform->id,
            'image_style_category_id' => $validated['image_style_category_id'],
            'slug' => $validated['slug'],
            'label' => $validated['label'],
            'description' => $validated['description'] ?? null,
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
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'feature_image_path' => $featureImagePath,
            'image_prompt' => $validated['image_prompt'] ?? null,
            'page_title' => $validated['page_title'] ?? null,
            'page_intro' => $validated['page_intro'] ?? null,
            'page_how_heading' => $validated['page_how_heading'] ?? null,
            'page_how_steps' => $pageHowSteps === [] ? null : $pageHowSteps,
            'page_features_heading' => $validated['page_features_heading'] ?? null,
            'page_features' => $pageFeatures === [] ? null : $pageFeatures,
            'page_faq_heading' => $validated['page_faq_heading'] ?? null,
            'page_faqs' => $pageFaqs === [] ? null : $pageFaqs,
            'page_related_heading' => null,
            'page_related_slugs' => null,
        ]);

        return redirect()
            ->route('admin.image-styles.edit', $tool)
            ->with('status', 'Image style prompt created.');
    }

    public function imageStylesUpdate(Request $request, Tool $tool): RedirectResponse
    {
        $this->ensureConfiguredPlatformsAndToolsExist();
        $this->ensureImageStyleTool($tool);

        [$validated, $pageHowSteps, $pageFeatures, $pageFaqs] = $this->validateToolPayload($request, false, $tool, false, true, true);

        $featureImagePath = $tool->feature_image_path;
        if ((bool) ($validated['remove_feature_image'] ?? false)) {
            $this->deleteFeatureImage($featureImagePath);
            $featureImagePath = null;
        }

        if ($request->hasFile('feature_image')) {
            $this->deleteFeatureImage($featureImagePath);
            $featureImagePath = $this->storeFeatureImage($request);
        }

        $tool->update([
            'image_style_category_id' => $validated['image_style_category_id'],
            'label' => $validated['label'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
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
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'feature_image_path' => $featureImagePath,
            'image_prompt' => $validated['image_prompt'] ?? null,
            'page_title' => $validated['page_title'] ?? null,
            'page_intro' => $validated['page_intro'] ?? null,
            'page_how_heading' => $validated['page_how_heading'] ?? null,
            'page_how_steps' => $pageHowSteps === [] ? null : $pageHowSteps,
            'page_features_heading' => $validated['page_features_heading'] ?? null,
            'page_features' => $pageFeatures === [] ? null : $pageFeatures,
            'page_faq_heading' => $validated['page_faq_heading'] ?? null,
            'page_faqs' => $pageFaqs === [] ? null : $pageFaqs,
            'page_related_heading' => null,
            'page_related_slugs' => null,
        ]);

        return redirect()
            ->route('admin.image-styles.edit', $tool)
            ->with('status', 'Image style prompt updated.');
    }

    public function imageStylesDestroy(Tool $tool): RedirectResponse
    {
        $this->ensureConfiguredPlatformsAndToolsExist();
        $this->ensureImageStyleTool($tool);

        $this->deleteFeatureImage($tool->feature_image_path);
        $tool->delete();

        return redirect()
            ->route('admin.image-styles.index')
            ->with('status', 'Image style prompt deleted.');
    }

    public function imageStyleCategoriesStore(Request $request): RedirectResponse
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        $validated = $this->validateImageStyleCategoryPayload($request);

        $category = ImageStyleCategory::query()->create($validated);

        return redirect()
            ->route('admin.image-style-categories.edit', $category)
            ->with('status', 'Image style category created.');
    }

    public function imageStyleCategoriesEdit(ImageStyleCategory $imageStyleCategory): View
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        return view('admin.image-style-categories.form', [
            'category' => $imageStyleCategory->loadCount('tools'),
            'formAction' => route('admin.image-style-categories.update', $imageStyleCategory),
            'formMethod' => 'PUT',
            'pageTitle' => 'Edit Image Style Category',
            'pageHeading' => 'Edit Image Style Category',
            'submitLabel' => 'Save Changes',
        ]);
    }

    public function imageStyleCategoriesUpdate(Request $request, ImageStyleCategory $imageStyleCategory): RedirectResponse
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        $validated = $this->validateImageStyleCategoryPayload($request);

        $imageStyleCategory->update($validated);

        return redirect()
            ->route('admin.image-style-categories.edit', $imageStyleCategory)
            ->with('status', 'Image style category updated.');
    }

    public function imageStyleCategoriesDestroy(ImageStyleCategory $imageStyleCategory): RedirectResponse
    {
        $this->ensureConfiguredPlatformsAndToolsExist();

        if ($imageStyleCategory->tools()->exists()) {
            return redirect()
                ->route('admin.image-style-categories.index')
                ->withErrors(['category' => 'This category is assigned to image style prompts. Reassign those prompts before deleting it.']);
        }

        $imageStyleCategory->delete();

        return redirect()
            ->route('admin.image-style-categories.index')
            ->with('status', 'Image style category deleted.');
    }

    public function update(Request $request, Tool $tool): RedirectResponse
    {
        [$validated, $pageHowSteps, $pageFeatures, $pageFaqs] = $this->validateToolPayload($request, false, $tool, true, false);

        $featureImagePath = $tool->feature_image_path;
        if ((bool) ($validated['remove_feature_image'] ?? false)) {
            $this->deleteFeatureImage($featureImagePath);
            $featureImagePath = null;
        }

        if ($request->hasFile('feature_image')) {
            $this->deleteFeatureImage($featureImagePath);
            $featureImagePath = $this->storeFeatureImage($request);
        }

        $tool->update([
            'platform_id' => $validated['platform_id'],
            'label' => $validated['label'],
            'description' => $validated['description'] ?? null,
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
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'feature_image_path' => $featureImagePath,
            'image_prompt' => $validated['image_prompt'] ?? null,
            'button_link' => $validated['button_link'] ?? null,
            'page_title' => $validated['page_title'] ?? null,
            'page_intro' => $validated['page_intro'] ?? null,
            'page_how_heading' => $validated['page_how_heading'] ?? null,
            'page_how_steps' => $pageHowSteps === [] ? null : $pageHowSteps,
            'page_features_heading' => $validated['page_features_heading'] ?? null,
            'page_features' => $pageFeatures === [] ? null : $pageFeatures,
            'page_faq_heading' => $validated['page_faq_heading'] ?? null,
            'page_faqs' => $pageFaqs === [] ? null : $pageFaqs,
            'page_related_heading' => null,
            'page_related_slugs' => null,
        ]);

        \Illuminate\Support\Facades\Cache::forget('global_platforms_data');
        \Illuminate\Support\Facades\Cache::forget('nav_platforms_data');

        return redirect()
            ->route('admin.tools.edit', $tool)
            ->with('status', 'Tool updated.');
    }

    private function ensureConfiguredPlatformsAndToolsExist(): void
    {
        if (! Schema::hasTable('platforms') || ! Schema::hasTable('tools')) {
            return;
        }

        $platforms = config('social_tools', []);
        if (! is_array($platforms)) {
            return;
        }

        $removedPlatformKeys = [
            'discord',
            'linkedin',
            'reddit',
            'snapchat',
            'twitch',
        ];

        foreach ($platforms as $configuredPlatform) {
            $platformKey = (string) ($configuredPlatform['key'] ?? '');
            if ($platformKey === '' || in_array($platformKey, $removedPlatformKeys, true)) {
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

            $tools = $configuredPlatform['tools'] ?? [];
            if (! is_array($tools)) {
                continue;
            }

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

    private function storeFeatureImage(Request $request): ?string
    {
        $file = $request->file('feature_image');
        if (! $file) {
            return null;
        }

        $directory = public_path('uploads/tool-feature-images');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $filename = Str::uuid()->toString().($extension !== '' ? '.'.$extension : '');
        $file->move($directory, $filename);

        return 'uploads/tool-feature-images/'.$filename;
    }

    private function deleteFeatureImage(?string $path): void
    {
        $relativePath = trim((string) $path);
        if ($relativePath === '') {
            return;
        }

        $fullPath = public_path(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath));
        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }

    private function getImagePlatform(): Platform
    {
        $platform = Platform::query()->where('key', self::IMAGE_PLATFORM_KEY)->first();
        if (! $platform) {
            abort(404);
        }

        return $platform;
    }

    private function ensureImageStyleTool(Tool $tool): void
    {
        if ($tool->platform?->key !== self::IMAGE_PLATFORM_KEY) {
            abort(404);
        }
    }

    private function getImageStyleCategories()
    {
        return ImageStyleCategory::query()
            ->orderBy('tool_name')
            ->get(['id', 'tool_name', 'tool_url']);
    }

    private function validateToolPayload(
        Request $request,
        bool $isCreate,
        ?Tool $tool = null,
        bool $includePlatform = false,
        bool $includeSlug = true,
        bool $includeImageStyleCategory = false,
    ): array
    {
        $rules = [
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:5000'],
            'seo_keywords' => ['nullable', 'string', 'max:5000'],
            'seo_canonical_url' => ['nullable', 'string', 'max:2048'],
            'seo_robots' => ['nullable', 'string', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:5000'],
            'og_image_url' => ['nullable', 'string', 'max:2048'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string', 'max:5000'],
            'twitter_image_url' => ['nullable', 'string', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'feature_image' => ['nullable', 'image', 'max:5120'],
            'remove_feature_image' => ['nullable', 'boolean'],
            'image_prompt' => ['nullable', 'string'],
            'page_title' => ['nullable', 'string', 'max:255'],
            'page_intro' => ['nullable', 'string'],
            'page_how_heading' => ['nullable', 'string', 'max:255'],
            'page_how_steps' => ['nullable', 'array'],
            'page_how_steps.*.title' => ['nullable', 'string', 'max:255'],
            'page_how_steps.*.description' => ['nullable', 'string', 'max:1000'],
            'page_features_heading' => ['nullable', 'string', 'max:255'],
            'page_features' => ['nullable', 'array'],
            'page_features.*.title' => ['nullable', 'string', 'max:255'],
            'page_features.*.description' => ['nullable', 'string', 'max:1000'],
            'page_faq_heading' => ['nullable', 'string', 'max:255'],
            'page_faqs' => ['nullable', 'array'],
            'page_faqs.*.question' => ['nullable', 'string', 'max:255'],
            'page_faqs.*.answer' => ['nullable', 'string', 'max:2000'],
        ];

        if ($includeSlug) {
            $slugRules = ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'];
            if ($isCreate) {
                $slugRules[] = 'unique:tools,slug';
            } elseif ($tool) {
                $slugRules[] = 'unique:tools,slug,'.$tool->id;
            }

            $rules = ['slug' => $slugRules] + $rules;
        }

        if ($includePlatform) {
            $rules = ['platform_id' => ['required', 'integer', 'exists:platforms,id']] + $rules;
        }

        if ($includeImageStyleCategory) {
            $rules = ['image_style_category_id' => ['required', 'integer', 'exists:image_style_categories,id']] + $rules;
        }

        $validated = $request->validate($rules);

        $pageHowSteps = collect($validated['page_how_steps'] ?? [])
            ->map(fn ($step) => [
                'title' => trim((string) ($step['title'] ?? '')),
                'description' => trim((string) ($step['description'] ?? '')),
            ])
            ->filter(fn ($step) => $step['title'] !== '' || $step['description'] !== '')
            ->values()
            ->all();

        $pageFeatures = collect($validated['page_features'] ?? [])
            ->map(fn ($feature) => [
                'title' => trim((string) ($feature['title'] ?? '')),
                'description' => trim((string) ($feature['description'] ?? '')),
            ])
            ->filter(fn ($feature) => $feature['title'] !== '' || $feature['description'] !== '')
            ->values()
            ->all();

        $pageFaqs = collect($validated['page_faqs'] ?? [])
            ->map(fn ($faq) => [
                'question' => trim((string) ($faq['question'] ?? '')),
                'answer' => trim((string) ($faq['answer'] ?? '')),
            ])
            ->filter(fn ($faq) => $faq['question'] !== '' || $faq['answer'] !== '')
            ->values()
            ->all();

        return [$validated, $pageHowSteps, $pageFeatures, $pageFaqs];
    }

    private function validateImageStyleCategoryPayload(Request $request): array
    {
        return $request->validate([
            'tool_name' => ['required', 'string', 'max:255'],
            'tool_url' => [
                'required',
                'string',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $link = trim((string) $value);
                    if (preg_match('/^(https?:\/\/|mailto:|tel:|\/)/i', $link) === 1) {
                        return;
                    }

                    $fail('The '.$attribute.' must start with https://, http://, mailto:, tel:, or /.');
                },
            ],
        ]);
    }

    public function generateSeo(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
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

        $prompt = implode("\n", [
            'You are an expert SEO specialist and web marketer.',
            'Generate high-ranking, search-optimized SEO metadata and social sharing fields for a web-based utility tool.',
            '',
            'Tool Name/Label: ' . $label,
            'Tool Description: ' . ($description !== '' ? $description : 'A fast, secure, browser-based utility tool.'),
            '',
            'Please follow these strict SEO guidelines to rank highly on search engines:',
            '1. SEO Title: Strictly 50-60 characters maximum (including brand suffix), extremely click-worthy, includes key search terms, optionally followed by " - Free Online Convert". Example: "PDF to Word Converter - Free Online Convert".',
            '2. SEO Description: 140-160 characters, starts with an active verb, outlines what the tool does, and includes a clear call to action to boost organic Click-Through-Rate (CTR). Example: "Convert PDF files into editable Word documents in your browser. Extract readable text, preserve layout, and download DOCX instantly for free!"',
            '3. SEO Keywords: 8-10 highly relevant, high-volume search terms separated by commas.',
            '4. Social Meta (Open Graph & Twitter): Optimized for social sharing click-throughs. The titles and descriptions can be similar to the primary SEO title and description but polished for conversational sharing.',
            '',
            'Return ONLY a valid JSON object with the following exact keys (no markdown code blocks, no other text):',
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

    public function generateHowSteps(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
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

        $prompt = implode("\n", [
            'You are an expert technical writer and UI/UX copywriter.',
            'Generate a 3-step "How It Works" instructions list for a web-based utility tool.',
            '',
            'Tool Name/Label: ' . $label,
            'Tool Description: ' . ($description !== '' ? $description : 'A fast, secure, browser-based utility tool.'),
            '',
            'Please follow these guidelines:',
            '1. Step 1: Uploading/selecting the file or entering input (e.g. upload PNG, enter text, choose file).',
            '2. Step 2: Customizing or adjusting parameters (e.g. choose border size, adjust brightness, set watermark text).',
            '3. Step 3: Generating and downloading/saving the final result (e.g. click generate, download PNG instantly).',
            'Keep both title and description extremely concise, helpful, and action-oriented.',
            '',
            'Return ONLY a valid JSON array of objects, where each object has "title" and "description" keys (no markdown code blocks, no other text):',
            '[',
            '  { "title": "Step 1 Title", "description": "Step 1 description" },',
            '  { "title": "Step 2 Title", "description": "Step 2 description" },',
            '  { "title": "Step 3 Title", "description": "Step 3 description" }',
            ']',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a copywriting assistant that always returns clean, valid JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.5,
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
        
        $decoded = $this->decodeJsonArray($content);
        if (! is_array($decoded) || count($decoded) < 3) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse the AI-generated instructions.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'steps' => $decoded,
        ]);
    }

    private function decodeJsonArray(string $content): ?array
    {
        $content = trim($content);
        if ($content === '') {
            return null;
        }

        $decoded = json_decode($content, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $start = strpos($content, '[');
        $end = strrpos($content, ']');
        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $jsonChunk = substr($content, $start, $end - $start + 1);
        $decoded = json_decode($jsonChunk, true);

        return is_array($decoded) ? $decoded : null;
    }

    public function generateFaqs(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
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

        $prompt = implode("\n", [
            'You are an expert technical writer and SEO copywriter.',
            'Generate exactly 5 search-engine optimized, frequently asked questions (FAQs) and answers for a web-based utility tool.',
            '',
            'Tool Name/Label: ' . $label,
            'Tool Description: ' . ($description !== '' ? $description : 'A fast, secure, browser-based utility tool.'),
            '',
            'Please follow these guidelines:',
            '1. Target user questions regarding safety, limits, costs, formats, and usage instructions.',
            '2. Keep answers concise, accurate, informative, and direct (1-3 sentences per answer).',
            '',
            'Return ONLY a valid JSON array of objects, where each object has "question" and "answer" keys (no markdown code blocks, no other text):',
            '[',
            '  { "question": "Question 1?", "answer": "Answer 1" },',
            '  { "question": "Question 2?", "answer": "Answer 2" },',
            '  { "question": "Question 3?", "answer": "Answer 3" },',
            '  { "question": "Question 4?", "answer": "Answer 4" },',
            '  { "question": "Question 5?", "answer": "Answer 5" }',
            ']',
        ]);

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(45)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are an FAQ copywriting assistant that always returns clean, valid JSON.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.6,
                'max_tokens' => 1200,
            ]);

        if (! $response->ok()) {
            return response()->json([
                'ok' => false,
                'error' => 'openai_request_failed',
                'message' => 'Failed to reach OpenAI API.',
            ], 502);
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');
        
        $decoded = $this->decodeJsonArray($content);
        if (! is_array($decoded) || count($decoded) < 5) {
            return response()->json([
                'ok' => false,
                'error' => 'bad_openai_response',
                'message' => 'Could not parse the AI-generated FAQs. Ensure at least 5 are generated.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'faqs' => $decoded,
        ]);
    }

    public function generateIntroText(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'tool_id' => ['nullable', 'integer'],
        ]);

        $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        $model = config('services.openai.model', 'gpt-4o-mini');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured in .env',
            ], 500);
        }

        $label = trim($validated['label']);
        $description = trim((string) ($validated['description'] ?? ''));
        $tool = ! empty($validated['tool_id']) ? Tool::query()->with('platform')->find($validated['tool_id']) : null;
        $categoryName = $tool?->platform?->label ?? 'Online Web Tools';

        $prompt = implode("\n", [
            'You are an expert technical UX copywriter and digital conversion specialist.',
            "Write engaging, informative, and professional introductory text for an online tool named: \"{$label}\".",
            '',
            "Tool Name: {$label}",
            "Category: {$categoryName}",
            ($description !== '' ? "Additional Context: {$description}" : ''),
            '',
            'GUIDELINES FOR THE INTRO TEXT:',
            '1. Write exactly 2 to 3 well-crafted, clear paragraphs (approx 100-150 words total).',
            '2. First paragraph: Explain clearly what the tool does and its core utility in a user-friendly tone.',
            '3. Second paragraph: Highlight the primary benefits and use cases — mentioning that it works instantly online, is 100% free with no registration or download required, and processes securely in the user\'s browser.',
            '4. Third paragraph (optional or concise): Add a brief statement on precision, speed, and ease of use.',
            '5. Tone: Helpful, modern, trustworthy, and direct. Do not use generic filler words or marketing clichés.',
            '6. Output format: Return plain text paragraphs separated by a blank line (double newline). Do NOT wrap in HTML tags, markdown headings, or quotes.',
        ]);

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(45)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert copywriter who creates high-quality intro copy for web tools. Always provide 2-3 clean, plain-text paragraphs separated by empty lines.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 600,
                ]);

            if (! $response->ok()) {
                return response()->json([
                    'ok' => false,
                    'error' => 'openai_request_failed',
                    'message' => 'OpenAI API request failed with status: ' . $response->status(),
                ], 502);
            }

            $intro = trim((string) data_get($response->json(), 'choices.0.message.content', ''));
            // Remove enclosing quotes or markdown blocks if present
            $intro = trim(preg_replace('/^```(?:text|markdown)?\s*/i', '', $intro));
            $intro = trim(preg_replace('/\s*```$/i', '', $intro));
            $intro = trim($intro, "\"' \t\n\r\0\x0B");

            return response()->json([
                'ok' => true,
                'intro' => $intro,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => 'exception',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function generateAllIntroText(Request $request): \Illuminate\Http\JsonResponse
    {
        $toolId = $request->input('tool_id');
        $force = (bool) $request->input('force', false);
        $onlyMissing = (bool) $request->input('only_missing', true);

        if ($toolId) {
            $tool = Tool::query()->with('platform')->find($toolId);
            if (! $tool) {
                return response()->json(['ok' => false, 'message' => 'Tool not found.'], 404);
            }

            $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
            $model = config('services.openai.model', 'gpt-4o-mini');

            if (! is_string($apiKey) || trim($apiKey) === '') {
                return response()->json([
                    'ok' => false,
                    'tool_id' => $tool->id,
                    'tool_label' => $tool->label,
                    'message' => 'OPENAI_API_KEY is not configured.',
                ], 500);
            }

            $categoryName = $tool->platform?->label ?? 'Online Web Tools';
            $prompt = implode("\n", [
                'You are an expert technical UX copywriter and digital conversion specialist.',
                "Write engaging, informative, and professional introductory text for an online tool named: \"{$tool->label}\".",
                '',
                "Tool Name: {$tool->label}",
                "Category: {$categoryName}",
                (! empty($tool->description) ? "Context / Description: " . strip_tags($tool->description) : ''),
                '',
                'GUIDELINES FOR THE INTRO TEXT:',
                '1. Write exactly 2 to 3 well-crafted, clear paragraphs (approx 100-150 words total).',
                '2. First paragraph: Explain clearly what the tool does and its core utility in a user-friendly tone.',
                '3. Second paragraph: Highlight the primary benefits and use cases — mentioning that it works instantly online, is 100% free with no registration or download required, and processes securely in the user\'s browser.',
                '4. Third paragraph (optional or concise): Add a brief statement on precision, speed, and ease of use.',
                '5. Tone: Helpful, modern, trustworthy, and direct. Do not use generic filler words or marketing clichés.',
                '6. Output format: Return plain text paragraphs separated by a blank line (double newline). Do NOT wrap in HTML tags, markdown headings, or quotes.',
            ]);

            try {
                $response = Http::withToken($apiKey)
                    ->acceptJson()
                    ->timeout(45)
                    ->post('https://api.openai.com/v1/chat/completions', [
                        'model' => $model,
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => 'You are an expert copywriter who creates high-quality intro copy for web tools. Always provide 2-3 clean, plain-text paragraphs separated by empty lines.',
                            ],
                            [
                                'role' => 'user',
                                'content' => $prompt,
                            ],
                        ],
                        'temperature' => 0.7,
                        'max_tokens' => 600,
                    ]);

                if (! $response->ok()) {
                    return response()->json([
                        'ok' => false,
                        'tool_id' => $tool->id,
                        'tool_label' => $tool->label,
                        'message' => 'OpenAI API returned error: ' . $response->status(),
                    ], 502);
                }

                $intro = trim((string) data_get($response->json(), 'choices.0.message.content', ''));
                $intro = trim(preg_replace('/^```(?:text|markdown)?\s*/i', '', $intro));
                $intro = trim(preg_replace('/\s*```$/i', '', $intro));
                $intro = trim($intro, "\"' \t\n\r\0\x0B");

                if ($intro === '') {
                    return response()->json([
                        'ok' => false,
                        'tool_id' => $tool->id,
                        'tool_label' => $tool->label,
                        'message' => 'Empty response generated by OpenAI.',
                    ], 502);
                }

                $tool->update(['page_intro' => $intro]);

                return response()->json([
                    'ok' => true,
                    'tool_id' => $tool->id,
                    'tool_label' => $tool->label,
                    'intro' => $intro,
                    'message' => "Successfully generated and saved intro text for \"{$tool->label}\".",
                ]);
            } catch (\Throwable $e) {
                return response()->json([
                    'ok' => false,
                    'tool_id' => $tool->id,
                    'tool_label' => $tool->label,
                    'message' => $e->getMessage(),
                ], 500);
            }
        }

        // Return list of all tools for batch client processing
        $toolsQuery = Tool::query()
            ->with('platform')
            ->orderBy('id');

        $tools = $toolsQuery->get(['id', 'label', 'slug']);

        return response()->json([
            'ok' => true,
            'tools' => $tools,
            'total' => $tools->count(),
            'filter_mode' => 'all',
        ]);
    }

    public function generateAllSeoContent(Request $request): \Illuminate\Http\JsonResponse
    {
        $toolId = $request->input('tool_id');
        $force = (bool) $request->input('force', false);
        $onlyMissing = (bool) $request->input('only_missing', true);

        if ($toolId) {
            $tool = Tool::query()->with('platform')->find($toolId);
            if (! $tool) {
                return response()->json(['ok' => false, 'message' => 'Tool not found.'], 404);
            }

            // Check if already has SEO & FAQs schema generated and not forcing
            $hasCompleteSeo = ! empty($tool->seo_title) 
                && ! empty($tool->seo_description) 
                && ! empty($tool->page_faqs) 
                && is_array($tool->page_faqs) 
                && count($tool->page_faqs) >= 3
                && ! empty($tool->description)
                && strlen(strip_tags($tool->description)) >= 300;

            if ($onlyMissing && $hasCompleteSeo && ! $force) {
                return response()->json([
                    'ok' => true,
                    'skipped' => true,
                    'tool_id' => $tool->id,
                    'tool_label' => $tool->label,
                    'message' => "Skipped \"{$tool->label}\" (Already has complete SEO content & schema).",
                ]);
            }

            $result = $this->generateCompleteSeoContentForTool($tool, $force);
            return response()->json($result);
        }

        // Return list of tool IDs for batch client processing
        $toolsQuery = Tool::query()
            ->with('platform')
            ->orderBy('id');

        if ($onlyMissing && ! $force) {
            $toolsQuery->where(function ($q) {
                $q->whereNull('seo_title')
                  ->orWhere('seo_title', '')
                  ->orWhereNull('seo_description')
                  ->orWhere('seo_description', '')
                  ->orWhereNull('page_faqs')
                  ->orWhere('description', '')
                  ->orWhereNull('description');
            });
        }

        $tools = $toolsQuery->get(['id', 'label', 'slug']);

        return response()->json([
            'ok' => true,
            'tools' => $tools,
            'total' => $tools->count(),
            'filter_mode' => $onlyMissing ? 'only_missing' : 'all',
        ]);
    }

    public function generateDescription(Request $request): \Illuminate\Http\JsonResponse
    {
        $toolId = $request->input('tool_id');
        $label = trim((string) $request->input('label', ''));

        $tool = $toolId ? Tool::query()->with('platform')->find($toolId) : null;
        if (! $tool && $label !== '') {
            $tool = Tool::query()->with('platform')->where('label', $label)->first();
        }

        if (! $tool) {
            return response()->json([
                'ok' => false,
                'error' => 'not_found',
                'message' => 'Tool record not found.',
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

        // Retrieve other available tools for context & natural internal linking
        $otherTools = Tool::query()
            ->where('id', '!=', $tool->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(12)
            ->get(['id', 'label', 'slug']);

        $internalLinksContext = $otherTools->map(fn ($t) => "- Tool: {$t->label} -> URL: /{$t->slug}")->implode("\n");

        $platformLabel = $tool->platform?->label ?? 'Online Tools';
        $toolLabel = $tool->label;
        $slug = $tool->slug;

        $prompt = implode("\n", [
            'You are an expert technical writer, SEO specialist, and digital strategist creating in-depth, high-authority tool guide articles modeled after SmallSEOTools, GeeksforGeeks, and MDN Web Docs.',
            "Write a comprehensive, exhaustive, and search-engine-optimized in-depth article/guide (800 to 1200+ WORDS) in clean semantic HTML for the online tool: \"{$toolLabel}\".",
            '',
            "Tool Name: {$toolLabel}",
            "Category: {$platformLabel}",
            "Current Tool URL: /{$slug}",
            '',
            'Available internal link tools on the site to cross-reference and link to naturally (select 2 to 3):',
            $internalLinksContext,
            '',
            'SMALLSEOTOOLS-STYLE STRUCTURAL & CONTENT REQUIREMENTS:',
            '1. LENGTH & DEPTH: Minimum 800 to 1200+ words of rich, original, and deeply informative content covering the utility from every angle. No generic filler or repetitive sentences.',
            '2. STRUCTURE & HEADINGS: Use semantic HTML (<h2>, <h3>, <p>, <ul>, <ol>, <li>, <strong>, <table>, <blockquote>). Do NOT use <h1>.',
            '3. MANDATORY SECTIONS TO COVER (SmallSEOTools Style):',
            '   - <h2>Overview: What is ' . $toolLabel . '?</h2>: Deep explanation of what the tool is, the computational logic or transformation it performs, why it is needed, and how client-side processing works.',
            '   - <h2>How to Use ' . $toolLabel . ' Step-by-Step</h2>: Detailed, sequential walkthrough with an ordered list (<ol><li>...</li></ol>) explaining how to input data, adjust settings, execute processing, and export/copy results.',
            '   - <h2>Key Features & In-Browser Privacy Advantages</h2>: Exhaustive bullet points highlighting zero installation, instant client-side execution (no data sent to remote servers), IEEE/algorithmic precision, cross-platform responsiveness, and 100% free unlimited usage.',
            '   - <h2>Real-World Applications & Who Benefits</h2>: Concrete scenarios for students, engineers, marketers, content creators, accountants, and developers.',
            '   - <h2>Technical Specifications & Comparison</h2>: A clear HTML table comparing in-browser processing vs desktop software / server roundtrips.',
            '   - <h2>Explore Related ' . $platformLabel . '</h2>: Contextually weave mentions and clean internal links to 2 or 3 of the other available tools provided above (<a href="/slug">Tool Name</a>) and reference the current tool (<a href="/' . $slug . '">' . $toolLabel . '</a>).',
            '4. INTERNAL LINKING & DENSITY: Anchor texts must be concise (2-4 words maximum). Total linked text must remain UNDER 5-10% of the entire article to avoid SEO link penalties. Do NOT add more than 3 internal links.',
            '5. AUTHORITATIVE CITATION (E-E-A-T): Include EXACTLY 1 authoritative external reference link to Wikipedia, W3C, RFC, or documentation (<a href="https://en.wikipedia.org/wiki/..." target="_blank" rel="noopener noreferrer">Reference Topic</a>) to reinforce factual accuracy and Google E-E-A-T credibility.',
            '6. CLEAN HTML FORMATTING: Return ONLY the raw HTML body starting with <h2> (no <html>, <body>, or markdown ```html code blocks).',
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
                    'message' => 'OpenAI API returned status ' . $response->status(),
                ], 502);
            }

            $html = (string) data_get($response->json(), 'choices.0.message.content', '');
            $html = trim(str_replace(['```html', '```'], '', $html));
            $html = $this->enforceArticleLinkDensity($html);

            return response()->json([
                'ok' => true,
                'html' => $html,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function generateArticleForTool(Request $request, Tool $tool): \Illuminate\Http\JsonResponse
    {
        $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        $model = config('services.openai.model', 'gpt-4o-mini');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured in .env',
            ], 500);
        }

        $platformLabel = $tool->platform?->label ?? 'Online Tools';
        $toolLabel = $tool->label;
        $slug = $tool->slug;
        $desc = $tool->description ?? '';

        // Fetch other active tools to ensure rich multi-tool internal linking
        $otherTools = Tool::query()
            ->where('id', '!=', $tool->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(15)
            ->get(['id', 'label', 'slug']);

        $internalLinksContext = "- Current Featured Tool: {$toolLabel} (URL: /{$slug})\n";
        $internalLinksContext .= "Other available tools on the website to mention and link:\n";
        $internalLinksContext .= $otherTools->map(fn ($t) => "- Tool: {$t->label} -> URL: /{$t->slug}")->implode("\n");

        $prompt = implode("\n", [
            'You are a senior SEO copywriter, tech blogger, academic researcher, and digital strategist adhering to rigorous editorial frameworks (including the Cambridge International Writing Guide and Taylor & Francis Research standards).',
            "Write a comprehensive, authoritative, and publish-ready article centered around the tool: \"{$toolLabel}\", addressing practical workflows, verified technical background, tips, and complementary tools.",
            '',
            "Featured Tool: {$toolLabel}",
            "Category: {$platformLabel}",
            "Featured Tool URL: /{$slug}",
            ($desc !== '' ? "Tool Context: {$desc}" : ''),
            '',
            'Available tools context for internal linking:',
            $internalLinksContext,
            '',
            'EDITORIAL & STRUCTURAL GUIDELINES (STRICT COMPLIANCE):',
            '1. Research: Base explanations on verified facts, real-world data, concrete technical statistics, and credible references.',
            '2. Outline: Plan a clear route with an Introduction, structured Body sections with descriptive subheadings, and a cohesive Conclusion.',
            '3. Headline (title): Write a catchy, compelling headline that includes the main keyword and STAYS STRICTLY UNDER 10 WORDS (e.g. "How to Master ' . $toolLabel . ' for Maximum Productivity").',
            '4. Introduction: Hook the reader\'s interest with a relatable problem or surprising stat and clearly set up the main argument and topic.',
            '5. Body Paragraphs: Break up text with clear <h2> and <h3> subheadings. Keep paragraphs focused, concise, and punchy (3-4 sentences each) for excellent readability.',
            '6. Conclusion: Summarize the main points and leave the reader with a clear, memorable final impression and actionable takeaway.',
            '7. Flow and Tone: Ensure high rhythm, clarity, active voice, and an authentic, natural tone that reads naturally when read out loud.',
            '8. Grammar and Spelling: Ensure impeccable grammar, exact punctuation, and flawless spelling throughout.',
            '9. Fact-Checking & Citations:',
            '   - MANDATORY WIKIPEDIA REFERENCE LINK: You MUST include EXACTLY 1 authoritative Wikipedia reference link (<a href="https://en.wikipedia.org/wiki/..." target="_blank" rel="noopener noreferrer">Wikipedia Source</a>) directly related to the tool, algorithm, formula, format, or standard (e.g., related Wikipedia article for "' . $toolLabel . '") to boost E-E-A-T and research credibility.',
            '   - MANDATORY INTERNAL LINKING: Include a natural contextual link to the featured tool (<a href="/' . $slug . '">' . $toolLabel . '</a>) AND seamlessly weave 2 to 3 internal links to OTHER tools provided in the context list above (<a href="/tool-slug">Other Tool Name</a>).',
            '10. Formatting (description): Complete semantic HTML (MINIMUM 800-1100 WORDS) using <h2>, <h3>, <p>, <ul>/<li>, <strong>, <blockquote>, and comparison tables if helpful. Do NOT use <h1> in description.',
            '11. slug: URL-safe slug formatted in lowercase with hyphens.',
            '12. summary: Engaging 2-3 sentence teaser/excerpt (140-180 characters) explaining why readers should read this guide.',
            '13. meta_title: High-CTR SEO title (50-60 characters) ending with " - Free Online Convert".',
            '14. meta_description: Action-oriented meta description (140-160 characters) with a clear call-to-action.',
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
                            'content' => 'You are an SEO blogging API that generates high-ranking articles with internal links in valid JSON.',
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

            // Create Blog as Draft (is_published = false)
            $baseSlug = Str::slug((string) ($decoded['slug'] ?? $decoded['title'] ?? $toolLabel));
            $finalSlug = $baseSlug;
            $counter = 1;
            while (\App\Models\Blog::query()->where('slug', $finalSlug)->exists()) {
                $finalSlug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $blog = \App\Models\Blog::query()->create([
                'title' => trim((string) ($decoded['title'] ?? $toolLabel)),
                'slug' => $finalSlug,
                'summary' => trim((string) ($decoded['summary'] ?? '')),
                'description' => trim((string) ($decoded['description'] ?? '')),
                'meta_title' => trim((string) ($decoded['meta_title'] ?? '')),
                'meta_description' => trim((string) ($decoded['meta_description'] ?? '')),
                'meta_keywords' => trim((string) ($decoded['meta_keywords'] ?? '')),
                'is_published' => false, // Saved as Draft
            ]);

            return response()->json([
                'ok' => true,
                'blog_id' => $blog->id,
                'blog_title' => $blog->title,
                'blog_slug' => $blog->slug,
                'edit_url' => route('admin.blogs.edit', $blog),
                'message' => "Draft article \"{$blog->title}\" generated and saved successfully to Blogs!",
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function generateCompleteSeoContentForTool(Tool $tool, bool $force = false): array
    {
        $apiKey = config('services.openai.key') ?? env('OPENAI_API_KEY');
        $model = config('services.openai.model', 'gpt-4o-mini');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return [
                'ok' => false,
                'error' => 'missing_openai_key',
                'message' => 'OPENAI_API_KEY is not configured in .env',
            ];
        }

        // Fetch other tools for rich internal linking context in description
        $otherTools = Tool::query()
            ->where('id', '!=', $tool->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(10)
            ->get(['id', 'label', 'slug']);

        $internalLinksContext = $otherTools->map(fn ($t) => "- Tool: {$t->label} -> URL: /{$t->slug}")->implode("\n");

        $platformLabel = $tool->platform?->label ?? 'Online Tools';
        $label = $tool->label;
        $slug = $tool->slug;
        $existingDesc = $tool->description ?? '';

        $prompt = implode("\n", [
            'You are a senior SEO strategist, conversion copywriter, and technical documentation expert.',
            'Generate a complete, high-ranking, engaging SEO package and comprehensive landing page content for the following online tool.',
            '',
            "Tool Name: {$label}",
            "Tool Category: {$platformLabel}",
            "Tool URL Slug: /{$slug}",
            ($existingDesc !== '' ? "Current Description Context: {$existingDesc}" : ''),
            '',
            'Other active tools available on this platform for internal linking references (select only 2 to 3):',
            $internalLinksContext,
            '',
            'Generate ALL of the following elements strictly adhering to professional search engine guidelines:',
            '1. description: A COMPREHENSIVE, EXHAUSTIVE, SMALLSEOTOOLS-STYLE HTML ARTICLE (800-1200+ WORDS) structured with <h2>, <h3>, <p>, <ul>/<ol>/<li>, and <table> where helpful. It must deeply cover the tool purpose (Overview), step-by-step workflow tutorial (<ol>), key features and client-side privacy advantages, practical use cases for different personas, technical specifications comparison table, and NATURALLY INCLUDE EXACTLY 2 TO 3 contextual internal hyperlinks (<a href="/slug">Tool Name</a>) pointing to other tools provided above. CRITICAL SEO LINK DENSITY RULE: Keep link anchor text concise (2-4 words per link) so total linked text is STRICTLY UNDER 5-10% OF THE ARTICLE. Do NOT link entire paragraphs or sentences, and do NOT add more than 3 internal links. In addition, include EXACTLY 1 authoritative external citation link to Wikipedia, W3C, or documentation (<a href="https://en.wikipedia.org/wiki/..." target="_blank" rel="noopener noreferrer">topic</a>) to satisfy Google E-E-A-T. Do NOT include <h1>.',
            '2. page_title: An engaging H1 landing page title (e.g. "Free ' . $label . ' Online - Fast & Private").',
            '3. page_intro: A comprehensive 2-3 paragraph introductory explanation (100-150 words) detailing what the tool does, who it is for, and why users should use it.',
            '4. seo_title: High-CTR search title STRICTLY between 50-60 characters including the primary keyword, ending with " - Free Online Convert". NEVER exceed 60 characters.',
            '5. seo_description: High-CTR unique meta description STRICTLY between 140-155 characters starting with an action verb, explaining unique benefits and containing a clear call to action. NEVER exceed 160 characters.',
            '6. seo_keywords: 8-12 comma-separated high-intent search keywords.',
            '7. og_title: Optimized OpenGraph social sharing title (50-60 chars).',
            '8. og_description: Engaging OpenGraph social description (140-155 chars).',
            '9. twitter_title: Engaging Twitter card title (50-60 chars).',
            '10. twitter_description: Engaging Twitter card description (140-155 chars).',
            '11. page_how_heading: A section heading for how it works (e.g. "How to Use the ' . $label . ' in 3 Simple Steps").',
            '12. page_how_steps: Exactly 3 step objects with "title" and "description":',
            '    - Step 1: Input / File Upload / Data entry.',
            '    - Step 2: Settings / Options / Calculation adjustment.',
            '    - Step 3: Instant result / Output / Download.',
            '13. page_features_heading: A section heading for key features (e.g. "Key Features & Benefits of ' . $label . '").',
            '14. page_features: Exactly 5 feature objects with "title" and "description" (highlighting speed, privacy/security, zero installation, accuracy, responsive mobile support, etc.).',
            '15. page_faq_heading: A section heading for FAQs (e.g. "Frequently Asked Questions about ' . $label . '").',
            '16. page_faqs: Exactly 5 FAQ objects with "question" and "answer" (covering safety, limits, pricing/free access, accuracy, and device compatibility).',
            '',
            'Return ONLY a single valid JSON object with these exact keys (no markdown code blocks, no backticks, no other text):',
            '{',
            '  "description": "<h2>...</h2><p>600+ word HTML guide with internal links...</p>",',
            '  "page_title": "string",',
            '  "page_intro": "string",',
            '  "seo_title": "string",',
            '  "seo_description": "string",',
            '  "seo_keywords": "string",',
            '  "og_title": "string",',
            '  "og_description": "string",',
            '  "twitter_title": "string",',
            '  "twitter_description": "string",',
            '  "page_how_heading": "string",',
            '  "page_how_steps": [',
            '    { "title": "Step 1 Title", "description": "Step 1 description" },',
            '    { "title": "Step 2 Title", "description": "Step 2 description" },',
            '    { "title": "Step 3 Title", "description": "Step 3 description" }',
            '  ],',
            '  "page_features_heading": "string",',
            '  "page_features": [',
            '    { "title": "Feature 1 Title", "description": "Feature 1 description" },',
            '    { "title": "Feature 2 Title", "description": "Feature 2 description" },',
            '    { "title": "Feature 3 Title", "description": "Feature 3 description" },',
            '    { "title": "Feature 4 Title", "description": "Feature 4 description" },',
            '    { "title": "Feature 5 Title", "description": "Feature 5 description" }',
            '  ],',
            '  "page_faq_heading": "string",',
            '  "page_faqs": [',
            '    { "question": "Question 1?", "answer": "Answer 1" },',
            '    { "question": "Question 2?", "answer": "Answer 2" },',
            '    { "question": "Question 3?", "answer": "Answer 3" },',
            '    { "question": "Question 4?", "answer": "Answer 4" },',
            '    { "question": "Question 5?", "answer": "Answer 5" }',
            '  ]',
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
                            'content' => 'You are an expert SEO and technical content generation API that responds only with clean, valid JSON.',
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
                    'tool_id' => $tool->id,
                    'tool_label' => $tool->label,
                    'error' => 'api_error',
                    'message' => 'OpenAI API returned status ' . $response->status(),
                ];
            }

            $content = (string) data_get($response->json(), 'choices.0.message.content', '');
            $decoded = $this->decodeJsonObject($content);

            if (! is_array($decoded) || empty($decoded['seo_title'])) {
                return [
                    'ok' => false,
                    'tool_id' => $tool->id,
                    'tool_label' => $tool->label,
                    'error' => 'parse_error',
                    'message' => 'Failed to parse JSON response from OpenAI.',
                ];
            }

            // Ensure strict SEO link density (maximum 2-3 links, maximum 20% link density)
            $sanitizedDescription = $this->enforceArticleLinkDensity(trim((string) ($decoded['description'] ?? $tool->description)));

            // Save to Tool Model
            $tool->update([
                'description' => $sanitizedDescription,
                'page_title' => trim((string) ($decoded['page_title'] ?? '')),
                'page_intro' => trim((string) ($decoded['page_intro'] ?? '')),
                'seo_title' => trim((string) ($decoded['seo_title'] ?? '')),
                'seo_description' => trim((string) ($decoded['seo_description'] ?? '')),
                'seo_keywords' => trim((string) ($decoded['seo_keywords'] ?? '')),
                'og_title' => trim((string) ($decoded['og_title'] ?? '')),
                'og_description' => trim((string) ($decoded['og_description'] ?? '')),
                'twitter_title' => trim((string) ($decoded['twitter_title'] ?? '')),
                'twitter_description' => trim((string) ($decoded['twitter_description'] ?? '')),
                'page_how_heading' => trim((string) ($decoded['page_how_heading'] ?? '')),
                'page_how_steps' => is_array($decoded['page_how_steps'] ?? null) ? $decoded['page_how_steps'] : [],
                'page_features_heading' => trim((string) ($decoded['page_features_heading'] ?? '')),
                'page_features' => is_array($decoded['page_features'] ?? null) ? $decoded['page_features'] : [],
                'page_faq_heading' => trim((string) ($decoded['page_faq_heading'] ?? '')),
                'page_faqs' => is_array($decoded['page_faqs'] ?? null) ? $decoded['page_faqs'] : [],
            ]);

            return [
                'ok' => true,
                'tool_id' => $tool->id,
                'tool_label' => $tool->label,
                'message' => 'SEO content and 600+ word description generated successfully.',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'tool_id' => $tool->id,
                'tool_label' => $tool->label,
                'error' => 'exception',
                'message' => $e->getMessage(),
            ];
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

    /**
     * Enforce strict SEO link density guidelines:
     * - Limits links to at most 4 links (2-3 internal + 1 external citation).
     * - Keeps link anchor text concise to stay far below the 20% max link density penalty.
     */
    private function enforceArticleLinkDensity(string $html, int $maxLinks = 4, float $maxDensityPercent = 15.0): string
    {
        if (trim($html) === '' || ! str_contains($html, '<a')) {
            return $html;
        }

        $linkCount = 0;
        // Strip excess links beyond $maxLinks, keeping inner anchor text
        $cleaned = preg_replace_callback('/<a\b[^>]*>(.*?)<\/a>/is', function ($matches) use (&$linkCount, $maxLinks) {
            $linkCount++;
            if ($linkCount <= $maxLinks) {
                return $matches[0];
            }
            // Beyond max links, keep only the plain text without <a> tag
            return $matches[1];
        }, $html);

        // Check text length vs linked text length
        $fullText = trim(strip_tags($cleaned));
        $fullLength = mb_strlen($fullText);

        if ($fullLength > 0) {
            preg_match_all('/<a\b[^>]*>(.*?)<\/a>/is', $cleaned, $linkMatches);
            $totalLinkedLength = 0;
            foreach ($linkMatches[1] as $inner) {
                $totalLinkedLength += mb_strlen(trim(strip_tags($inner)));
            }

            $currentDensity = ($totalLinkedLength / $fullLength) * 100;

            // If density still exceeds threshold (e.g. prompt linked a long sentence), reduce links
            if ($currentDensity > $maxDensityPercent) {
                $count = 0;
                $cleaned = preg_replace_callback('/<a\b[^>]*>(.*?)<\/a>/is', function ($m) use (&$count) {
                    $count++;
                    // Keep at most 1 concise link if density is too high
                    if ($count <= 1) {
                        return $m[0];
                    }
                    return $m[1];
                }, $cleaned);
            }
        }

        return $cleaned;
    }
}

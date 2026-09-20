<?php

use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminAssetController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDatabaseController;
use App\Http\Controllers\Admin\AdminPlatformController;
use App\Http\Controllers\Admin\AdminSitemapController;
use App\Http\Controllers\Admin\AdminToolController;
use App\Http\Controllers\Generator\AiBusinessIdeaValidatorController;
use App\Http\Controllers\Generator\AiLifeAdvisorController;
use App\Http\Controllers\Generator\AiProductDescriptionGeneratorController;
use App\Http\Controllers\Generator\AiStudyBuddyHomeworkHelperController;
use App\Http\Controllers\Generator\AiVideoScriptGeneratorController;
use App\Http\Controllers\Generator\RandomAddressController;
use App\Http\Controllers\Generator\RandomAnimeCharacterController;
use App\Http\Controllers\Generator\RandomAnimeCharacterImageController;
use App\Http\Controllers\Generator\RandomCarImageController;
use App\Http\Controllers\Images\ImageStyleGeneratorController;
use App\Http\Controllers\Instagram\InstagramCaptionGeneratorController;
use App\Http\Controllers\Instagram\InstagramHashtagGeneratorController;
use App\Http\Controllers\Instagram\InstagramPostGeneratorController;
use App\Http\Controllers\Instagram\InstagramReelScriptWriterController;
use App\Http\Controllers\Instagram\InstagramUsernameController;
use App\Http\Controllers\Instagram\InstagramUsernameGeneratorController;
use App\Http\Controllers\TikTok\TikTokEngagementInsightsController;
use App\Http\Controllers\TikTok\TikTokHashtagGeneratorController;
use App\Http\Controllers\TikTok\TikTokHookGeneratorController;
use App\Http\Controllers\TikTok\TikTokMoneyCalculatorController;
use App\Http\Controllers\TikTok\TikTokScriptWriterController;
use App\Http\Controllers\TikTok\TikTokShopNameGeneratorController;
use App\Http\Controllers\TikTok\TikTokTranscriptionController;
use App\Http\Controllers\TikTok\TikTokUsernameController;
use App\Http\Controllers\TikTok\TikTokUsernameGeneratorController;
use App\Http\Controllers\TikTok\TikTokVideoIdeasGeneratorController;
use App\Http\Controllers\ToolPreviewController;
use App\Http\Controllers\Twitter\TweetGeneratorController;
use App\Http\Controllers\Twitter\TwitterBioGeneratorController;
use App\Http\Controllers\Twitter\TwitterHashtagGeneratorController;
use App\Http\Controllers\Twitter\TwitterThreadGeneratorController;
use App\Http\Controllers\Twitter\TwitterUserIdFinderController;
use App\Http\Controllers\Twitter\TwitterUsernameCheckerController;
use App\Http\Controllers\YouTube\YouTubeContentIdeasGeneratorController;
use App\Http\Controllers\YouTube\YouTubeHookGeneratorController;
use App\Http\Controllers\YouTube\YouTubeIntroGeneratorController;
use App\Http\Controllers\YouTube\YouTubeScriptWriterController;
use App\Http\Controllers\YouTube\YouTubeSeoDescriptionGeneratorController;
use App\Http\Controllers\YouTube\YouTubeSeoTitleGeneratorController;
use App\Http\Controllers\YouTube\YouTubeVideoOutlineGeneratorController;
use App\Models\Platform;
use App\Models\Tool;
use App\Services\CategorySubcategoriesService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

$platforms = [];

try {
    $platforms = Cache::remember('global_platforms_data', 3600, function () {
        if (Schema::hasTable('platforms') && Schema::hasTable('tools')) {
            return Platform::query()
                ->with(['tools' => function ($query) {
                    $query
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('label');
                }])
                ->orderBy('sort_order')
                ->orderBy('label')
                ->get()
                ->map(function (Platform $platform) {
                    return [
                        'id' => $platform->id,
                        'key' => $platform->key,
                        'label' => $platform->label,
                        'page_title' => $platform->page_title,
                        'page_intro' => $platform->page_intro,
                        'intro_content' => $platform->intro_content,
                        'description' => $platform->description,
                        'rich_content' => $platform->rich_content,
                        'faq_content' => $platform->faq_content,
                        'seo_title' => $platform->seo_title,
                        'seo_description' => $platform->seo_description,
                        'seo_keywords' => $platform->seo_keywords,
                        'seo_canonical_url' => $platform->seo_canonical_url,
                        'seo_robots' => $platform->seo_robots,
                        'og_title' => $platform->og_title,
                        'og_description' => $platform->og_description,
                        'og_image_url' => $platform->og_image_url,
                        'twitter_title' => $platform->twitter_title,
                        'twitter_description' => $platform->twitter_description,
                        'twitter_image_url' => $platform->twitter_image_url,
                        'tools' => $platform->tools
                            ->map(fn ($tool) => ['slug' => $tool->slug, 'label' => $tool->label])
                            ->values()
                            ->all(),
                    ];
                })
                ->values()
                ->all();
        }
        return [];
    });
} catch (Throwable) {
    $platforms = [];
}

if ($platforms === []) {
    $platforms = config('social_tools', []);
}

$removedPlatformKeys = [
    'discord',
    'linkedin',
    'reddit',
    'snapchat',
    'twitch',
];

$platforms = array_values(array_filter($platforms, function ($p) use ($removedPlatformKeys) {
    $key = (string) ($p['key'] ?? '');

    return $key === '' || ! in_array($key, $removedPlatformKeys, true);
}));

$toolSlugRewrite = [
    'youtube-title-generator' => [
        'slug' => 'youtube-seo-title-generator',
        'label' => 'YouTube SEO Title Generator',
        'view_slug' => 'youtube-title-generator',
    ],
    'youtube-description-generator' => [
        'slug' => 'youtube-seo-description-generator',
        'label' => 'YouTube SEO Description Generator',
        'view_slug' => 'youtube-description-generator',
    ],
    'youtube-seo-title-generator' => [
        'slug' => 'youtube-seo-title-generator',
        'label' => 'YouTube SEO Title Generator',
        'view_slug' => 'youtube-title-generator',
    ],
    'youtube-seo-description-generator' => [
        'slug' => 'youtube-seo-description-generator',
        'label' => 'YouTube SEO Description Generator',
        'view_slug' => 'youtube-description-generator',
    ],
    'pick-color-from-picture' => [
        'slug' => 'color-from-image',
        'label' => 'Color From Image',
        'view_slug' => 'color-from-image',
    ],
    'black-and-white' => [
        'slug' => 'png-to-black-and-white',
        'label' => 'PNG to Black and White',
        'view_slug' => 'png-to-black-and-white',
    ],
    'color-palette-exporter' => [
        'slug' => 'website-color-palette-generator',
        'label' => 'Website Color Palette Generator',
        'view_slug' => 'website-color-palette-generator',
    ],
    'youtube-intro-maker' => [
        'slug' => 'youtube-intro-generator',
        'label' => 'YouTube Intro Generator',
        'view_slug' => 'youtube-intro-generator',
    ],
    'pace-calculator' => [
        'slug' => 'running-pace-calculator',
        'label' => 'Running Pace Calculator',
        'view_slug' => 'running-pace-calculator',
    ],
    'png-transparent-background-maker' => [
        'slug' => 'png-background-remover',
        'label' => 'PNG Background Remover',
        'view_slug' => 'png-background-remover',
    ],
    'instagram-engagement-calculator' => [
        'slug' => 'instagram-engagement-rate-calculator',
        'label' => 'Instagram Engagement Rate Calculator',
        'view_slug' => 'instagram-engagement-rate-calculator',
    ],
    'cmyk-to-rgb' => [
        'slug' => 'cmyk-to-rgb-converter',
        'label' => 'CMYK to RGB Converter',
        'view_slug' => 'cmyk-to-rgb-converter',
    ],
    'mortor-calculator' => [
        'slug' => 'mortar-calculator',
        'label' => 'Mortar Calculator',
        'view_slug' => 'mortar-calculator',
    ],
    'tik-tok-username-generator' => [
        'slug' => 'tiktok-username-generator',
        'label' => 'TikTok Username Generator',
        'view_slug' => 'tiktok-username-generator',
    ],
    'decimal-to-percentage-converter' => [
        'slug' => 'percentage-to-decimal-converter',
        'label' => 'Percentage to Decimal Converter',
        'view_slug' => 'percentage-to-decimal-converter',
    ],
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
    'palette',
];

foreach ($platforms as $pIndex => $p) {
    $tools = $p['tools'] ?? [];
    if (! is_array($tools)) {
        continue;
    }

    $newTools = [];
    foreach ($tools as $tool) {
        $slug = (string) ($tool['slug'] ?? '');
        $platformKey = (string) ($p['key'] ?? '');
        if ($slug !== '' && in_array($slug, $removedToolSlugs, true)) {
            continue;
        }
        if ($platformKey === 'youtube' && str_starts_with($slug, 'youtube-') && str_contains($slug, 'thumbnail-generator')) {
            continue;
        }
        if ($slug !== '' && isset($toolSlugRewrite[$slug])) {
            $rewritten = $toolSlugRewrite[$slug];
            $tool['slug'] = $rewritten['slug'];
            $tool['label'] = $rewritten['label'];
        }
        $newTools[] = $tool;
    }
    $platforms[$pIndex]['tools'] = $newTools;
}

$hasCalculator = false;
foreach ($platforms as $p) {
    if (($p['key'] ?? null) === 'calculator') {
        $hasCalculator = true;
        break;
    }
}

if (! $hasCalculator) {
    $configPlatforms = config('social_tools', []);
    foreach ($configPlatforms as $cp) {
        if (($cp['key'] ?? null) === 'calculator') {
            $platforms[] = $cp;
            break;
        }
    }
}

$hasGenerator = false;
foreach ($platforms as $p) {
    if (($p['key'] ?? null) === 'generator') {
        $hasGenerator = true;
        break;
    }
}

if (! $hasGenerator) {
    $configPlatforms = config('social_tools', []);
    foreach ($configPlatforms as $cp) {
        if (($cp['key'] ?? null) === 'generator') {
            $platforms[] = $cp;
            break;
        }
    }
}

$configPlatforms = config('social_tools', []);
$configPlatformsByKey = [];
foreach ($configPlatforms as $cp) {
    $key = (string) ($cp['key'] ?? '');
    if ($key === '' || in_array($key, $removedPlatformKeys, true)) {
        continue;
    }
    $configPlatformsByKey[$key] = $cp;
}

$platformIndexByKey = [];
foreach ($platforms as $i => $p) {
    $key = (string) ($p['key'] ?? '');
    if ($key !== '') {
        $platformIndexByKey[$key] = $i;
    }
}

foreach ($configPlatformsByKey as $key => $cp) {
    if (! isset($platformIndexByKey[$key])) {
        $platforms[] = $cp;
        $platformIndexByKey[$key] = count($platforms) - 1;

        continue;
    }

    $i = $platformIndexByKey[$key];
    $existingTools = $platforms[$i]['tools'] ?? [];
    if (! is_array($existingTools)) {
        $existingTools = [];
    }

    $seen = [];
    foreach ($existingTools as $t) {
        $slug = (string) ($t['slug'] ?? '');
        if ($slug !== '') {
            $seen[$slug] = true;
        }
    }

    $cpTools = $cp['tools'] ?? [];
    if (is_array($cpTools)) {
        foreach ($cpTools as $t) {
            $newTool = $t;
            $slug = (string) ($newTool['slug'] ?? '');
            if ($slug === '' || in_array($slug, $removedToolSlugs, true)) {
                continue;
            }
            if (isset($toolSlugRewrite[$slug])) {
                $rewritten = $toolSlugRewrite[$slug];
                $newTool['slug'] = $rewritten['slug'];
                $newTool['label'] = $rewritten['label'];
                $slug = (string) $newTool['slug'];
            }
            if ($slug !== '' && ! isset($seen[$slug])) {
                $existingTools[] = $newTool;
                $seen[$slug] = true;
            }
        }
    }

    $platforms[$i]['tools'] = $existingTools;
    if (((string) ($platforms[$i]['label'] ?? '')) === '' && ((string) ($cp['label'] ?? '')) !== '') {
        $platforms[$i]['label'] = $cp['label'];
    }
    if (((string) ($platforms[$i]['description'] ?? '')) === '' && ((string) ($cp['description'] ?? '')) !== '') {
        $platforms[$i]['description'] = $cp['description'];
    }
}

$renderPlatformPage = function (string $key) use ($platforms) {
    $platform = null;
    foreach ($platforms as $p2) {
        if (($p2['key'] ?? null) === $key) {
            $platform = $p2;
            break;
        }
    }
    if (! $platform) {
        abort(404);
    }

    if (empty($platform['subcategories'])) {
        $platform['subcategories'] = CategorySubcategoriesService::getSubcategoriesForCategory(
            $key,
            $platform['tools'] ?? []
        );
    }

    // Track and increment platform/category views (session de-duped + daily trend)
    $pId = $platform['id'] ?? null;
    if (!$pId && Schema::hasTable('platforms')) {
        $pId = Platform::query()->where('key', $key)->value('id');
    }
    if ($pId) {
        \App\Services\ViewTrackerService::record('platform', $pId, Platform::query()->where('id', $pId));
    }

    return view('platform', ['platforms' => $platforms, 'platform' => $platform]);
};

Route::get('/robots.txt', function () {
    $path = public_path('robots.txt');
    if (! is_file($path)) {
        $path = base_path('robots.txt');
    }
    if (! is_file($path)) {
        abort(404);
    }

    return response(file_get_contents($path), 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
});

Route::get('/sitemap.xml', function () {
    $path = storage_path('app/sitemaps/sitemap.xml');
    if (! is_file($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => 'application/xml; charset=UTF-8',
    ]);
});

Route::get('/sitemaps/{key}.xml', function (string $key) {
    if (preg_match('/^[a-z0-9-]+$/', $key) !== 1) {
        abort(404);
    }

    $path = storage_path('app/sitemaps/'.$key.'.xml');
    if (! is_file($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => 'application/xml; charset=UTF-8',
    ]);
});

Route::get('/search', function (\Illuminate\Http\Request $request) use ($platforms) {
    $q = trim((string) $request->get('q', ''));
    $matchedTools = [];

    if ($q !== '') {
        $qLower = strtolower($q);
        foreach ($platforms as $p) {
            $pLabel = $p['label'] ?? ($p['key'] ?? 'Tools');
            $pKey = $p['key'] ?? '';
            foreach (($p['tools'] ?? []) as $t) {
                $tLabel = $t['label'] ?? '';
                $tSlug = $t['slug'] ?? '';
                $tDesc = $t['description'] ?? '';
                if (
                    str_contains(strtolower($tLabel), $qLower) ||
                    str_contains(strtolower($tSlug), $qLower) ||
                    str_contains(strtolower($tDesc), $qLower) ||
                    str_contains(strtolower($pLabel), $qLower)
                ) {
                    $matchedTools[] = [
                        'label' => $tLabel,
                        'slug' => $tSlug,
                        'url' => url('/' . ltrim($tSlug, '/')),
                        'category' => $pLabel,
                        'description' => $tDesc,
                    ];
                }
            }
        }
    }

    return view('search-results', [
        'q' => $q,
        'results' => $matchedTools,
        'platforms' => $platforms,
    ]);
});

Route::get('/api/search', function (\Illuminate\Http\Request $request) use ($platforms) {
    $q = trim((string) $request->get('q', ''));
    $results = [];

    if ($q !== '') {
        $qLower = strtolower($q);
        foreach ($platforms as $p) {
            $pLabel = $p['label'] ?? ($p['key'] ?? 'Tools');
            $pKey = $p['key'] ?? '';
            foreach (($p['tools'] ?? []) as $t) {
                $tLabel = $t['label'] ?? '';
                $tSlug = $t['slug'] ?? '';
                if (
                    str_contains(strtolower($tLabel), $qLower) ||
                    str_contains(strtolower($tSlug), $qLower) ||
                    str_contains(strtolower($pLabel), $qLower)
                ) {
                    $results[] = [
                        'label' => $tLabel,
                        'slug' => $tSlug,
                        'url' => url('/' . ltrim($tSlug, '/')),
                        'category' => $pLabel,
                    ];
                    if (count($results) >= 8) {
                        break 2;
                    }
                }
            }
        }
    }

    return response()->json([
        'query' => $q,
        'results' => $results,
        'total' => count($results),
    ]);
});

Route::get('/', function () use ($platforms) {
    return view('index', ['platforms' => $platforms]);
});

Route::get('/social-media-tools', function () use ($platforms) {
    return view('index', ['platforms' => $platforms]);
});

$renderImageStyleLibrary = function (string $pageHeading, string $pageTitle) use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'images') {
            $platform = $p;
            break;
        }
    }

    if (! $platform) {
        abort(404);
    }

    $imageTools = [];
    $toolRecordsBySlug = [];

    try {
        if (Schema::hasTable('tools')) {
            $toolColumns = ['slug', 'label', 'description', 'page_intro'];
            if (Schema::hasColumn('tools', 'feature_image_path')) {
                $toolColumns[] = 'feature_image_path';
            }

            $toolRecordsBySlug = Tool::query()
                ->whereIn('slug', array_values(array_filter(array_map(
                    fn ($tool) => (string) ($tool['slug'] ?? ''),
                    is_array($platform['tools'] ?? null) ? $platform['tools'] : [],
                ))))
                ->get($toolColumns)
                ->keyBy('slug');
        }
    } catch (Throwable) {
        $toolRecordsBySlug = [];
    }

    foreach (($platform['tools'] ?? []) as $toolItem) {
        $slug = (string) ($toolItem['slug'] ?? '');
        if ($slug === '') {
            continue;
        }

        $toolRecord = $toolRecordsBySlug[$slug] ?? null;
        $imageTools[] = [
            'slug' => $slug,
            'label' => (string) ($toolRecord->label ?? ($toolItem['label'] ?? 'Untitled Tool')),
            'description' => trim((string) ($toolRecord->description ?? $toolRecord->page_intro ?? 'Upload your image and transform it into this visual style with AI.')),
            'feature_image_url' => $toolRecord?->feature_image_path ? asset('public/' . $toolRecord->feature_image_path) : null,
        ];
    }

    $pId = $platform['id'] ?? null;
    if (!$pId && Schema::hasTable('platforms')) {
        $pId = Platform::query()->where('key', 'images')->value('id');
    }
    if ($pId) {
        \App\Services\ViewTrackerService::record('platform', $pId, Platform::query()->where('id', $pId));
    }

    return view('platform-images', [
        'platforms' => $platforms,
        'platform' => $platform,
        'imageTools' => $imageTools,
        'pageTitle' => $pageTitle,
        'pageHeading' => $pageHeading,
    ]);
};

Route::get('/{platformKey}-ai-tools', function (string $platformKey) use ($renderImageStyleLibrary, $renderPlatformPage) {
    if ($platformKey === 'images') {
        return $renderImageStyleLibrary('AI Image Style Prompts & Visual Presets - Free Online Convert', 'Explore AI Image Style Prompts - Free Online Convert');
    }

    return $renderPlatformPage($platformKey);
});

Route::get('/image-style-prompt', function () use ($renderImageStyleLibrary) {
    return $renderImageStyleLibrary('AI Image Style Prompts & Visual Presets - Free Online Convert', 'Explore AI Image Style Prompts - Free Online Convert');
});

// Direct Storage File Serving (ensures audio, images, and public uploads are always streamable & downloadable)
Route::get('/storage/{path}', function (string $path) {
    $fullPath = storage_path('app/public/' . $path);
    if (! file_exists($fullPath) || ! is_file($fullPath)) {
        abort(404);
    }

    $mime = match (strtolower(pathinfo($fullPath, PATHINFO_EXTENSION))) {
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'aac' => 'audio/aac',
        'flac' => 'audio/flac',
        'opus' => 'audio/opus',
        'ogg' => 'audio/ogg',
        'png' => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'pdf' => 'application/pdf',
        default => \Illuminate\Support\Facades\Storage::disk('public')->mimeType($path) ?: 'application/octet-stream',
    };

    $filename = basename($fullPath);
    $disposition = request()->query('download') ? 'attachment; filename="' . $filename . '"' : 'inline; filename="' . $filename . '"';

    return response()->file($fullPath, [
        'Content-Type' => $mime,
        'Content-Disposition' => $disposition,
        'Cache-Control' => 'public, max-age=31536000',
        'Accept-Ranges' => 'bytes',
        'Access-Control-Allow-Origin' => '*',
    ]);
})->where('path', '.*');


Route::get('/serp-preview', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'serp-preview',
        'label' => 'SERP Preview & Google Snippet Simulator',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'serp-preview')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Preview how your webpage appears in Google search results on desktop and mobile. Real-time character and pixel-width counter for title tags and meta descriptions.',
            'is_active' => true,
            'sort_order' => 0,
        ]);
    }

    $sections = View::make('tools.seo.serp-preview', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/schema-generator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'schema-generator',
        'label' => 'Schema.org JSON-LD Generator',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'schema-generator')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Generate valid Google-compliant JSON-LD structured data for FAQ, Article, Product, LocalBusiness, Breadcrumbs, HowTo, and Recipe schemas.',
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }

    $sections = View::make('tools.seo.schema-generator', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/url-slug-generator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'url-slug-generator',
        'label' => 'URL Slug Generator',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'url-slug-generator')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Create clean, readable, SEO-friendly URL slugs and permalinks from any article title or headline.',
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }

    $sections = View::make('tools.seo.url-slug-generator', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/word-counter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'word-counter',
        'label' => 'Word Counter',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'word-counter')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Count words, characters, sentences, paragraphs, estimated reading time, speaking time, and keyword density in real time.',
            'is_active' => true,
            'sort_order' => 3,
        ]);
    }

    $sections = View::make('tools.seo.word-counter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/robots-generator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'robots-generator',
        'label' => 'Robots.txt & Sitemap Generator',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'robots-generator')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Generate a clean, valid robots.txt file with custom user-agents, allow/disallow directives, crawl delays, AI bot blocks, and XML sitemaps.',
            'is_active' => true,
            'sort_order' => 4,
        ]);
    }

    $sections = View::make('tools.seo.robots-generator', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/heading-analyzer', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'heading-analyzer',
        'label' => 'Heading Analyzer & SEO Heading Structure Checker',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'heading-analyzer')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Analyze website heading hierarchy, extract H1-H6 tags, audit skipped levels, check empty tags, and export structured Markdown outlines.',
            'is_active' => true,
            'sort_order' => 6,
        ]);
    }

    $sections = View::make('tools.seo.heading-analyzer', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/page-speed-insights', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'page-speed-insights',
        'label' => 'Page Speed Insights & Core Web Vitals Analyzer',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'page-speed-insights')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Estimate page load metrics, audit Core Web Vitals (LCP, INP, CLS, TTFB), inspect transfer size breakdowns, and discover speed optimization opportunities.',
            'is_active' => true,
            'sort_order' => 7,
        ]);
    }

    $sections = View::make('tools.seo.page-speed-insights', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/open-graph-generator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'open-graph-generator',
        'label' => 'Open Graph & Social Card Generator',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'open-graph-generator')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Generate and preview Open Graph and Twitter Card meta tags for Facebook, LinkedIn, Twitter/X, and Discord with live real-time previews.',
            'is_active' => true,
            'sort_order' => 8,
        ]);
    }

    $sections = View::make('tools.seo.open-graph-generator', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/sitemap-generator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'sitemap-generator',
        'label' => 'XML Sitemap Generator',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'sitemap-generator')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Build valid XML sitemaps compliant with Google Search Console from live website crawls or custom URL lists with priority, change frequency, and last-modified dates.',
            'is_active' => true,
            'sort_order' => 9,
        ]);
    }

    $sections = View::make('tools.seo.sitemap-generator', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/meta-tag-extractor', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'seo') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'meta-tag-extractor',
        'label' => 'Meta Tag Extractor & Social Graph Inspector',
    ];

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->where('slug', 'meta-tag-extractor')->first();
    }
    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $tool['slug'],
            'label' => $tool['label'],
            'description' => 'Extract, audit, and preview HTML meta tags, Open Graph properties, Twitter cards, robots directives, and canonical links from any live URL or raw HTML.',
            'is_active' => true,
            'sort_order' => 10,
        ]);
    }

    $sections = View::make('tools.seo.meta-tag-extractor', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});


Route::get('/acceleration-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'acceleration-converter',
        'label' => 'Acceleration Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert vehicle and gravitational acceleration between m/s², Standard Gravity (g), ft/s², and Gal.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.acceleration-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/density-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'density-converter',
        'label' => 'Density Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert material and chemical substance densities across kg/m³, g/cm³, lb/ft³, lb/in³, and Specific Gravity.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.density-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/fuel-economy-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'fuel-economy-converter',
        'label' => 'Fuel Economy Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert automotive fuel efficiency between US MPG, UK MPG, L/100km, and km/L with instant two-way accuracy.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.fuel-economy-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/currency-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'currency-converter',
        'label' => 'Currency Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert foreign currencies and live foreign exchange rates across USD, EUR, GBP, JPY, and 30+ fiat currencies.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.calculator.currency-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/data-storage-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'data-storage-converter',
        'label' => 'Data Storage Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert digital computer storage and memory capacities across Bytes, KB, MB, GB, TB, and binary GiB.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.data-storage-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/data-transfer-rate-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'data-transfer-rate-converter',
        'label' => 'Data Transfer Rate Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert internet broadband speeds, bandwidth, and download transfer rates across Mbps, MB/s, and Gbps.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.data-transfer-rate-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/number-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'number-converter',
        'label' => 'Number Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert numbers between Decimal, Binary, Hexadecimal, Octal, and Roman Numerals.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.number-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/base-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'base-converter',
        'label' => 'Base Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert numbers between any radix from Base-2 (Binary) to Base-36 (Alphanumeric).',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.base-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/binary-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'binary-converter',
        'label' => 'Binary Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Binary machine code (Base-2) to and from Decimal, Hexadecimal, ASCII Text, and Base64.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.binary-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/decimal-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'decimal-converter',
        'label' => 'Decimal Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Decimal numbers into Binary, Hexadecimal, simplified Fractions, and Percentages.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.decimal-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/hexadecimal-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'hexadecimal-converter',
        'label' => 'Hexadecimal Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Hexadecimal numbers (Base-16) into Decimal, Binary, ASCII Text, and RGB Hex Colors.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.hexadecimal-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/fraction-to-decimal-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'fraction-to-decimal-converter',
        'label' => 'Fraction to Decimal Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Proper, Improper, and Mixed Fractions into Decimals, Percentages, and Scientific Notation.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.fraction-to-decimal-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/decimal-to-fraction-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'decimal-to-fraction-converter',
        'label' => 'Decimal to Fraction Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Decimals into Simplified Proper Fractions, Improper Fractions, and Mixed Numbers.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.decimal-to-fraction-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/fraction-to-percentage-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'fraction-to-percentage-converter',
        'label' => 'Fraction to Percentage Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Proper, Improper, and Mixed Fractions into Percentages and Exact Decimals.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.fraction-to-percentage-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/percentage-to-decimal-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'percentage-to-decimal-converter',
        'label' => 'Percentage to Decimal Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Percentages (%) into Exact Decimals, Simplified Fractions, and Permille.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.percentage-to-decimal-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/percentage-to-fraction-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'percentage-to-fraction-converter',
        'label' => 'Percentage to Fraction Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Percentages (%) into Simplified Fractions, Improper Fractions, and Mixed Numbers.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.percentage-to-fraction-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/time-zone-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'time-zone-converter',
        'label' => 'Time Zone Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Compare and convert global world clocks and time zones with live daylight saving adjustments.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.time-zone-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/unix-timestamp-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'unix-timestamp-converter',
        'label' => 'Unix Timestamp Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Unix Epoch timestamps in seconds and milliseconds to human-readable dates.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.unix-timestamp-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/timestamp-to-date-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'timestamp-to-date-converter',
        'label' => 'Timestamp to Date Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Epoch seconds and millisecond timestamps to formatted calendar dates and UTC times.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.timestamp-to-date-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/date-to-timestamp-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'date-to-timestamp-converter',
        'label' => 'Date to Timestamp Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert calendar dates, ISO-8601 strings, and times into Unix Epoch seconds and milliseconds.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.date-to-timestamp-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/date-format-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'date-format-converter',
        'label' => 'Date Format Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert dates between ISO-8601, US, UK, European, and SQL Datetime formats.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.date-format-converter', [
        'platforms' => $platforms,
        'platform' => $platform,
        'tool' => $tool,
        'toolRecord' => $toolModel,
    ])->renderSections();

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $sections['content'] ?? null,
    ]);
});

Route::get('/{platformKey}-tools', function (string $platformKey) use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === $platformKey) {
            $platform = $p;
            break;
        }
    }
    if (! $platform) {
        abort(404);
    }

    if ($platformKey === 'calculator') {
        return $renderPlatformPage('calculator');
    }

    if ($platformKey === 'images') {
        return $renderImageStyleLibrary('AI Image Style Prompts & Visual Presets - Free Online Convert', 'Explore AI Image Style Prompts - Free Online Convert');
    }

    return $renderPlatformPage($platformKey);
});

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::get('/tool-preview/{toolSlug}', [ToolPreviewController::class, 'show'])
    ->name('tool.preview')
    ->defaults('platforms', $platforms);

Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [\App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

Route::get('/privacy-policy', function () use ($platforms) {
    return view('privacy-policy', ['platforms' => $platforms]);
});

Route::get('/terms-of-service', function () use ($platforms) {
    return view('terms-of-service', ['platforms' => $platforms]);
});

$viewAliases = [
    'youtube-seo-title-generator' => 'youtube-title-generator',
    'youtube-seo-description-generator' => 'youtube-description-generator',
    'reduce-png-file-size' => 'compress-png',
    'svg-to-png' => 'svg-converter',
    'preview-png-on-colorful-background' => 'png-viewer',
    'pick-color-from-picture' => 'png-viewer',
    'webp-to-avif' => 'image-converter',
    'avif-to-webp' => 'image-converter',
    'png-to-avif' => 'image-converter',
    'avif-to-png' => 'image-converter',
    'jpg-to-avif' => 'image-converter',
    'avif-to-jpg' => 'image-converter',
    'gif-to-avif' => 'image-converter',
    'avif-to-gif' => 'image-converter',
    '35mm-45mm-converter' => 'passport-size-converter',
    '2-2-inch-converter' => 'passport-size-converter',
    '3-4-inch-converter' => 'passport-size-converter',
    '4-6-inch-converter' => 'passport-size-converter',
    '600-600-pixels-converter' => 'passport-size-converter',
    'kg-to-pounds-converter' => 'kg-to-pounds',
    'pounds-to-kg-converter' => 'pounds-to-kilograms-converter',
    'cm-to-feet-converter' => 'cm-to-feet',
    'cm-to-inches-converter' => 'cm-to-inches',
    'feet-to-inches-converter' => 'feet-to-inches',
    'feet-to-meters-converter' => 'feet-to-meters',
    'inches-to-cm-converter' => 'inches-to-cm',
    'inches-to-feet-converter' => 'inches-to-feet',
    'liters-to-gallons-converter' => 'liters-to-gallons',
    'liters-to-ounces-converter' => 'liters-to-ounces',
    'liters-to-tons-converter' => 'liters-to-tons',
    'meters-to-feet-converter' => 'meters-to-feet-converter',
    'mm-to-inches-converter' => 'mm-to-inches',
    'stone-to-pounds-converter' => 'stone-to-pounds',
    'hex-to-rgb-converter' => 'hex-to-rgb',
    'rgb-to-hex-converter' => 'rgb-to-hex',
    'cmyk-to-rgb-converter' => 'cmyk-to-rgb',
    'tons-to-liters-converter' => 'liters-to-tons',
    'color-temperature-converter' => 'color-temperature',
];

$renderToolHandler = function (string $categoryKey, string $toolSlug) use ($platforms, $removedToolSlugs, $viewAliases) {
    if (in_array($toolSlug, $removedToolSlugs, true)) {
        abort(404);
    }
    if (str_starts_with($toolSlug, 'youtube-') && str_contains($toolSlug, 'thumbnail-generator')) {
        abort(404);
    }

    // Renamed-tool aliases: resolve to the canonical DB row/view but render at this URL
    // with a canonical <link> pointing at the primary URL (no redirect).
    $aliasMap = [
        'youtube-title-generator' => 'youtube-seo-title-generator',
        'youtube-description-generator' => 'youtube-seo-description-generator',
        'pick-color-from-picture' => 'color-from-image',
        'black-and-white' => 'png-to-black-and-white',
        'color-palette-exporter' => 'website-color-palette-generator',
        'youtube-intro-maker' => 'youtube-intro-generator',
        'pace-calculator' => 'running-pace-calculator',
        'png-transparent-background-maker' => 'png-background-remover',
        'instagram-engagement-calculator' => 'instagram-engagement-rate-calculator',
    ];
    // Resolve renamed-tool aliases to the canonical DB row/view while rendering at this
    // URL (no redirect); tool-preview sets a self-canonical from the DB record.
    $toolSlug = $aliasMap[$toolSlug] ?? $toolSlug;

    $platform = null;
    $tool = null;

    foreach ($platforms as $p) {
        if (($p['key'] ?? '') === $categoryKey) {
            $platform = $p;
            foreach ($p['tools'] as $t) {
                if ($t['slug'] === $toolSlug) {
                    $tool = $t;
                    break 2;
                }
            }
        }
    }

    if (! $platform || ! $tool) {
        if (Schema::hasTable('tools')) {
            $toolModelFallback = Tool::query()->with('platform')->where('slug', $toolSlug)->first();
            if ($toolModelFallback && $toolModelFallback->platform) {
                foreach ($platforms as $p) {
                    if (($p['key'] ?? null) === $toolModelFallback->platform->key) {
                        $platform = $p;
                        break;
                    }
                }

                if (! $platform) {
                    $platform = [
                        'key' => $toolModelFallback->platform->key,
                        'label' => $toolModelFallback->platform->label,
                        'description' => $toolModelFallback->platform->description,
                        'tools' => [],
                    ];
                }

                $tool = [
                    'slug' => $toolModelFallback->slug,
                    'label' => $toolModelFallback->label,
                ];
            }
        }

        if (! $platform || ! $tool) {
            foreach ($platforms as $p) {
                $candidateView = 'tools.'.$p['key'].'.'.$toolSlug;
                if (View::exists($candidateView)) {
                    $platform = $p;
                    $tool = [
                        'slug' => $toolSlug,
                        'label' => ucwords(str_replace('-', ' ', $toolSlug)),
                    ];
                    break;
                }
            }
        }

        if (! $platform || ! $tool) {
            abort(404);
        }
    }

    $viewSlug = $viewAliases[$toolSlug] ?? $toolSlug;

    $viewName = 'tools.'.$platform['key'].'.'.$viewSlug;
    if (! View::exists($viewName)) {
        if (($platform['key'] ?? null) === 'health-and-fitness-calculators') {
            $altName = 'tools.calculator.'.$viewSlug;
            if (View::exists($altName)) {
                $viewName = $altName;
            }
        } elseif (($platform['key'] ?? null) === 'calculator') {
            $altName = 'tools.health-and-fitness-calculators.'.$viewSlug;
            if (View::exists($altName)) {
                $viewName = $altName;
            }
        } elseif (($platform['key'] ?? null) === 'images') {
            $viewName = 'tools.images.style-tool';
        } else {
            $viewName = null;
        }
    }

    $toolModel = null;
    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->with(['platform', 'imageStyleCategory'])->where('slug', $toolSlug)->first();
    }

    if (! $toolModel) {
        $toolModel = new Tool([
            'slug' => $toolSlug,
            'label' => $tool['label'],
            'description' => $tool['description'] ?? ($platform['description'] ?? null),
            'page_title' => $tool['page_title'] ?? null,
            'page_intro' => $tool['page_intro'] ?? ($tool['description'] ?? null),
            'page_how_heading' => $tool['page_how_heading'] ?? null,
            'page_how_steps' => $tool['page_how_steps'] ?? null,
            'page_features_heading' => $tool['page_features_heading'] ?? null,
            'page_features' => $tool['page_features'] ?? null,
            'page_faq_heading' => $tool['page_faq_heading'] ?? null,
            'page_faqs' => $tool['page_faqs'] ?? null,
            'is_active' => true,
            'sort_order' => 0,
        ]);
        $toolModel->setRelation('platform', new Platform([
            'key' => $platform['key'] ?? null,
            'label' => $platform['label'] ?? null,
            'description' => $platform['description'] ?? null,
        ]));
    }

    $toolUiHtml = null;
    $toolScripts = null;
    if ($viewName && View::exists($viewName)) {
        $rendered = View::make($viewName, [
            'platforms' => $platforms,
            'platform' => $platform,
            'tool' => $tool,
            'toolRecord' => $toolModel,
        ])->render(function () {
            $factory = app('view');
            return [
                'content' => $factory->getSections()['content'] ?? null,
                'scripts' => $factory->yieldPushContent('scripts'),
            ];
        });

        $toolUiHtml = $rendered['content'] ?? null;
        $toolScripts = $rendered['scripts'] ?? null;

        if ($toolUiHtml !== null) {
            // Prevent duplicate H1 tags from nested inner tool blade views
            $toolUiHtml = preg_replace('/<h1(\s+[^>]*)?>/i', '<div$1>', $toolUiHtml);
            $toolUiHtml = preg_replace('/<\/h1>/i', '</div>', $toolUiHtml);
        }
    }

    if ($toolModel && $toolModel->id) {
        \App\Services\ViewTrackerService::record('tool', $toolModel->id, Tool::query()->where('id', $toolModel->id));
    }

    return view('tool-preview', [
        'platforms' => $platforms,
        'tool' => $toolModel,
        'toolUiHtml' => $toolUiHtml,
        'toolScripts' => $toolScripts,
    ]);
};

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('assets/{path}', [AdminAssetController::class, 'show'])
        ->where('path', '.*')
        ->name('assets');

    Route::middleware('guest')->group(function () {
        Route::get('login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('login', [AdminAuthController::class, 'store'])->name('login.store');
    });

    Route::post('logout', [AdminAuthController::class, 'destroy'])->middleware('auth')->name('logout');

    Route::get('dashboard', [AdminDashboardController::class, 'index'])
        ->middleware(['auth', 'admin'])
        ->name('dashboard');

    Route::get('analytics', [AdminAnalyticsController::class, 'index'])
        ->middleware(['auth', 'admin'])
        ->name('analytics.index');

    Route::get('tools', [AdminToolController::class, 'index'])
        ->middleware(['auth', 'admin'])
        ->name('tools.index');

    Route::get('tools/{tool}/edit', [AdminToolController::class, 'edit'])
        ->middleware(['auth', 'admin'])
        ->name('tools.edit');

    Route::put('tools/{tool}', [AdminToolController::class, 'update'])
        ->middleware(['auth', 'admin'])
        ->name('tools.update');

    Route::post('tools/generate-seo', [AdminToolController::class, 'generateSeo'])
        ->middleware(['auth', 'admin'])
        ->name('tools.generate-seo');

    Route::post('tools/generate-how-steps', [AdminToolController::class, 'generateHowSteps'])
        ->middleware(['auth', 'admin'])
        ->name('tools.generate-how-steps');

    Route::post('tools/generate-faqs', [AdminToolController::class, 'generateFaqs'])
        ->middleware(['auth', 'admin'])
        ->name('tools.generate-faqs');

    Route::post('tools/generate-all-seo', [AdminToolController::class, 'generateAllSeoContent'])
        ->middleware(['auth', 'admin'])
        ->name('tools.generate-all-seo');

    Route::post('tools/generate-description', [AdminToolController::class, 'generateDescription'])
        ->middleware(['auth', 'admin'])
        ->name('tools.generate-description');

    Route::post('tools/generate-intro', [AdminToolController::class, 'generateIntroText'])
        ->middleware(['auth', 'admin'])
        ->name('tools.generate-intro');

    Route::post('tools/generate-all-intro', [AdminToolController::class, 'generateAllIntroText'])
        ->middleware(['auth', 'admin'])
        ->name('tools.generate-all-intro');

    Route::post('tools/{tool}/generate-article', [AdminToolController::class, 'generateArticleForTool'])
        ->middleware(['auth', 'admin'])
        ->name('tools.generate-article');

    Route::get('categories', [AdminPlatformController::class, 'index'])
        ->middleware(['auth', 'admin'])
        ->name('categories.index');

    Route::get('categories/{category}/edit', [AdminPlatformController::class, 'edit'])
        ->middleware(['auth', 'admin'])
        ->name('categories.edit');

    Route::put('categories/{category}', [AdminPlatformController::class, 'update'])
        ->middleware(['auth', 'admin'])
        ->name('categories.update');

    Route::post('categories/generate-seo', [AdminPlatformController::class, 'generateSeo'])
        ->middleware(['auth', 'admin'])
        ->name('categories.generate-seo');

    Route::post('categories/generate-content', [AdminPlatformController::class, 'generateContent'])
        ->middleware(['auth', 'admin'])
        ->name('categories.generate-content');

    Route::post('categories/generate-all-seo', [AdminPlatformController::class, 'generateAllSeo'])
        ->middleware(['auth', 'admin'])
        ->name('categories.generate-all-seo');

    Route::get('sitemap', [AdminSitemapController::class, 'index'])
        ->middleware(['auth', 'admin'])
        ->name('sitemap.index');

    Route::post('sitemap/generate', [AdminSitemapController::class, 'generate'])
        ->middleware(['auth', 'admin'])
        ->name('sitemap.generate');

    Route::post('sitemap/google-submit', [AdminSitemapController::class, 'submitToGoogle'])
        ->middleware(['auth', 'admin'])
        ->name('sitemap.google-submit');

    Route::get('sitemap/urls', [AdminSitemapController::class, 'getSitemapUrls'])
        ->middleware(['auth', 'admin'])
        ->name('sitemap.urls');

    Route::get('image-styles-generator', function () {
        return redirect()->route('admin.image-styles.index', [], 301);
    })->middleware(['auth', 'admin']);

    Route::get('image-styles-generator/create', function () {
        return redirect()->route('admin.image-styles.create', [], 301);
    })->middleware(['auth', 'admin']);

    Route::get('image-styles-generator/{tool}/edit', function (Tool $tool) {
        return redirect()->route('admin.image-styles.edit', $tool, 301);
    })->middleware(['auth', 'admin']);

    Route::get('image-style-prompts', [AdminToolController::class, 'imageStylesIndex'])
        ->middleware(['auth', 'admin'])
        ->name('image-styles.index');

    Route::get('image-style-categories', [AdminToolController::class, 'imageStyleCategoriesIndex'])
        ->middleware(['auth', 'admin'])
        ->name('image-style-categories.index');

    Route::get('image-style-categories/create', [AdminToolController::class, 'imageStyleCategoriesCreate'])
        ->middleware(['auth', 'admin'])
        ->name('image-style-categories.create');

    Route::post('image-style-categories', [AdminToolController::class, 'imageStyleCategoriesStore'])
        ->middleware(['auth', 'admin'])
        ->name('image-style-categories.store');

    Route::get('image-style-categories/{imageStyleCategory}/edit', [AdminToolController::class, 'imageStyleCategoriesEdit'])
        ->middleware(['auth', 'admin'])
        ->name('image-style-categories.edit');

    Route::put('image-style-categories/{imageStyleCategory}', [AdminToolController::class, 'imageStyleCategoriesUpdate'])
        ->middleware(['auth', 'admin'])
        ->name('image-style-categories.update');

    Route::delete('image-style-categories/{imageStyleCategory}', [AdminToolController::class, 'imageStyleCategoriesDestroy'])
        ->middleware(['auth', 'admin'])
        ->name('image-style-categories.destroy');

    Route::get('image-style-prompts/create', [AdminToolController::class, 'imageStylesCreate'])
        ->middleware(['auth', 'admin'])
        ->name('image-styles.create');

    Route::post('image-style-prompts', [AdminToolController::class, 'imageStylesStore'])
        ->middleware(['auth', 'admin'])
        ->name('image-styles.store');

    Route::get('image-style-prompts/{tool}/edit', [AdminToolController::class, 'imageStylesEdit'])
        ->middleware(['auth', 'admin'])
        ->name('image-styles.edit');

    Route::put('image-style-prompts/{tool}', [AdminToolController::class, 'imageStylesUpdate'])
        ->middleware(['auth', 'admin'])
        ->name('image-styles.update');

    Route::delete('image-style-prompts/{tool}', [AdminToolController::class, 'imageStylesDestroy'])
        ->middleware(['auth', 'admin'])
        ->name('image-styles.destroy');

    Route::post('blogs/generate', [\App\Http\Controllers\Admin\AdminBlogController::class, 'generateBlog'])
        ->middleware(['auth', 'admin'])
        ->name('blogs.generate');

    Route::post('blogs/generate-image', [\App\Http\Controllers\Admin\AdminBlogController::class, 'generateImage'])
        ->middleware(['auth', 'admin'])
        ->name('blogs.generate-image');

    Route::resource('blogs', \App\Http\Controllers\Admin\AdminBlogController::class)
        ->middleware(['auth', 'admin']);

    Route::get('settings/social', [\App\Http\Controllers\Admin\AdminSettingController::class, 'social'])
        ->middleware(['auth', 'admin'])
        ->name('settings.social');

    Route::post('settings/social', [\App\Http\Controllers\Admin\AdminSettingController::class, 'updateSocial'])
        ->middleware(['auth', 'admin'])
        ->name('settings.social.update');

    Route::get('settings/database', [AdminDatabaseController::class, 'index'])
        ->middleware(['auth', 'admin'])
        ->name('settings.database');

    Route::post('settings/database/export', [AdminDatabaseController::class, 'export'])
        ->middleware(['auth', 'admin'])
        ->name('settings.database.export');

});

// Static Information & Authority Pages
Route::get('/about', function () use ($platforms) {
    return view('about', ['platforms' => $platforms]);
})->name('about');

Route::get('/about-us', function () use ($platforms) {
    return view('about', ['platforms' => $platforms]);
})->name('about-us');

Route::get('/privacy-policy', function () use ($platforms) {
    return view('privacy-policy', ['platforms' => $platforms]);
})->name('privacy-policy');

Route::get('/terms-of-service', function () use ($platforms) {
    return view('terms-of-service', ['platforms' => $platforms]);
})->name('terms-of-service');

Route::get('/editorial-policy', function () use ($platforms) {
    return view('editorial-policy', ['platforms' => $platforms]);
})->name('editorial-policy');

Route::get('/contact', function () use ($platforms) {
    return view('contact', ['platforms' => $platforms]);
})->name('contact');

Route::get('/contact-us', function () use ($platforms) {
    return view('contact', ['platforms' => $platforms]);
})->name('contact-us');

$validCategoryKeys = array_values(array_filter(array_map(
    fn ($p) => (string) ($p['key'] ?? ''),
    $platforms
)));

// Primary tool route: domain.com/{toolSlug}
Route::get('/{toolSlug}', function (string $toolSlug) use ($platforms, $removedToolSlugs, $renderToolHandler, $renderPlatformPage, $validCategoryKeys) {
    if (in_array($toolSlug, $removedToolSlugs, true)) {
        abort(404);
    }
    if (str_starts_with($toolSlug, 'youtube-') && str_contains($toolSlug, 'thumbnail-generator')) {
        abort(404);
    }

    // Check if URL matches a platform/category landing page
    $categoryAliases = [
        'construction-engineering' => 'construction',
        'health-fitness' => 'health-and-fitness-calculators',
        'health' => 'health-and-fitness-calculators',
        'fitness' => 'health-and-fitness-calculators',
        'seo-tools' => 'seo',
        'search-engine-optimization' => 'seo',
    ];
    $targetCategory = $categoryAliases[$toolSlug] ?? $toolSlug;
    if (in_array($targetCategory, $validCategoryKeys, true)) {
        return $renderPlatformPage($targetCategory);
    }

    // Renamed-tool aliases: render at this URL against the canonical tool record
    // (self-canonical <link> comes from the DB record - no redirect).
    $aliasMap = [
        'youtube-title-generator' => 'youtube-seo-title-generator',
        'youtube-description-generator' => 'youtube-seo-description-generator',
        'pick-color-from-picture' => 'color-from-image',
        'black-and-white' => 'png-to-black-and-white',
        'color-palette-exporter' => 'website-color-palette-generator',
        'youtube-intro-maker' => 'youtube-intro-generator',
        'pace-calculator' => 'running-pace-calculator',
        'png-transparent-background-maker' => 'png-background-remover',
        'instagram-engagement-calculator' => 'instagram-engagement-rate-calculator',
        'mortor-calculator' => 'mortar-calculator',
        'tik-tok-username-generator' => 'tiktok-username-generator',
        'decimal-to-percentage-converter' => 'percentage-to-decimal-converter',
        'fire' => 'fire-calculator',
        'tax' => 'tax-calculator',
        'investment-return' => 'investment-return-calculator',
        'auto-loan' => 'auto-loan-calculator',
        'stock' => 'stock-calculator',
        'dividend' => 'dividend-calculator',
        'picker' => 'color-picker',
        'palette' => 'vintage-color-palette-generator',
        'color-palette-generator' => 'vintage-color-palette-generator',
        'mixer' => 'color-mixer',
        'gradient' => 'gradient-generator',
        'rgb-to-hex' => 'rgb-to-hex-converter',
        'hex-to-rgb' => 'hex-to-rgb-converter',
        'cmyk-to-rgb' => 'cmyk-to-rgb-converter',
        'temperature' => 'color-temperature-converter',
        'body-fat-percentage-calculator' => 'body-fat-calculator',
        'fat-free-mass-calculator' => 'lean-body-mass-calculator',
        'currency-calculator' => 'currency-converter',
        'instagram-stylish-name-generator' => 'instagram-username-generator',
        'number-sequence-calculator' => 'sequence-calculator',
        'quadratic-formula-calculator' => 'quadratic-equation-calculator',
        'log-calculator' => 'logarithm-calculator',
    ];
    // Only alias to the canonical slug when this slug has no active DB row of its own;
    // otherwise render the tool's own (unique) content directly at this URL.
    $hasOwnActiveRow = false;
    if (Schema::hasTable('tools')) {
        $hasOwnActiveRow = Tool::query()->where('slug', $toolSlug)->where('is_active', true)->exists();
    }
    if (! $hasOwnActiveRow && isset($aliasMap[$toolSlug])) {
        $toolSlug = $aliasMap[$toolSlug];
    }

    // Find category for tool and render directly at /{toolSlug}
    foreach ($platforms as $p) {
        $pKey = $p['key'] ?? '';
        foreach (($p['tools'] ?? []) as $t) {
            if (($t['slug'] ?? '') === $toolSlug && $pKey !== '') {
                return $renderToolHandler($pKey, $toolSlug);
            }
        }
    }

    if (Schema::hasTable('tools')) {
        $toolModel = Tool::query()->with('platform')->where('slug', $toolSlug)->first();
        if ($toolModel && $toolModel->platform?->key) {
            return $renderToolHandler($toolModel->platform->key, $toolSlug);
        }
    }

    // Full database & preview fallback
    try {
        return app(ToolPreviewController::class)->show(request(), $toolSlug);
    } catch (\Throwable) {
        abort(404);
    }
})->where('toolSlug', '^(?!admin$|storage$)[a-zA-Z0-9_-]+$');

// Category-prefixed tool URLs render directly (no redirect).
// e.g. /finance/fire-calculator, /color/hex-to-rgb-converter, /calculator/gravel-calculator
Route::get('/{category}/{toolSlug}', function (string $category, string $toolSlug) use ($platforms, $renderToolHandler, $validCategoryKeys) {
    $categoryAliases = [
        'finance' => 'calculator',
        'color' => 'colors',
        'seo-tools' => 'seo',
        'search-engine-optimization' => 'seo',
    ];
    $normalizedCategory = $categoryAliases[$category] ?? $category;

    if (! in_array($normalizedCategory, $validCategoryKeys, true)) {
        abort(404);
    }

    // Resolve renamed-tool aliases so prefixed URLs render the canonical tool directly.
    $aliasMap = [
        'fire' => 'fire-calculator',
        'tax' => 'tax-calculator',
        'investment-return' => 'investment-return-calculator',
        'auto-loan' => 'auto-loan-calculator',
        'stock' => 'stock-calculator',
        'dividend' => 'dividend-calculator',
        'picker' => 'color-picker',
        'palette' => 'vintage-color-palette-generator',
        'color-palette-generator' => 'vintage-color-palette-generator',
        'mixer' => 'color-mixer',
        'gradient' => 'gradient-generator',
        'rgb-to-hex' => 'rgb-to-hex-converter',
        'hex-to-rgb' => 'hex-to-rgb-converter',
        'cmyk-to-rgb' => 'cmyk-to-rgb-converter',
        'temperature' => 'color-temperature-converter',
        'mortor-calculator' => 'mortar-calculator',
        'tik-tok-username-generator' => 'tiktok-username-generator',
        'decimal-to-percentage-converter' => 'percentage-to-decimal-converter',
        'youtube-title-generator' => 'youtube-seo-title-generator',
        'youtube-description-generator' => 'youtube-seo-description-generator',
        'pick-color-from-picture' => 'color-from-image',
        'black-and-white' => 'png-to-black-and-white',
        'color-palette-exporter' => 'website-color-palette-generator',
        'youtube-intro-maker' => 'youtube-intro-generator',
        'pace-calculator' => 'running-pace-calculator',
        'png-transparent-background-maker' => 'png-background-remover',
        'instagram-engagement-calculator' => 'instagram-engagement-rate-calculator',
        'instagram-stylish-name-generator' => 'instagram-username-generator',
    ];
    $toolSlug = $aliasMap[$toolSlug] ?? $toolSlug;

    return $renderToolHandler($normalizedCategory, $toolSlug);
})->where('category', '^(?!admin$|storage$).*');


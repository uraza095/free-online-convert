<?php

use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminAssetController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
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
    'color-palette-generator',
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

Route::get('/{platformKey}-ai-tools', function (string $platformKey) {
    if ($platformKey === 'images') {
        return redirect('/image-style-prompt', 301);
    }

    return redirect('/'.$platformKey, 301);
});

Route::get('/images', function () {
    return redirect('/image-style-prompt', 301);
});

Route::get('/construction-engineering', function () {
    return redirect('/construction', 301);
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

Route::get('/image-style-prompt', function () use ($renderImageStyleLibrary) {
    return $renderImageStyleLibrary('AI Image Style Prompts & Visual Presets - Free Online Convert', 'Explore AI Image Style Prompts - Free Online Convert');
});

Route::get('/finance/fire', function () { return redirect('/fire-calculator', 301); });

Route::get('/finance/stock', function () { return redirect('/stock-calculator', 301); });

Route::get('/finance/dividend', function () { return redirect('/dividend-calculator', 301); });

Route::get('/finance/investment-return', function () { return redirect('/investment-return-calculator', 301); });

Route::get('/finance/tax', function () { return redirect('/tax-calculator', 301); });

Route::get('/color/temperature', function () { return redirect('/color-temperature-converter', 301); });

Route::get('/color/mixer', function () { return redirect('/color-mixer', 301); });

Route::get('/color/hex-to-rgb', function () { return redirect('/hex-to-rgb-converter', 301); });

Route::get('/color/rgb-to-hex', function () { return redirect('/rgb-to-hex-converter', 301); });

Route::get('/color/palette', function () { return redirect('/vintage-color-palette-generator', 301); });

Route::get('/color/gradient', function () { return redirect('/gradient-generator', 301); });

Route::get('/color/cmyk-to-rgb', function () { return redirect('/cmyk-to-rgb-converter', 301); });

Route::get('/color/picker', function () { return redirect('/color-picker', 301); });

foreach ($platforms as $p) {
    $key = (string) ($p['key'] ?? '');
    if ($key === '') {
        continue;
    }

    if ($key === 'images') {
        continue;
    }

    Route::get('/'.$key, function () use ($platforms, $key) {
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

        if ($key === 'images') {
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
                    'feature_image_url' => $toolRecord?->feature_image_path ? asset($toolRecord->feature_image_path) : null,
                ];
            }

            return view('platform-images', [
                'platforms' => $platforms,
                'platform' => $platform,
                'imageTools' => $imageTools,
            ]);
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
    });
}

Route::get('/converter/number-to-words', function () { return redirect('/number-to-words', 301); });

Route::get('/converter/number-to-whatsapp', function () { return redirect('/number-to-whatsapp', 301); });

Route::get('/calculator/gravel-calculator', function () { return redirect('/gravel-calculator', 301); });

Route::get('/calculator/mulch-calculator', function () { return redirect('/mulch-calculator', 301); });

Route::get('/calculator/cubic-yards-calculator', function () { return redirect('/cubic-yards-calculator', 301); });

Route::get('/calculator/cubic-feet-calculator', function () { return redirect('/cubic-feet-calculator', 301); });

Route::get('/calculator/cbm-calculator', function () { return redirect('/cbm-calculator', 301); });

Route::get('/calculator/rent-calculator', function () { return redirect('/rent-calculator', 301); });

Route::get('/calculator/calorie-calculator', function () { return redirect('/calorie-calculator', 301); });

Route::get('/{prefix}/acceleration-converter', function (string $prefix) { return redirect('/acceleration-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/{prefix}/inches-to-cm-converter', function (string $prefix) { return redirect('/inches-to-cm-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/converter/feet-to-inches-converter', function () { return redirect('/feet-to-inches-converter', 301); });

Route::get('/converter/inches-to-feet-converter', function () { return redirect('/inches-to-feet-converter', 301); });

Route::get('/converter/cm-to-feet-converter', function () { return redirect('/cm-to-feet-converter', 301); });

Route::get('/{prefix}/unit-converter', function (string $prefix) { return redirect('/unit-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/unit-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'unit-converter',
        'label' => 'Unit Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert measurements across length, weight, temperature, area, volume, speed, digital storage, and time with live real-time precision.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.unit-converter', [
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

Route::get('/{prefix}/length-converter', function (string $prefix) { return redirect('/length-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/length-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'length-converter',
        'label' => 'Length Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert distances and lengths between Metric and Imperial units with instant accuracy.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.calculator.length-converter', [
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

Route::get('/{prefix}/distance-converter', function (string $prefix) { return redirect('/distance-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/distance-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'distance-converter',
        'label' => 'Distance Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert travel, navigational, and geographic distances across Kilometers, Miles, Meters, Yards, Feet, and Nautical Miles.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.distance-converter', [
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

Route::get('/{prefix}/weight-converter', function (string $prefix) { return redirect('/weight-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/weight-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'weight-converter',
        'label' => 'Weight Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert mass and weight between Metric and Imperial units with instant real-time accuracy.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.calculator.weight-converter', [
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

Route::get('/{prefix}/mass-converter', function (string $prefix) { return redirect('/mass-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/mass-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'mass-converter',
        'label' => 'Mass Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert scientific and physical mass units across Kilograms, Grams, Metric Tons, Pounds, and Ounces with instant precision.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.mass-converter', [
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

Route::get('/{prefix}/area-converter', function (string $prefix) { return redirect('/area-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/area-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'area-converter',
        'label' => 'Area Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert land, real estate, and surface area measurements between Square Feet, Square Meters, Acres, and Hectares.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.area-converter', [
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

Route::get('/{prefix}/volume-converter', function (string $prefix) { return redirect('/volume-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/volume-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'volume-converter',
        'label' => 'Volume Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert liquid and solid volume units across Liters, Gallons, Milliliters, Cubic Meters, Cups, and Fluid Ounces.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.volume-converter', [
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

Route::get('/{prefix}/temperature-converter', function (string $prefix) { return redirect('/temperature-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/temperature-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'temperature-converter',
        'label' => 'Temperature Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert thermal measurements between Celsius (°C), Fahrenheit (°F), Kelvin (K), and Rankine (°R) with live precision.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.calculator.temperature-converter', [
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

Route::get('/{prefix}/speed-converter', function (string $prefix) { return redirect('/speed-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/speed-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'speed-converter',
        'label' => 'Speed Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert velocity and speed measurements across MPH, KM/H, m/s, Knots, and Mach with instant accuracy.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.speed-converter', [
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

Route::get('/{prefix}/time-converter', function (string $prefix) { return redirect('/time-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/{prefix}/12-hour-to-24-hour-converter', function (string $prefix) { return redirect('/12-hour-to-24-hour-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/12-hour-to-24-hour-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => '12-hour-to-24-hour-converter',
        'label' => '12 Hour to 24 Hour Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert 12-hour AM/PM standard time to 24-hour military time format with instant real-time calculation and quick presets.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.12-hour-to-24-hour-converter', [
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

Route::get('/{prefix}/24-hour-to-12-hour-converter', function (string $prefix) { return redirect('/24-hour-to-12-hour-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/24-hour-to-12-hour-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => '24-hour-to-12-hour-converter',
        'label' => '24 Hour to 12 Hour Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert 24-hour military time format to standard 12-hour clock time (with AM & PM markers) with live calculation and presets.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.24-hour-to-12-hour-converter', [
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

Route::get('/{prefix}/minutes-to-hours-converter', function (string $prefix) { return redirect('/minutes-to-hours-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/minutes-to-hours-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'minutes-to-hours-converter',
        'label' => 'Minutes to Hours Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert minutes to decimal hours, hours and minutes (H:MM), and total seconds with real-time formula and reference tables.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.minutes-to-hours-converter', [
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

Route::get('/{prefix}/hours-to-minutes-converter', function (string $prefix) { return redirect('/hours-to-minutes-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/hours-to-minutes-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'hours-to-minutes-converter',
        'label' => 'Hours to Minutes Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert decimal or integer hours to total minutes, hours and minutes format (H:MM), and seconds with real-time formulas.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.hours-to-minutes-converter', [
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

Route::get('/{prefix}/seconds-to-minutes-converter', function (string $prefix) { return redirect('/seconds-to-minutes-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/seconds-to-minutes-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'seconds-to-minutes-converter',
        'label' => 'Seconds to Minutes Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert seconds into decimal minutes, minutes and seconds format (MM:SS), and decimal hours with live calculations.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.seconds-to-minutes-converter', [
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

Route::get('/{prefix}/minutes-to-seconds-converter', function (string $prefix) { return redirect('/minutes-to-seconds-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/minutes-to-seconds-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'minutes-to-seconds-converter',
        'label' => 'Minutes to Seconds Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert minutes (whole or decimal) into total seconds, milliseconds, and fractional hours with real-time formulas.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.minutes-to-seconds-converter', [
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

Route::get('/{prefix}/days-to-hours-converter', function (string $prefix) { return redirect('/days-to-hours-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/days-to-hours-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'days-to-hours-converter',
        'label' => 'Days to Hours Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert days (whole or decimal values) into total hours, minutes, seconds, and weeks with real-time formulas and quick presets.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.days-to-hours-converter', [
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

Route::get('/{prefix}/weeks-to-days-converter', function (string $prefix) { return redirect('/weeks-to-days-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/weeks-to-days-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'weeks-to-days-converter',
        'label' => 'Weeks to Days Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert weeks into total days, hours, minutes, and months with real-time formulas and quick conversion tables.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.weeks-to-days-converter', [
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

Route::get('/{prefix}/months-to-days-converter', function (string $prefix) { return redirect('/months-to-days-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/months-to-days-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'months-to-days-converter',
        'label' => 'Months to Days Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert months into days based on Gregorian calendar averages (30.44 days/mo), 30/31-day months, weeks, and total hours.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.months-to-days-converter', [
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

Route::get('/{prefix}/years-to-days-converter', function (string $prefix) { return redirect('/years-to-days-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/years-to-days-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'years-to-days-converter',
        'label' => 'Years to Days Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert years into total days (standard 365d and leap 366d), weeks, hours, and months with real-time formulas and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.years-to-days-converter', [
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

Route::get('/{prefix}/meters-to-feet-converter', function (string $prefix) { return redirect('/meters-to-feet-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/meters-to-feet-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'meters-to-feet-converter',
        'label' => 'Meters to Feet Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert meters (m) to feet and inches (ft & in) with real-time decimal, fractional breakdowns, and quick presets.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.meters-to-feet-converter', [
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

Route::get('/{prefix}/feet-to-meters-converter', function (string $prefix) { return redirect('/feet-to-meters-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/feet-to-meters-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'feet-to-meters-converter',
        'label' => 'Feet to Meters Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert feet (ft) and inches into meters (m), centimeters (cm), and millimeters (mm) with instant precision and real-time step formulas.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.feet-to-meters-converter', [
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

Route::get('/{prefix}/meters-to-inches-converter', function (string $prefix) { return redirect('/meters-to-inches-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/meters-to-inches-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'meters-to-inches-converter',
        'label' => 'Meters to Inches Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert meters to inches (m to in) and feet with real-time decimal precision, fractional inches, and formula breakdowns.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.meters-to-inches-converter', [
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

Route::get('/{prefix}/inches-to-meters-converter', function (string $prefix) { return redirect('/inches-to-meters-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/inches-to-meters-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'inches-to-meters-converter',
        'label' => 'Inches to Meters Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert inches (in) to meters (m), centimeters (cm), and feet with real-time decimal precision, step formulas, and conversion tables.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.inches-to-meters-converter', [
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

Route::get('/{prefix}/kilometers-to-miles-converter', function (string $prefix) { return redirect('/kilometers-to-miles-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/kilometers-to-miles-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'kilometers-to-miles-converter',
        'label' => 'Kilometers to Miles Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert kilometers (km) to statute miles (mi), nautical miles, and meters with real-time decimal precision and lookup charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.kilometers-to-miles-converter', [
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

Route::get('/{prefix}/miles-to-kilometers-converter', function (string $prefix) { return redirect('/miles-to-kilometers-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/miles-to-kilometers-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'miles-to-kilometers-converter',
        'label' => 'Miles to Kilometers Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert statute miles (mi) into kilometers (km), meters (m), and nautical miles (NM) with instant decimal precision and formulas.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.miles-to-kilometers-converter', [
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

Route::get('/{prefix}/feet-to-inches-converter', function (string $prefix) { return redirect('/feet-to-inches-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/feet-to-inches-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'feet-to-inches-converter',
        'label' => 'Feet to Inches Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert feet (ft) into inches (in), centimeters (cm), and meters (m) with real-time calculations and height breakdowns.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.feet-to-inches-converter', [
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

Route::get('/{prefix}/inches-to-feet-converter', function (string $prefix) { return redirect('/inches-to-feet-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/inches-to-feet-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'inches-to-feet-converter',
        'label' => 'Inches to Feet Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert inches (in) into feet and inches (ft & in), decimal feet, and centimeters (cm) with real-time formulas and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.inches-to-feet-converter', [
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

Route::get('/{prefix}/centimeters-to-inches-converter', function (string $prefix) { return redirect('/centimeters-to-inches-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/centimeters-to-inches-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'centimeters-to-inches-converter',
        'label' => 'Centimeters to Inches Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert centimeters (cm) into inches (in), feet & inches, and meters with real-time precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.centimeters-to-inches-converter', [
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

Route::get('/{prefix}/inches-to-centimeters-converter', function (string $prefix) { return redirect('/inches-to-centimeters-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/inches-to-centimeters-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'inches-to-centimeters-converter',
        'label' => 'Inches to Centimeters Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert inches (in) to centimeters (cm), millimeters (mm), and meters with real-time precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.inches-to-centimeters-converter', [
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

Route::get('/{prefix}/centimeters-to-feet-converter', function (string $prefix) { return redirect('/centimeters-to-feet-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/centimeters-to-feet-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'centimeters-to-feet-converter',
        'label' => 'Centimeters to Feet Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert centimeters (cm) into feet & inches (ft & in), decimal feet, and total inches with real-time precision.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.centimeters-to-feet-converter', [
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

Route::get('/{prefix}/feet-to-centimeters-converter', function (string $prefix) { return redirect('/feet-to-centimeters-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/feet-to-centimeters-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'feet-to-centimeters-converter',
        'label' => 'Feet to Centimeters Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert feet (ft) and inches into centimeters (cm), millimeters, and meters with real-time precision and height charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.feet-to-centimeters-converter', [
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

Route::get('/{prefix}/yards-to-meters-converter', function (string $prefix) { return redirect('/yards-to-meters-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/yards-to-meters-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'yards-to-meters-converter',
        'label' => 'Yards to Meters Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert yards (yd) to meters (m), feet, and inches with real-time decimal precision and distance charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.yards-to-meters-converter', [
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

Route::get('/{prefix}/meters-to-yards-converter', function (string $prefix) { return redirect('/meters-to-yards-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/meters-to-yards-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'meters-to-yards-converter',
        'label' => 'Meters to Yards Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert meters (m) to yards (yd), feet, and inches with real-time decimal precision and distance charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.meters-to-yards-converter', [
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

Route::get('/{prefix}/nautical-miles-to-miles-converter', function (string $prefix) { return redirect('/nautical-miles-to-miles-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/nautical-miles-to-miles-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'nautical-miles-to-miles-converter',
        'label' => 'Nautical Miles to Miles Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert nautical miles (NM) to statute miles (mi), kilometers (km), and meters with real-time precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.nautical-miles-to-miles-converter', [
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

Route::get('/{prefix}/kilograms-to-pounds-converter', function (string $prefix) { return redirect('/kilograms-to-pounds-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/kilograms-to-pounds-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'kilograms-to-pounds-converter',
        'label' => 'Kilograms to Pounds Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert kilograms (kg) to pounds (lbs), ounces (oz), and stones (st) with real-time decimal precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.kilograms-to-pounds-converter', [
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

Route::get('/{prefix}/pounds-to-kilograms-converter', function (string $prefix) { return redirect('/pounds-to-kilograms-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/pounds-to-kilograms-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'pounds-to-kilograms-converter',
        'label' => 'Pounds to Kilograms Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert pounds (lbs) to kilograms (kg), grams (g), and ounces with real-time decimal precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.pounds-to-kilograms-converter', [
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

Route::get('/{prefix}/grams-to-ounces-converter', function (string $prefix) { return redirect('/grams-to-ounces-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/grams-to-ounces-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'grams-to-ounces-converter',
        'label' => 'Grams to Ounces Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert grams (g) to ounces (oz), pounds (lbs), and kilograms (kg) with precision for cooking, postal, and science.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.grams-to-ounces-converter', [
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

Route::get('/{prefix}/ounces-to-grams-converter', function (string $prefix) { return redirect('/ounces-to-grams-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/ounces-to-grams-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'ounces-to-grams-converter',
        'label' => 'Ounces to Grams Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert ounces (oz) to grams (g), kilograms (kg), and milligrams (mg) with real-time decimal precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.ounces-to-grams-converter', [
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

Route::get('/{prefix}/kilograms-to-ounces-converter', function (string $prefix) { return redirect('/kilograms-to-ounces-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/kilograms-to-ounces-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'kilograms-to-ounces-converter',
        'label' => 'Kilograms to Ounces Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert kilograms (kg) into ounces (oz), pounds (lbs), and grams (g) with real-time precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.kilograms-to-ounces-converter', [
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

Route::get('/{prefix}/ounces-to-kilograms-converter', function (string $prefix) { return redirect('/ounces-to-kilograms-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/ounces-to-kilograms-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'ounces-to-kilograms-converter',
        'label' => 'Ounces to Kilograms Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert ounces (oz) to kilograms (kg), grams (g), and pounds (lbs) with real-time decimal precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.ounces-to-kilograms-converter', [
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

Route::get('/{prefix}/stones-to-pounds-converter', function (string $prefix) { return redirect('/stones-to-pounds-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/stones-to-pounds-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'stones-to-pounds-converter',
        'label' => 'Stones to Pounds Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert stones (st) to pounds (lbs), kilograms (kg), and ounces (oz) with real-time precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.stones-to-pounds-converter', [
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

Route::get('/{prefix}/pounds-to-stones-converter', function (string $prefix) { return redirect('/pounds-to-stones-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/pounds-to-stones-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'pounds-to-stones-converter',
        'label' => 'Pounds to Stones Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert pounds (lbs) to stones (st), kilograms (kg), and ounces (oz) with real-time stones & lbs precision and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.pounds-to-stones-converter', [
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

Route::get('/{prefix}/tons-to-kilograms-converter', function (string $prefix) { return redirect('/tons-to-kilograms-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/tons-to-kilograms-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'tons-to-kilograms-converter',
        'label' => 'Tons to Kilograms Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert tons (Metric, US Short, Imperial Long) to kilograms (kg), pounds (lbs), and grams (g) with real-time accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.tons-to-kilograms-converter', [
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

Route::get('/{prefix}/kilograms-to-tons-converter', function (string $prefix) { return redirect('/kilograms-to-tons-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/kilograms-to-tons-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'kilograms-to-tons-converter',
        'label' => 'Kilograms to Tons Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert kilograms (kg) into metric tonnes (t), US short tons, imperial long tons, and pounds with real-time accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.kilograms-to-tons-converter', [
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

Route::get('/{prefix}/liters-to-gallons-converter', function (string $prefix) { return redirect('/liters-to-gallons-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/liters-to-gallons-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'liters-to-gallons-converter',
        'label' => 'Liters to Gallons Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert liters (L) to gallons (US Liquid, Imperial UK, US Dry), quarts, and fluid ounces with real-time accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.liters-to-gallons-converter', [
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

Route::get('/{prefix}/gallons-to-liters-converter', function (string $prefix) { return redirect('/gallons-to-liters-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/gallons-to-liters-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'gallons-to-liters-converter',
        'label' => 'Gallons to Liters Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert gallons (US Liquid, Imperial UK, US Dry) to liters (L), milliliters (mL), and quarts with real-time accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.gallons-to-liters-converter', [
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

Route::get('/{prefix}/liters-to-quarts-converter', function (string $prefix) { return redirect('/liters-to-quarts-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/liters-to-quarts-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'liters-to-quarts-converter',
        'label' => 'Liters to Quarts Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert liters (L) to quarts (US Liquid, Imperial UK, US Dry), gallons, pints, and cups with real-time accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.liters-to-quarts-converter', [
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

Route::get('/{prefix}/quarts-to-liters-converter', function (string $prefix) { return redirect('/quarts-to-liters-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/quarts-to-liters-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'quarts-to-liters-converter',
        'label' => 'Quarts to Liters Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert quarts (US Liquid, Imperial UK, US Dry) to liters (L), milliliters (mL), and gallons with real-time accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.quarts-to-liters-converter', [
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

Route::get('/{prefix}/liters-to-cups-converter', function (string $prefix) { return redirect('/liters-to-cups-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/liters-to-cups-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'liters-to-cups-converter',
        'label' => 'Liters to Cups Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert liters (L) to cups (US Customary, Metric, Imperial UK, US Legal), fluid ounces, and milliliters with recipes and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.liters-to-cups-converter', [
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

Route::get('/{prefix}/cups-to-liters-converter', function (string $prefix) { return redirect('/cups-to-liters-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/cups-to-liters-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'cups-to-liters-converter',
        'label' => 'Cups to Liters Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert cups (US Customary, Metric, Imperial UK, US Legal) to liters (L), milliliters (mL), and fluid ounces with recipes and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.cups-to-liters-converter', [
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

Route::get('/{prefix}/milliliters-to-ounces-converter', function (string $prefix) { return redirect('/milliliters-to-ounces-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/milliliters-to-ounces-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'milliliters-to-ounces-converter',
        'label' => 'Milliliters to Ounces Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert milliliters (mL) to fluid ounces (US fl oz, Imperial UK fl oz), liters, and cups with real-time accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.milliliters-to-ounces-converter', [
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

Route::get('/{prefix}/ounces-to-milliliters-converter', function (string $prefix) { return redirect('/ounces-to-milliliters-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/ounces-to-milliliters-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'ounces-to-milliliters-converter',
        'label' => 'Ounces to Milliliters Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert fluid ounces (fl oz) to milliliters (mL), liters (L), and tablespoons with real-time accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.ounces-to-milliliters-converter', [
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

Route::get('/{prefix}/gallons-to-cups-converter', function (string $prefix) { return redirect('/gallons-to-cups-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/gallons-to-cups-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'gallons-to-cups-converter',
        'label' => 'Gallons to Cups Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert gallons (US Liquid, Imperial UK, US Dry) into cups, pints, quarts, and fluid ounces with recipes and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.gallons-to-cups-converter', [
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

Route::get('/{prefix}/cups-to-gallons-converter', function (string $prefix) { return redirect('/cups-to-gallons-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/cups-to-gallons-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'cups-to-gallons-converter',
        'label' => 'Cups to Gallons Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert cups (US Customary, Metric, Imperial UK) to gallons (gal), quarts, pints, and fluid ounces with recipes and conversion charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.cups-to-gallons-converter', [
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

Route::get('/{prefix}/celsius-to-fahrenheit-converter', function (string $prefix) { return redirect('/celsius-to-fahrenheit-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/celsius-to-fahrenheit-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'celsius-to-fahrenheit-converter',
        'label' => 'Celsius to Fahrenheit Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Celsius (°C) to Fahrenheit (°F), Kelvin (K), and Rankine (°R) with real-time accuracy and temperature charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.celsius-to-fahrenheit-converter', [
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

Route::get('/{prefix}/fahrenheit-to-celsius-converter', function (string $prefix) { return redirect('/fahrenheit-to-celsius-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/fahrenheit-to-celsius-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'fahrenheit-to-celsius-converter',
        'label' => 'Fahrenheit to Celsius Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Fahrenheit (°F) to Celsius (°C), Kelvin (K), and Rankine (°R) with real-time accuracy and temperature charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.fahrenheit-to-celsius-converter', [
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

Route::get('/{prefix}/celsius-to-kelvin-converter', function (string $prefix) { return redirect('/celsius-to-kelvin-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/celsius-to-kelvin-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'celsius-to-kelvin-converter',
        'label' => 'Celsius to Kelvin Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Celsius (°C) to Kelvin (K), Fahrenheit (°F), and Rankine (°R) with scientific accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.celsius-to-kelvin-converter', [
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

Route::get('/{prefix}/kelvin-to-celsius-converter', function (string $prefix) { return redirect('/kelvin-to-celsius-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/kelvin-to-celsius-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'kelvin-to-celsius-converter',
        'label' => 'Kelvin to Celsius Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Kelvin (K) to Celsius (°C), Fahrenheit (°F), and Rankine (°R) with scientific accuracy and charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.kelvin-to-celsius-converter', [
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

Route::get('/{prefix}/fahrenheit-to-kelvin-converter', function (string $prefix) { return redirect('/fahrenheit-to-kelvin-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/fahrenheit-to-kelvin-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'fahrenheit-to-kelvin-converter',
        'label' => 'Fahrenheit to Kelvin Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Fahrenheit (°F) to Kelvin (K), Celsius (°C), and Rankine (°R) with real-time accuracy and temperature charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.fahrenheit-to-kelvin-converter', [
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

Route::get('/{prefix}/kelvin-to-fahrenheit-converter', function (string $prefix) { return redirect('/kelvin-to-fahrenheit-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/kelvin-to-fahrenheit-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'kelvin-to-fahrenheit-converter',
        'label' => 'Kelvin to Fahrenheit Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Kelvin (K) to Fahrenheit (°F), Celsius (°C), and Rankine (°R) with real-time accuracy and temperature charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.kelvin-to-fahrenheit-converter', [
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

Route::get('/{prefix}/bytes-to-kb-converter', function (string $prefix) { return redirect('/bytes-to-kb-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/bytes-to-kb-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'bytes-to-kb-converter',
        'label' => 'Bytes to KB Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Bytes (B) to Kilobytes (KB / KiB), Megabytes (MB), and Bits (b) in Decimal (SI 1000) or Binary (IEC 1024) standards.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.bytes-to-kb-converter', [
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

Route::get('/{prefix}/kb-to-mb-converter', function (string $prefix) { return redirect('/kb-to-mb-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/kb-to-mb-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'kb-to-mb-converter',
        'label' => 'KB to MB Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Kilobytes (KB / KiB) to Megabytes (MB / MiB), Gigabytes (GB), and Bytes (B) in Binary (1024) or Decimal (1000) standards.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.kb-to-mb-converter', [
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

Route::get('/{prefix}/mb-to-gb-converter', function (string $prefix) { return redirect('/mb-to-gb-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/mb-to-gb-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'mb-to-gb-converter',
        'label' => 'MB to GB Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Megabytes (MB / MiB) to Gigabytes (GB / GiB), Terabytes (TB), and Kilobytes (KB) in Binary (1024) or Decimal (1000) standards.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.mb-to-gb-converter', [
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

Route::get('/{prefix}/gb-to-tb-converter', function (string $prefix) { return redirect('/gb-to-tb-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/gb-to-tb-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'gb-to-tb-converter',
        'label' => 'GB to TB Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Gigabytes (GB / GiB) to Terabytes (TB / TiB), Petabytes (PB), and Megabytes (MB) in Binary (1024) or Decimal (1000) standards.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.gb-to-tb-converter', [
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

Route::get('/{prefix}/tb-to-pb-converter', function (string $prefix) { return redirect('/tb-to-pb-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/tb-to-pb-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'tb-to-pb-converter',
        'label' => 'TB to PB Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Terabytes (TB / TiB) to Petabytes (PB / PiB), Exabytes (EB), and Gigabytes (GB) in Binary (1024) or Decimal (1000) standards.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.tb-to-pb-converter', [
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

Route::get('/{prefix}/gb-to-mb-converter', function (string $prefix) { return redirect('/gb-to-mb-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/gb-to-mb-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'gb-to-mb-converter',
        'label' => 'GB to MB Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Gigabytes (GB / GiB) to Megabytes (MB / MiB), Terabytes (TB), and Kilobytes (KB) in Binary (1024) or Decimal (1000) standards.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.gb-to-mb-converter', [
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

Route::get('/{prefix}/bits-to-bytes-converter', function (string $prefix) { return redirect('/bits-to-bytes-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/bits-to-bytes-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'bits-to-bytes-converter',
        'label' => 'Bits to Bytes Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Bits (b) to Bytes (B), Nibbles, Kilobits (Kb), and Kilobytes (KB) with accuracy and architecture charts.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.bits-to-bytes-converter', [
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

Route::get('/{prefix}/bytes-to-bits-converter', function (string $prefix) { return redirect('/bytes-to-bits-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/bytes-to-bits-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'bytes-to-bits-converter',
        'label' => 'Bytes to Bits Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Bytes (B) to Bits (b), Nibbles, Kilobits (Kb), and Kilobytes (KB) with architecture charts and step formulas.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.bytes-to-bits-converter', [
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

Route::get('/{prefix}/mbps-to-mbs-converter', function (string $prefix) { return redirect('/mbps-to-mbs-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/mbps-to-mbs-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'mbps-to-mbs-converter',
        'label' => 'Mbps to MB/s Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Megabits per second (Mbps) to Megabytes per second (MB/s), Gbps, and calculate file download times.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.mbps-to-mbs-converter', [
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

Route::get('/{prefix}/mbs-to-mbps-converter', function (string $prefix) { return redirect('/mbs-to-mbps-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/mbs-to-mbps-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'mbs-to-mbps-converter',
        'label' => 'MB/s to Mbps Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Megabytes per second (MB/s) to Megabits per second (Mbps), Gbps, and calculate file download times.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.mbs-to-mbps-converter', [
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

Route::get('/{prefix}/gbps-to-gbs-converter', function (string $prefix) { return redirect('/gbps-to-gbs-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/gbps-to-gbs-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'gbps-to-gbs-converter',
        'label' => 'Gbps to GB/s Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Gigabits per second (Gbps) to Gigabytes per second (GB/s), Megabytes per second (MB/s), and calculate high-speed data migration times.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.gbps-to-gbs-converter', [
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

Route::get('/{prefix}/gbs-to-gbps-converter', function (string $prefix) { return redirect('/gbs-to-gbps-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/gbs-to-gbps-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'gbs-to-gbps-converter',
        'label' => 'GB/s to Gbps Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Gigabytes per second (GB/s) to Gigabits per second (Gbps), Megabytes per second (MB/s), and calculate high-speed data migration times.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.gbs-to-gbps-converter', [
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

Route::get('/{prefix}/kbs-to-mbps-converter', function (string $prefix) { return redirect('/kbs-to-mbps-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/kbs-to-mbps-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'kbs-to-mbps-converter',
        'label' => 'KB/s to Mbps Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert Kilobytes per second (KB/s) to Megabits per second (Mbps), MB/s, and calculate file download times.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.kbs-to-mbps-converter', [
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

Route::get('/{prefix}/concrete-calculator', function (string $prefix) { return redirect('/concrete-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/concrete-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'concrete-calculator',
        'label' => 'Concrete Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate exact cubic yards, cubic meters, and number of premix bags (40lb, 60lb, 80lb) needed for concrete slabs, footings, round columns, and walls.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.concrete-calculator', [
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

Route::get('/{prefix}/concrete-volume-calculator', function (string $prefix) { return redirect('/concrete-volume-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/concrete-volume-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'concrete-volume-calculator',
        'label' => 'Concrete Volume Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate concrete volume in cubic yards, cubic meters, cubic feet, and premix bags for slabs, footings, round piers, stairs, and curbed gutters.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.concrete-volume-calculator', [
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

Route::get('/{prefix}/concrete-mix-calculator', function (string $prefix) { return redirect('/concrete-mix-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/concrete-mix-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'concrete-mix-calculator',
        'label' => 'Concrete Mix Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate exact concrete mix ratios (1:2:3, 1:1.5:3, 1:2:4) for cement bags, sand, gravel/aggregate, and water by weight and volume.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.concrete-mix-calculator', [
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

Route::get('/{prefix}/cement-calculator', function (string $prefix) { return redirect('/cement-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/cement-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'cement-calculator',
        'label' => 'Cement Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate Portland cement bags, sand, and aggregate requirements for concrete, brickwork mortar, and wall plastering.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.cement-calculator', [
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

Route::get('/{prefix}/cement-bag-calculator', function (string $prefix) { return redirect('/cement-bag-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/cement-bag-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'cement-bag-calculator',
        'label' => 'Cement Bag Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate exactly how many bags of cement (50kg, 94lb, 25kg, 40kg) you need for concrete slabs, masonry brick mortar, and plaster.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.cement-bag-calculator', [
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

Route::get('/{prefix}/sand-calculator', function (string $prefix) { return redirect('/sand-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/sand-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'sand-calculator',
        'label' => 'Sand Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate how much sand you need in tons, cubic yards, cubic meters, and 50lb bags for pavers, masonry, concrete, sandboxes, and landscaping.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.sand-calculator', [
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

Route::get('/{prefix}/gravel-calculator', function (string $prefix) { return redirect('/gravel-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/gravel-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'gravel-calculator',
        'label' => 'Gravel Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate gravel volume, weight in tons, and bag counts for driveways, French drains, and landscaping paths.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.gravel-calculator', [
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

Route::get('/{prefix}/aggregate-calculator', function (string $prefix) { return redirect('/aggregate-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/aggregate-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'aggregate-calculator',
        'label' => 'Aggregate Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate aggregate quantities in tons, cubic yards, and cubic meters for crushed stone, gravel, road base, and drainage projects.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.aggregate-calculator', [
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

Route::get('/{prefix}/brick-calculator', function (string $prefix) { return redirect('/brick-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/brick-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'brick-calculator',
        'label' => 'Brick Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate the number of bricks and mortar bags required for any single or double wall, chimney, or garden masonry project.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.brick-calculator', [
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

Route::get('/{prefix}/block-calculator', function (string $prefix) { return redirect('/block-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/block-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'block-calculator',
        'label' => 'Block Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate concrete blocks (CMU cinder blocks), mortar bags, and core fill concrete grout for retaining walls and foundations.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.block-calculator', [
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

Route::get('/{prefix}/brick-wall-calculator', function (string $prefix) { return redirect('/brick-wall-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/brick-wall-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'brick-wall-calculator',
        'label' => 'Brick Wall Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate bricks, mortar bags, sand, and wall ties for single-skin, double-skin, and cavity brick walls.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.brick-wall-calculator', [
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

Route::get('/{prefix}/block-wall-calculator', function (string $prefix) { return redirect('/block-wall-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/block-wall-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'block-wall-calculator',
        'label' => 'Block Wall Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate concrete CMU blocks, mortar bags, sand, rebar, and core-fill concrete grout for retaining walls, basement foundations, and property fences.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.block-wall-calculator', [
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

Route::get('/{prefix}/mortar-calculator', function (string $prefix) { return redirect('/mortar-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/mortar-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'mortar-calculator',
        'label' => 'Mortar Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate mortar bags (Type N, S, M, O), masonry cement, and sand quantities for bricklaying, CMU block walls, and repointing.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.mortar-calculator', [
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

Route::get('/{prefix}/plaster-calculator', function (string $prefix) { return redirect('/plaster-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/plaster-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'plaster-calculator',
        'label' => 'Plaster Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate cement bags, fine sand, gypsum plaster, and water required for interior walls, ceilings, and exterior stucco rendering.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.plaster-calculator', [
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

Route::get('/{prefix}/plastering-material-calculator', function (string $prefix) { return redirect('/plastering-material-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/plastering-material-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'plastering-material-calculator',
        'label' => 'Plastering Material Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate exact plastering materials including cement bags, plastering sand, water, and POP/gypsum for interior walls and ceilings.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.plastering-material-calculator', [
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

Route::get('/{prefix}/tile-calculator', function (string $prefix) { return redirect('/tile-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/tile-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'tile-calculator',
        'label' => 'Tile Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate the number of tiles, tile boxes, and grout bags needed for floor, bathroom, kitchen backsplash, and patio projects.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.tile-calculator', [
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

Route::get('/{prefix}/tile-adhesive-calculator', function (string $prefix) { return redirect('/tile-adhesive-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/tile-adhesive-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'tile-adhesive-calculator',
        'label' => 'Tile Adhesive Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate thinset tile adhesive bags (50 lb, 20 kg, 25 kg), trowel notch size coverage, and cost for tiling projects.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.tile-adhesive-calculator', [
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

Route::get('/{prefix}/grout-calculator', function (string $prefix) { return redirect('/grout-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/grout-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'grout-calculator',
        'label' => 'Grout Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate exact tile grout weight (lbs, kg), number of 25 lb and 10 lb bags for sanded, unsanded, and epoxy grout based on tile dimensions.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.grout-calculator', [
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

Route::get('/{prefix}/flooring-calculator', function (string $prefix) { return redirect('/flooring-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/flooring-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'flooring-calculator',
        'label' => 'Flooring Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate flooring boxes, planks, square footage, and total cost for hardwood, laminate, luxury vinyl plank (LVP), and carpet.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.flooring-calculator', [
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

Route::get('/{prefix}/paint-calculator', function (string $prefix) { return redirect('/paint-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/paint-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'paint-calculator',
        'label' => 'Paint Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate gallons, quarts, liters of paint and primer required for interior walls, ceilings, doors, and trim.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.paint-calculator', [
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

Route::get('/{prefix}/paint-coverage-calculator', function (string $prefix) { return redirect('/paint-coverage-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/paint-coverage-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'paint-coverage-calculator',
        'label' => 'Paint Coverage Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate paint coverage in square feet and square meters, required paint cans (1 gallon, 5 gallon buckets, quarts), and coat multipliers.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.paint-coverage-calculator', [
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

Route::get('/{prefix}/wallpaper-calculator', function (string $prefix) { return redirect('/wallpaper-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/wallpaper-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'wallpaper-calculator',
        'label' => 'Wallpaper Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate wallpaper rolls, vertical strips, pattern repeat waste, and costs for accent walls or entire rooms.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.wallpaper-calculator', [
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

Route::get('/{prefix}/drywall-calculator', function (string $prefix) { return redirect('/drywall-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/drywall-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'drywall-calculator',
        'label' => 'Drywall Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate drywall sheetrock panels, drywall screws, joint compound mud buckets, and paper tape rolls for walls and ceilings.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.drywall-calculator', [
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

Route::get('/{prefix}/gypsum-board-calculator', function (string $prefix) { return redirect('/gypsum-board-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/gypsum-board-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'gypsum-board-calculator',
        'label' => 'Gypsum Board Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate gypsum boards (plasterboard sheets), metal/wood studs, drywall screws, and jointing compound for partitions and ceilings.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.gypsum-board-calculator', [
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

Route::get('/{prefix}/insulation-calculator', function (string $prefix) { return redirect('/insulation-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/insulation-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'insulation-calculator',
        'label' => 'Insulation Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate fiberglass insulation rolls/batts, blown-in cellulose bags, R-values (R-13 to R-60), and material costs.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.insulation-calculator', [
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

Route::get('/{prefix}/roofing-calculator', function (string $prefix) { return redirect('/roofing-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/roofing-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'roofing-calculator',
        'label' => 'Roofing Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate roofing squares, asphalt shingle bundles, underlayment rolls, roof pitch slope factor, and costs.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.roofing-calculator', [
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

Route::get('/{prefix}/roof-pitch-calculator', function (string $prefix) { return redirect('/roof-pitch-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/roof-pitch-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'roof-pitch-calculator',
        'label' => 'Roof Pitch Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate roof pitch ratio (X/12), slope angle in degrees, grade percentage, rafter length, and pitch area multiplier from rise and run.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.roof-pitch-calculator', [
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

Route::get('/{prefix}/roof-area-calculator', function (string $prefix) { return redirect('/roof-area-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/roof-area-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'roof-area-calculator',
        'label' => 'Roof Area Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate true 3D roof surface area (sq ft and m²), roofing squares, shingle bundles, and overhangs for all roof styles.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.roof-area-calculator', [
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

Route::get('/{prefix}/roof-shingle-calculator', function (string $prefix) { return redirect('/roof-shingle-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/roof-shingle-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'roof-shingle-calculator',
        'label' => 'Roof Shingle Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate asphalt shingle bundles (Architectural, 3-Tab, Luxury), roofing squares, starter strips, nails, and underlayment rolls.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.roof-shingle-calculator', [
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

Route::get('/{prefix}/gutter-calculator', function (string $prefix) { return redirect('/gutter-calculator', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/gutter-calculator', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'construction' || ($p['key'] ?? null) === 'calculator') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'gutter-calculator',
        'label' => 'Gutter Calculator',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Calculate gutter linear footage, downspouts, hidden hanger brackets, end caps, elbows, and gutter sizing.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.construction.gutter-calculator', [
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

Route::get('/time-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'time-converter',
        'label' => 'Time Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert chronological time units between Seconds, Minutes, Hours, Days, Weeks, Months, and Years.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.time-converter', [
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

Route::get('/{prefix}/pressure-converter', function (string $prefix) { return redirect('/pressure-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/pressure-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'pressure-converter',
        'label' => 'Pressure Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert hydraulic, pneumatic, and atmospheric pressure units across PSI, Bar, Pascal, kPa, MPa, atm, and Torr.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.pressure-converter', [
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

Route::get('/{prefix}/energy-converter', function (string $prefix) { return redirect('/energy-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/energy-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'energy-converter',
        'label' => 'Energy Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert physical, thermal, electrical, and dietary energy measurements across Joules, kWh, kcal, BTU, and eV.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.energy-converter', [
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

Route::get('/{prefix}/power-converter', function (string $prefix) { return redirect('/power-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/power-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'power-converter',
        'label' => 'Power Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert electrical, mechanical, and automotive power ratings between Watts, Kilowatts, Horsepower, and BTU/hr.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.power-converter', [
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

Route::get('/{prefix}/force-converter', function (string $prefix) { return redirect('/force-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/force-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'force-converter',
        'label' => 'Force Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert structural and physical force units between Newtons, Kilonewtons, Pound-force, and Kilogram-force.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.force-converter', [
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

Route::get('/{prefix}/torque-converter', function (string $prefix) { return redirect('/torque-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/torque-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'torque-converter',
        'label' => 'Torque Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert rotational moments and automotive torque between Newton-meters, Pound-feet, and Pound-inches.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.torque-converter', [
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

Route::get('/{prefix}/frequency-converter', function (string $prefix) { return redirect('/frequency-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/frequency-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'frequency-converter',
        'label' => 'Frequency Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert electromagnetic wave, audio, and clock frequencies across Hz, kHz, MHz, GHz, and RPM.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.frequency-converter', [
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

Route::get('/{prefix}/angle-converter', function (string $prefix) { return redirect('/angle-converter', 301); })->where('prefix', 'calculator|converter|construction');

Route::get('/angle-converter', function () use ($platforms) {
    $platform = null;
    foreach ($platforms as $p) {
        if (($p['key'] ?? null) === 'converter') {
            $platform = $p;
            break;
        }
    }

    $tool = [
        'slug' => 'angle-converter',
        'label' => 'Angle Converter',
    ];

    $toolModel = new Tool([
        'slug' => $tool['slug'],
        'label' => $tool['label'],
        'description' => 'Convert plane angles between Degrees, Radians, Gradians, Arcminutes, Arcseconds, and Turns.',
        'is_active' => true,
        'sort_order' => 0,
    ]);

    $sections = View::make('tools.converter.angle-converter', [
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

Route::get('/{prefix}/acceleration-converter', function (string $prefix) { return redirect('/acceleration-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/density-converter', function (string $prefix) { return redirect('/density-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/fuel-economy-converter', function (string $prefix) { return redirect('/fuel-economy-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/currency-converter', function (string $prefix) { return redirect('/currency-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/data-storage-converter', function (string $prefix) { return redirect('/data-storage-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/data-transfer-rate-converter', function (string $prefix) { return redirect('/data-transfer-rate-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/number-converter', function (string $prefix) { return redirect('/number-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/base-converter', function (string $prefix) { return redirect('/base-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/binary-converter', function (string $prefix) { return redirect('/binary-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/decimal-converter', function (string $prefix) { return redirect('/decimal-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/hexadecimal-converter', function (string $prefix) { return redirect('/hexadecimal-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/fraction-to-decimal-converter', function (string $prefix) { return redirect('/fraction-to-decimal-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/decimal-to-fraction-converter', function (string $prefix) { return redirect('/decimal-to-fraction-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/fraction-to-percentage-converter', function (string $prefix) { return redirect('/fraction-to-percentage-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/percentage-to-decimal-converter', function (string $prefix) { return redirect('/percentage-to-decimal-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/percentage-to-fraction-converter', function (string $prefix) { return redirect('/percentage-to-fraction-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/time-zone-converter', function (string $prefix) { return redirect('/time-zone-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/unix-timestamp-converter', function (string $prefix) { return redirect('/unix-timestamp-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/timestamp-to-date-converter', function (string $prefix) { return redirect('/timestamp-to-date-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/date-to-timestamp-converter', function (string $prefix) { return redirect('/date-to-timestamp-converter', 301); })->where('prefix', 'calculator|converter|construction');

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

Route::get('/{prefix}/date-format-converter', function (string $prefix) { return redirect('/date-format-converter', 301); })->where('prefix', 'calculator|converter|construction');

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
        return redirect('/calculator', 301);
    }

    if ($platformKey === 'images') {
        return redirect('/image-style-prompt', 301);
    }

    return redirect('/'.$platformKey, 301);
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

    $redirects = [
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
    if (isset($redirects[$toolSlug])) {
        return redirect('/'.$categoryKey.'/'.$redirects[$toolSlug], 301);
    }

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
    if ($viewName && View::exists($viewName)) {
        $sections = View::make($viewName, [
            'platforms' => $platforms,
            'platform' => $platform,
            'tool' => $tool,
            'toolRecord' => $toolModel,
        ])->renderSections();
        $toolUiHtml = $sections['content'] ?? null;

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

});

// Direct Storage File Serving Fallback (ensures audio, images, and public uploads are always streamable & downloadable)
Route::get('/storage/{path}', function (string $path) {
    if (! \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
        abort(404);
    }

    $mime = \Illuminate\Support\Facades\Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';

    return response(\Illuminate\Support\Facades\Storage::disk('public')->get($path), 200, [
        'Content-Type' => $mime,
        'Content-Disposition' => request()->query('download') ? 'attachment; filename="' . basename($path) . '"' : 'inline; filename="' . basename($path) . '"',
        'Cache-Control' => 'public, max-age=31536000',
        'Accept-Ranges' => 'bytes',
    ]);
})->where('path', '.*');

// Static Information & Authority Pages
Route::get('/about', function () use ($platforms) {
    return view('about', ['platforms' => $platforms]);
})->name('about');

Route::get('/about-us', function () {
    return redirect('/about', 301);
});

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

Route::get('/contact-us', function () {
    return redirect('/contact', 301);
});

$validCategoryKeys = array_values(array_filter(array_map(
    fn ($p) => (string) ($p['key'] ?? ''),
    $platforms
)));

// Primary tool route: domain.com/{toolSlug}
Route::get('/{toolSlug}', function (string $toolSlug) use ($platforms, $removedToolSlugs, $renderToolHandler, $validCategoryKeys) {
    if (in_array($toolSlug, $removedToolSlugs, true)) {
        abort(404);
    }
    if (str_starts_with($toolSlug, 'youtube-') && str_contains($toolSlug, 'thumbnail-generator')) {
        abort(404);
    }

    $redirects = [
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
    if (isset($redirects[$toolSlug])) {
        return redirect('/'.$redirects[$toolSlug], 301);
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

// Category-based tool URL 301 Redirect to root: domain.com/{category}/{tool} -> domain.com/{tool}
Route::get('/{category}/{toolSlug}', function (string $category, string $toolSlug) use ($validCategoryKeys) {
    $categoryAliases = [
        'finance' => 'calculator',
        'color' => 'colors',
    ];
    $normalizedCategory = $categoryAliases[$category] ?? $category;

    if (! in_array($normalizedCategory, $validCategoryKeys, true)) {
        abort(404);
    }

    $legacyToolRedirects = [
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

    $target = $legacyToolRedirects[$toolSlug] ?? $toolSlug;

    return redirect('/'.$target, 301);
})->where('category', '^(?!admin$|storage$).*');


<?php

namespace App\Providers;

use App\Models\Platform;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Share $platforms globally with frontend views (excluding admin)
        View::composer('*', function ($view) {
            // Do not overwrite variables for admin views where controller passes Eloquent collections
            if (str_starts_with($view->getName(), 'admin.')) {
                return;
            }

            $platforms = [];

            try {
                // This composer fires for every rendered view (4+ times per page).
                // Cache the DB fetch + processing so we don't run 4 heavy queries per request.
                $platforms = \Illuminate\Support\Facades\Cache::remember('nav_platforms_data', 600, function () {
                    $dbPlatforms = [];
                    if (Schema::hasTable('platforms') && Schema::hasTable('tools')) {
                        $dbPlatforms = Platform::query()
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
                                    'key' => $platform->key,
                                    'label' => $platform->label,
                                    'description' => $platform->description,
                                    'tools' => $platform->tools
                                        ->map(fn ($tool) => ['slug' => $tool->slug, 'label' => $tool->label])
                                        ->values()
                                        ->all(),
                                ];
                            })
                            ->values()
                            ->all();
                    }

                    return $this->processNavPlatforms($dbPlatforms);
                });
            } catch (Throwable) {
                $platforms = [];
            }

            if (empty($platforms)) {
                $platforms = $this->processNavPlatforms([]);
            }

            $view->with('platforms', $platforms);
        });
    }

    private function processNavPlatforms(array $platforms): array
    {
        $removedPlatformKeys = [
            'discord',
            'linkedin',
            'reddit',
            'snapchat',
            'twitch',
            'images',
        ];

        $toolSlugRewrite = [
            'youtube-title-generator' => ['slug' => 'youtube-seo-title-generator', 'label' => 'YouTube SEO Title Generator'],
            'youtube-description-generator' => ['slug' => 'youtube-seo-description-generator', 'label' => 'YouTube SEO Description Generator'],
            'pick-color-from-picture' => ['slug' => 'color-from-image', 'label' => 'Color From Image'],
            'black-and-white' => ['slug' => 'png-to-black-and-white', 'label' => 'PNG to Black and White'],
            'color-palette-exporter' => ['slug' => 'website-color-palette-generator', 'label' => 'Website Color Palette Generator'],
            'youtube-intro-maker' => ['slug' => 'youtube-intro-generator', 'label' => 'YouTube Intro Generator'],
            'pace-calculator' => ['slug' => 'running-pace-calculator', 'label' => 'Running Pace Calculator'],
            'png-transparent-background-maker' => ['slug' => 'png-background-remover', 'label' => 'PNG Background Remover'],
            'instagram-engagement-calculator' => ['slug' => 'instagram-engagement-rate-calculator', 'label' => 'Instagram Engagement Rate Calculator'],
            'cmyk-to-rgb' => ['slug' => 'cmyk-to-rgb-converter', 'label' => 'CMYK to RGB Converter'],
            'mortor-calculator' => ['slug' => 'mortar-calculator', 'label' => 'Mortar Calculator'],
            'tik-tok-username-generator' => ['slug' => 'tiktok-username-generator', 'label' => 'TikTok Username Generator'],
            'decimal-to-percentage-converter' => ['slug' => 'percentage-to-decimal-converter', 'label' => 'Percentage to Decimal Converter'],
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

        // Filter out removed platform keys
        $platforms = array_values(array_filter($platforms, function ($p) use ($removedPlatformKeys) {
            $key = (string) ($p['key'] ?? '');
            return $key === '' || ! in_array($key, $removedPlatformKeys, true);
        }));

        // Merge any platforms and tools from config('social_tools', [])
        $configPlatforms = config('social_tools', []);
        $existingKeys = [];
        foreach ($platforms as $idx => $p) {
            $key = (string) ($p['key'] ?? '');
            if ($key !== '') {
                $existingKeys[$key] = $idx;
            }
        }

        if (is_array($configPlatforms)) {
            foreach ($configPlatforms as $cp) {
                $cpKey = (string) ($cp['key'] ?? '');
                if ($cpKey === '' || in_array($cpKey, $removedPlatformKeys, true)) {
                    continue;
                }

                if (! isset($existingKeys[$cpKey])) {
                    $platforms[] = $cp;
                    $existingKeys[$cpKey] = count($platforms) - 1;
                } else {
                    $i = $existingKeys[$cpKey];
                    if (empty($platforms[$i]['label']) && ! empty($cp['label'])) {
                        $platforms[$i]['label'] = $cp['label'];
                    }
                    if (empty($platforms[$i]['description']) && ! empty($cp['description'])) {
                        $platforms[$i]['description'] = $cp['description'];
                    }

                    $existingToolSlugs = [];
                    foreach (($platforms[$i]['tools'] ?? []) as $t) {
                        $s = (string) ($t['slug'] ?? '');
                        if ($s !== '') {
                            $existingToolSlugs[$s] = true;
                        }
                    }
                    foreach (($cp['tools'] ?? []) as $ct) {
                        $cs = (string) ($ct['slug'] ?? '');
                        if ($cs !== '' && ! isset($existingToolSlugs[$cs])) {
                            $platforms[$i]['tools'][] = $ct;
                            $existingToolSlugs[$cs] = true;
                        }
                    }
                }
            }
        }

        // Process rewrites & removals for all tools
        foreach ($platforms as $pIndex => $p) {
            $tools = $p['tools'] ?? [];
            if (! is_array($tools)) {
                continue;
            }
            $newTools = [];
            $seenSlugs = [];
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
                    $slug = $rewritten['slug'];
                }
                if ($slug !== '' && ! isset($seenSlugs[$slug])) {
                    $seenSlugs[$slug] = true;
                    $newTools[] = $tool;
                }
            }
            $platforms[$pIndex]['tools'] = $newTools;
        }

        return $platforms;
    }
}

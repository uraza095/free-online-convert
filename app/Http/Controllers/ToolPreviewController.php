<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as ViewFacade;

class ToolPreviewController extends Controller
{
    public function show(Request $request, string $toolSlug): View
    {
        $platforms = $request->route('platforms') ?? [];

        $removedToolSlugs = [
            'discord-server-name-generator',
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
            'youtube-transcript-generator',
            'youtube-video-summarizer',
            'color-palette-generator',
            'palette',
            'instagram-stylish-name-generator',
        ];

        if (in_array($toolSlug, $removedToolSlugs, true)) {
            abort(404);
        }

        $slugAliases = [
            'youtube-seo-title-generator' => 'youtube-title-generator',
            'youtube-seo-description-generator' => 'youtube-description-generator',
        ];
        $lookupSlug = $slugAliases[$toolSlug] ?? $toolSlug;

        $tool = \Illuminate\Support\Facades\Cache::remember('tool_preview_' . $lookupSlug, 3600, function () use ($lookupSlug) {
            return Tool::query()
                ->with(['platform'])
                ->where('slug', $lookupSlug)
                ->firstOrFail();
        });

        $configSocialPlatforms = config('social_tools', []);
        foreach ($configSocialPlatforms as $cp) {
            if (($cp['key'] ?? '') === ($tool->platform?->key ?? '')) {
                foreach (($cp['tools'] ?? []) as $ct) {
                    if (($ct['slug'] ?? '') === $toolSlug || ($ct['slug'] ?? '') === $lookupSlug) {
                        if (!empty($ct['seo_title'])) {
                            $tool->seo_title = $ct['seo_title'];
                        }
                        if (!empty($ct['seo_description'])) {
                            $tool->seo_description = $ct['seo_description'];
                        }
                        break 2;
                    }
                }
            }
        }

        // Track and increment views for tool (session de-duped + daily trend)
        \App\Services\ViewTrackerService::record('tool', $tool->id, Tool::query()->where('id', $tool->id));

        $removedPlatformKeys = [
            'discord',
            'linkedin',
            'reddit',
            'snapchat',
            'twitch',
            'images',
        ];
        if ($tool->platform?->key && in_array($tool->platform->key, $removedPlatformKeys, true)) {
            abort(404);
        }

        $toolUiHtml = null;
        if ($tool->platform?->key) {
            $candidateViews = [
                'tools.'.$tool->platform->key.'.'.$tool->slug,
                'tools.'.$tool->platform->key.'.'.str_replace('-calculator', '', $tool->slug),
                'tools.'.$tool->platform->key.'.'.$tool->slug.'-calculator',
                'tools.'.$tool->platform->key.'.'.str_replace('-generator', '', $tool->slug),
            ];
            if ($tool->platform->key === 'health-and-fitness-calculators') {
                $candidateViews[] = 'tools.calculator.'.$tool->slug;
                $candidateViews[] = 'tools.calculator.'.str_replace('-calculator', '', $tool->slug);
            }

            $viewName = null;
            foreach ($candidateViews as $candidate) {
                if (ViewFacade::exists($candidate)) {
                    $viewName = $candidate;
                    break;
                }
            }

            if (ViewFacade::exists($viewName)) {
                $platformVar = [
                    'key' => $tool->platform->key,
                    'label' => $tool->platform->label,
                    'description' => $tool->platform->description,
                    'tools' => [],
                ];
                $toolVar = [
                    'slug' => $tool->slug,
                    'label' => $tool->label,
                ];

                $toolScripts = null;
                $rendered = ViewFacade::make($viewName, [
                    'platforms' => $platforms,
                    'platform' => $platformVar,
                    'tool' => $toolVar,
                    'toolRecord' => $tool,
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
                    $toolUiHtml = preg_replace('/<h[1-6](\s+[^>]*)?>/i', '<div$1>', $toolUiHtml);
                    $toolUiHtml = preg_replace('/<\/h[1-6]>/i', '</div>', $toolUiHtml);
                }
            }
        }

        return view('tool-preview', [
            'platforms' => $platforms,
            'tool' => $tool,
            'toolUiHtml' => $toolUiHtml,
            'toolScripts' => $toolScripts ?? null,
        ]);
    }
}

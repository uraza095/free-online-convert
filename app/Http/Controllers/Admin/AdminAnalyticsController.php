<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Platform;
use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminAnalyticsController extends Controller
{
    private const REMOVED_PLATFORM_KEYS = [
        'discord',
        'linkedin',
        'reddit',
        'snapchat',
        'twitch',
    ];

    private const REMOVED_TOOL_SLUGS = [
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

    public function index(Request $request): View
    {
        $chartScope = trim((string) $request->query('chart_scope', 'tools')); // 'tools', 'categories', 'blogs'
        $chartLimit = (int) $request->query('chart_limit', 10);
        if ($chartLimit < 5 || $chartLimit > 25) {
            $chartLimit = 10;
        }

        $type = trim((string) $request->query('type', 'tools')); // 'tools', 'categories', 'blogs'
        $categoryId = $request->query('category');
        $minViews = $request->query('min_views');
        $search = trim((string) $request->query('q', ''));
        $sort = trim((string) $request->query('sort', 'views'));
        $direction = strtolower((string) $request->query('direction', 'desc')) === 'asc' ? 'asc' : 'desc';

        // 1. Summary KPIs
        $totalToolViews = (int) Tool::query()
            ->whereNotIn('slug', self::REMOVED_TOOL_SLUGS)
            ->whereHas('platform', fn ($q) => $q->whereNotIn('key', self::REMOVED_PLATFORM_KEYS))
            ->sum('views');

        $totalCategoryViews = (int) Platform::query()
            ->whereNotIn('key', self::REMOVED_PLATFORM_KEYS)
            ->sum('views');

        $totalBlogViews = (int) Blog::query()->sum('views');

        $overallTotalViews = $totalToolViews + $totalCategoryViews + $totalBlogViews;

        $totalToolsCount = Tool::query()
            ->whereNotIn('slug', self::REMOVED_TOOL_SLUGS)
            ->whereHas('platform', fn ($q) => $q->whereNotIn('key', self::REMOVED_PLATFORM_KEYS))
            ->count();

        $totalCategoriesCount = Platform::query()
            ->whereNotIn('key', self::REMOVED_PLATFORM_KEYS)
            ->count();

        $totalBlogsCount = Blog::query()->count();

        // 2. Chart Dataset Generation based on chartScope filter
        $chartLabels = [];
        $chartValues = [];

        if ($chartScope === 'categories') {
            $chartData = Platform::query()
                ->whereNotIn('key', self::REMOVED_PLATFORM_KEYS)
                ->orderBy('views', 'desc')
                ->limit($chartLimit)
                ->get(['label', 'views']);

            foreach ($chartData as $cd) {
                $chartLabels[] = $cd->label;
                $chartValues[] = (int) $cd->views;
            }
        } elseif ($chartScope === 'blogs') {
            $chartData = Blog::query()
                ->orderBy('views', 'desc')
                ->limit($chartLimit)
                ->get(['title', 'views']);

            foreach ($chartData as $cd) {
                $chartLabels[] = mb_strimwidth($cd->title, 0, 30, '...');
                $chartValues[] = (int) $cd->views;
            }
        } else {
            // Default: Tools
            $chartScope = 'tools';
            $chartData = Tool::query()
                ->whereNotIn('slug', self::REMOVED_TOOL_SLUGS)
                ->whereHas('platform', fn ($q) => $q->whereNotIn('key', self::REMOVED_PLATFORM_KEYS))
                ->orderBy('views', 'desc')
                ->limit($chartLimit)
                ->get(['label', 'views']);

            foreach ($chartData as $cd) {
                $chartLabels[] = mb_strimwidth($cd->label, 0, 26, '...');
                $chartValues[] = (int) $cd->views;
            }
        }

        // 3. Top Leaderboard Lists
        $topTools = Tool::query()
            ->with('platform')
            ->whereNotIn('slug', self::REMOVED_TOOL_SLUGS)
            ->whereHas('platform', fn ($q) => $q->whereNotIn('key', self::REMOVED_PLATFORM_KEYS))
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        $topCategories = Platform::query()
            ->whereNotIn('key', self::REMOVED_PLATFORM_KEYS)
            ->withCount('tools')
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        $topBlogs = Blog::query()
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        // 4. Query according to the active filter tab ('tools', 'categories', 'blogs')
        if ($type === 'categories') {
            $catQuery = Platform::query()
                ->whereNotIn('key', self::REMOVED_PLATFORM_KEYS)
                ->withCount('tools');

            if ($search !== '') {
                $catQuery->where(function ($q) use ($search) {
                    $q->where('label', 'like', "%{$search}%")
                      ->orWhere('key', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            if (is_numeric($minViews) && (int) $minViews > 0) {
                $catQuery->where('views', '>=', (int) $minViews);
            }

            if ($sort === 'name' || $sort === 'label') {
                $catQuery->orderBy('label', $direction);
            } else {
                $catQuery->orderBy('views', $direction)->orderBy('label');
            }

            $items = $catQuery->paginate(20)->withQueryString();
        } elseif ($type === 'blogs') {
            $blogQuery = Blog::query();

            if ($search !== '') {
                $blogQuery->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%")
                      ->orWhere('summary', 'like', "%{$search}%");
                });
            }

            if (is_numeric($minViews) && (int) $minViews > 0) {
                $blogQuery->where('views', '>=', (int) $minViews);
            }

            if ($sort === 'name' || $sort === 'title' || $sort === 'label') {
                $blogQuery->orderBy('title', $direction);
            } else {
                $blogQuery->orderBy('views', $direction)->orderBy('created_at', 'desc');
            }

            $items = $blogQuery->paginate(20)->withQueryString();
        } else {
            // Default: Tools
            $type = 'tools';
            $toolsQuery = Tool::query()
                ->with('platform')
                ->whereNotIn('slug', self::REMOVED_TOOL_SLUGS)
                ->whereHas('platform', fn ($q) => $q->whereNotIn('key', self::REMOVED_PLATFORM_KEYS));

            if (is_numeric($categoryId) && (int) $categoryId > 0) {
                $toolsQuery->where('platform_id', (int) $categoryId);
            }

            if (is_numeric($minViews) && (int) $minViews > 0) {
                $toolsQuery->where('views', '>=', (int) $minViews);
            }

            if ($search !== '') {
                $toolsQuery->where(function ($q) use ($search) {
                    $q->where('label', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%")
                      ->orWhereHas('platform', fn ($pq) => $pq->where('label', 'like', "%{$search}%"));
                });
            }

            if ($sort === 'name' || $sort === 'label') {
                $toolsQuery->orderBy('label', $direction);
            } else {
                $toolsQuery->orderBy('views', $direction)->orderBy('label');
            }

            $items = $toolsQuery->paginate(20)->withQueryString();
        }

        // 5. Platforms list for dropdown filter
        $categoriesList = Platform::query()
            ->whereNotIn('key', self::REMOVED_PLATFORM_KEYS)
            ->orderBy('label')
            ->get(['id', 'label', 'key']);

        return view('admin.analytics.index', [
            'chartScope' => $chartScope,
            'chartLimit' => $chartLimit,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
            'type' => $type,
            'selectedCategory' => is_numeric($categoryId) ? (int) $categoryId : null,
            'minViews' => $minViews,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
            'totalToolViews' => $totalToolViews,
            'totalCategoryViews' => $totalCategoryViews,
            'totalBlogViews' => $totalBlogViews,
            'overallTotalViews' => $overallTotalViews,
            'totalToolsCount' => $totalToolsCount,
            'totalCategoriesCount' => $totalCategoriesCount,
            'totalBlogsCount' => $totalBlogsCount,
            'topTools' => $topTools,
            'topCategories' => $topCategories,
            'topBlogs' => $topBlogs,
            'items' => $items,
            'categoriesList' => $categoriesList,
        ]);
    }
}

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

        // 2. Multi-series Daily Views Time-Series (Matching Screenshot 2)
        $chartDays = (int) $request->query('chart_days', 14);
        if (!in_array($chartDays, [7, 14, 30, 60, 90], true)) {
            $chartDays = 14;
        }

        $startDate = \Carbon\Carbon::today()->subDays($chartDays - 1)->startOfDay();
        $endDate = \Carbon\Carbon::today()->endOfDay();

        // Generate date labels and lookup map
        $chartLabels = [];
        $dateMap = [];
        $period = \Carbon\CarbonPeriod::create($startDate, '1 day', $endDate);
        foreach ($period as $dt) {
            $ymd = $dt->toDateString();
            $chartLabels[] = $dt->format('M d');
            $dateMap[$ymd] = [
                'total' => 0,
                'tools' => 0,
                'categories' => 0,
                'blogs' => 0,
            ];
        }

        // Fetch daily views aggregated by view_date and viewable_type
        if (\Illuminate\Support\Facades\Schema::hasTable('daily_views')) {
            $dailyRecords = \Illuminate\Support\Facades\DB::table('daily_views')
                ->select('view_date', 'viewable_type', \Illuminate\Support\Facades\DB::raw('SUM(views) as aggregate_views'))
                ->where('view_date', '>=', $startDate->toDateString())
                ->where('view_date', '<=', $endDate->toDateString())
                ->groupBy('view_date', 'viewable_type')
                ->get();

            foreach ($dailyRecords as $record) {
                $ymd = (string) $record->view_date;
                $vType = (string) $record->viewable_type;
                $cnt = (int) $record->aggregate_views;

                if (isset($dateMap[$ymd])) {
                    if ($vType === 'tool') {
                        $dateMap[$ymd]['tools'] += $cnt;
                    } elseif ($vType === 'platform') {
                        $dateMap[$ymd]['categories'] += $cnt;
                    } elseif ($vType === 'blog') {
                        $dateMap[$ymd]['blogs'] += $cnt;
                    }
                    $dateMap[$ymd]['total'] += $cnt;
                }
            }
        }

        // Populate synchronized series arrays
        $chartSeriesTotal = [];
        $chartSeriesTools = [];
        $chartSeriesCategories = [];
        $chartSeriesBlogs = [];

        foreach ($dateMap as $dayData) {
            $chartSeriesTotal[] = $dayData['total'];
            $chartSeriesTools[] = $dayData['tools'];
            $chartSeriesCategories[] = $dayData['categories'];
            $chartSeriesBlogs[] = $dayData['blogs'];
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
            'chartDays' => $chartDays,
            'chartLabels' => $chartLabels,
            'chartSeriesTotal' => $chartSeriesTotal,
            'chartSeriesTools' => $chartSeriesTools,
            'chartSeriesCategories' => $chartSeriesCategories,
            'chartSeriesBlogs' => $chartSeriesBlogs,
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

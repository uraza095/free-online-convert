<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Platform;
use App\Models\Tool;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;

class AdminSitemapController extends Controller
{
    public function index(\App\Services\GoogleIndexingService $googleIndexing): View
    {
        $path = storage_path('app/sitemaps/sitemap.xml');
        $exists = is_file($path);

        $submittedCount = 0;
        $recentSubmissions = collect();
        if (Schema::hasTable('google_indexed_urls')) {
            $submittedCount = \App\Models\GoogleIndexedUrl::query()->where('status', 'submitted')->count();
            $recentSubmissions = \App\Models\GoogleIndexedUrl::query()->latest('submitted_at')->limit(15)->get();
        }

        return view('admin.sitemap', [
            'sitemapExists' => $exists,
            'sitemapUrl' => url('/sitemap.xml'),
            'sitemapUpdatedAt' => $exists ? date('c', (int) filemtime($path)) : null,
            'sitemapSizeBytes' => $exists ? filesize($path) : null,
            'googleServiceAccountConfigured' => $googleIndexing->isConfigured(),
            'submittedCount' => $submittedCount,
            'recentSubmissions' => $recentSubmissions,
        ]);
    }

    public function submitToGoogle(\Illuminate\Http\Request $request, \App\Services\GoogleIndexingService $googleIndexing): \Illuminate\Http\JsonResponse
    {
        $url = trim((string) $request->input('url', ''));
        if ($url === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Please provide a valid URL to submit.',
            ], 422);
        }

        $result = $googleIndexing->publishUrl($url, 'URL_UPDATED');

        if (Schema::hasTable('google_indexed_urls')) {
            \App\Models\GoogleIndexedUrl::updateOrCreate(
                ['url' => $url],
                [
                    'type' => 'URL_UPDATED',
                    'status' => $result['ok'] ? 'submitted' : 'error',
                    'response_message' => $result['message'] ?? ($result['ok'] ? 'Success' : 'Failed'),
                    'submitted_at' => now(),
                ]
            );
        }

        return response()->json($result, $result['ok'] ? 200 : 400);
    }

    public function getSitemapUrls(\Illuminate\Http\Request $request): \Illuminate\Http\JsonResponse
    {
        $onlyPending = $request->boolean('only_pending', true);
        $sitemapDir = storage_path('app/sitemaps');
        $xmlFiles = glob($sitemapDir . DIRECTORY_SEPARATOR . '*.xml');

        $urls = [];
        $urls[] = url('/');

        foreach ($xmlFiles as $file) {
            if (basename($file) === 'sitemap.xml') {
                continue;
            }
            $content = (string) file_get_contents($file);
            if (preg_match_all('/<loc>(.*?)<\/loc>/', $content, $matches)) {
                foreach ($matches[1] as $loc) {
                    $loc = trim($loc);
                    if ($loc !== '' && ! in_array($loc, $urls, true)) {
                        $urls[] = $loc;
                    }
                }
            }
        }

        $alreadySubmitted = [];
        if (Schema::hasTable('google_indexed_urls')) {
            $alreadySubmitted = \App\Models\GoogleIndexedUrl::query()
                ->where('status', 'submitted')
                ->pluck('url')
                ->map(fn ($u) => (string) $u)
                ->all();
        }

        $pendingUrls = array_values(array_filter($urls, fn ($u) => ! in_array($u, $alreadySubmitted, true)));

        return response()->json([
            'ok' => true,
            'urls' => $onlyPending ? $pendingUrls : $urls,
            'pending_count' => count($pendingUrls),
            'submitted_count' => count($alreadySubmitted),
            'total_count' => count($urls),
        ]);
    }

    public function generate(): RedirectResponse
    {
        $baseUrl = rtrim((string) config('app.url', ''), '/');
        if ($baseUrl === '' || str_contains($baseUrl, 'localhost')) {
            try {
                $host = rtrim((string) request()->getSchemeAndHttpHost(), '/');
                if ($host !== '' && ! str_contains($host, 'localhost')) {
                    $baseUrl = $host;
                }
            } catch (\Throwable) {
                // Keep existing $baseUrl
            }
        }

        if ($baseUrl === '') {
            $baseUrl = rtrim((string) url('/'), '/');
        }

        $sitemapDir = storage_path('app/sitemaps');
        if (! is_dir($sitemapDir)) {
            mkdir($sitemapDir, 0777, true);
        }

        $removedPlatformKeys = [
            'discord',
            'linkedin',
            'reddit',
            'snapchat',
            'twitch',
            'images',
        ];

        $platformKeys = [];
        if (Schema::hasTable('platforms')) {
            $platformKeys = Platform::query()
                ->whereNotIn('key', $removedPlatformKeys)
                ->orderBy('sort_order')
                ->orderBy('label')
                ->pluck('key')
                ->map(fn ($key) => (string) $key)
                ->values()
                ->all();
        }
        
        $configKeys = array_values(array_filter(array_map(
            fn ($p) => (string) ($p['key'] ?? ''),
            is_array(config('social_tools', [])) ? config('social_tools', []) : [],
        )));
        $configKeys = array_values(array_filter($configKeys, fn ($key) => ! in_array($key, $removedPlatformKeys, true)));

        $platformKeys = array_values(array_unique(array_merge($platformKeys, $configKeys)));

        $indexEntries = [];
        $globalSeenUrls = [];

        // 1. Build Pages Sitemap (pages.xml)
        $pageUrls = [];
        if (Schema::hasTable('pages')) {
            $pages = Page::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            foreach ($pages as $page) {
                $path = ltrim((string) $page->path, '/');
                $loc = $path === '' ? $baseUrl . '/' : $baseUrl . '/' . $path;
                $priority = $path === '' ? '1.0' : ($page->slug === 'about' || $page->slug === 'contact' || $page->slug === 'blogs' ? '0.8' : '0.7');
                $changefreq = $path === '' ? 'daily' : 'monthly';
                $lastmod = $page->updated_at ? $page->updated_at->toIso8601String() : date('c');

                $pageUrls[] = [
                    'loc' => $loc,
                    'lastmod' => $lastmod,
                    'changefreq' => $changefreq,
                    'priority' => $priority,
                ];
                $globalSeenUrls[$loc] = true;
            }
        }

        if (empty($pageUrls)) {
            $staticPaths = [
                '' => ['priority' => '1.0', 'freq' => 'daily'],
                'about' => ['priority' => '0.8', 'freq' => 'monthly'],
                'privacy-policy' => ['priority' => '0.7', 'freq' => 'monthly'],
                'terms-of-service' => ['priority' => '0.7', 'freq' => 'monthly'],
                'editorial-policy' => ['priority' => '0.7', 'freq' => 'monthly'],
                'contact' => ['priority' => '0.8', 'freq' => 'monthly'],
                'blogs' => ['priority' => '0.8', 'freq' => 'weekly'],
            ];

            foreach ($staticPaths as $path => $meta) {
                $loc = $path === '' ? $baseUrl . '/' : $baseUrl . '/' . $path;
                $pageUrls[] = [
                    'loc' => $loc,
                    'lastmod' => date('c'),
                    'changefreq' => $meta['freq'],
                    'priority' => $meta['priority'],
                ];
                $globalSeenUrls[$loc] = true;
            }
        }

        $pagesXml = $this->buildUrlsetXml($pageUrls);
        $pagesFilePath = $sitemapDir . DIRECTORY_SEPARATOR . 'pages.xml';
        file_put_contents($pagesFilePath, $pagesXml);

        $indexEntries[] = [
            'loc' => $baseUrl . '/sitemaps/pages.xml',
            'lastmod' => date('c', (int) filemtime($pagesFilePath)),
        ];

        // 2. Build Blogs Sitemap (blogs.xml) if published blogs exist
        if (Schema::hasTable('blogs')) {
            $blogs = Blog::query()->where('is_published', true)->orderBy('id', 'desc')->get();
            if ($blogs->isNotEmpty()) {
                $blogUrls = [];
                $blogUrls[] = [
                    'loc' => $baseUrl . '/blogs',
                    'lastmod' => date('c'),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
                $globalSeenUrls[$baseUrl . '/blogs'] = true;

                foreach ($blogs as $blog) {
                    $loc = $baseUrl . '/blogs/' . $blog->slug;
                    $blogUrls[] = [
                        'loc' => $loc,
                        'lastmod' => $blog->updated_at ? $blog->updated_at->toIso8601String() : date('c'),
                        'changefreq' => 'monthly',
                        'priority' => '0.7',
                    ];
                    $globalSeenUrls[$loc] = true;
                }

                $blogsXml = $this->buildUrlsetXml($blogUrls);
                $blogsFilePath = $sitemapDir . DIRECTORY_SEPARATOR . 'blogs.xml';
                file_put_contents($blogsFilePath, $blogsXml);

                $indexEntries[] = [
                    'loc' => $baseUrl . '/sitemaps/blogs.xml',
                    'lastmod' => date('c', (int) filemtime($blogsFilePath)),
                ];
            }
        }

        foreach ($platformKeys as $key) {
            $key = trim((string) $key);
            if ($key === '') {
                continue;
            }

            $categoryPath = '/'.$key;

            $toolSlugs = [];
            if (Schema::hasTable('tools') && Schema::hasTable('platforms')) {
                $platform = Platform::query()->where('key', $key)->first();
                if ($platform) {
                    $toolSlugs = Tool::query()
                        ->where('platform_id', $platform->id)
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->orderBy('label')
                        ->pluck('slug')
                        ->map(fn ($slug) => trim((string) $slug))
                        ->filter(fn ($slug) => $slug !== '')
                        ->values()
                        ->all();
                }
            }
            
            $configSlugs = [];
            foreach (is_array(config('social_tools', [])) ? config('social_tools', []) : [] as $platform) {
                if (((string) ($platform['key'] ?? '')) !== $key) {
                    continue;
                }
                foreach (is_array($platform['tools'] ?? null) ? $platform['tools'] : [] as $tool) {
                    $slug = trim((string) ($tool['slug'] ?? ''));
                    if ($slug !== '') {
                        $configSlugs[] = $slug;
                    }
                }
                break;
            }
            
            $toolSlugs = array_values(array_unique(array_merge($toolSlugs, $configSlugs)));

            // Skip tool URLs that already appeared in an earlier category sitemap
            // to keep every URL unique across the entire sitemap index.
            $toolSlugs = array_values(array_filter($toolSlugs, function ($slug) use ($baseUrl, &$globalSeenUrls) {
                $slug = trim((string) $slug);
                if ($slug === '') {
                    return false;
                }
                $url = $baseUrl.'/'.ltrim($slug, '/');
                if (isset($globalSeenUrls[$url])) {
                    return false;
                }
                $globalSeenUrls[$url] = true;

                return true;
            }));

            $categoryXml = $this->buildCategorySitemapXml($baseUrl, $categoryPath, $toolSlugs, $key);
            $categoryFilePath = $sitemapDir.DIRECTORY_SEPARATOR.$key.'.xml';
            file_put_contents($categoryFilePath, $categoryXml);

            $indexEntries[] = [
                'loc' => $baseUrl.'/sitemaps/'.$key.'.xml',
                'lastmod' => date('c', (int) filemtime($categoryFilePath)),
            ];
        }

        $indexXml = $this->buildSitemapIndexXml($indexEntries);
        file_put_contents($sitemapDir.DIRECTORY_SEPARATOR.'sitemap.xml', $indexXml);

        return redirect()
            ->route('admin.sitemap.index')
            ->with('status', 'Sitemap generated.');
    }

    private function buildSitemapIndexXml(array $entries): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($entries as $entry) {
            $loc = htmlspecialchars((string) ($entry['loc'] ?? ''), ENT_XML1);
            $lastmod = (string) ($entry['lastmod'] ?? '');
            if ($loc === '') {
                continue;
            }

            $xml .= "  <sitemap>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            if ($lastmod !== '') {
                $xml .= "    <lastmod>".htmlspecialchars($lastmod, ENT_XML1)."</lastmod>\n";
            }
            $xml .= "  </sitemap>\n";
        }

        $xml .= "</sitemapindex>\n";

        return $xml;
    }

    private function buildCategorySitemapXml(string $baseUrl, string $categoryPath, array $toolSlugs, string $categoryKey = ''): string
    {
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
            'color/palette',
            'instagram-stylish-name-generator',
        ];

        $slugRewrites = [
            'youtube-title-generator' => 'youtube-seo-title-generator',
            'youtube-description-generator' => 'youtube-seo-description-generator',
            'pick-color-from-picture' => 'color-from-image',
            'black-and-white' => 'png-to-black-and-white',
            'color-palette-exporter' => 'website-color-palette-generator',
            'youtube-intro-maker' => 'youtube-intro-generator',
            'pace-calculator' => 'running-pace-calculator',
            'png-transparent-background-maker' => 'png-background-remover',
            'instagram-engagement-calculator' => 'instagram-engagement-rate-calculator',
            // Legacy / prefixed tools mapping
            'finance/fire' => 'fire-calculator',
            'finance/tax' => 'tax-calculator',
            'finance/investment-return' => 'investment-return-calculator',
            'finance/auto-loan' => 'auto-loan-calculator',
            'finance/stock' => 'stock-calculator',
            'finance/dividend' => 'dividend-calculator',
            'color/picker' => 'color-picker',
            'color/mixer' => 'color-mixer',
            'color/gradient' => 'gradient-generator',
            'color/rgb-to-hex' => 'rgb-to-hex-converter',
            'color/hex-to-rgb' => 'hex-to-rgb-converter',
            'color/cmyk-to-rgb' => 'cmyk-to-rgb-converter',
            'color/temperature' => 'color-temperature-converter',
            'picker' => 'color-picker',
            'mixer' => 'color-mixer',
            'gradient' => 'gradient-generator',
            'rgb-to-hex' => 'rgb-to-hex-converter',
            'hex-to-rgb' => 'hex-to-rgb-converter',
            'cmyk-to-rgb' => 'cmyk-to-rgb-converter',
            'temperature' => 'color-temperature-converter',
            'fire' => 'fire-calculator',
            'tax' => 'tax-calculator',
            'stock' => 'stock-calculator',
            'dividend' => 'dividend-calculator',
            'color-palette-generator' => 'vintage-color-palette-generator',
            'palette' => 'vintage-color-palette-generator',
            'mortor-calculator' => 'mortar-calculator',
            'tik-tok-username-generator' => 'tiktok-username-generator',
            'decimal-to-percentage-converter' => 'percentage-to-decimal-converter',
            'investment-return' => 'investment-return-calculator',
            'auto-loan' => 'auto-loan-calculator',
        ];

        $urls = [];

        $urls[] = [
            'loc' => $baseUrl.$categoryPath,
            'lastmod' => date('c'),
            'changefreq' => 'weekly',
            'priority' => '0.7',
        ];

        foreach ($toolSlugs as $slug) {
            $slug = trim((string) $slug);
            if ($slug === '') {
                continue;
            }

            // Clean slug if it contains category prefix or legacy prefix
            if ($categoryKey !== '' && str_starts_with($slug, $categoryKey.'/')) {
                $slug = substr($slug, strlen($categoryKey) + 1);
            }
            $slug = (string) preg_replace('#^(finance|color|colors|calculator|converter|construction)/#', '', $slug);

            if (isset($slugRewrites[$slug])) {
                $slug = $slugRewrites[$slug];
            }

            if (in_array($slug, $removedToolSlugs, true)) {
                continue;
            }

            if ($categoryKey === 'youtube' && str_starts_with($slug, 'youtube-') && str_contains($slug, 'thumbnail-generator')) {
                continue;
            }

            $urls[] = [
                'loc' => $baseUrl.'/'.ltrim($slug, '/'),
                'lastmod' => date('c'),
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ];
        }

        return $this->buildUrlsetXml($urls);
    }

    private function buildUrlsetXml(array $urls): string
    {
        $seen = [];
        $uniqueUrls = [];
        foreach ($urls as $entry) {
            $loc = (string) ($entry['loc'] ?? '');
            if ($loc === '' || isset($seen[$loc])) {
                continue;
            }
            $seen[$loc] = true;
            $uniqueUrls[] = $entry;
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($uniqueUrls as $entry) {
            $loc = htmlspecialchars((string) ($entry['loc'] ?? ''), ENT_XML1);
            $lastmod = (string) ($entry['lastmod'] ?? '');
            $changefreq = (string) ($entry['changefreq'] ?? '');
            $priority = (string) ($entry['priority'] ?? '');

            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            if ($lastmod !== '') {
                $xml .= "    <lastmod>".htmlspecialchars($lastmod, ENT_XML1)."</lastmod>\n";
            }
            if ($changefreq !== '') {
                $xml .= "    <changefreq>".htmlspecialchars($changefreq, ENT_XML1)."</changefreq>\n";
            }
            if ($priority !== '') {
                $xml .= "    <priority>".htmlspecialchars($priority, ENT_XML1)."</priority>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return $xml;
    }
}

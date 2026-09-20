<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use DOMDocument;
use DOMXPath;

class SitemapGeneratorController extends Controller
{
    /**
     * Crawl a website URL and extract internal links for sitemap generation.
     */
    public function crawl(Request $request)
    {
        $request->validate([
            'url' => 'required|url|max:2048',
            'max_urls' => 'nullable|integer|min:5|max:100',
        ]);

        $entryUrl = $request->input('url');
        $maxUrls = $request->input('max_urls', 50);

        if (!preg_match('/^https?:\/\//i', $entryUrl)) {
            $entryUrl = 'https://' . $entryUrl;
        }

        $parsedEntry = parse_url($entryUrl);
        $entryHost = strtolower($parsedEntry['host'] ?? '');
        $entryScheme = strtolower($parsedEntry['scheme'] ?? 'https');

        if (!$entryHost) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid website URL provided.',
            ], 422);
        }

        $discoveredUrls = [$this->normalizeUrl($entryUrl)];
        $toVisit = [$entryUrl];
        $visited = [];

        try {
            while (!empty($toVisit) && count($discoveredUrls) < $maxUrls) {
                $currentUrl = array_shift($toVisit);
                if (isset($visited[$currentUrl])) {
                    continue;
                }
                $visited[$currentUrl] = true;

                $response = Http::timeout(8)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36 FreeOnlineConvertSitemap/1.0',
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    ])
                    ->get($currentUrl);

                if (!$response->successful()) {
                    continue;
                }

                $html = $response->body();
                libxml_use_internal_errors(true);
                $dom = new DOMDocument();
                @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'), LIBXML_NOERROR | LIBXML_NOWARNING);
                libxml_clear_errors();

                $xpath = new DOMXPath($dom);
                $links = $xpath->query('//a[@href]');

                foreach ($links as $link) {
                    $href = trim($link->getAttribute('href'));
                    if (!$href || str_starts_with($href, '#') || str_starts_with($href, 'javascript:') || str_starts_with($href, 'mailto:') || str_starts_with($href, 'tel:')) {
                        continue;
                    }

                    $resolvedUrl = $this->resolveUrl($href, $currentUrl, $entryHost, $entryScheme);
                    if ($resolvedUrl && !in_array($resolvedUrl, $discoveredUrls, true)) {
                        $discoveredUrls[] = $resolvedUrl;
                        if (count($discoveredUrls) >= $maxUrls) {
                            break 2;
                        }
                    }
                }
            }

            return response()->json([
                'success' => true,
                'entry_url' => $entryUrl,
                'total_discovered' => count($discoveredUrls),
                'urls' => $discoveredUrls,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to crawl website: ' . $e->getMessage(),
                'urls' => $discoveredUrls,
            ], 200);
        }
    }

    private function resolveUrl(string $href, string $baseUrl, string $targetHost, string $targetScheme): ?string
    {
        // Ignore file types that aren't web pages
        if (preg_match('/\.(pdf|jpg|jpeg|png|gif|svg|webp|zip|rar|tar|gz|exe|dmg|mp3|mp4|avi|css|js|json|xml)$/i', parse_url($href, PHP_URL_PATH) ?? '')) {
            return null;
        }

        if (str_starts_with($href, '//')) {
            $href = $targetScheme . ':' . $href;
        } elseif (str_starts_with($href, '/')) {
            $href = $targetScheme . '://' . $targetHost . $href;
        } elseif (!preg_match('/^https?:\/\//i', $href)) {
            $basePath = parse_url($baseUrl, PHP_URL_PATH) ?? '/';
            $baseDir = rtrim(dirname($basePath), '/\\');
            $href = $targetScheme . '://' . $targetHost . ($baseDir ? $baseDir . '/' : '/') . $href;
        }

        $parsed = parse_url($href);
        $host = strtolower($parsed['host'] ?? '');

        // Must match same domain (with or without www)
        $cleanHost = preg_replace('/^www\./', '', $host);
        $cleanTargetHost = preg_replace('/^www\./', '', $targetHost);

        if ($cleanHost !== $cleanTargetHost) {
            return null;
        }

        return $this->normalizeUrl($href);
    }

    private function normalizeUrl(string $url): string
    {
        $parsed = parse_url($url);
        $scheme = strtolower($parsed['scheme'] ?? 'https');
        $host = strtolower($parsed['host'] ?? '');
        $path = $parsed['path'] ?? '/';
        $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';

        // Remove trailing slash for root normalization consistency
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        return $scheme . '://' . $host . $path . $query;
    }
}

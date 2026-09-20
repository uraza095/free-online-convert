<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use DOMDocument;
use DOMXPath;

class MetaTagExtractorController extends Controller
{
    /**
     * Extract and audit meta tags from a live URL or raw HTML input.
     */
    public function extract(Request $request)
    {
        $request->validate([
            'url' => 'nullable|url|max:2048',
            'html' => 'nullable|string|max:5000000',
        ]);

        $url = $request->input('url');
        $rawHtml = $request->input('html');

        if (!$url && !$rawHtml) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide either a webpage URL or raw HTML code.',
            ], 422);
        }

        $htmlContent = '';
        $sourceName = $url ?: 'Raw HTML Input';
        $httpStatus = 200;
        $responseHeaders = [];

        if ($url) {
            if (!preg_match('/^https?:\/\//i', $url)) {
                $url = 'https://' . $url;
            }
            $sourceName = $url;

            try {
                $response = Http::timeout(12)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36 FreeOnlineConvertMeta/1.0',
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                        'Accept-Language' => 'en-US,en;q=0.9',
                    ])
                    ->get($url);

                $httpStatus = $response->status();
                $responseHeaders = $response->headers();

                if (!$response->successful()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Could not fetch URL. Server returned HTTP ' . $httpStatus . ' (' . $response->reason() . ').',
                    ], 400);
                }

                $htmlContent = $response->body();
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to connect to the provided URL: ' . $e->getMessage(),
                ], 400);
            }
        } else {
            $htmlContent = $rawHtml;
        }

        if (empty(trim($htmlContent))) {
            return response()->json([
                'success' => false,
                'message' => 'The webpage HTML content is empty.',
            ], 400);
        }

        $metaData = $this->parseMetaTags($htmlContent, $sourceName, $httpStatus);

        return response()->json([
            'success' => true,
            'source' => $sourceName,
            'data' => $metaData,
        ]);
    }

    /**
     * Parse HTML DOM and extract primary, OG, Twitter, and raw meta tags.
     */
    private function parseMetaTags(string $html, string $sourceUrl, int $httpStatus): array
    {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);

        // 1. Title Tag
        $titleNode = $xpath->query('//title')->item(0);
        $title = $titleNode ? trim($titleNode->textContent) : '';

        // 2. Primary Meta Tags
        $descNode = $xpath->query('//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="description"]/@content')->item(0);
        $description = $descNode ? trim($descNode->nodeValue) : '';

        $canonicalNode = $xpath->query('//link[@rel="canonical"]/@href')->item(0);
        $canonical = $canonicalNode ? trim($canonicalNode->nodeValue) : '';

        $robotsNode = $xpath->query('//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="robots"]/@content')->item(0);
        $robots = $robotsNode ? trim($robotsNode->nodeValue) : 'index, follow (Default)';

        $viewportNode = $xpath->query('//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="viewport"]/@content')->item(0);
        $viewport = $viewportNode ? trim($viewportNode->nodeValue) : '';

        $charsetNode = $xpath->query('//meta[@charset]/@charset | //meta[contains(@http-equiv, "Content-Type")]/@content')->item(0);
        $charset = $charsetNode ? trim($charsetNode->nodeValue) : 'UTF-8';

        $keywordsNode = $xpath->query('//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="keywords"]/@content')->item(0);
        $keywords = $keywordsNode ? trim($keywordsNode->nodeValue) : '';

        $authorNode = $xpath->query('//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="author"]/@content')->item(0);
        $author = $authorNode ? trim($authorNode->nodeValue) : '';

        $themeColorNode = $xpath->query('//meta[translate(@name, "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "abcdefghijklmnopqrstuvwxyz")="theme-color"]/@content')->item(0);
        $themeColor = $themeColorNode ? trim($themeColorNode->nodeValue) : '';

        $htmlTag = $xpath->query('//html/@lang')->item(0);
        $htmlLang = $htmlTag ? trim($htmlTag->nodeValue) : '';

        $faviconNode = $xpath->query('//link[contains(@rel, "icon")]/@href')->item(0);
        $favicon = $faviconNode ? trim($faviconNode->nodeValue) : '';

        // 3. Open Graph Tags
        $ogTags = [
            'og:title' => $this->getMetaContent($xpath, 'og:title', true),
            'og:description' => $this->getMetaContent($xpath, 'og:description', true),
            'og:url' => $this->getMetaContent($xpath, 'og:url', true),
            'og:site_name' => $this->getMetaContent($xpath, 'og:site_name', true),
            'og:type' => $this->getMetaContent($xpath, 'og:type', true),
            'og:image' => $this->getMetaContent($xpath, 'og:image', true),
            'og:image:alt' => $this->getMetaContent($xpath, 'og:image:alt', true),
            'og:locale' => $this->getMetaContent($xpath, 'og:locale', true),
            'fb:app_id' => $this->getMetaContent($xpath, 'fb:app_id', true),
        ];

        // 4. Twitter Card Tags
        $twitterTags = [
            'twitter:card' => $this->getMetaContent($xpath, 'twitter:card'),
            'twitter:title' => $this->getMetaContent($xpath, 'twitter:title'),
            'twitter:description' => $this->getMetaContent($xpath, 'twitter:description'),
            'twitter:image' => $this->getMetaContent($xpath, 'twitter:image'),
            'twitter:site' => $this->getMetaContent($xpath, 'twitter:site'),
            'twitter:creator' => $this->getMetaContent($xpath, 'twitter:creator'),
        ];

        // 5. Raw Meta List (all <meta> elements)
        $rawMetaNodes = $xpath->query('//meta');
        $allMetaTags = [];
        foreach ($rawMetaNodes as $node) {
            $name = $node->getAttribute('name') ?: ($node->getAttribute('property') ?: ($node->getAttribute('http-equiv') ?: ($node->getAttribute('charset') ? 'charset' : 'other')));
            $content = $node->getAttribute('content') ?: $node->getAttribute('charset');
            if ($name || $content) {
                $allMetaTags[] = [
                    'name' => $name,
                    'content' => $content,
                    'type' => $node->getAttribute('property') ? 'property' : ($node->getAttribute('http-equiv') ? 'http-equiv' : 'name'),
                ];
            }
        }

        // 6. Run SEO Health Diagnostics
        $audit = $this->runAudit($title, $description, $canonical, $robots, $viewport, $ogTags, $twitterTags, $sourceUrl);

        return [
            'score' => $audit['score'],
            'score_label' => $audit['score_label'],
            'issues' => $audit['issues'],
            'passed' => $audit['passed'],
            'primary' => [
                'title' => $title,
                'title_length' => mb_strlen($title),
                'description' => $description,
                'description_length' => mb_strlen($description),
                'canonical' => $canonical,
                'robots' => $robots,
                'viewport' => $viewport,
                'charset' => $charset,
                'keywords' => $keywords,
                'author' => $author,
                'theme_color' => $themeColor,
                'lang' => $htmlLang,
                'favicon' => $favicon,
            ],
            'open_graph' => $ogTags,
            'twitter' => $twitterTags,
            'all_tags' => $allMetaTags,
            'total_meta_count' => count($allMetaTags),
        ];
    }

    private function getMetaContent(DOMXPath $xpath, string $property, bool $isProperty = false): ?string
    {
        $attr = $isProperty ? 'property' : 'name';
        $node = $xpath->query("//meta[@{$attr}='{$property}' or translate(@name, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz')='{$property}' or translate(@property, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz')='{$property}']/@content")->item(0);
        return $node ? trim($node->nodeValue) : null;
    }

    private function runAudit(string $title, string $desc, string $canonical, string $robots, string $viewport, array $og, array $twitter, string $sourceUrl): array
    {
        $score = 100;
        $issues = [];
        $passed = [];

        // Title Tag Check
        $tLen = mb_strlen($title);
        if ($tLen === 0) {
            $score -= 30;
            $issues[] = [
                'type' => 'critical',
                'title' => 'Missing <title> Tag',
                'description' => 'The webpage does not have a <title> tag. Search engines require a descriptive title for indexing and SERP click-throughs.',
            ];
        } elseif ($tLen < 30) {
            $score -= 10;
            $issues[] = [
                'type' => 'warning',
                'title' => "Title Tag Too Short ({$tLen} characters)",
                'description' => 'Recommended SEO title length is 40–60 characters to maximize topical relevance and clickability.',
            ];
        } elseif ($tLen > 70) {
            $score -= 8;
            $issues[] = [
                'type' => 'warning',
                'title' => "Title Tag Exceeds 60 Characters ({$tLen} chars)",
                'description' => 'Google will likely truncate this title on search result pages. Keep it under 60 characters / 600px.',
            ];
        } else {
            $passed[] = [
                'title' => "Optimal Title Length ({$tLen} characters)",
                'description' => 'Title tag fits comfortably within Google search result pixel limits.',
            ];
        }

        // Meta Description Check
        $dLen = mb_strlen($desc);
        if ($dLen === 0) {
            $score -= 20;
            $issues[] = [
                'type' => 'critical',
                'title' => 'Missing Meta Description',
                'description' => 'No meta description tag found. Search engines may generate random snippets from page text.',
            ];
        } elseif ($dLen < 70) {
            $score -= 8;
            $issues[] = [
                'type' => 'warning',
                'title' => "Meta Description Too Short ({$dLen} chars)",
                'description' => 'Optimal description length is 120–160 characters to provide compelling context in SERP snippets.',
            ];
        } elseif ($dLen > 170) {
            $score -= 5;
            $issues[] = [
                'type' => 'warning',
                'title' => "Meta Description May Truncate ({$dLen} chars)",
                'description' => 'Descriptions longer than 160 characters are typically truncated on desktop and mobile SERPs.',
            ];
        } else {
            $passed[] = [
                'title' => "Optimal Meta Description ({$dLen} characters)",
                'description' => 'Description length is within ideal 120–160 character range.',
            ];
        }

        // Canonical Tag Check
        if (empty($canonical)) {
            $score -= 10;
            $issues[] = [
                'type' => 'warning',
                'title' => 'Missing Canonical Tag (<link rel="canonical">)',
                'description' => 'Specifying a canonical URL prevents duplicate content penalties and consolidates link authority.',
            ];
        } else {
            $passed[] = [
                'title' => 'Canonical Link Tag Found',
                'description' => 'Canonical URL is explicitly declared.',
            ];
        }

        // Viewport Tag Check
        if (empty($viewport)) {
            $score -= 15;
            $issues[] = [
                'type' => 'critical',
                'title' => 'Missing Mobile Viewport Tag',
                'description' => 'Without <meta name="viewport" content="width=device-width, initial-scale=1">, mobile browsers will render a desktop viewport, failing Google mobile-friendly criteria.',
            ];
        } else {
            $passed[] = [
                'title' => 'Mobile Viewport Configured',
                'description' => 'Page is configured for responsive mobile rendering.',
            ];
        }

        // Robots Check
        if (str_contains(strtolower($robots), 'noindex')) {
            $issues[] = [
                'type' => 'warning',
                'title' => 'Robots Meta Contains "noindex"',
                'description' => 'This page instructs search engine crawlers not to index it.',
            ];
        } else {
            $passed[] = [
                'title' => 'Indexable by Search Bots',
                'description' => 'Robots meta tag permits Google and Bing indexing.',
            ];
        }

        // Open Graph Image Check
        if (empty($og['og:image'])) {
            $score -= 10;
            $issues[] = [
                'type' => 'warning',
                'title' => 'Missing Open Graph Image (og:image)',
                'description' => 'Shares on Facebook, LinkedIn, and Discord will display without visual thumbnail cards.',
            ];
        } else {
            $passed[] = [
                'title' => 'Open Graph Image (og:image) Configured',
                'description' => 'Rich thumbnail configured for social link sharing.',
            ];
        }

        // Twitter Card Check
        if (empty($twitter['twitter:card'])) {
            $score -= 5;
            $issues[] = [
                'type' => 'info',
                'title' => 'Missing twitter:card Meta Tag',
                'description' => 'Adding twitter:card (e.g. summary_large_image) ensures optimal visual display on X (Twitter).',
            ];
        } else {
            $passed[] = [
                'title' => 'Twitter Card Meta Configured',
                'description' => "Twitter card is set to '{$twitter['twitter:card']}'.",
            ];
        }

        $score = max(0, min(100, $score));

        $scoreLabel = 'Excellent Meta Setup';
        if ($score < 60) {
            $scoreLabel = 'Critical Meta Issues';
        } elseif ($score < 85) {
            $scoreLabel = 'Good Setup (Room for Improvement)';
        }

        return [
            'score' => $score,
            'score_label' => $scoreLabel,
            'issues' => $issues,
            'passed' => $passed,
        ];
    }
}

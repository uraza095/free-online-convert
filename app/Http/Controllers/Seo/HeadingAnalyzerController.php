<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use DOMDocument;
use DOMXPath;

class HeadingAnalyzerController extends Controller
{
    /**
     * Analyze headings for a given URL or raw HTML input.
     */
    public function analyze(Request $request)
    {
        $request->validate([
            'url' => 'nullable|url|max:2048',
            'html' => 'nullable|string|max:5000000',
        ]);

        $url = $request->input('url');
        $rawHtml = $request->input('html');

        if (! $url && ! $rawHtml) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide either a valid webpage URL or raw HTML content.',
            ], 422);
        }

        $htmlContent = '';
        $sourceUrl = $url;

        if ($url) {
            try {
                $response = Http::timeout(12)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36 FreeOnlineConvertSEO/1.0',
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                        'Accept-Language' => 'en-US,en;q=0.9',
                    ])
                    ->get($url);

                if (! $response->successful()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Could not fetch URL. Server returned HTTP status ' . $response->status() . ' (' . $response->reason() . ').',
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
            $sourceUrl = 'Raw HTML Input';
        }

        if (empty(trim($htmlContent))) {
            return response()->json([
                'success' => false,
                'message' => 'The fetched or provided webpage content is empty.',
            ], 400);
        }

        // Parse HTML and extract headings
        $headingsData = $this->extractHeadings($htmlContent);

        return response()->json([
            'success' => true,
            'source' => $sourceUrl,
            'data' => $headingsData,
        ]);
    }

    /**
     * Extract and audit heading nodes from HTML string.
     */
    private function extractHeadings(string $html): array
    {
        libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        
        // Ensure UTF-8 decoding
        $encodedHtml = mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8');
        @$dom->loadHTML($encodedHtml, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $headingNodes = $xpath->query('//h1 | //h2 | //h3 | //h4 | //h5 | //h6');

        $headings = [];
        $counts = [
            'h1' => 0,
            'h2' => 0,
            'h3' => 0,
            'h4' => 0,
            'h5' => 0,
            'h6' => 0,
            'total' => 0,
        ];

        $markdownOutline = '';
        $textOccurrences = [];

        foreach ($headingNodes as $index => $node) {
            $tag = strtolower($node->nodeName);
            $level = (int) substr($tag, 1);
            $text = trim(preg_replace('/\s+/', ' ', $node->textContent));
            $charCount = mb_strlen($text);
            $wordCount = $text !== '' ? count(preg_split('/\s+/', $text)) : 0;
            $id = $node->getAttribute('id') ?: null;
            $class = $node->getAttribute('class') ?: null;

            if (isset($counts[$tag])) {
                $counts[$tag]++;
                $counts['total']++;
            }

            if ($text !== '') {
                $lowerText = mb_strtolower($text);
                $textOccurrences[$lowerText] = ($textOccurrences[$lowerText] ?? 0) + 1;
            }

            // Markdown indentation (# H1, ## H2, ### H3...)
            $mdPrefix = str_repeat('#', $level) . ' ';
            $markdownOutline .= $mdPrefix . ($text ?: '[Empty Heading]') . "\n";

            $headings[] = [
                'index' => $index + 1,
                'tag' => strtoupper($tag),
                'level' => $level,
                'text' => $text,
                'char_count' => $charCount,
                'word_count' => $wordCount,
                'id' => $id,
                'class' => $class,
            ];
        }

        // Auditing & SEO Analysis
        $audit = $this->runSeoAudit($headings, $counts, $textOccurrences);

        return [
            'counts' => $counts,
            'score' => $audit['score'],
            'score_label' => $audit['score_label'],
            'issues' => $audit['issues'],
            'passed' => $audit['passed'],
            'headings' => $headings,
            'markdown_outline' => trim($markdownOutline),
        ];
    }

    /**
     * Run SEO rules & calculate health score.
     */
    private function runSeoAudit(array $headings, array $counts, array $textOccurrences): array
    {
        $score = 100;
        $issues = [];
        $passed = [];

        // 1. Total Headings Check
        if ($counts['total'] === 0) {
            $score = 0;
            $issues[] = [
                'type' => 'critical',
                'title' => 'No Headings Found',
                'description' => 'The webpage does not contain any H1–H6 HTML heading tags. Search engines require structured headings to index topical hierarchy.',
            ];
            return [
                'score' => 0,
                'score_label' => 'Critical Issues',
                'issues' => $issues,
                'passed' => [],
            ];
        }

        // 2. H1 Tag Audit
        if ($counts['h1'] === 0) {
            $score -= 35;
            $issues[] = [
                'type' => 'critical',
                'title' => 'Missing H1 Tag',
                'description' => 'No <h1> tag was found on the page. Every indexable webpage must have exactly one prominent H1 representing the core subject.',
            ];
        } elseif ($counts['h1'] === 1) {
            $passed[] = [
                'title' => 'Single Primary H1 Tag Found',
                'description' => 'Your page has exactly one <h1> tag, satisfying primary search engine requirements.',
            ];
        } else {
            $score -= 15;
            $issues[] = [
                'type' => 'warning',
                'title' => "Multiple H1 Tags ({$counts['h1']} Found)",
                'description' => "We detected {$counts['h1']} separate <h1> elements. While modern browsers allow multiple H1s, best practice for SEO is to maintain one primary H1 for the page title.",
            ];
        }

        // 3. First Heading Should be H1
        if (! empty($headings) && $headings[0]['level'] !== 1) {
            $score -= 10;
            $issues[] = [
                'type' => 'warning',
                'title' => "Page Does Not Start With H1 (Starts with {$headings[0]['tag']})",
                'description' => "The first heading element in the document structure is an <{$headings[0]['tag']}> instead of an <h1>. It is recommended to place the main H1 before subheadings.",
            ];
        } else {
            $passed[] = [
                'title' => 'Top Heading Starts With H1',
                'description' => 'The heading hierarchy cleanly opens with an <h1> tag.',
            ];
        }

        // 4. Hierarchy Skipped Levels Check
        $skippedCount = 0;
        $prevLevel = 0;
        foreach ($headings as $h) {
            $currLevel = $h['level'];
            if ($prevLevel > 0 && $currLevel > ($prevLevel + 1)) {
                $skippedCount++;
            }
            $prevLevel = $currLevel;
        }

        if ($skippedCount > 0) {
            $score -= min(20, $skippedCount * 8);
            $issues[] = [
                'type' => 'warning',
                'title' => "Skipped Heading Levels ({$skippedCount} instances)",
                'description' => "The document skips levels in the hierarchy (e.g. jumping directly from H1 to H3 without an intervening H2). This breaks logical accessibility outline.",
            ];
        } else {
            $passed[] = [
                'title' => 'Logical Sequential Heading Hierarchy',
                'description' => 'No skipped heading levels detected (e.g. H1 → H2 → H3 structure is clean).',
            ];
        }

        // 5. Empty Headings Check
        $emptyCount = 0;
        foreach ($headings as $h) {
            if ($h['char_count'] === 0) {
                $emptyCount++;
            }
        }
        if ($emptyCount > 0) {
            $score -= min(15, $emptyCount * 5);
            $issues[] = [
                'type' => 'warning',
                'title' => "Empty Heading Tags ({$emptyCount} found)",
                'description' => "Found {$emptyCount} heading tag(s) with no visible text content. Empty headings harm accessibility for screen readers.",
            ];
        } else {
            $passed[] = [
                'title' => 'No Empty Heading Tags',
                'description' => 'All headings contain descriptive text content.',
            ];
        }

        // 6. Duplicate Heading Text Check
        $duplicateTexts = array_filter($textOccurrences, fn($count) => $count > 1);
        if (count($duplicateTexts) > 0) {
            $dupeNames = array_keys($duplicateTexts);
            $score -= 5;
            $issues[] = [
                'type' => 'info',
                'title' => 'Duplicate Heading Text Found',
                'description' => 'The following heading text appears multiple times: "' . implode('", "', array_slice($dupeNames, 0, 3)) . '"' . (count($dupeNames) > 3 ? ' and more.' : '.'),
            ];
        }

        // 7. Subheading Structure Check (H2 presence)
        if ($counts['h2'] === 0 && $counts['total'] > 1) {
            $score -= 10;
            $issues[] = [
                'type' => 'info',
                'title' => 'No H2 Subheadings Found',
                'description' => 'The document lacks <h2> subheadings. Breaking your content down into H2 sections helps search engines parse distinct topics.',
            ];
        } elseif ($counts['h2'] > 0) {
            $passed[] = [
                'title' => "{$counts['h2']} H2 Section Headings Found",
                'description' => 'Good sub-section breakdown using H2 tags.',
            ];
        }

        $score = max(0, min(100, $score));

        $scoreLabel = 'Excellent Structure';
        if ($score < 60) {
            $scoreLabel = 'Needs Improvement';
        } elseif ($score < 85) {
            $scoreLabel = 'Good Structure';
        }

        return [
            'score' => $score,
            'score_label' => $scoreLabel,
            'issues' => $issues,
            'passed' => $passed,
        ];
    }
}

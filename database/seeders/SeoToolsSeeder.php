<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Platform;
use App\Models\Tool;

class SeoToolsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seo = Platform::updateOrCreate(
            ['key' => 'seo'],
            [
                'label' => 'SEO Tools',
                'description' => 'Comprehensive SEO analysis, optimization, meta tags, and auditing tools to grow your search visibility and rankings.',
                'sort_order' => 10,
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'serp-preview'],
            [
                'platform_id' => $seo->id,
                'label' => 'SERP Preview & Google Snippet Simulator',
                'description' => 'Preview how your webpage title, description, and URL appear in Google Search desktop and mobile results.',
                'is_active' => true,
                'sort_order' => 1
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'schema-generator'],
            [
                'platform_id' => $seo->id,
                'label' => 'Schema.org JSON-LD Generator',
                'description' => 'Generate valid Google-compliant JSON-LD structured data for FAQ, Article, Product, LocalBusiness, Breadcrumbs, HowTo, and Recipe schemas.',
                'is_active' => true,
                'sort_order' => 2
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'url-slug-generator'],
            [
                'platform_id' => $seo->id,
                'label' => 'URL Slug Generator',
                'description' => 'Create clean, readable, SEO-friendly URL slugs and permalinks from any article title or headline.',
                'is_active' => true,
                'sort_order' => 3
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'word-counter'],
            [
                'platform_id' => $seo->id,
                'label' => 'Word Counter',
                'description' => 'Count words, characters, sentences, paragraphs, estimated reading time, speaking time, and keyword density in real time.',
                'is_active' => true,
                'sort_order' => 4
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'robots-generator'],
            [
                'platform_id' => $seo->id,
                'label' => 'Robots.txt & Sitemap Generator',
                'description' => 'Generate a clean, valid robots.txt file with custom user-agents, allow/disallow directives, crawl delays, AI bot blocks, and XML sitemaps.',
                'is_active' => true,
                'sort_order' => 5
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'heading-analyzer'],
            [
                'platform_id' => $seo->id,
                'label' => 'Heading Analyzer & SEO Heading Structure Checker',
                'description' => 'Analyze website heading hierarchy, extract H1-H6 tags, audit skipped levels, check empty tags, and export structured Markdown outlines.',
                'is_active' => true,
                'sort_order' => 6
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'page-speed-insights'],
            [
                'platform_id' => $seo->id,
                'label' => 'Page Speed Insights & Core Web Vitals Analyzer',
                'description' => 'Estimate page load metrics, audit Core Web Vitals (LCP, INP, CLS, TTFB), inspect transfer size breakdowns, and discover speed optimization opportunities.',
                'is_active' => true,
                'sort_order' => 7
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'open-graph-generator'],
            [
                'platform_id' => $seo->id,
                'label' => 'Open Graph & Social Card Generator',
                'description' => 'Generate and preview Open Graph and Twitter Card meta tags for Facebook, LinkedIn, Twitter/X, and Discord with live real-time previews.',
                'is_active' => true,
                'sort_order' => 8
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'sitemap-generator'],
            [
                'platform_id' => $seo->id,
                'label' => 'XML Sitemap Generator',
                'description' => 'Build valid XML sitemaps compliant with Google Search Console from live website crawls or custom URL lists with priority, change frequency, and last-modified dates.',
                'is_active' => true,
                'sort_order' => 9
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'meta-tag-extractor'],
            [
                'platform_id' => $seo->id,
                'label' => 'Meta Tag Extractor & Social Graph Inspector',
                'description' => 'Extract, audit, and preview HTML meta tags, Open Graph properties, Twitter cards, robots directives, and canonical links from any live URL or raw HTML.',
                'is_active' => true,
                'sort_order' => 10
            ]
        );
    }
}

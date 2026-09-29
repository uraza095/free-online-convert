<?php

namespace Tests\Feature;

use Tests\TestCase;

class InstagramCaptionAnalyzerTest extends TestCase
{
    public function test_instagram_caption_analyzer_renders_with_seo_metadata_sample_table_faqs_and_cross_links(): void
    {
        $response = $this->get('/instagram-caption-analyzer');

        $response->assertStatus(200);

        // Verify Title and Meta
        $response->assertSee('<title>Instagram Caption Analyzer (Free) - Boost Reach &amp; Hook CTR</title>', false);
        $response->assertSee('name="description" content="Analyze Instagram captions for viral hook power, 125-char feed cutoff preview, search SEO keywords, and engagement score. 100% free with instant feedback."', false);
        $response->assertSee('Last Updated: September 2026', false);

        // Verify Sample Caption Analysis Section
        $response->assertSee('Sample Caption Analysis &amp; High-Retention Anatomy', false);
        $response->assertSee('Weak / Unoptimized Caption');
        $response->assertSee('High-Performing SEO Caption');

        // Verify Benchmark Table
        $response->assertSee('Benchmark Comparison: Standard vs. Algorithm-Optimized Captions');
        $response->assertSee('Feed Fold CTR (Tap "...more")', false);
        $response->assertSee('+362% Tap Rate');
        $response->assertSee('+260% Dwell Time');
        $response->assertSee('+425% Saves');

        // Verify 5 FAQs
        $response->assertSee('Frequently Asked Questions (FAQ)');
        $response->assertSee('1. Why does the first 125 characters of an Instagram caption matter so much?');
        $response->assertSee('2. How does Instagram SEO index caption keywords in Explore and Search?');
        $response->assertSee('3. What is the ideal caption length for maximum Instagram engagement?');
        $response->assertSee('4. How many hashtags should I include in my caption for best reach?');
        $response->assertSee('5. Does adding line breaks and emojis increase caption readability and saves?');

        // Verify JSON-LD Schema
        $response->assertSee('"@type": "FAQPage"', false);
        $response->assertSee('"@type": "SoftwareApplication"', false);

        // Verify Related Tools Links
        $response->assertSee('href="/instagram"', false);
        $response->assertSee('href="/instagram-hashtag-extractor"', false);
        $response->assertSee('href="/instagram-reel-script-generator"', false);
        $response->assertSee('href="/instagram-caption-generator"', false);
    }

    public function test_instagram_hub_and_siblings_cross_link_to_caption_analyzer(): void
    {
        // Instagram Hub
        $hubRes = $this->get('/instagram');
        $hubRes->assertStatus(200);
        $hubRes->assertSee('href="/instagram-caption-analyzer"', false);
        $hubRes->assertSee('Instagram Caption Analyzer</a>', false);

        // Hashtag Extractor
        $tagRes = $this->get('/instagram-hashtag-extractor');
        $tagRes->assertStatus(200);
        $tagRes->assertSee('href="/instagram-caption-analyzer"', false);

        // Reel Script Generator
        $reelRes = $this->get('/instagram-reel-script-generator');
        $reelRes->assertStatus(200);
        $reelRes->assertSee('href="/instagram-caption-analyzer"', false);
    }
}

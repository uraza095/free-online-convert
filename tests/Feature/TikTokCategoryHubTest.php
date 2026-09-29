<?php

namespace Tests\Feature;

use Tests\TestCase;

class TikTokCategoryHubTest extends TestCase
{
    public function test_tiktok_category_hub_renders_with_seo_metadata_intro_and_ordered_tools(): void
    {
        $response = $this->get('/tiktok');

        $response->assertStatus(200);

        // Verify Title and Meta Description
        $response->assertSee('<title>Free TikTok Tools - Coin, Gift &amp; Ads Cost Calculators</title>', false);
        $response->assertSee('name="description" content="Explore 35+ free TikTok tools: TikTok coin calculator, live gift converter, ads cost estimator, viral score checker, scripts, and username generators."', false);

        // Verify 100-150 word Intro section with key tools linked
        $response->assertSee('All-in-One Free TikTok Tools for Creators, Marketers &amp; Brands', false);
        $response->assertSee('href="/tiktok-coin-calculator"', false);
        $response->assertSee('TikTok Coin Calculator</a>', false);
        $response->assertSee('href="/tiktok-gift-calculator"', false);
        $response->assertSee('href="/tiktok-ads-cost-calculator"', false);
        $response->assertSee('href="/tiktok-viral-score-calculator"', false);

        // Verify tool cards render with descriptive anchors
        $response->assertSee('Use TikTok Coin Calculator');
        $response->assertSee('Calculate TikTok coin prices in USD, evaluate coin bundles, and discover desktop recharge discounts.');

        // Verify tiktok-coin-calculator is the first card rendered in analytics-calculators subcategory
        $content = $response->getContent();
        $coinCalcPos = strpos($content, 'href="/tiktok-coin-calculator"');
        $giftCalcPos = strpos($content, 'href="/tiktok-gift-calculator"');
        $this->assertNotFalse($coinCalcPos);
        $this->assertNotFalse($giftCalcPos);
        $this->assertLessThan($giftCalcPos, $coinCalcPos, 'TikTok Coin Calculator should appear before TikTok Gift Calculator');
    }

    public function test_tiktok_coin_calculator_renders_with_table_guide_faqs_and_cross_links(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->get('/tiktok-coin-calculator');

        $response->assertStatus(200);

        // Verify Title and Meta
        $response->assertSee('TikTok Coin Calculator');
        $response->assertSee('Last Updated: September 2026', false);

        // Verify Coins-to-USD Reference Table
        $response->assertSee('TikTok Coins to USD Reference &amp; Pricing Table (2026)', false);
        $response->assertSee('70 Coins');
        $response->assertSee('35,000 Coins');
        $response->assertSee('$370.00');
        $response->assertSee('$525.00');

        // Verify In-Depth Guide: Coin Purchase Price vs Creator Payout
        $response->assertSee('Coin Purchase Price vs. Creator Payout Explained', false);
        $response->assertSee('Buying Coins on Desktop Web');
        $response->assertSee('Buying Coins In-App (iOS / Android)');
        $response->assertSee('The Conversion: Coins &rarr; Diamonds &rarr; Cash', false);

        // Verify 5-Question FAQ
        $response->assertSee('Frequently Asked Questions (FAQ)');
        $response->assertSee('1. How much is 1 TikTok Coin worth in US Dollars (USD)?');
        $response->assertSee('2. How much money do creators get when you send gifts or coins?');
        $response->assertSee('3. Why are TikTok Coins cheaper to buy on desktop than the mobile app?');
        $response->assertSee('4. How do TikTok creators withdraw Diamond earnings to real cash?');
        $response->assertSee('5. Can you refund or convert unused TikTok Coins back into cash?');

        // Verify Schema Markup
        $response->assertSee('"@type": "FAQPage"', false);
        $response->assertSee('"@type": "SoftwareApplication"', false);

        // Verify Internal Cross-links to other tools
        $response->assertSee('href="/tiktok-gift-calculator"', false);
        $response->assertSee('href="/tiktok-ads-cost-calculator"', false);
        $response->assertSee('href="/tiktok-viral-score-calculator"', false);
        $response->assertSee('href="/tiktok"', false);
    }

    public function test_related_tiktok_tools_link_to_tiktok_coin_calculator(): void
    {
        // Check gift calculator has link to coin calculator
        $giftRes = $this->get('/tiktok-gift-calculator');
        $giftRes->assertStatus(200);
        $giftRes->assertSee('href="/tiktok-coin-calculator"', false);

        // Check ads cost calculator has link to coin calculator
        $adsRes = $this->get('/tiktok-ads-cost-calculator');
        $adsRes->assertStatus(200);
        $adsRes->assertSee('href="/tiktok-coin-calculator"', false);

        // Check viral score calculator has link to coin calculator
        $viralRes = $this->get('/tiktok-viral-score-calculator');
        $viralRes->assertStatus(200);
        $viralRes->assertSee('href="/tiktok-coin-calculator"', false);
    }
}

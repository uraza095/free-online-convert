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
}

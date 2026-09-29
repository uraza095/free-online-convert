<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TwitterMoneyCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_x_twitter_money_calculator_renders_with_rules_table_faqs_and_cross_links(): void
    {
        $this->seed();

        $response = $this->get('/twitter-money-calculator');

        $response->assertStatus(200);

        // SEO Title & Description
        $response->assertSee('X (Twitter) Money Calculator - Creator Ads Revenue &amp; Payout Forecaster', false);
        $response->assertSee('Calculate your estimated X (Twitter) creator payout across Ads Revenue Sharing', false);

        // Main H1 & Badges
        $response->assertSee('X (Twitter) Money Calculator', false);
        $response->assertSee('Official 2026 X Monetization Standards', false);
        $response->assertSee('Updated September 2026', false);

        // Monetization Rules & Eligibility
        $response->assertSee('How X (Twitter) Creator Monetization Works', false);
        $response->assertSee('2026 Official Eligibility &amp; Payout Rules', false);
        $response->assertSee('Active X Premium Subscription', false);
        $response->assertSee('500 Organic Followers', false);
        $response->assertSee('5 Million Cumulative Verified Impressions in 3 Months', false);
        $response->assertSee('Stripe Express Account', false);
        $response->assertSee('$10.00 USD', false);

        // Reference Table
        $response->assertSee('X Earnings Reference Table (Impressions vs Monthly Payout)', false);
        $response->assertSee('5,000,000 Views (Eligible)', false);
        $response->assertSee('50,000,000 Views', false);
        $response->assertSee('BRL', false);

        // Guide Callout
        $response->assertSee('Read the Complete X Monetization Guide', false);
        $response->assertSee('href="/blog/x-monetization-guide"', false);

        // 6 FAQs
        $response->assertSee('How does the X (Twitter) Ads Revenue Sharing program work in 2026?', false);
        $response->assertSee('What are the exact eligibility requirements to start getting paid by X?', false);
        $response->assertSee('How much does X pay per 1,000 or 1,000,000 impressions (RPM/CPM)?', false);
        $response->assertSee('Why do only impressions from verified (X Premium) accounts count towards monetization?', false);
        $response->assertSee('When and how does X distribute creator payouts?', false);
        $response->assertSee('Can creators outside the United States monetize on X (e.g. Brazil, UK, Europe, Latin America)?', false);

        // Schema.org Structured Data
        $response->assertSee('SoftwareApplication', false);
        $response->assertSee('FAQPage', false);

        // Cross-links
        $response->assertSee('href="/twitter-creator-earnings-calculator"', false);
        $response->assertSee('href="/twitter-engagement-rate-calculator"', false);
        $response->assertSee('href="/twitter-impressions-calculator"', false);
        $response->assertSee('href="/twitter-ads-cost-calculator"', false);
    }

    public function test_x_money_calculator_alias_and_hub_link_correctly(): void
    {
        $this->seed();

        $aliasResponse = $this->get('/x-money-calculator');
        $aliasResponse->assertStatus(200);
        $aliasResponse->assertSee('X (Twitter) Money Calculator', false);

        $hubResponse = $this->get('/twitter');
        $hubResponse->assertStatus(200);
        $hubResponse->assertSee('href="/twitter-money-calculator"', false);
        $hubResponse->assertSee('X (Twitter) Money Calculator', false);
    }
}

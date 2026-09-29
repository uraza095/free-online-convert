@extends('layouts.app', [
    'title' => 'TikTok Coin Calculator (2026) - Coins to USD & Live Recharge Rates',
    'meta_description' => 'Calculate TikTok Coins to USD and 7+ currencies. Compare desktop web recharge discounts vs mobile in-app pricing, diamond payouts, and creator earnings.',
    'platforms' => $platforms
])

@section('content')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'SoftwareApplication',
      '@id' => 'https://free-online-convert.com/tiktok-coin-calculator#software',
      'name' => 'TikTok Coin Calculator',
      'url' => 'https://free-online-convert.com/tiktok-coin-calculator',
      'applicationCategory' => 'UtilitiesApplication',
      'operatingSystem' => 'All',
      'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
      ],
      'description' => 'Calculate TikTok Coins to USD and major world currencies, compare web vs app store recharge savings, and estimate creator diamond payout cash values.',
    ],
    [
      '@type' => 'BreadcrumbList',
      '@id' => 'https://free-online-convert.com/tiktok-coin-calculator#breadcrumb',
      'itemListElement' => [
        [
          '@type' => 'ListItem',
          'position' => 1,
          'name' => 'Home',
          'item' => 'https://free-online-convert.com',
        ],
        [
          '@type' => 'ListItem',
          'position' => 2,
          'name' => 'TikTok Tools',
          'item' => 'https://free-online-convert.com/tiktok',
        ],
        [
          '@type' => 'ListItem',
          'position' => 3,
          'name' => 'TikTok Coin Calculator',
          'item' => 'https://free-online-convert.com/tiktok-coin-calculator',
        ],
      ],
    ],
    [
      '@type' => 'FAQPage',
      '@id' => 'https://free-online-convert.com/tiktok-coin-calculator#faq',
      'mainEntity' => [
        [
          '@type' => 'Question',
          'name' => 'How much is 1 TikTok Coin worth in US Dollars (USD)?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'When purchased directly on desktop web (tiktok.com/coin), 1 TikTok Coin costs approximately $0.0105 USD (about 1.05 cents). When purchased in the mobile app via Apple App Store or Google Play Store, 1 coin costs approximately $0.0150 USD (about 1.5 cents) due to platform commission fees.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How much money do TikTok creators actually get from coins and gifts?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'When a viewer sends a gift during a TikTok Live stream, TikTok converts the coins into Diamonds for the creator at a 2:1 ratio (100 coins = 50 diamonds). TikTok values each Diamond at exactly $0.005 USD (half a cent). This results in an approximate 50% revenue split between TikTok and the creator.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Why are TikTok Coins cheaper to buy on desktop browser than the mobile app?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Apple (iOS App Store) and Google (Google Play) charge app developers a mandatory 30% commission on all in-app digital purchases. Buying coins through a desktop browser at tiktok.com/coin bypasses mobile app stores, allowing TikTok to pass the 25% to 31% savings directly to the user.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How do TikTok creators convert Diamonds into cash and withdraw?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Creators can withdraw their Diamond earnings directly to PayPal, Venmo, or direct bank transfer once they meet the minimum withdrawal threshold (typically $10.00 USD, or 2,000 Diamonds). Withdrawals can take 1 to 5 business days depending on the selected payout method.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Can viewers refund or cash out unused TikTok Coins?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'No. All TikTok coin purchases made by viewers are non-refundable and cannot be exchanged back into real fiat currency or transferred between different user accounts. Only creators who receive live gifts as Diamonds can cash out to real money.',
          ],
        ],
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

<style>
    .ccWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ccHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ccBadgeRow {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .ccBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234,179,8,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #ca8a04;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
    }
    .ccUpdateBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        border: 1px solid #e2e8f0;
    }
    .ccTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ccSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.6;
    }
    .ccCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }
    
    /* Packages Grid */
    .ccPkgTitle {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .ccPkgGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .ccPkgGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ccPkgCard {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ccPkgCard:hover {
        border-color: #eab308;
        background: #fefce8;
        transform: translateY(-2px);
    }
    .ccPkgCoins {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .ccPkgPrice {
        font-size: 12px;
        color: #ca8a04;
        font-weight: 700;
    }

    .ccFormGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 700px) {
        .ccFormGrid { grid-template-columns: 1fr; }
    }
    .ccGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ccLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .ccInput, .ccSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .ccInput:focus, .ccSelect:focus {
        border-color: #eab308;
        box-shadow: 0 0 0 3px rgba(234,179,8,0.15);
    }

    .ccBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #eab308 0%, #ca8a04 50%, #0f172a 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .ccBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(234,179,8,0.25);
    }

    /* Output Section */
    .ccResultSection {
        margin-top: 24px;
        display: block;
    }
    .ccSavingsBanner {
        background: linear-gradient(135deg, #022c22 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ccSavingsBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .ccBannerItem {
        padding: 14px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .ccBannerLabel {
        font-size: 11px;
        font-weight: 700;
        color: #6ee7b7;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .ccBannerValue {
        font-size: 26px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .ccBannerSub {
        font-size: 11.5px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .ccStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ccStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ccStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .ccStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .ccStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .ccStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    /* Reference Table */
    .ccTableWrap {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin: 20px 0;
    }
    .ccRefTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
        background: #ffffff;
    }
    .ccRefTable th {
        background: #0f172a;
        color: #ffffff;
        padding: 12px 16px;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .ccRefTable td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }
    .ccRefTable tr:nth-child(even) {
        background: #f8fafc;
    }
    .ccRefTable tr:hover {
        background: #fefce8;
    }
    .ccSaveTag {
        display: inline-block;
        padding: 3px 8px;
        background: #dcfce7;
        color: #15803d;
        font-weight: 700;
        border-radius: 6px;
        font-size: 11.5px;
    }

    /* Content Guides & FAQs */
    .ccContentBlock {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 32px 28px;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
    }
    .ccContentBlock h2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ccContentBlock h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin: 22px 0 10px;
    }
    .ccContentBlock p {
        font-size: 14.5px;
        color: #334155;
        line-height: 1.75;
        margin: 0 0 14px;
    }
    .ccContentBlock ul {
        margin: 0 0 16px;
        padding-left: 22px;
        font-size: 14px;
        color: #334155;
        line-height: 1.75;
    }

    /* Comparison Split Boxes */
    .ccCompGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin: 20px 0;
    }
    @media(max-width: 700px) {
        .ccCompGrid { grid-template-columns: 1fr; }
    }
    .ccCompCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        background: #f8fafc;
    }
    .ccCompCard.web {
        border-color: #86efac;
        background: #f0fdf4;
    }
    .ccCompCard.app {
        border-color: #fecaca;
        background: #fef2f2;
    }
    .ccCompHeader {
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ccCompCard.web .ccCompHeader { color: #15803d; }
    .ccCompCard.app .ccCompHeader { color: #b91c1c; }

    /* FAQ Accordion */
    .ccFaqItem {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 12px;
        background: #ffffff;
        overflow: hidden;
    }
    .ccFaqQuestion {
        padding: 16px 20px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        user-select: none;
    }
    .ccFaqQuestion:hover {
        background: #f1f5f9;
    }
    .ccFaqAnswer {
        padding: 18px 20px;
        font-size: 14px;
        color: #334155;
        line-height: 1.75;
        border-top: 1px solid #f1f5f9;
    }

    /* Related Tools Grid */
    .ccToolsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-top: 16px;
    }
    @media(max-width: 768px) {
        .ccToolsGrid { grid-template-columns: 1fr; }
    }
    .ccToolCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        text-decoration: none;
        transition: all 0.15s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ccToolCard:hover {
        border-color: #ca8a04;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
    }
    .ccToolTop {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }
    .ccToolIcon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #fefce8;
        color: #ca8a04;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    .ccToolTitle {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .ccToolDesc {
        font-size: 12.5px;
        color: #64748b;
        margin: 0 0 12px;
        line-height: 1.5;
    }
    .ccToolAction {
        font-size: 12px;
        font-weight: 700;
        color: #ca8a04;
        display: flex;
        align-items: center;
        gap: 5px;
    }
</style>

<div class="ccWrap">
    <div class="ccHeader">
        <div class="ccBadgeRow">
            <div class="ccBadge"><i class="fas fa-coins"></i> TikTok Live &amp; Creator Rates</div>
            <div class="ccUpdateBadge"><i class="fas fa-calendar-check" style="color: #10b981;"></i> Last Updated: September 2026 &bull; Verified Rates</div>
        </div>
        <h1 class="ccTitle">TikTok Coin Calculator</h1>
        <p class="ccSub">Calculate the real-world USD price of TikTok Coins, compare Desktop Web vs Mobile in-app store pricing to save up to 31%, and calculate Diamond creator payouts accurately.</p>
    </div>

    <!-- Main Interactive Calculator Card -->
    <div class="ccCard">
        <div class="ccPkgTitle"><i class="fas fa-bolt" style="color: #eab308;"></i> Select Standard TikTok Coin Recharge Bundles</div>
        <div class="ccPkgGrid">
            <div class="ccPkgCard" data-coins="70">
                <div class="ccPkgCoins">70 Coins</div>
                <div class="ccPkgPrice">~$0.74 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="350">
                <div class="ccPkgCoins">350 Coins</div>
                <div class="ccPkgPrice">~$3.70 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="700">
                <div class="ccPkgCoins">700 Coins</div>
                <div class="ccPkgPrice">~$7.40 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="1400">
                <div class="ccPkgCoins">1,400 Coins</div>
                <div class="ccPkgPrice">~$14.80 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="3500">
                <div class="ccPkgCoins">3,500 Coins</div>
                <div class="ccPkgPrice">~$37.00 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="7000">
                <div class="ccPkgCoins">7,000 Coins</div>
                <div class="ccPkgPrice">~$74.00 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="17500">
                <div class="ccPkgCoins">17,500 Coins</div>
                <div class="ccPkgPrice">~$185.00 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="35000">
                <div class="ccPkgCoins">35,000 Coins</div>
                <div class="ccPkgPrice">~$370.00 Web</div>
            </div>
        </div>

        <div class="ccFormGrid">
            <div class="ccGroup">
                <label class="ccLabel">
                    <span><i class="fas fa-coins" style="color: #eab308;"></i> Enter Custom TikTok Coins</span>
                </label>
                <input type="number" id="ccCoins" class="ccInput" placeholder="e.g. 7000" value="7000" min="1">
            </div>

            <div class="ccGroup">
                <label class="ccLabel">
                    <span><i class="fas fa-money-bill-transfer"></i> Convert To Currency</span>
                </label>
                <select id="ccCurrency" class="ccSelect">
                    <option value="USD" selected>USD ($) - US Dollar</option>
                    <option value="EUR">EUR (€) - Euro</option>
                    <option value="GBP">GBP (£) - British Pound</option>
                    <option value="CAD">CAD ($) - Canadian Dollar</option>
                    <option value="AUD">AUD ($) - Australian Dollar</option>
                    <option value="INR">INR (₹) - Indian Rupee</option>
                    <option value="PHP">PHP (₱) - Philippine Peso</option>
                </select>
            </div>
        </div>

        <button id="ccCalcBtn" class="ccBtn">
            <i class="fas fa-calculator"></i> Calculate TikTok Coin Prices &amp; Savings
        </button>

        <div id="ccResultSection" class="ccResultSection">
            <div class="ccSavingsBanner">
                <div class="ccBannerItem">
                    <div class="ccBannerLabel">Desktop Web Price (Direct)</div>
                    <div id="ccWebPrice" class="ccBannerValue">$74.00</div>
                    <div class="ccBannerSub">Direct tiktok.com/coin rate</div>
                </div>

                <div class="ccBannerItem">
                    <div class="ccBannerLabel">In-App Mobile Price</div>
                    <div id="ccAppPrice" class="ccBannerValue">$105.00</div>
                    <div class="ccBannerSub">Includes 30% App Store fees</div>
                </div>

                <div class="ccBannerItem">
                    <div class="ccBannerLabel">You Save On Web</div>
                    <div id="ccSavings" class="ccBannerValue">$31.00 (30%)</div>
                    <div class="ccBannerSub">Instant savings buying direct</div>
                </div>
            </div>

            <div class="ccStatsGrid">
                <div class="ccStatCard">
                    <div class="ccStatTitle">Single Coin Rate</div>
                    <div id="ccPerCoin" class="ccStatVal">$0.0105</div>
                    <div class="ccStatDesc">Direct web price/coin</div>
                </div>

                <div class="ccStatCard">
                    <div class="ccStatTitle">Equivalent Diamonds</div>
                    <div id="ccDiamonds" class="ccStatVal">3,500</div>
                    <div class="ccStatDesc">2 Coins = 1 Diamond</div>
                </div>

                <div class="ccStatCard">
                    <div class="ccStatTitle">Creator Cash Value</div>
                    <div id="ccCreatorVal" class="ccStatVal">$17.50</div>
                    <div class="ccStatDesc">Diamonds converted ($0.005)</div>
                </div>

                <div class="ccStatCard">
                    <div class="ccStatTitle">Platform Share</div>
                    <div class="ccStatVal">~50%</div>
                    <div class="ccStatDesc">Retained by TikTok</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 1: Coins to USD Reference Table -->
    <div class="ccContentBlock">
        <h2><i class="fas fa-table" style="color: #ca8a04;"></i> TikTok Coins to USD Reference &amp; Pricing Table (2026)</h2>
        <p>Use this reference table to compare standard TikTok coin bundle packages, direct browser recharge rates, mobile app store charges, and net creator earnings after diamond conversion:</p>
        
        <div class="ccTableWrap">
            <table class="ccRefTable">
                <thead>
                    <tr>
                        <th>TikTok Coins</th>
                        <th>Web Recharge (USD)</th>
                        <th>In-App Mobile (USD)</th>
                        <th>Web Savings</th>
                        <th>Creator Diamonds</th>
                        <th>Creator Payout (USD)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>70 Coins</strong></td>
                        <td>$0.74</td>
                        <td>$1.05</td>
                        <td><span class="ccSaveTag">$0.31 (30%)</span></td>
                        <td>35 Diamonds</td>
                        <td>$0.18</td>
                    </tr>
                    <tr>
                        <td><strong>350 Coins</strong></td>
                        <td>$3.70</td>
                        <td>$5.25</td>
                        <td><span class="ccSaveTag">$1.55 (30%)</span></td>
                        <td>175 Diamonds</td>
                        <td>$0.88</td>
                    </tr>
                    <tr>
                        <td><strong>700 Coins</strong></td>
                        <td>$7.40</td>
                        <td>$10.50</td>
                        <td><span class="ccSaveTag">$3.10 (30%)</span></td>
                        <td>350 Diamonds</td>
                        <td>$1.75</td>
                    </tr>
                    <tr>
                        <td><strong>1,400 Coins</strong></td>
                        <td>$14.80</td>
                        <td>$21.00</td>
                        <td><span class="ccSaveTag">$6.20 (30%)</span></td>
                        <td>700 Diamonds</td>
                        <td>$3.50</td>
                    </tr>
                    <tr>
                        <td><strong>3,500 Coins</strong></td>
                        <td>$37.00</td>
                        <td>$52.50</td>
                        <td><span class="ccSaveTag">$15.50 (30%)</span></td>
                        <td>1,750 Diamonds</td>
                        <td>$8.75</td>
                    </tr>
                    <tr>
                        <td><strong>7,000 Coins</strong></td>
                        <td>$74.00</td>
                        <td>$105.00</td>
                        <td><span class="ccSaveTag">$31.00 (30%)</span></td>
                        <td>3,500 Diamonds</td>
                        <td>$17.50</td>
                    </tr>
                    <tr>
                        <td><strong>17,500 Coins</strong></td>
                        <td>$185.00</td>
                        <td>$262.50</td>
                        <td><span class="ccSaveTag">$77.50 (30%)</span></td>
                        <td>8,750 Diamonds</td>
                        <td>$43.75</td>
                    </tr>
                    <tr>
                        <td><strong>35,000 Coins</strong></td>
                        <td>$370.00</td>
                        <td>$525.00</td>
                        <td><span class="ccSaveTag">$155.00 (30%)</span></td>
                        <td>17,500 Diamonds</td>
                        <td>$87.50</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p style="font-size: 13px; color: #64748b; margin-top: 8px;">
            <i class="fas fa-info-circle"></i> <em>Note: Currency conversions fluctuate according to regional tax structures and exchange rates. Calculations reflect standard US baseline tiers.</em>
        </p>
    </div>

    <!-- Section 2: Coin Purchase Price vs Creator Payout Explained -->
    <div class="ccContentBlock">
        <h2><i class="fas fa-scale-balanced" style="color: #2563eb;"></i> Coin Purchase Price vs. Creator Payout Explained</h2>
        <p>Understanding the exact financial flow of TikTok Coins is critical for both gifters and live stream creators. There is a common misconception that creators receive 100% of the money spent on gifts. Here is how the TikTok economy actually works:</p>

        <div class="ccCompGrid">
            <div class="ccCompCard web">
                <div class="ccCompHeader">
                    <i class="fas fa-desktop"></i> Buying Coins on Desktop Web
                </div>
                <p style="margin-bottom: 8px; font-size: 13.5px;">Purchased directly via <code>tiktok.com/coin</code>:</p>
                <ul style="margin: 0; padding-left: 18px; font-size: 13px;">
                    <li><strong>Cost per coin:</strong> ~$0.0105 USD</li>
                    <li><strong>App Store markup:</strong> 0% (Bypasses Google &amp; Apple)</li>
                    <li><strong>Custom quantities:</strong> Any coin count supported</li>
                    <li><strong>Best for:</strong> Viewers wanting maximum gift value</li>
                </ul>
            </div>

            <div class="ccCompCard app">
                <div class="ccCompHeader">
                    <i class="fas fa-mobile-screen-button"></i> Buying Coins In-App (iOS / Android)
                </div>
                <p style="margin-bottom: 8px; font-size: 13.5px;">Purchased inside the TikTok mobile app:</p>
                <ul style="margin: 0; padding-left: 18px; font-size: 13px;">
                    <li><strong>Cost per coin:</strong> ~$0.0150 USD</li>
                    <li><strong>App Store commission:</strong> +30% fee added</li>
                    <li><strong>Bundle restrictions:</strong> Fixed bundles only</li>
                    <li><strong>Downside:</strong> You pay ~30% more for the same coin count</li>
                </ul>
            </div>
        </div>

        <h3>The Conversion: Coins &rarr; Diamonds &rarr; Cash</h3>
        <p>When you send a virtual gift to a creator during a live broadcast, TikTok does not transfer coins directly to the creator's wallet. Instead, the platform executes a 3-step conversion process:</p>
        <ul>
            <li><strong>Step 1 (Coins to Diamonds):</strong> TikTok converts the gifted Coins into <strong>Diamonds</strong>. The standard exchange formula is <strong>2 Coins = 1 Diamond</strong> (or 50% of coin quantity).</li>
            <li><strong>Step 2 (Diamond Valuation):</strong> TikTok fixes the cash value of 1 Diamond at exactly <strong>$0.005 USD</strong> (half a US cent). This means 200 Diamonds = $1.00 USD.</li>
            <li><strong>Step 3 (Platform Split):</strong> TikTok retains approximately <strong>50%</strong> of the coin transaction value to maintain servers, video streaming infrastructure, and payment processing fees. The remaining 50% is credited to the creator's redeemable balance.</li>
        </ul>

        <h3>Real-World Example Calculation:</h3>
        <p>If a viewer gifts a <strong>Lion (29,999 Coins)</strong> or a <strong>TikTok Universe (34,999 Coins)</strong>:</p>
        <ul>
            <li><strong>Viewer Cost (Desktop Web):</strong> 34,999 Coins &times; $0.01057 = <strong>~$370.00 USD</strong></li>
            <li><strong>Viewer Cost (Mobile App Store):</strong> 34,999 Coins &times; $0.0150 = <strong>~$525.00 USD</strong></li>
            <li><strong>Creator Diamonds Received:</strong> 34,999 / 2 = <strong>17,499.5 Diamonds</strong></li>
            <li><strong>Creator Payout:</strong> 17,499.5 &times; $0.005 = <strong>$87.50 USD</strong></li>
        </ul>
        <p>To convert specific gifts directly into creator cash payouts, check out our companion <a href="/tiktok-gift-calculator" style="color: #4f46e5; font-weight: 600; text-decoration: underline;">TikTok Gift Calculator</a>.</p>
    </div>

    <!-- Section 3: 5-Question Frequently Asked Questions (FAQ) -->
    <div class="ccContentBlock">
        <h2><i class="fas fa-circle-question" style="color: #ca8a04;"></i> Frequently Asked Questions (FAQ)</h2>
        <p>Get instant answers to the most common questions regarding TikTok coin pricing, recharge discounts, and creator earnings:</p>

        <div class="ccFaqItem">
            <div class="ccFaqQuestion">
                <span>1. How much is 1 TikTok Coin worth in US Dollars (USD)?</span>
                <i class="fas fa-chevron-down" style="color: #64748b;"></i>
            </div>
            <div class="ccFaqAnswer">
                When purchased on desktop web at <em>tiktok.com/coin</em>, 1 TikTok Coin costs approximately <strong>$0.0105 USD</strong> (1.05 cents). When purchased inside the iOS or Android mobile app, 1 coin costs approximately <strong>$0.0150 USD</strong> (1.5 cents) due to Apple and Google 30% in-app billing fees.
            </div>
        </div>

        <div class="ccFaqItem">
            <div class="ccFaqQuestion">
                <span>2. How much money do creators get when you send gifts or coins?</span>
                <i class="fas fa-chevron-down" style="color: #64748b;"></i>
            </div>
            <div class="ccFaqAnswer">
                TikTok creators receive approximately <strong>50%</strong> of the net value of gifted coins. TikTok converts received coins into Diamonds at a 2:1 ratio (e.g. 1,000 coins = 500 diamonds). Because 1 Diamond is worth exactly $0.005 USD, 500 Diamonds equal an exact creator payout of <strong>$2.50 USD</strong>.
            </div>
        </div>

        <div class="ccFaqItem">
            <div class="ccFaqQuestion">
                <span>3. Why are TikTok Coins cheaper to buy on desktop than the mobile app?</span>
                <i class="fas fa-chevron-down" style="color: #64748b;"></i>
            </div>
            <div class="ccFaqAnswer">
                Apple's App Store and Google's Play Store charge app developers a mandatory 30% fee on all mobile in-app purchases. When you purchase coins on a desktop browser directly through TikTok's payment gateway, TikTok avoids these app store platform taxes and passes up to <strong>31% savings</strong> directly to you.
            </div>
        </div>

        <div class="ccFaqItem">
            <div class="ccFaqQuestion">
                <span>4. How do TikTok creators withdraw Diamond earnings to real cash?</span>
                <i class="fas fa-chevron-down" style="color: #64748b;"></i>
            </div>
            <div class="ccFaqAnswer">
                Creators can cash out their accumulated Diamonds via the TikTok app by going to <em>Profile &rarr; Settings &amp; Privacy &rarr; Balance &rarr; Live Rewards</em>. Payouts can be transferred directly to PayPal, Venmo, or linked bank accounts once reaching the minimum payout threshold ($10 USD / 2,000 Diamonds).
            </div>
        </div>

        <div class="ccFaqItem">
            <div class="ccFaqQuestion">
                <span>5. Can you refund or convert unused TikTok Coins back into cash?</span>
                <i class="fas fa-chevron-down" style="color: #64748b;"></i>
            </div>
            <div class="ccFaqAnswer">
                No. TikTok Coin purchases are strictly non-refundable and cannot be converted back into fiat currency or transferred to other user accounts. Only content creators who earn Diamonds through received Live gifts have the ability to withdraw funds to real cash.
            </div>
        </div>
    </div>

    <!-- Section 4: Explore Related TikTok Creator & Money Tools -->
    <div class="ccContentBlock">
        <h2><i class="fas fa-toolbox" style="color: #2563eb;"></i> Explore Related Free TikTok Tools</h2>
        <p>Maximize your creator revenue, calculate campaign returns, and optimize video engagement with our suite of free online TikTok utilities:</p>

        <div class="ccToolsGrid">
            <a href="/tiktok-gift-calculator" class="ccToolCard">
                <div>
                    <div class="ccToolTop">
                        <div class="ccToolIcon"><i class="fas fa-gift"></i></div>
                        <h3 class="ccToolTitle">TikTok Gift Calculator</h3>
                    </div>
                    <p class="ccToolDesc">Convert TikTok live gifts, roses, lions, and diamonds into exact creator USD cash payouts.</p>
                </div>
                <div class="ccToolAction"><span>Use Gift Calculator</span> <i class="fas fa-arrow-right"></i></div>
            </a>

            <a href="/tiktok-ads-cost-calculator" class="ccToolCard">
                <div>
                    <div class="ccToolTop">
                        <div class="ccToolIcon"><i class="fas fa-bullhorn"></i></div>
                        <h3 class="ccToolTitle">TikTok Ads Cost Calculator</h3>
                    </div>
                    <p class="ccToolDesc">Estimate paid TikTok advertising campaign budgets, impressions, CPM, and cost-per-click.</p>
                </div>
                <div class="ccToolAction"><span>Use Ads Calculator</span> <i class="fas fa-arrow-right"></i></div>
            </a>

            <a href="/tiktok-viral-score-calculator" class="ccToolCard">
                <div>
                    <div class="ccToolTop">
                        <div class="ccToolIcon"><i class="fas fa-fire"></i></div>
                        <h3 class="ccToolTitle">TikTok Viral Score Calculator</h3>
                    </div>
                    <p class="ccToolDesc">Predict video virality and FYP algorithmic distribution potential using engagement ratios.</p>
                </div>
                <div class="ccToolAction"><span>Use Viral Calculator</span> <i class="fas fa-arrow-right"></i></div>
            </a>

            <a href="/tiktok" class="ccToolCard" style="grid-column: 1 / -1; background: #0f172a; border-color: #1e293b;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; width: 100%;">
                    <div>
                        <div style="color: #fbbf24; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                            <i class="fas fa-layer-group"></i> TikTok Category Hub
                        </div>
                        <div style="font-size: 16px; font-weight: 800; color: #ffffff;">Browse All 35+ Free TikTok Creator &amp; Analytics Tools</div>
                    </div>
                    <div style="color: #60a5fa; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 6px;">
                        <span>Explore Full Directory</span> <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fxRates = {
        'USD': { symbol: '$', rate: 1.0, webPerCoin: 0.01057, appPerCoin: 0.0150 },
        'EUR': { symbol: '€', rate: 0.92, webPerCoin: 0.0097, appPerCoin: 0.0138 },
        'GBP': { symbol: '£', rate: 0.79, webPerCoin: 0.0083, appPerCoin: 0.0118 },
        'CAD': { symbol: 'C$', rate: 1.35, webPerCoin: 0.0142, appPerCoin: 0.0202 },
        'AUD': { symbol: 'A$', rate: 1.52, webPerCoin: 0.0160, appPerCoin: 0.0228 },
        'INR': { symbol: '₹', rate: 83.2, webPerCoin: 0.88, appPerCoin: 1.25 },
        'PHP': { symbol: '₱', rate: 56.5, webPerCoin: 0.60, appPerCoin: 0.85 }
    };

    const coinsInput = document.getElementById('ccCoins');
    const currencySelect = document.getElementById('ccCurrency');

    document.querySelectorAll('.ccPkgCard').forEach(card => {
        card.addEventListener('click', function() {
            coinsInput.value = this.getAttribute('data-coins');
            calculateCoins();
        });
    });

    function calculateCoins() {
        const coins = Math.max(1, parseFloat(coinsInput.value) || 0);
        const curr = currencySelect.value;
        const fx = fxRates[curr] || fxRates['USD'];

        const webPrice = coins * fx.webPerCoin;
        const appPrice = coins * fx.appPerCoin;
        const savings = Math.max(0, appPrice - webPrice);
        const savingsPct = appPrice > 0 ? Math.round((savings / appPrice) * 100) : 0;

        const diamonds = Math.floor(coins / 2);
        const creatorUsd = diamonds * 0.005;
        const creatorLocal = creatorUsd * fx.rate;

        const fmt = (val) => fx.symbol + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('ccWebPrice').textContent = fmt(webPrice);
        document.getElementById('ccAppPrice').textContent = fmt(appPrice);
        document.getElementById('ccSavings').textContent = fmt(savings) + ' (' + savingsPct + '%)';
        document.getElementById('ccPerCoin').textContent = fx.symbol + fx.webPerCoin.toFixed(4);
        document.getElementById('ccDiamonds').textContent = diamonds.toLocaleString();
        document.getElementById('ccCreatorVal').textContent = fmt(creatorLocal);
    }

    coinsInput.addEventListener('input', calculateCoins);
    currencySelect.addEventListener('change', calculateCoins);
    document.getElementById('ccCalcBtn').addEventListener('click', calculateCoins);

    calculateCoins();
});
</script>
@endpush
@endsection

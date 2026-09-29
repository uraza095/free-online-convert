@extends('layouts.app', [
    'title' => 'X (Twitter) Money Calculator - Creator Ads Revenue & Payout Forecaster',
    'description' => 'Calculate your estimated X (Twitter) creator payout across Ads Revenue Sharing, subscriptions, and brand sponsorships with verified impression eligibility rules.',
    'platforms' => $platforms
])

@section('content')
<style>
    .tmcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .tmcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tmcBadges {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .tmcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.08) 0%, rgba(2, 132, 199, 0.12) 100%);
        color: #0f172a;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        border: 1px solid rgba(2, 132, 199, 0.2);
    }
    .tmcBadgeDate {
        background: #ecfdf5;
        color: #065f46;
        border-color: #a7f3d0;
    }
    .tmcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tmcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tmcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Preset bar */
    .tmcPresets {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding: 12px 16px;
        background: #f8fafc;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .tmcPresetBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tmcPresetBtn:hover {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    /* Inputs Grid */
    .tmcGridInputs {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .tmcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tmcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .tmcInput, .tmcSelect {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14.5px;
        background: #ffffff;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
    }
    .tmcInput:focus, .tmcSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .tmcHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 26px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
    }
    .tmcHeroTag {
        font-size: 12.5px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #38bdf8;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .tmcHeroVal {
        font-size: 46px;
        font-weight: 900;
        color: #38bdf8;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .tmcHeroLbl {
        font-size: 14px;
        color: #cbd5e1;
    }

    /* Breakdown Grid */
    .tmcBreakdownGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }
    .tmcBreakCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .tmcBreakVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .tmcBreakLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Eligibility Card */
    .tmcEligCard {
        background: #f0fdf4;
        border: 1.5px solid #86efac;
        border-radius: 14px;
        padding: 18px 22px;
        margin-bottom: 24px;
    }
    .tmcEligHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 8px;
    }
    .tmcEligTitle {
        font-size: 15px;
        font-weight: 800;
        color: #166534;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .tmcEligGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 12px;
    }
    .tmcEligItem {
        background: #ffffff;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Table */
    .tmcTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .tmcTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .tmcTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .tmcTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Content & Explainer Section */
    .tmcContentSection {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .tmcContentSection h2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 28px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .tmcContentSection h2:first-of-type {
        margin-top: 0;
    }
    .tmcContentSection h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 20px;
        margin-bottom: 10px;
    }
    .tmcCalloutGuide {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 1.5px solid #7dd3fc;
        border-radius: 14px;
        padding: 20px 24px;
        margin: 22px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .tmcCalloutText h4 {
        margin: 0 0 6px 0;
        font-size: 16px;
        font-weight: 800;
        color: #0369a1;
    }
    .tmcCalloutText p {
        margin: 0;
        font-size: 13.5px;
        color: #334155;
    }
    .tmcCalloutBtn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #0284c7;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .tmcCalloutBtn:hover {
        background: #0369a1;
        color: #ffffff;
    }

    /* FAQ */
    .tmcFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .tmcFaqItem:last-child {
        border-bottom: none;
    }
    .tmcFaqQuestion {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
        cursor: pointer;
    }
    .tmcFaqAnswer {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
    }
</style>

<div class="tmcWrap">
    <div class="tmcHeader">
        <div class="tmcBadges">
            <span class="tmcBadge"><i class="fab fa-x-twitter"></i> Official 2026 X Monetization Standards</span>
            <span class="tmcBadge tmcBadgeDate"><i class="fas fa-clock"></i> Updated September 2026</span>
        </div>
        <h1 class="tmcTitle">X (Twitter) Money Calculator</h1>
        <p class="tmcSub">Estimate your potential monthly and annual creator payouts on X across Ads Revenue Sharing, paid Creator Subscriptions, and direct brand sponsorships with live eligibility verification.</p>
    </div>

    <div class="tmcCard">
        <!-- Quick Preset Impression Buttons -->
        <div class="tmcPresets">
            <span style="font-size: 12.5px; font-weight: 800; color: #475569;"><i class="fas fa-bolt" style="color: #0284c7;"></i> Quick Presets:</span>
            <button type="button" class="tmcPresetBtn" data-imp="500000" data-fol="3000" data-sp="0" data-sub="5">500K Views (Starter)</button>
            <button type="button" class="tmcPresetBtn" data-imp="5000000" data-fol="25000" data-sp="2" data-sub="35">5M Views (Eligible)</button>
            <button type="button" class="tmcPresetBtn" data-imp="15000000" data-fol="75000" data-sp="4" data-sub="120">15M Views (Pro Creator)</button>
            <button type="button" class="tmcPresetBtn" data-imp="50000000" data-fol="250000" data-sp="8" data-sub="450">50M Views (Viral Hub)</button>
        </div>

        <div class="tmcGridInputs">
            <div class="tmcGroup">
                <label class="tmcLabel" for="tmcImpressions"><i class="fas fa-eye" style="color: #0284c7;"></i> Verified Impressions (30 Days)</label>
                <input type="number" id="tmcImpressions" class="tmcInput" value="5000000" min="0" step="10000">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel" for="tmcFollowers"><i class="fas fa-users" style="color: #6366f1;"></i> Total Followers</label>
                <input type="number" id="tmcFollowers" class="tmcInput" value="25000" min="0" step="100">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel" for="tmcNiche"><i class="fas fa-tag" style="color: #10b981;"></i> Content Niche / CPM Tier</label>
                <select id="tmcNiche" class="tmcSelect">
                    <option value="1.5">Tech, AI &amp; Software (High RPM ~1.5x)</option>
                    <option value="1.3">Finance, Crypto &amp; Investing (~1.3x)</option>
                    <option value="1.0" selected>Business, Marketing &amp; News (~1.0x)</option>
                    <option value="0.75">Lifestyle, Sports &amp; Pop Culture (~0.75x)</option>
                    <option value="0.6">Gaming &amp; Memes (~0.6x)</option>
                </select>
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel" for="tmcSponsored"><i class="fas fa-handshake" style="color: #f59e0b;"></i> Sponsored Posts / Mo</label>
                <input type="number" id="tmcSponsored" class="tmcInput" value="2" min="0" max="50">
            </div>

            <div class="tmcGroup">
                <label class="tmcLabel" for="tmcSubscribers"><i class="fas fa-star" style="color: #ec4899;"></i> Paid Subscribers ($4.99/mo)</label>
                <input type="number" id="tmcSubscribers" class="tmcInput" value="35" min="0">
            </div>
        </div>

        <!-- Hero Monthly Banner -->
        <div class="tmcHero">
            <div class="tmcHeroTag">Estimated Total Creator Earnings</div>
            <div class="tmcHeroVal" id="tmcTotalMonthly">$855 / mo</div>
            <div class="tmcHeroLbl" id="tmcTotalAnnual">Estimated ~$10,260 per year across Ads Share, Sponsorships &amp; Subscriptions</div>
        </div>

        <!-- Breakdown Grid -->
        <div class="tmcBreakdownGrid">
            <div class="tmcBreakCard">
                <div class="tmcBreakVal" id="tmcAdsShare" style="color: #0284c7;">$150.00</div>
                <div class="tmcBreakLbl">X Ads Revenue Sharing</div>
            </div>
            <div class="tmcBreakCard">
                <div class="tmcBreakVal" id="tmcSponsorShare" style="color: #f59e0b;">$560.00</div>
                <div class="tmcBreakLbl">Brand Sponsorships</div>
            </div>
            <div class="tmcBreakCard">
                <div class="tmcBreakVal" id="tmcSubShare" style="color: #ec4899;">$145.25</div>
                <div class="tmcBreakLbl">Subscriptions (Net 97%)</div>
            </div>
            <div class="tmcBreakCard">
                <div class="tmcBreakVal" id="tmcEffectiveRpm" style="color: #10b981;">$0.171</div>
                <div class="tmcBreakLbl">Overall RPM per 1k Views</div>
            </div>
        </div>

        <!-- Real-Time Eligibility Card -->
        <div class="tmcEligCard">
            <div class="tmcEligHeader">
                <div class="tmcEligTitle"><i class="fas fa-shield-check"></i> X Ads Revenue Sharing Eligibility Status</div>
                <span id="tmcEligOverallBadge" style="background: #166534; color: #ffffff; font-size: 12px; font-weight: 800; padding: 4px 12px; border-radius: 99px;">
                    ✅ Meets Program Requirements
                </span>
            </div>
            <div class="tmcEligGrid">
                <div class="tmcEligItem" id="eligImpressionsItem">
                    <i class="fas fa-circle-check" style="color: #166534; font-size: 16px;"></i>
                    <div>
                        <strong>Verified Impressions:</strong>
                        <div style="color: #475569;" id="eligImpText">5.0M / 5.0M (3 Months)</div>
                    </div>
                </div>
                <div class="tmcEligItem" id="eligFollowersItem">
                    <i class="fas fa-circle-check" style="color: #166534; font-size: 16px;"></i>
                    <div>
                        <strong>Follower Count:</strong>
                        <div style="color: #475569;" id="eligFolText">25,000 / 500 minimum</div>
                    </div>
                </div>
                <div class="tmcEligItem">
                    <i class="fas fa-circle-check" style="color: #166534; font-size: 16px;"></i>
                    <div>
                        <strong>X Premium Account:</strong>
                        <div style="color: #475569;">Active subscription required</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Twitter Tools -->
        <div style="margin-top: 24px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
            <h4 style="margin: 0 0 10px; font-size: 15px; font-weight: 800; color: #0f172a;">
                <i class="fab fa-x-twitter" style="color: #0284c7;"></i> Explore Related Twitter &amp; X Creator Tools
            </h4>
            <p style="margin: 0 0 12px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
                Scale your impressions, calculate ad spend ROI, and benchmark your engagement rates:
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="/twitter-creator-earnings-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #0284c7; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-sack-dollar"></i> X Creator Earnings Calculator
                </a>
                <a href="/twitter-engagement-rate-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #6366f1; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-chart-line"></i> Twitter Engagement Rate Calculator
                </a>
                <a href="/twitter-impressions-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #10b981; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-eye"></i> Twitter Impressions Calculator
                </a>
                <a href="/twitter-ads-cost-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #f59e0b; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-bullhorn"></i> Twitter Ads Cost Calculator
                </a>
            </div>
        </div>
    </div>

    <!-- Editorial Explainer & Guide Section -->
    <div class="tmcContentSection">
        <h2><i class="fas fa-book-open" style="color: #0284c7;"></i> How X (Twitter) Creator Monetization Works</h2>
        <p>
            Monetization on X has transitioned into a multi-stream creator economy powered by <strong>Ads Revenue Sharing</strong>, <strong>Creator Subscriptions</strong>, and <strong>Direct Brand Sponsorships</strong>. Unlike platforms that pay purely on raw video views, X calculates payouts primarily on ad interactions and organic impressions generated among verified (X Premium) users.
        </p>

        <!-- Callout Banner to X Monetization Guide -->
        <div class="tmcCalloutGuide">
            <div class="tmcCalloutText">
                <h4><i class="fas fa-graduation-cap"></i> Read the Complete X Monetization Guide</h4>
                <p>Learn step-by-step how top creators build verified reply engagement, optimize thread funnels, and unlock bi-weekly Stripe payouts.</p>
            </div>
            <a href="/blog/x-monetization-guide" class="tmcCalloutBtn">
                <i class="fas fa-arrow-right"></i> Read Creator Guide
            </a>
        </div>

        <h2><i class="fas fa-list-check" style="color: #0284c7;"></i> 2026 Official Eligibility &amp; Payout Rules</h2>
        <p>
            To receive payouts from X's Ads Revenue Sharing program, accounts must meet all of the following requirements:
        </p>
        <ul style="padding-left: 20px; line-height: 1.8;">
            <li><strong>Active X Premium Subscription:</strong> You must have an active subscription to X Premium (minimum $8/mo) or X Premium+ or be an authorized Verified Organization.</li>
            <li><strong>500 Organic Followers:</strong> You must maintain at least 500 active, non-bot followers on your profile.</li>
            <li><strong>5 Million Cumulative Verified Impressions in 3 Months:</strong> You must accumulate at least 5,000,000 organic post impressions within the trailing 90 days originating specifically from verified accounts.</li>
            <li><strong>Stripe Express Account:</strong> Payouts are deposited every two weeks directly via Stripe Express. The minimum balance required to trigger a disbursement is <strong>$10.00 USD</strong> (balances below $10 roll over to the next pay cycle).</li>
            <li><strong>Adherence to Creator Monetization Standards:</strong> Accounts must comply with X's terms, ensuring no copyright infringement, engagement pod spamming, or prohibited adult/hateful material.</li>
        </ul>

        <h2><i class="fas fa-table" style="color: #0284c7;"></i> X Earnings Reference Table (Impressions vs Monthly Payout)</h2>
        <div class="tmcTableWrap">
            <table class="tmcTable">
                <thead>
                    <tr>
                        <th>30-Day Verified Views</th>
                        <th>Follower Baseline</th>
                        <th>Estimated Ads Share</th>
                        <th>Sponsorship Deals</th>
                        <th>Estimated Total (USD / BRL / EUR)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>500,000 Views</strong></td>
                        <td>3,000 Followers</td>
                        <td>$10 – $15</td>
                        <td>$0 – $100</td>
                        <td><strong>$10 – $115</strong> (~R$ 60 – R$ 650)</td>
                    </tr>
                    <tr>
                        <td><strong>2,500,000 Views</strong></td>
                        <td>12,000 Followers</td>
                        <td>$50 – $80</td>
                        <td>$150 – $350</td>
                        <td><strong>$200 – $430</strong> (~R$ 1.100 – R$ 2.400)</td>
                    </tr>
                    <tr>
                        <td><strong>5,000,000 Views (Eligible)</strong></td>
                        <td>25,000 Followers</td>
                        <td>$120 – $180</td>
                        <td>$400 – $800</td>
                        <td><strong>$520 – $980</strong> (~€480 – €910)</td>
                    </tr>
                    <tr>
                        <td><strong>15,000,000 Views</strong></td>
                        <td>75,000 Followers</td>
                        <td>$350 – $550</td>
                        <td>$1,200 – $2,500</td>
                        <td><strong>$1,550 – $3,050</strong> (~£1,200 – £2,400)</td>
                    </tr>
                    <tr>
                        <td><strong>50,000,000 Views</strong></td>
                        <td>250,000 Followers</td>
                        <td>$1,200 – $1,800</td>
                        <td>$4,000 – $8,000</td>
                        <td><strong>$5,200 – $9,800</strong> (~R$ 29.000 – R$ 55.000)</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2><i class="fas fa-circle-question" style="color: #0284c7;"></i> Frequently Asked Questions</h2>

        <div class="tmcFaqItem">
            <div class="tmcFaqQuestion">How does the X (Twitter) Ads Revenue Sharing program work in 2026?</div>
            <div class="tmcFaqAnswer">
                X shares a portion of advertising revenue with creators when ads are displayed within the reply threads of their posts. When verified users view or interact with ads placed under your tweets, you earn a share of that ad spend. Payouts are calculated monthly and deposited bi-weekly via Stripe Express once you exceed the $10 threshold.
            </div>
        </div>

        <div class="tmcFaqItem">
            <div class="tmcFaqQuestion">What are the exact eligibility requirements to start getting paid by X?</div>
            <div class="tmcFaqAnswer">
                To qualify, you must: (1) Subscribe to X Premium or Verified Organizations, (2) Have at least 500 organic followers, (3) Generate at least 5 million impressions on your posts in the past 3 months from verified accounts, and (4) Connect a verified Stripe Express payout account.
            </div>
        </div>

        <div class="tmcFaqItem">
            <div class="tmcFaqQuestion">How much does X pay per 1,000 or 1,000,000 impressions (RPM/CPM)?</div>
            <div class="tmcFaqAnswer">
                On average, creators report earning between <strong>$8.00 and $30.00 per 1 Million verified impressions</strong> (equivalent to an effective RPM of $0.008 to $0.030 per thousand views). Niches with high advertiser demand (Tech, AI, SaaS, Crypto, Finance) typically achieve higher RPMs because the advertisers bidding on reply slots pay higher CPMs.
            </div>
        </div>

        <div class="tmcFaqItem">
            <div class="tmcFaqQuestion">Why do only impressions from verified (X Premium) accounts count towards monetization?</div>
            <div class="tmcFaqAnswer">
                X restricts payout-eligible impressions to verified accounts to prevent bot manipulation and click-fraud. Because verified accounts represent paying human users or organizations, advertisers are willing to pay for impressions served to this cohort, creating a sustainable creator pool.
            </div>
        </div>

        <div class="tmcFaqItem">
            <div class="tmcFaqQuestion">When and how does X distribute creator payouts?</div>
            <div class="tmcFaqAnswer">
                Payouts are processed automatically every two weeks directly to your connected Stripe Express account. Once your cumulative balance reaches the $10.00 minimum threshold, Stripe deposits the funds into your linked bank account or debit card.
            </div>
        </div>

        <div class="tmcFaqItem">
            <div class="tmcFaqQuestion">Can creators outside the United States monetize on X (e.g. Brazil, UK, Europe, Latin America)?</div>
            <div class="tmcFaqAnswer">
                Yes! The X Ads Revenue Sharing and Creator Subscriptions programs are available globally in all countries supported by Stripe Express, including Brazil, the United Kingdom, Canada, Australia, European Union nations, Japan, and Latin America. International creators receive payouts in their local currency (such as BRL R$, EUR €, or GBP £) converted at current exchange rates.
            </div>
        </div>
    </div>
</div>

<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'SoftwareApplication',
      'name' => 'X (Twitter) Money Calculator',
      'operatingSystem' => 'All',
      'applicationCategory' => 'BusinessApplication',
      'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
      ],
      'featureList' => [
        'X Ads Revenue Sharing payout estimation',
        'Creator Subscriptions revenue calculation',
        'Direct brand sponsorship pricing forecaster',
        'Live 5M impressions & 500 followers eligibility check',
        'Niche-based CPM and RPM rate adjustments',
      ],
    ],
    [
      '@type' => 'FAQPage',
      'mainEntity' => [
        [
          '@type' => 'Question',
          'name' => 'How does the X (Twitter) Ads Revenue Sharing program work in 2026?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'X shares a portion of advertising revenue with creators when ads are displayed within the reply threads of their posts. When verified users view or interact with ads placed under your tweets, you earn a share of that ad spend.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What are the exact eligibility requirements to start getting paid by X?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'To qualify, you must: (1) Subscribe to X Premium or Verified Organizations, (2) Have at least 500 organic followers, (3) Generate at least 5 million impressions on your posts in the past 3 months from verified accounts, and (4) Connect a verified Stripe Express payout account.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How much does X pay per 1,000 or 1,000,000 impressions (RPM/CPM)?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'On average, creators report earning between $8.00 and $30.00 per 1 Million verified impressions (equivalent to an effective RPM of $0.008 to $0.030 per thousand views).',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Why do only impressions from verified (X Premium) accounts count towards monetization?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'X restricts payout-eligible impressions to verified accounts to prevent bot manipulation and click-fraud. Advertisers pay premium rates for verified user attention.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'When and how does X distribute creator payouts?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Payouts are processed automatically every two weeks directly to your connected Stripe Express account once your balance reaches the $10 minimum threshold.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Can creators outside the United States monetize on X (e.g. Brazil, UK, Europe, Latin America)?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Yes! The X creator monetization program is active across all countries supported by Stripe Express, including Brazil, the UK, Europe, and Latin America with local currency conversions.',
          ],
        ],
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const impressionsInput = document.getElementById('tmcImpressions');
    const followersInput = document.getElementById('tmcFollowers');
    const nicheSelect = document.getElementById('tmcNiche');
    const sponsoredInput = document.getElementById('tmcSponsored');
    const subscribersInput = document.getElementById('tmcSubscribers');

    const totalMonthlyEl = document.getElementById('tmcTotalMonthly');
    const totalAnnualEl = document.getElementById('tmcTotalAnnual');
    const adsShareEl = document.getElementById('tmcAdsShare');
    const sponsorShareEl = document.getElementById('tmcSponsorShare');
    const subShareEl = document.getElementById('tmcSubShare');
    const effectiveRpmEl = document.getElementById('tmcEffectiveRpm');

    const eligOverallBadge = document.getElementById('tmcEligOverallBadge');
    const eligImpText = document.getElementById('eligImpText');
    const eligFolText = document.getElementById('eligFolText');
    const eligImpressionsItem = document.getElementById('eligImpressionsItem');
    const eligFollowersItem = document.getElementById('eligFollowersItem');

    function calculateRevenue() {
        const imp = Math.max(0, parseFloat(impressionsInput.value) || 0);
        const fol = Math.max(0, parseFloat(followersInput.value) || 0);
        const nicheMult = parseFloat(nicheSelect.value) || 1.0;
        const sp = Math.max(0, parseFloat(sponsoredInput.value) || 0);
        const subs = Math.max(0, parseFloat(subscribersInput.value) || 0);

        // Base Ads Revenue Share (~$20.00 base per 1M verified impressions * niche multiplier)
        const baseCpmPerMillion = 20.0 * nicheMult;
        const adsRev = (imp / 1000000) * baseCpmPerMillion;

        // Sponsored Tweets: approx $10–$25 per 1,000 followers per post (modified by niche)
        const ratePerSponsor = Math.max(30, (fol / 1000) * (12 * nicheMult));
        const sponsorRev = sp * ratePerSponsor;

        // Paid Subscriptions: $4.99/mo with creator keeping 97% net ($4.84 after platform split, ~$4.15 net after Stripe processing)
        const subRev = subs * 4.15;

        const totalMonthly = adsRev + sponsorRev + subRev;
        const totalAnnual = totalMonthly * 12;

        totalMonthlyEl.textContent = `$${Math.round(totalMonthly).toLocaleString()} / mo`;
        totalAnnualEl.textContent = `Estimated ~$${Math.round(totalAnnual).toLocaleString()} per year across Ads Share, Sponsorships & Subscriptions`;

        adsShareEl.textContent = `$${adsRev.toFixed(2)}`;
        sponsorShareEl.textContent = `$${sponsorRev.toFixed(2)}`;
        subShareEl.textContent = `$${subRev.toFixed(2)}`;

        const rpm = imp > 0 ? (totalMonthly / (imp / 1000)) : 0;
        effectiveRpmEl.textContent = `$${rpm.toFixed(3)}`;

        // Eligibility Check (5M in 3 months = ~1.67M/mo, or 5M monthly entered)
        // 3-month projected verified impressions = imp * 3
        const threeMonthImp = imp * 3;
        const hasImp = threeMonthImp >= 5000000;
        const hasFol = fol >= 500;

        eligImpText.textContent = `${(threeMonthImp / 1000000).toFixed(1)}M / 5.0M (3-Mo Trailing)`;
        eligFolText.textContent = `${fol.toLocaleString()} / 500 minimum`;

        if (hasImp && hasFol) {
            eligOverallBadge.textContent = '✅ Meets Program Requirements';
            eligOverallBadge.style.background = '#166534';
        } else {
            eligOverallBadge.textContent = '⚠️ Needs Growth for Ads Sharing';
            eligOverallBadge.style.background = '#b45309';
        }

        eligImpressionsItem.querySelector('i').className = hasImp ? 'fas fa-circle-check' : 'fas fa-circle-xmark';
        eligImpressionsItem.querySelector('i').style.color = hasImp ? '#166534' : '#dc2626';

        eligFollowersItem.querySelector('i').className = hasFol ? 'fas fa-circle-check' : 'fas fa-circle-xmark';
        eligFollowersItem.querySelector('i').style.color = hasFol ? '#166534' : '#dc2626';
    }

    // Preset Buttons
    document.querySelectorAll('.tmcPresetBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            impressionsInput.value = this.dataset.imp;
            followersInput.value = this.dataset.fol;
            sponsoredInput.value = this.dataset.sp;
            subscribersInput.value = this.dataset.sub;
            calculateRevenue();
        });
    });

    [impressionsInput, followersInput, nicheSelect, sponsoredInput, subscribersInput].forEach(el => {
        if (el) {
            el.addEventListener('input', calculateRevenue);
            el.addEventListener('change', calculateRevenue);
        }
    });

    calculateRevenue();
});
</script>
@endpush
@endsection

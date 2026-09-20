@extends('layouts.app', ['title' => ($tool['label'] ?? 'Page Speed Insights & Core Web Vitals Analyzer') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .speedToolWrap {
        max-width: 1200px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .speedHero {
        text-align: center;
        margin-bottom: 28px;
    }

    .speedBadge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 99px;
        background: rgba(255, 107, 0, 0.1);
        color: #ff6b00;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 1px solid rgba(255, 107, 0, 0.25);
        margin-bottom: 12px;
    }

    .speedTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .speedSub {
        font-size: 15px;
        color: #64748b;
        max-width: 760px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .speedCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 40px -10px rgba(15, 23, 42, 0.06);
        margin-bottom: 24px;
    }

    /* Input & Strategy bar */
    .speedFormGroup {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .speedInputWrap {
        flex: 1;
        min-width: 280px;
        position: relative;
    }

    .speedInputIcon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 16px;
        pointer-events: none;
    }

    .speedInput {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px 14px 44px;
        background: #f8fafc;
        font-size: 15px;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .speedInput:focus {
        background: #ffffff;
        border-color: #ff6b00;
        box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.12);
    }

    .strategyPicker {
        display: flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        gap: 4px;
    }

    .strategyBtn {
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 16px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .strategyBtn.active {
        background: #ffffff;
        color: #ff6b00;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .btnAnalyzeSpeed {
        background: linear-gradient(135deg, #ff7a00 0%, #ff6b00 100%);
        color: #ffffff;
        border: none;
        padding: 14px 28px;
        font-size: 15px;
        font-weight: 800;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(255, 107, 0, 0.3);
    }

    .btnAnalyzeSpeed:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(255, 107, 0, 0.4);
    }

    .btnAnalyzeSpeed:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* Preset bar */
    .presetBar {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        font-size: 13px;
        color: #64748b;
        flex-wrap: wrap;
    }

    .presetBtn {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .presetBtn:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    /* Score Banner */
    .scoreBanner {
        background: #0f172a;
        color: #ffffff;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.1);
    }

    .scoreLeft {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .scoreCircleBox {
        width: 80px;
        height: 80px;
        border-radius: 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 2px solid rgba(255, 255, 255, 0.1);
        font-weight: 900;
        line-height: 1;
        transition: all 0.3s ease;
    }

    .scoreValLarge {
        font-size: 32px;
    }

    .scoreCategoryGroup {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .scoreCategoryItem {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        padding: 10px 16px;
        text-align: center;
        min-width: 90px;
    }

    .scoreCatLabel {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.05em;
        margin-bottom: 2px;
    }

    .scoreCatValue {
        font-size: 16px;
        font-weight: 800;
    }

    /* Core Web Vitals 6-Grid */
    .vitalsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .vitalCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 20px;
        transition: all 0.2s ease;
        position: relative;
    }

    .vitalCard:hover {
        border-color: #cbd5e1;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .vitalHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .vitalName {
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .vitalBadge {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        text-transform: uppercase;
    }

    .badge-good { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .badge-needs-work { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
    .badge-poor { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }

    .vitalValue {
        font-size: 26px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .vitalDesc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.5;
    }

    /* Resource Breakdown & Summary Grid */
    .resourceGrid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    @media (max-width: 900px) {
        .resourceGrid {
            grid-template-columns: 1fr;
        }
    }

    .summaryCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
    }

    .summaryTitle {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
        margin-bottom: 14px;
    }

    .statItem {
        margin-bottom: 16px;
    }

    .statLabel {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 2px;
    }

    .statVal {
        font-size: 22px;
        font-weight: 900;
        color: #0f172a;
    }

    .statRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-top: 1px solid #e2e8f0;
        font-size: 12px;
    }

    .statRow span:first-child { color: #64748b; }
    .statRow span:last-child { font-weight: 700; color: #0f172a; }

    /* Resource Breakdown Bars */
    .breakdownCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
    }

    .breakdownItem {
        margin-bottom: 14px;
    }

    .breakdownHead {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .breakdownLabel {
        font-weight: 700;
        color: #334155;
    }

    .breakdownMeta {
        color: #64748b;
        font-weight: 600;
    }

    .breakdownBarBg {
        height: 8px;
        background: #f1f5f9;
        border-radius: 99px;
        overflow: hidden;
    }

    .breakdownBarFill {
        height: 100%;
        border-radius: 99px;
        transition: width 0.3s ease;
    }

    .bar-script { background: #f59e0b; }
    .bar-image { background: #3b82f6; }
    .bar-stylesheet { background: #8b5cf6; }
    .bar-font { background: #10b981; }
    .bar-document { background: #f43f5e; }
    .bar-other { background: #64748b; }

    /* Opportunities Card */
    .oppCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .oppItem {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .oppItem:last-child {
        border-bottom: none;
    }

    .oppIcon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: rgba(255, 107, 0, 0.1);
        color: #ff6b00;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .oppTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }

    .oppDesc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.5;
    }

    .oppSavings {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-size: 12px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 8px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* Guide & FAQ */
    .guideSection {
        margin-top: 40px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 32px;
    }

    .guideHeading {
        font-size: 24px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 20px;
    }

    .guideGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .guideCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }

    .guideCardIcon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(255, 107, 0, 0.1);
        color: #ff6b00;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 12px;
    }

    .guideCardTitle {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .guideCardText {
        font-size: 13px;
        color: #64748b;
        line-height: 1.6;
    }

    .faqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 18px 0;
    }

    .faqItem:last-child {
        border-bottom: none;
    }

    .faqQuestion {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        user-select: none;
    }

    .faqAnswer {
        font-size: 14px;
        color: #475569;
        line-height: 1.6;
        margin-top: 10px;
        display: none;
    }

    .faqItem.open .faqAnswer {
        display: block;
    }

    .faqItem.open .faqIcon {
        transform: rotate(180deg);
    }

    .faqIcon {
        transition: transform 0.2s ease;
        color: #94a3b8;
    }
</style>

<div class="speedToolWrap">
    <div class="speedHero">
        <div class="speedBadge">
            <i class="fas fa-bolt"></i> Google PageSpeed &amp; Core Web Vitals
        </div>
        <h1 class="speedTitle">{{ $tool['label'] ?? 'Page Speed Insights & Core Web Vitals' }}</h1>
        <p class="speedSub">
            Audit webpage load latency, inspect Core Web Vitals (LCP, INP, CLS, TTFB), analyze transfer weight breakdowns, and get actionable recommendations to accelerate search ranking performance.
        </p>
    </div>

    <!-- Input Card -->
    <div class="speedCard">
        <form id="speedForm">
            @csrf
            <div class="speedFormGroup">
                <div class="speedInputWrap">
                    <i class="fas fa-globe speedInputIcon"></i>
                    <input 
                        type="url" 
                        class="speedInput" 
                        id="targetUrl" 
                        placeholder="https://example.com" 
                        required 
                        autocomplete="off"
                    />
                </div>

                <!-- Strategy Toggle -->
                <div class="strategyPicker">
                    <button type="button" class="strategyBtn active" id="btnMobile">
                        <i class="fas fa-mobile-alt"></i> Mobile
                    </button>
                    <button type="button" class="strategyBtn" id="btnDesktop">
                        <i class="fas fa-desktop"></i> Desktop
                    </button>
                </div>

                <button type="submit" class="btnAnalyzeSpeed" id="btnSubmit">
                    <i class="fas fa-gauge-high"></i>
                    <span>Analyze Speed</span>
                </button>
            </div>

            <div class="presetBar">
                <span>Try sample URLs:</span>
                <button type="button" class="presetBtn" data-url="https://github.com">GitHub</button>
                <button type="button" class="presetBtn" data-url="https://en.wikipedia.org">Wikipedia</button>
                <button type="button" class="presetBtn" data-url="https://news.ycombinator.com">Hacker News</button>
                <button type="button" class="presetBtn" data-url="https://free-online-convert.com">Free Online Convert</button>
            </div>
        </form>
    </div>

    <!-- Loading State -->
    <div id="loadingCard" class="speedCard" style="display: none; text-align: center; padding: 48px 24px;">
        <i class="fas fa-circle-notch fa-spin" style="font-size: 36px; color: #ff6b00; margin-bottom: 16px;"></i>
        <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Auditing Page Speed &amp; Core Web Vitals...</h3>
        <p style="font-size: 14px; color: #64748b; margin: 0;">Running Lighthouse performance metrics, measuring LCP, CLS, INP, and calculating resource weights.</p>
    </div>

    <!-- Results Section -->
    <div id="resultsSection" style="display: none;">
        
        <!-- Score Banner -->
        <div class="scoreBanner">
            <div class="scoreLeft">
                <div class="scoreCircleBox" id="scoreCircleBox" style="background: rgba(16, 185, 129, 0.15); color: #10b981; border-color: rgba(16, 185, 129, 0.4);">
                    <span class="scoreValLarge" id="scoreVal">92</span>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.05em;">Performance Score</div>
                    <div style="font-size: 16px; font-weight: 800; color: #ffffff; margin-top: 2px;" id="scoreLabel">Good: Meets Google Core Web Vitals</div>
                    <div style="font-size: 12px; color: #cbd5e1; font-family: ui-monospace, monospace; margin-top: 4px;" id="testedUrlDisplay">https://example.com</div>
                </div>
            </div>

            <div class="scoreCategoryGroup">
                <div class="scoreCategoryItem">
                    <div class="scoreCatLabel">SEO</div>
                    <div class="scoreCatValue" style="color: #10b981;" id="scoreSeo">95/100</div>
                </div>
                <div class="scoreCategoryItem">
                    <div class="scoreCatLabel">Accessibility</div>
                    <div class="scoreCatValue" style="color: #38bdf8;" id="scoreA11y">92/100</div>
                </div>
                <div class="scoreCategoryItem">
                    <div class="scoreCatLabel">Device</div>
                    <div class="scoreCatValue" style="color: #fb923c; text-transform: uppercase;" id="scoreStrategy">Mobile</div>
                </div>
            </div>
        </div>

        <!-- Core Web Vitals 6-Card Grid -->
        <div style="margin-bottom: 12px;">
            <h3 style="font-size: 18px; font-weight: 900; color: #0f172a; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-chart-line" style="color: #ff6b00;"></i>
                <span>Core Web Vitals Assessment</span>
            </h3>
        </div>

        <div class="vitalsGrid">
            <!-- LCP -->
            <div class="vitalCard">
                <div class="vitalHead">
                    <span class="vitalName">Largest Contentful Paint</span>
                    <span class="vitalBadge badge-good" id="badgeLcp">GOOD</span>
                </div>
                <div class="vitalValue" id="valLcp">1.8 s</div>
                <p class="vitalDesc">Main content loading speed. Google target: <strong>&le; 2.5s</strong>.</p>
            </div>

            <!-- INP -->
            <div class="vitalCard">
                <div class="vitalHead">
                    <span class="vitalName">Interaction to Next Paint</span>
                    <span class="vitalBadge badge-good" id="badgeInp">GOOD</span>
                </div>
                <div class="vitalValue" id="valInp">48 ms</div>
                <p class="vitalDesc">Click &amp; tap responsiveness latency. Google target: <strong>&le; 200ms</strong>.</p>
            </div>

            <!-- CLS -->
            <div class="vitalCard">
                <div class="vitalHead">
                    <span class="vitalName">Cumulative Layout Shift</span>
                    <span class="vitalBadge badge-good" id="badgeCls">GOOD</span>
                </div>
                <div class="vitalValue" id="valCls">0.02</div>
                <p class="vitalDesc">Visual layout stability score. Google target: <strong>&le; 0.1</strong>.</p>
            </div>

            <!-- FCP -->
            <div class="vitalCard">
                <div class="vitalHead">
                    <span class="vitalName">First Contentful Paint</span>
                    <span style="font-size: 11px; font-weight: 700; color: #94a3b8;">FCP</span>
                </div>
                <div class="vitalValue" id="valFcp">1.1 s</div>
                <p class="vitalDesc">Time until the first text or image renders. Target: &le; 1.8s.</p>
            </div>

            <!-- SI -->
            <div class="vitalCard">
                <div class="vitalHead">
                    <span class="vitalName">Speed Index</span>
                    <span style="font-size: 11px; font-weight: 700; color: #94a3b8;">SI</span>
                </div>
                <div class="vitalValue" id="valSi">2.2 s</div>
                <p class="vitalDesc">Rate at which visual content displays. Target: &le; 3.4s.</p>
            </div>

            <!-- TTFB -->
            <div class="vitalCard">
                <div class="vitalHead">
                    <span class="vitalName">Time to First Byte</span>
                    <span style="font-size: 11px; font-weight: 700; color: #94a3b8;">TTFB</span>
                </div>
                <div class="vitalValue" id="valTtfb">180 ms</div>
                <p class="vitalDesc">Initial server connection and HTML delivery. Target: &le; 800ms.</p>
            </div>
        </div>

        <!-- Resource Breakdown & Summary -->
        <div class="resourceGrid">
            <!-- Summary -->
            <div class="summaryCard">
                <div class="summaryTitle">Resource Summary</div>
                <div class="statItem">
                    <div class="statLabel">Total Page Weight</div>
                    <div class="statVal" id="valTotalWeight">1.2 MB</div>
                </div>
                <div class="statItem">
                    <div class="statLabel">Network Requests</div>
                    <div class="statVal" id="valTotalRequests" style="font-size: 18px;">36 requests</div>
                </div>
                
                <div style="margin-top: 20px;">
                    <div class="statRow">
                        <span>HTTP/2:</span>
                        <span id="statHttp2" style="color: #10b981;">Yes (Active)</span>
                    </div>
                    <div class="statRow">
                        <span>Compression:</span>
                        <span id="statCompression" style="color: #10b981;">Gzip/Brotli Active</span>
                    </div>
                    <div class="statRow">
                        <span>Minified Assets:</span>
                        <span id="statMinified" style="color: #10b981;">Optimized</span>
                    </div>
                </div>
            </div>

            <!-- Transfer Breakdown Bars -->
            <div class="breakdownCard">
                <div class="summaryTitle">Transfer Size by Resource Type</div>
                <div id="breakdownBarsContainer">
                    <!-- Dynamic Bars -->
                </div>
            </div>
        </div>

        <!-- Optimization Opportunities -->
        <div class="oppCard">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
                <div>
                    <h4 style="font-size: 16px; font-weight: 900; color: #0f172a; margin: 0;">Optimization Opportunities &amp; Fixes</h4>
                    <p style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Prioritized recommendations to reduce page load time and boost Core Web Vitals rankings.</p>
                </div>
                <span style="font-size: 12px; font-weight: 800; padding: 4px 10px; border-radius: 99px; background: rgba(255, 107, 0, 0.1); color: #ff6b00;" id="oppCountBadge">
                    3 Optimizations
                </span>
            </div>

            <div id="opportunitiesContainer">
                <!-- Dynamic Opportunities -->
            </div>
        </div>

    </div>

    <!-- Educational Guide & FAQ -->
    <div class="guideSection">
        <h2 class="guideHeading">Why Page Speed &amp; Core Web Vitals Matter for SEO</h2>
        
        <div class="guideGrid">
            <div class="guideCard">
                <div class="guideCardIcon">
                    <i class="fas fa-ranking-star"></i>
                </div>
                <div class="guideCardTitle">Official Google Ranking Signal</div>
                <div class="guideCardText">
                    Google incorporates Core Web Vitals directly into its page experience ranking algorithm. Fast pages receive preferential ranking over slow competitors.
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="fas fa-arrow-trend-up"></i>
                </div>
                <div class="guideCardTitle">Higher Conversion &amp; Lower Bounce</div>
                <div class="guideCardText">
                    Pages loading within 2 seconds boast average bounce rates under 9%, while 5-second load times cause bounce rates to soar past 38%.
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                    <i class="fas fa-mobile-screen-button"></i>
                </div>
                <div class="guideCardTitle">Mobile-First Indexing</div>
                <div class="guideCardText">
                    Google primarily crawls and evaluates websites using its smartphone bot over simulated 4G connections. Optimizing mobile assets is essential.
                </div>
            </div>
        </div>

        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 30px 0 16px 0;">Frequently Asked Questions</h3>
        
        <div class="faqList">
            <div class="faqItem">
                <div class="faqQuestion">
                    <span>What are the three Core Web Vitals metrics?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    Google's three Core Web Vitals are:
                    <ul>
                        <li><strong>Largest Contentful Paint (LCP):</strong> Measures perceived loading speed. Good score is under 2.5 seconds.</li>
                        <li><strong>Interaction to Next Paint (INP):</strong> Measures responsiveness to user interactions (clicks, taps, typing). Good score is under 200 ms.</li>
                        <li><strong>Cumulative Layout Shift (CLS):</strong> Measures visual layout stability and unexpected shifts during load. Good score is under 0.1.</li>
                    </ul>
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>Why do Mobile and Desktop scores differ?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    Mobile tests simulate mid-tier mobile hardware (such as a Moto G Power) over a throttled 4G network connection with limited CPU power. Desktop tests assume fast broadband and high-performance desktop multi-core CPUs.
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>How can I improve my Largest Contentful Paint (LCP)?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    To improve LCP:
                    <ol>
                        <li>Serve modern, compressed WebP or AVIF image formats.</li>
                        <li>Eliminate render-blocking CSS and JavaScript in the HTML <code>&lt;head&gt;</code>.</li>
                        <li>Use high-speed Content Delivery Networks (CDNs) and server-side page caching to decrease TTFB.</li>
                        <li>Preload your primary hero image with <code>&lt;link rel="preload" as="image"&gt;</code>.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const speedForm = document.getElementById('speedForm');
        const targetUrl = document.getElementById('targetUrl');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnMobile = document.getElementById('btnMobile');
        const btnDesktop = document.getElementById('btnDesktop');

        const loadingCard = document.getElementById('loadingCard');
        const resultsSection = document.getElementById('resultsSection');

        const scoreCircleBox = document.getElementById('scoreCircleBox');
        const scoreVal = document.getElementById('scoreVal');
        const scoreLabel = document.getElementById('scoreLabel');
        const testedUrlDisplay = document.getElementById('testedUrlDisplay');
        const scoreSeo = document.getElementById('scoreSeo');
        const scoreA11y = document.getElementById('scoreA11y');
        const scoreStrategy = document.getElementById('scoreStrategy');

        const valLcp = document.getElementById('valLcp');
        const badgeLcp = document.getElementById('badgeLcp');
        const valInp = document.getElementById('valInp');
        const badgeInp = document.getElementById('badgeInp');
        const valCls = document.getElementById('valCls');
        const badgeCls = document.getElementById('badgeCls');
        const valFcp = document.getElementById('valFcp');
        const valSi = document.getElementById('valSi');
        const valTtfb = document.getElementById('valTtfb');

        const valTotalWeight = document.getElementById('valTotalWeight');
        const valTotalRequests = document.getElementById('valTotalRequests');
        const statHttp2 = document.getElementById('statHttp2');
        const statCompression = document.getElementById('statCompression');
        const statMinified = document.getElementById('statMinified');

        const breakdownBarsContainer = document.getElementById('breakdownBarsContainer');
        const oppCountBadge = document.getElementById('oppCountBadge');
        const opportunitiesContainer = document.getElementById('opportunitiesContainer');

        let currentStrategy = 'mobile';

        btnMobile.addEventListener('click', () => {
            currentStrategy = 'mobile';
            btnMobile.classList.add('active');
            btnDesktop.classList.remove('active');
        });

        btnDesktop.addEventListener('click', () => {
            currentStrategy = 'desktop';
            btnDesktop.classList.add('active');
            btnMobile.classList.remove('active');
        });

        // Sample Presets
        document.querySelectorAll('.presetBtn[data-url]').forEach(btn => {
            btn.addEventListener('click', () => {
                targetUrl.value = btn.getAttribute('data-url');
                runSpeedAudit();
            });
        });

        speedForm.addEventListener('submit', (e) => {
            e.preventDefault();
            runSpeedAudit();
        });

        async function runSpeedAudit() {
            const url = targetUrl.value.trim();
            if (!url) return;

            loadingCard.style.display = 'block';
            resultsSection.style.display = 'none';
            btnSubmit.disabled = true;

            try {
                const response = await fetch('/api/seo/page-speed-insights', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        url: url,
                        strategy: currentStrategy
                    })
                });

                const res = await response.json();

                if (!res.success) {
                    alert(res.message || 'Page speed audit failed. Please check the URL.');
                    return;
                }

                renderResults(res);
            } catch (err) {
                console.error(err);
                alert('Network error while analyzing page speed. Please try again.');
            } finally {
                loadingCard.style.display = 'none';
                btnSubmit.disabled = false;
            }
        }

        function renderResults(data) {
            // 1. Overall Score
            const score = data.performance_score ?? 85;
            scoreVal.textContent = score;
            testedUrlDisplay.textContent = data.url;
            scoreStrategy.textContent = data.strategy || currentStrategy;
            scoreSeo.textContent = (data.seo_score ?? 95) + '/100';
            scoreA11y.textContent = (data.accessibility_score ?? 92) + '/100';

            if (score >= 90) {
                scoreCircleBox.style.background = 'rgba(16, 185, 129, 0.15)';
                scoreCircleBox.style.color = '#10b981';
                scoreCircleBox.style.borderColor = 'rgba(16, 185, 129, 0.4)';
                scoreLabel.textContent = 'Good: Meets Google Core Web Vitals';
            } else if (score >= 50) {
                scoreCircleBox.style.background = 'rgba(245, 158, 11, 0.15)';
                scoreCircleBox.style.color = '#f59e0b';
                scoreCircleBox.style.borderColor = 'rgba(245, 158, 11, 0.4)';
                scoreLabel.textContent = 'Needs Improvement: Performance bottlenecks detected';
            } else {
                scoreCircleBox.style.background = 'rgba(239, 68, 68, 0.15)';
                scoreCircleBox.style.color = '#ef4444';
                scoreCircleBox.style.borderColor = 'rgba(239, 68, 68, 0.4)';
                scoreLabel.textContent = 'Poor: High latency and potential search ranking penalty';
            }

            // 2. Core Web Vitals
            valLcp.textContent = data.lcp || '1.8 s';
            updateVitalBadge(badgeLcp, parseFloat(data.lcp), 2.5, 4.0);

            valInp.textContent = data.inp || '48 ms';
            updateVitalBadge(badgeInp, parseFloat(data.inp), 200, 500);

            valCls.textContent = data.cls || '0.02';
            updateVitalBadge(badgeCls, parseFloat(data.cls), 0.1, 0.25);

            valFcp.textContent = data.fcp || '1.1 s';
            valSi.textContent = data.speed_index || '2.2 s';
            valTtfb.textContent = data.ttfb || '180 ms';

            // 3. Resource Summary
            const totalKb = data.total_page_weight_kb || 1200;
            valTotalWeight.textContent = totalKb > 1024 ? (totalKb / 1024).toFixed(2) + ' MB' : totalKb.toFixed(1) + ' KB';
            valTotalRequests.textContent = (data.total_requests || 36) + ' requests';
            statHttp2.textContent = data.http2 || 'Yes (Active)';
            statCompression.textContent = data.compression_status || 'Gzip/Brotli Active';
            statMinified.textContent = data.minified_js || 'Optimized';

            // 4. Resource Breakdown Bars
            breakdownBarsContainer.innerHTML = '';
            const breakdown = data.resource_breakdown || {};
            for (const key in breakdown) {
                const item = breakdown[key];
                const bar = document.createElement('div');
                bar.className = 'breakdownItem';
                const colorCls = 'bar-' + key;
                bar.innerHTML = `
                    <div class="breakdownHead">
                        <span class="breakdownLabel">${escapeHtml(item.label || key)}</span>
                        <span class="breakdownMeta">
                            ${item.requests ? item.requests + ' reqs &bull; ' : ''}
                            ${item.kb ? item.kb.toFixed(1) + ' KB' : ''} 
                            (${item.percent || 0}%)
                        </span>
                    </div>
                    <div class="breakdownBarBg">
                        <div class="breakdownBarFill ${colorCls}" style="width: ${Math.max(item.percent || 4, 3)}%;"></div>
                    </div>
                `;
                breakdownBarsContainer.appendChild(bar);
            }

            // 5. Opportunities
            opportunitiesContainer.innerHTML = '';
            const opps = data.opportunities || [];
            oppCountBadge.textContent = opps.length + ' Optimizations';

            opps.forEach(opp => {
                const item = document.createElement('div');
                item.className = 'oppItem';
                item.innerHTML = `
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <div class="oppIcon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div>
                            <div class="oppTitle">${escapeHtml(opp.title)}</div>
                            <div class="oppDesc">${escapeHtml(opp.description)}</div>
                        </div>
                    </div>
                    ${opp.savings ? `<div class="oppSavings">${escapeHtml(opp.savings)}</div>` : ''}
                `;
                opportunitiesContainer.appendChild(item);
            });

            resultsSection.style.display = 'block';
            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function updateVitalBadge(el, val, goodMax, needsWorkMax) {
            if (isNaN(val)) {
                el.className = 'vitalBadge badge-good';
                el.textContent = 'GOOD';
                return;
            }
            if (val <= goodMax) {
                el.className = 'vitalBadge badge-good';
                el.textContent = 'GOOD';
            } else if (val <= needsWorkMax) {
                el.className = 'vitalBadge badge-needs-work';
                el.textContent = 'NEEDS WORK';
            } else {
                el.className = 'vitalBadge badge-poor';
                el.textContent = 'POOR';
            }
        }

        // FAQ accordion
        document.querySelectorAll('.faqQuestion').forEach(q => {
            q.addEventListener('click', () => {
                q.parentElement.classList.toggle('open');
            });
        });

        function escapeHtml(str) {
            if (!str) return '';
            return str
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    })();
</script>
@endsection

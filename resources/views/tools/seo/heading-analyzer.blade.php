@extends('layouts.app', ['title' => ($tool['label'] ?? 'Heading Analyzer & SEO Heading Structure Checker') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .headingToolWrap {
        max-width: 1200px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .headingHero {
        text-align: center;
        margin-bottom: 28px;
    }

    .headingBadge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 99px;
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 1px solid rgba(16, 185, 129, 0.25);
        margin-bottom: 12px;
    }

    .headingTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .headingSub {
        font-size: 15px;
        color: #64748b;
        max-width: 760px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .headingCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 40px -10px rgba(15, 23, 42, 0.06);
        margin-bottom: 24px;
    }

    /* Tabs */
    .tabButtons {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 12px;
    }

    .tabBtn {
        border: none;
        background: #f1f5f9;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        padding: 8px 18px;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .tabBtn.active {
        background: #0f172a;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
    }

    .tabContent {
        display: none;
    }

    .tabContent.active {
        display: block;
    }

    /* Inputs */
    .urlInputGroup {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    @media (max-width: 640px) {
        .urlInputGroup {
            flex-direction: column;
            align-items: stretch;
        }
    }

    .urlInput {
        flex: 1;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
        background: #f8fafc;
        font-size: 15px;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
    }

    .urlInput:focus {
        background: #ffffff;
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
    }

    .htmlTextarea {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
        background: #f8fafc;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13px;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
        min-height: 160px;
        resize: vertical;
        box-sizing: border-box;
    }

    .htmlTextarea:focus {
        background: #ffffff;
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
    }

    .btnAnalyze {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
        gap: 10px;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
    }

    .btnAnalyze:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    .btnAnalyze:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* Preset bar */
    .presetBar {
        display: flex;
        align-items: center;
        gap: 10px;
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

    /* Results layout */
    .resultsGrid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
        margin-top: 24px;
    }

    @media (max-width: 980px) {
        .resultsGrid {
            grid-template-columns: 1fr;
        }
    }

    /* Score Card */
    .scoreCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }

    .scoreCircle {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        margin: 0 auto 16px auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 8px solid #10b981;
        background: #f0fdf4;
        transition: all 0.3s ease;
    }

    .scoreValue {
        font-size: 38px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
    }

    .scoreMax {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-top: 2px;
    }

    .scoreLabel {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .scoreDesc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    /* Tag count grid */
    .tagCountsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-top: 14px;
    }

    .tagCountItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 6px;
        text-align: center;
    }

    .tagCountBadge {
        font-size: 11px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-block;
        margin-bottom: 4px;
    }

    .tagCountVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Audit & Issues */
    .auditSection {
        margin-bottom: 24px;
    }

    .auditTitle {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .issueCard {
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 10px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        border: 1px solid transparent;
        font-size: 13px;
        line-height: 1.5;
    }

    .issueCritical {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .issueWarning {
        background: #fffbeb;
        border-color: #fde68a;
        color: #92400e;
    }

    .issueInfo {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1e40af;
    }

    .issueSuccess {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    .issueIcon {
        font-size: 16px;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .issueText strong {
        display: block;
        font-size: 14px;
        margin-bottom: 2px;
    }

    /* Outline Tree */
    .treeHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .filterPills {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .filterPill {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .filterPill.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    .headingTree {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .headingNode {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.15s ease;
        position: relative;
    }

    .headingNode:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }

    .tagBadge {
        font-size: 11px;
        font-weight: 900;
        padding: 4px 8px;
        border-radius: 6px;
        letter-spacing: 0.05em;
        flex-shrink: 0;
    }

    .badge-h1 { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }
    .badge-h2 { background: #e0e7ff; color: #4338ca; border: 1px solid #c7d2fe; }
    .badge-h3 { background: #f3e8ff; color: #7e22ce; border: 1px solid #e9d5ff; }
    .badge-h4 { background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; }
    .badge-h5 { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .badge-h6 { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }

    .nodeTextWrap {
        flex: 1;
        min-width: 0;
    }

    .nodeText {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
    }

    .nodeEmpty {
        color: #ef4444;
        font-style: italic;
        font-weight: 500;
    }

    .nodeMeta {
        display: flex;
        gap: 12px;
        font-size: 11px;
        color: #94a3b8;
        margin-top: 2px;
    }

    .nodeLevel-1 { margin-left: 0px; border-left: 4px solid #ef4444; }
    .nodeLevel-2 { margin-left: 20px; border-left: 4px solid #6366f1; }
    .nodeLevel-3 { margin-left: 40px; border-left: 4px solid #a855f7; }
    .nodeLevel-4 { margin-left: 60px; border-left: 4px solid #0ea5e9; }
    .nodeLevel-5 { margin-left: 80px; border-left: 4px solid #64748b; }
    .nodeLevel-6 { margin-left: 100px; border-left: 4px solid #94a3b8; }

    @media (max-width: 640px) {
        .nodeLevel-2 { margin-left: 8px; }
        .nodeLevel-3 { margin-left: 16px; }
        .nodeLevel-4 { margin-left: 24px; }
        .nodeLevel-5 { margin-left: 32px; }
        .nodeLevel-6 { margin-left: 40px; }
    }

    /* Markdown Codebox */
    .mdBox {
        background: #0f172a;
        border-radius: 16px;
        padding: 16px;
        color: #f8fafc;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13px;
        line-height: 1.6;
        position: relative;
        max-height: 320px;
        overflow-y: auto;
        white-space: pre-wrap;
    }

    .mdBtnBar {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-bottom: 8px;
    }

    .btnCopyMd {
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btnCopyMd:hover {
        background: rgba(255, 255, 255, 0.2);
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
        letter-spacing: -0.01em;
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
        background: #e0f2fe;
        color: #0284c7;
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

    /* Toast */
    .toastNotify {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #0f172a;
        color: #ffffff;
        padding: 12px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 9999;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease;
        pointer-events: none;
    }

    .toastNotify.show {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<div class="headingToolWrap">
    <div class="headingHero">
        <div class="headingBadge">
            <i class="fas fa-heading"></i> SEO Structure & Hierarchy Audit
        </div>
        <h1 class="headingTitle">{{ $tool['label'] ?? 'Heading Analyzer & Structure Checker' }}</h1>
        <p class="headingSub">
            Audit your website's H1–H6 heading hierarchy, detect skipped levels, missing or multiple H1 tags, empty headings, and export a clean structured Markdown outline for SEO optimization.
        </p>
    </div>

    <!-- Input Card -->
    <div class="headingCard">
        <div class="tabButtons">
            <button class="tabBtn active" id="tabBtnUrl" type="button">
                <i class="fas fa-globe"></i> Live Webpage URL
            </button>
            <button class="tabBtn" id="tabBtnHtml" type="button">
                <i class="fas fa-code"></i> Paste Raw HTML
            </button>
        </div>

        <form id="headingForm">
            @csrf
            <!-- URL Tab -->
            <div class="tabContent active" id="tabContentUrl">
                <div class="urlInputGroup">
                    <input 
                        type="url" 
                        class="urlInput" 
                        id="targetUrl" 
                        placeholder="https://example.com/blog-post-url" 
                        required 
                        autocomplete="off"
                    />
                    <button type="submit" class="btnAnalyze" id="btnSubmit">
                        <i class="fas fa-magnifying-glass"></i>
                        <span>Analyze Headings</span>
                    </button>
                </div>
                <div class="presetBar">
                    <span>Try sample URLs:</span>
                    <button type="button" class="presetBtn" data-url="https://en.wikipedia.org/wiki/Search_engine_optimization">Wikipedia SEO</button>
                    <button type="button" class="presetBtn" data-url="https://developers.google.com/search/docs/fundamentals/seo-starter-guide">Google SEO Starter Guide</button>
                    <button type="button" class="presetBtn" data-url="https://free-online-convert.com">Free Online Convert</button>
                </div>
            </div>

            <!-- HTML Tab -->
            <div class="tabContent" id="tabContentHtml">
                <textarea 
                    class="htmlTextarea" 
                    id="rawHtmlInput" 
                    placeholder="Paste your full HTML source code or article body here (e.g. <h1>Title</h1> <h2>Section</h2> <p>...</p>)..."
                ></textarea>
                <div style="margin-top: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div class="presetBar" style="margin-top: 0;">
                        <span>Try sample code:</span>
                        <button type="button" class="presetBtn" id="btnSampleHtmlGood">Sample Good SEO</button>
                        <button type="button" class="presetBtn" id="btnSampleHtmlBad">Sample Flawed Hierarchy</button>
                    </div>
                    <button type="submit" class="btnAnalyze" id="btnSubmitHtml">
                        <i class="fas fa-magnifying-glass"></i>
                        <span>Analyze HTML</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Loading State -->
    <div id="loadingCard" class="headingCard" style="display: none; text-align: center; padding: 48px 24px;">
        <i class="fas fa-circle-notch fa-spin" style="font-size: 36px; color: #10b981; margin-bottom: 16px;"></i>
        <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Crawling & Analyzing Heading Structure...</h3>
        <p style="font-size: 14px; color: #64748b; margin: 0;">Fetching page DOM, extracting H1–H6 tags, and evaluating SEO outline compliance.</p>
    </div>

    <!-- Results Section -->
    <div id="resultsSection" style="display: none;">
        <div class="resultsGrid">
            <!-- Left Sidebar: Score & Tag Counts -->
            <div>
                <div class="scoreCard">
                    <div class="scoreCircle" id="scoreCircle">
                        <span class="scoreValue" id="scoreVal">100</span>
                        <span class="scoreMax">out of 100</span>
                    </div>
                    <div class="scoreLabel" id="scoreLabel">Excellent Structure</div>
                    <div class="scoreDesc" id="scoreSummary">All heading rules pass standard search engine crawling specifications.</div>

                    <div style="border-top: 1px solid #f1f5f9; padding-top: 16px; text-align: left;">
                        <span style="font-size: 12px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.05em;">Heading Breakdown</span>
                        <div class="tagCountsGrid">
                            <div class="tagCountItem">
                                <span class="tagCountBadge badge-h1">H1</span>
                                <div class="tagCountVal" id="cntH1">0</div>
                            </div>
                            <div class="tagCountItem">
                                <span class="tagCountBadge badge-h2">H2</span>
                                <div class="tagCountVal" id="cntH2">0</div>
                            </div>
                            <div class="tagCountItem">
                                <span class="tagCountBadge badge-h3">H3</span>
                                <div class="tagCountVal" id="cntH3">0</div>
                            </div>
                            <div class="tagCountItem">
                                <span class="tagCountBadge badge-h4">H4</span>
                                <div class="tagCountVal" id="cntH4">0</div>
                            </div>
                            <div class="tagCountItem">
                                <span class="tagCountBadge badge-h5">H5</span>
                                <div class="tagCountVal" id="cntH5">0</div>
                            </div>
                            <div class="tagCountItem">
                                <span class="tagCountBadge badge-h6">H6</span>
                                <div class="tagCountVal" id="cntH6">0</div>
                            </div>
                        </div>
                        <div style="margin-top: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 14px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 13px; font-weight: 700; color: #334155;">Total Headings:</span>
                            <span style="font-size: 15px; font-weight: 900; color: #0f172a;" id="cntTotal">0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content: Issues, Tree & Outline -->
            <div>
                <!-- Issues & Recommendations Card -->
                <div class="headingCard">
                    <div class="auditSection">
                        <div class="auditTitle">
                            <i class="fas fa-clipboard-check" style="color: #10b981;"></i>
                            <span>SEO Audit & Diagnostics</span>
                        </div>
                        <div id="issuesContainer">
                            <!-- Dynamic issue callouts -->
                        </div>
                    </div>
                </div>

                <!-- Visual Heading Hierarchy Tree Card -->
                <div class="headingCard">
                    <div class="treeHeader">
                        <div class="auditTitle" style="margin-bottom: 0;">
                            <i class="fas fa-sitemap" style="color: #6366f1;"></i>
                            <span>Visual Heading Hierarchy</span>
                        </div>
                        <div class="filterPills" id="filterPills">
                            <button type="button" class="filterPill active" data-filter="all">All (<span id="pillCntAll">0</span>)</button>
                            <button type="button" class="filterPill" data-filter="h1">H1 (<span id="pillCntH1">0</span>)</button>
                            <button type="button" class="filterPill" data-filter="h2">H2 (<span id="pillCntH2">0</span>)</button>
                            <button type="button" class="filterPill" data-filter="h3">H3 (<span id="pillCntH3">0</span>)</button>
                            <button type="button" class="filterPill" data-filter="h4">H4-H6 (<span id="pillCntH46">0</span>)</button>
                        </div>
                    </div>

                    <div class="headingTree" id="headingTreeContainer">
                        <!-- Dynamic Tree Nodes -->
                    </div>
                </div>

                <!-- Markdown Outline Card -->
                <div class="headingCard">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                        <div class="auditTitle" style="margin-bottom: 0;">
                            <i class="fab fa-markdown" style="color: #0ea5e9;"></i>
                            <span>Markdown Heading Outline</span>
                        </div>
                        <div class="mdBtnBar">
                            <button type="button" class="btnCopyMd" id="btnCopyOutline">
                                <i class="fas fa-copy"></i>
                                <span>Copy Markdown</span>
                            </button>
                            <button type="button" class="btnCopyMd" id="btnDownloadOutline">
                                <i class="fas fa-download"></i>
                                <span>Download .md</span>
                            </button>
                        </div>
                    </div>
                    <pre class="mdBox" id="markdownBox"># Outline will appear here</pre>
                </div>
            </div>
        </div>
    </div>

    <!-- Educational Guide & FAQ -->
    <div class="guideSection">
        <h2 class="guideHeading">Why Heading Structure is Vital for SEO</h2>
        
        <div class="guideGrid">
            <div class="guideCard">
                <div class="guideCardIcon">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="guideCardTitle">Google Search & AI Indexing</div>
                <div class="guideCardText">
                    Search engine crawlers and AI search overviews parse HTML headings (H1–H6) to understand topic hierarchy, content relationships, and featured snippet answers.
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: #fef3c7; color: #d97706;">
                    <i class="fas fa-universal-access"></i>
                </div>
                <div class="guideCardTitle">Accessibility & Screen Readers</div>
                <div class="guideCardText">
                    Visually impaired users navigate pages using screen reader heading shortcuts. Skipping heading levels (e.g. H1 to H3) creates broken navigational landmarks.
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: #ede9fe; color: #7c3aed;">
                    <i class="fas fa-bullseye"></i>
                </div>
                <div class="guideCardTitle">Keyword Topical Relevance</div>
                <div class="guideCardText">
                    Placing secondary and long-tail search queries into H2 and H3 tags signals strong topical depth and increases your chance of ranking for multiple search intents.
                </div>
            </div>
        </div>

        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 30px 0 16px 0;">Frequently Asked Questions</h3>
        
        <div class="faqList">
            <div class="faqItem">
                <div class="faqQuestion">
                    <span>How many H1 tags should a webpage have?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    Best practice for standard on-page SEO is to have exactly <strong>one unique H1 tag</strong> per webpage. The H1 should represent the primary topic or headline of the page. While HTML5 technically permits multiple H1s inside section elements, single H1 structures remain the gold standard for clear topical focus in search engine algorithms.
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>What does "Skipped Heading Level" mean?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    A skipped heading level occurs when the heading sequence jumps down by more than one level without an intermediate parent tag (e.g. an <code>&lt;h1&gt;</code> followed directly by an <code>&lt;h3&gt;</code> without an <code>&lt;h2&gt;</code>). Heading tags should follow a logical nested outline: H1 → H2 → H3 → H4.
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>Why shouldn't I use heading tags just for font styling?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    Heading tags represent document structure and semantic meaning, not visual appearance. Using an <code>&lt;h3&gt;</code> tag simply because you want smaller bold text confuses search engine crawlers and screen readers. Use CSS classes for visual styling and reserve H1–H6 exclusively for outline hierarchy.
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>How does this Heading Analyzer tool fetch live URLs?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    Our backend crawler safely connects to the target URL, parses the HTML DOM structure, extracts all heading tags in sequential order, calculates character/word counts, and analyzes the overall SEO structure without browser CORS restrictions.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="toastNotify" id="toastNotify">
    <i class="fas fa-check-circle" style="color: #10b981;"></i>
    <span id="toastMsg">Outline copied to clipboard!</span>
</div>

<script>
    (function () {
        const tabBtnUrl = document.getElementById('tabBtnUrl');
        const tabBtnHtml = document.getElementById('tabBtnHtml');
        const tabContentUrl = document.getElementById('tabContentUrl');
        const tabContentHtml = document.getElementById('tabContentHtml');

        const headingForm = document.getElementById('headingForm');
        const targetUrl = document.getElementById('targetUrl');
        const rawHtmlInput = document.getElementById('rawHtmlInput');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnSubmitHtml = document.getElementById('btnSubmitHtml');

        const loadingCard = document.getElementById('loadingCard');
        const resultsSection = document.getElementById('resultsSection');

        const scoreCircle = document.getElementById('scoreCircle');
        const scoreVal = document.getElementById('scoreVal');
        const scoreLabel = document.getElementById('scoreLabel');
        const scoreSummary = document.getElementById('scoreSummary');

        const cntH1 = document.getElementById('cntH1');
        const cntH2 = document.getElementById('cntH2');
        const cntH3 = document.getElementById('cntH3');
        const cntH4 = document.getElementById('cntH4');
        const cntH5 = document.getElementById('cntH5');
        const cntH6 = document.getElementById('cntH6');
        const cntTotal = document.getElementById('cntTotal');

        const pillCntAll = document.getElementById('pillCntAll');
        const pillCntH1 = document.getElementById('pillCntH1');
        const pillCntH2 = document.getElementById('pillCntH2');
        const pillCntH3 = document.getElementById('pillCntH3');
        const pillCntH46 = document.getElementById('pillCntH46');

        const issuesContainer = document.getElementById('issuesContainer');
        const headingTreeContainer = document.getElementById('headingTreeContainer');
        const filterPills = document.getElementById('filterPills');
        const markdownBox = document.getElementById('markdownBox');
        const btnCopyOutline = document.getElementById('btnCopyOutline');
        const btnDownloadOutline = document.getElementById('btnDownloadOutline');

        const toastNotify = document.getElementById('toastNotify');
        const toastMsg = document.getElementById('toastMsg');

        let activeTab = 'url';
        let currentHeadings = [];
        let currentMarkdown = '';

        function showToast(msg) {
            toastMsg.textContent = msg;
            toastNotify.classList.add('show');
            setTimeout(() => {
                toastNotify.classList.remove('show');
            }, 2500);
        }

        // Tab Switching
        tabBtnUrl.addEventListener('click', () => {
            activeTab = 'url';
            tabBtnUrl.classList.add('active');
            tabBtnHtml.classList.remove('active');
            tabContentUrl.classList.add('active');
            tabContentHtml.classList.remove('active');
            targetUrl.setAttribute('required', 'required');
        });

        tabBtnHtml.addEventListener('click', () => {
            activeTab = 'html';
            tabBtnHtml.classList.add('active');
            tabBtnUrl.classList.remove('active');
            tabContentHtml.classList.add('active');
            tabContentUrl.classList.remove('active');
            targetUrl.removeAttribute('required');
        });

        // Sample Presets
        document.querySelectorAll('.presetBtn[data-url]').forEach(btn => {
            btn.addEventListener('click', () => {
                targetUrl.value = btn.getAttribute('data-url');
                performAnalysis({ url: targetUrl.value });
            });
        });

        const goodHtmlSample = `<!DOCTYPE html>
<html>
<head><title>Complete SEO Guide 2026</title></head>
<body>
    <header>
        <h1>Mastering Search Engine Optimization in 2026</h1>
    </header>
    <main>
        <h2>1. Fundamentals of On-Page SEO</h2>
        <p>Introduction to tags and structure.</p>
        <h3>1.1 Title Tags and Meta Descriptions</h3>
        <h3>1.2 Semantic HTML Headings</h3>
        
        <h2>2. Technical SEO Best Practices</h2>
        <p>Crawling and indexing insights.</p>
        <h3>2.1 Site Speed and Core Web Vitals</h3>
        <h3>2.2 XML Sitemaps and Robots.txt</h3>

        <h2>3. Conclusion and Key Takeaways</h2>
    </main>
</body>
</html>`;

        const badHtmlSample = `<!DOCTYPE html>
<html>
<head><title>Poor Structure Example</title></head>
<body>
    <h3>Welcome to My Website</h3>
    <h1>First Big Heading</h1>
    <h1>Second Competing H1 Tag</h1>
    <h4>Skipped Level from H1 to H4!</h4>
    <h2></h2>
    <h2>Valid Section</h2>
</body>
</html>`;

        document.getElementById('btnSampleHtmlGood')?.addEventListener('click', () => {
            rawHtmlInput.value = goodHtmlSample;
            performAnalysis({ html: goodHtmlSample });
        });

        document.getElementById('btnSampleHtmlBad')?.addEventListener('click', () => {
            rawHtmlInput.value = badHtmlSample;
            performAnalysis({ html: badHtmlSample });
        });

        // Form Submit
        headingForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (activeTab === 'url') {
                const url = targetUrl.value.trim();
                if (!url) return;
                performAnalysis({ url: url });
            } else {
                const html = rawHtmlInput.value.trim();
                if (!html) {
                    alert('Please paste some HTML content to analyze.');
                    return;
                }
                performAnalysis({ html: html });
            }
        });

        async function performAnalysis(payload) {
            loadingCard.style.display = 'block';
            resultsSection.style.display = 'none';
            btnSubmit.disabled = true;
            if (btnSubmitHtml) btnSubmitHtml.disabled = true;

            try {
                const response = await fetch('/api/seo/heading-analyzer', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify(payload)
                });

                const res = await response.json();

                if (!res.success) {
                    alert(res.message || 'Failed to analyze headings. Please check the URL or HTML.');
                    loadingCard.style.display = 'none';
                    btnSubmit.disabled = false;
                    if (btnSubmitHtml) btnSubmitHtml.disabled = false;
                    return;
                }

                renderResults(res.data);
            } catch (err) {
                console.error(err);
                alert('Network error while analyzing headings. Please verify the URL is accessible.');
            } finally {
                loadingCard.style.display = 'none';
                btnSubmit.disabled = false;
                if (btnSubmitHtml) btnSubmitHtml.disabled = false;
            }
        }

        function renderResults(data) {
            currentHeadings = data.headings || [];
            currentMarkdown = data.markdown_outline || '';

            // 1. Score
            const score = data.score || 0;
            scoreVal.textContent = score;
            scoreLabel.textContent = data.score_label || 'SEO Structure';
            
            if (score >= 85) {
                scoreCircle.style.borderColor = '#10b981';
                scoreCircle.style.background = '#f0fdf4';
                scoreSummary.textContent = 'Excellent heading hierarchy following all primary search engine conventions.';
            } else if (score >= 60) {
                scoreCircle.style.borderColor = '#f59e0b';
                scoreCircle.style.background = '#fffbeb';
                scoreSummary.textContent = 'Decent structure, but a few heading issues should be resolved for optimal SEO.';
            } else {
                scoreCircle.style.borderColor = '#ef4444';
                scoreCircle.style.background = '#fef2f2';
                scoreSummary.textContent = 'Critical heading issues detected (e.g. missing H1, skipped levels, or empty tags).';
            }

            // 2. Counts
            const counts = data.counts || {};
            cntH1.textContent = counts.h1 || 0;
            cntH2.textContent = counts.h2 || 0;
            cntH3.textContent = counts.h3 || 0;
            cntH4.textContent = counts.h4 || 0;
            cntH5.textContent = counts.h5 || 0;
            cntH6.textContent = counts.h6 || 0;
            cntTotal.textContent = counts.total || 0;

            pillCntAll.textContent = counts.total || 0;
            pillCntH1.textContent = counts.h1 || 0;
            pillCntH2.textContent = counts.h2 || 0;
            pillCntH3.textContent = counts.h3 || 0;
            const h46Count = (counts.h4 || 0) + (counts.h5 || 0) + (counts.h6 || 0);
            pillCntH46.textContent = h46Count;

            // 3. Issues & Passed
            issuesContainer.innerHTML = '';
            
            if (data.issues && data.issues.length > 0) {
                data.issues.forEach(issue => {
                    const card = document.createElement('div');
                    let icon = 'fa-triangle-exclamation';
                    let cls = 'issueWarning';
                    if (issue.type === 'critical') {
                        cls = 'issueCritical';
                        icon = 'fa-circle-xmark';
                    } else if (issue.type === 'info') {
                        cls = 'issueInfo';
                        icon = 'fa-circle-info';
                    }
                    card.className = `issueCard ${cls}`;
                    card.innerHTML = `
                        <i class="fas ${icon} issueIcon"></i>
                        <div class="issueText">
                            <strong>${escapeHtml(issue.title)}</strong>
                            ${escapeHtml(issue.description)}
                        </div>
                    `;
                    issuesContainer.appendChild(card);
                });
            }

            if (data.passed && data.passed.length > 0) {
                data.passed.forEach(p => {
                    const card = document.createElement('div');
                    card.className = 'issueCard issueSuccess';
                    card.innerHTML = `
                        <i class="fas fa-check-circle issueIcon"></i>
                        <div class="issueText">
                            <strong>${escapeHtml(p.title)}</strong>
                            ${escapeHtml(p.description)}
                        </div>
                    `;
                    issuesContainer.appendChild(card);
                });
            }

            // 4. Heading Tree
            renderTree(currentHeadings, 'all');

            // 5. Markdown Box
            markdownBox.textContent = currentMarkdown || '# No headings found';

            resultsSection.style.display = 'block';
            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function renderTree(headings, filter) {
            headingTreeContainer.innerHTML = '';

            if (!headings || headings.length === 0) {
                headingTreeContainer.innerHTML = '<div style="padding: 24px; text-align: center; color: #94a3b8; font-size: 14px;">No headings found in this document.</div>';
                return;
            }

            let filtered = headings;
            if (filter === 'h1') filtered = headings.filter(h => h.level === 1);
            else if (filter === 'h2') filtered = headings.filter(h => h.level === 2);
            else if (filter === 'h3') filtered = headings.filter(h => h.level === 3);
            else if (filter === 'h4') filtered = headings.filter(h => h.level >= 4);

            if (filtered.length === 0) {
                headingTreeContainer.innerHTML = `<div style="padding: 24px; text-align: center; color: #94a3b8; font-size: 14px;">No headings match the "${filter.toUpperCase()}" filter.</div>`;
                return;
            }

            filtered.forEach(h => {
                const node = document.createElement('div');
                node.className = `headingNode nodeLevel-${h.level}`;
                
                const tagClass = `badge-h${h.level}`;
                const textContent = h.text ? escapeHtml(h.text) : '<span class="nodeEmpty">[Empty Heading Tag]</span>';
                
                let extraBadges = '';
                if (h.id) {
                    extraBadges += `<span><i class="fas fa-fingerprint"></i> #${escapeHtml(h.id)}</span>`;
                }

                node.innerHTML = `
                    <span class="tagBadge ${tagClass}">${h.tag}</span>
                    <div class="nodeTextWrap">
                        <div class="nodeText">${textContent}</div>
                        <div class="nodeMeta">
                            <span><i class="fas fa-text-width"></i> ${h.char_count} chars</span>
                            <span><i class="fas fa-font"></i> ${h.word_count} words</span>
                            <span>#${h.index} in DOM</span>
                            ${extraBadges}
                        </div>
                    </div>
                `;
                headingTreeContainer.appendChild(node);
            });
        }

        // Tree filter click
        document.querySelectorAll('.filterPill').forEach(pill => {
            pill.addEventListener('click', () => {
                document.querySelectorAll('.filterPill').forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                const filter = pill.getAttribute('data-filter');
                renderTree(currentHeadings, filter);
            });
        });

        // Copy Markdown
        btnCopyOutline.addEventListener('click', () => {
            if (!currentMarkdown) return;
            navigator.clipboard.writeText(currentMarkdown).then(() => {
                showToast('Markdown outline copied to clipboard!');
            }).catch(() => {
                const textarea = document.createElement('textarea');
                textarea.value = currentMarkdown;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                showToast('Markdown outline copied!');
            });
        });

        // Download Markdown
        btnDownloadOutline.addEventListener('click', () => {
            if (!currentMarkdown) return;
            const blob = new Blob([currentMarkdown], { type: 'text/markdown;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'heading-outline.md';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            showToast('Downloaded heading-outline.md');
        });

        // FAQ accordion toggle
        document.querySelectorAll('.faqQuestion').forEach(q => {
            q.addEventListener('click', () => {
                const item = q.parentElement;
                item.classList.toggle('open');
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

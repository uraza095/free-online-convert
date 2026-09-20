@extends('layouts.app', ['title' => ($tool['label'] ?? 'Meta Tag Extractor & Social Graph Inspector') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .metaToolWrap {
        max-width: 1240px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .metaHero {
        text-align: center;
        margin-bottom: 28px;
    }

    .metaBadge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 99px;
        background: rgba(59, 130, 246, 0.1);
        color: #2563eb;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 1px solid rgba(59, 130, 246, 0.25);
        margin-bottom: 12px;
    }

    .metaTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .metaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 760px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .metaCard {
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
    .inputGroup {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .urlInput {
        flex: 1;
        min-width: 280px;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 13px 18px;
        background: #f8fafc;
        font-size: 15px;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
    }

    .urlInput:focus {
        background: #ffffff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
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
        min-height: 150px;
        resize: vertical;
        box-sizing: border-box;
    }

    .htmlTextarea:focus {
        background: #ffffff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
    }

    .btnExtract {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff;
        border: none;
        padding: 13px 28px;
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
        box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
    }

    .btnExtract:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .btnExtract:disabled {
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
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    /* Score Header Banner */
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

    /* Result Navigation Tabs */
    .resultNavTabs {
        display: flex;
        gap: 6px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 14px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
        overflow-x: auto;
    }

    .resultNavBtn {
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 13px;
        font-weight: 800;
        padding: 9px 16px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .resultNavBtn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .resultPane {
        display: none;
    }

    .resultPane.active {
        display: block;
    }

    /* Tag Display Grid */
    .tagGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 16px;
    }

    .tagCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
        transition: all 0.15s ease;
    }

    .tagCard:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .tagHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .tagName {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
    }

    .tagBadgeStatus {
        font-size: 10px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 99px;
    }

    .badge-present { background: #dcfce7; color: #15803d; }
    .badge-missing { background: #fee2e2; color: #dc2626; }
    .badge-warning { background: #fef3c7; color: #b45309; }

    .tagContentVal {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
        line-height: 1.5;
    }

    .tagMissingVal {
        color: #94a3b8;
        font-style: italic;
        font-size: 13px;
    }

    /* Diagnostics Callouts */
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

    .issueCritical { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
    .issueWarning { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .issueInfo { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }
    .issueSuccess { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }

    /* Raw Table */
    .rawTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .rawTable th {
        background: #f8fafc;
        padding: 10px 16px;
        font-weight: 800;
        font-size: 11px;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
    }

    .rawTable td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        word-break: break-all;
    }

    .rawTable tr:last-child td {
        border-bottom: none;
    }

    .rawTable tr:hover {
        background: #fbfcfe;
    }

    /* Code Snippet Box */
    .codeBoxWrap {
        margin-top: 24px;
        background: #0f172a;
        border-radius: 20px;
        padding: 20px;
        color: #f8fafc;
    }

    .codeHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        flex-wrap: wrap;
        gap: 8px;
    }

    .btnCopyCode {
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btnCopyCode:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .codeBox {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12px;
        line-height: 1.6;
        color: #38bdf8;
        white-space: pre-wrap;
        word-break: break-all;
        max-height: 340px;
        overflow-y: auto;
        margin: 0;
    }

    /* Previews */
    .previewContainer {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
    }

    .previewCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
    }

    .previewImgBox {
        width: 100%;
        height: 180px;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .previewImgBox img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Educational Section & FAQ */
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
        background: rgba(59, 130, 246, 0.1);
        color: #2563eb;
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

<div class="metaToolWrap">
    <div class="metaHero">
        <div class="metaBadge">
            <i class="fas fa-tags"></i> On-Page Meta Tag Extractor &amp; Audit
        </div>
        <h1 class="metaTitle">{{ $tool['label'] ?? 'Meta Tag Extractor & Inspector' }}</h1>
        <p class="metaSub">
            Inspect title tags, meta descriptions, Open Graph, Twitter Cards, canonical links, and robots directives from any live website URL or raw HTML document with SEO compliance auditing.
        </p>
    </div>

    <!-- Input Card -->
    <div class="metaCard">
        <div class="tabButtons">
            <button class="tabBtn active" id="tabBtnUrl" type="button">
                <i class="fas fa-globe"></i> Live Webpage URL
            </button>
            <button class="tabBtn" id="tabBtnHtml" type="button">
                <i class="fas fa-code"></i> Paste Raw HTML
            </button>
        </div>

        <form id="metaForm">
            @csrf
            <!-- URL Tab -->
            <div class="tabContent active" id="tabContentUrl">
                <div class="inputGroup">
                    <input 
                        type="url" 
                        class="urlInput" 
                        id="targetUrl" 
                        placeholder="https://example.com/blog-post" 
                        required 
                        autocomplete="off"
                    />
                    <button type="submit" class="btnExtract" id="btnSubmit">
                        <i class="fas fa-magnifying-glass"></i>
                        <span>Extract Meta Tags</span>
                    </button>
                </div>
                <div class="presetBar">
                    <span>Try sample URLs:</span>
                    <button type="button" class="presetBtn" data-url="https://github.com">GitHub</button>
                    <button type="button" class="presetBtn" data-url="https://en.wikipedia.org/wiki/Search_engine_optimization">Wikipedia SEO</button>
                    <button type="button" class="presetBtn" data-url="https://free-online-convert.com">Free Online Convert</button>
                </div>
            </div>

            <!-- HTML Tab -->
            <div class="tabContent" id="tabContentHtml">
                <textarea 
                    class="htmlTextarea" 
                    id="rawHtmlInput" 
                    placeholder="Paste your HTML <head> or full source code here (e.g. <head><title>My Site</title><meta name='description' content='...'></head>)..."
                ></textarea>
                <div style="margin-top: 12px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="btnExtract" id="btnSubmitHtml">
                        <i class="fas fa-magnifying-glass"></i>
                        <span>Analyze HTML Meta</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Loading State -->
    <div id="loadingCard" class="metaCard" style="display: none; text-align: center; padding: 48px 24px;">
        <i class="fas fa-circle-notch fa-spin" style="font-size: 36px; color: #3b82f6; margin-bottom: 16px;"></i>
        <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0;">Crawling &amp; Extracting Meta Tags...</h3>
        <p style="font-size: 14px; color: #64748b; margin: 0;">Parsing HTML DOM, reading Open Graph &amp; Twitter Card tags, and running SEO diagnostics.</p>
    </div>

    <!-- Results Section -->
    <div id="resultsSection" style="display: none;">
        
        <!-- Score Banner -->
        <div class="scoreBanner">
            <div style="display: flex; align-items: center; gap: 20px;">
                <div class="scoreCircleBox" id="scoreCircleBox" style="background: rgba(16, 185, 129, 0.15); color: #10b981; border-color: rgba(16, 185, 129, 0.4);">
                    <span class="scoreValLarge" id="scoreVal">95</span>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.05em;">Meta Health Score</div>
                    <div style="font-size: 16px; font-weight: 800; color: #ffffff; margin-top: 2px;" id="scoreLabel">Excellent Meta Setup</div>
                    <div style="font-size: 12px; color: #cbd5e1; font-family: ui-monospace, monospace; margin-top: 4px;" id="testedUrlDisplay">https://example.com</div>
                </div>
            </div>

            <div class="scoreCategoryGroup">
                <div class="scoreCategoryItem">
                    <div class="scoreCatLabel">Total Tags</div>
                    <div class="scoreCatValue" style="color: #38bdf8;" id="cntTotalMeta">18</div>
                </div>
                <div class="scoreCategoryItem">
                    <div class="scoreCatLabel">Open Graph</div>
                    <div class="scoreCatValue" style="color: #10b981;" id="cntOgFound">Active</div>
                </div>
                <div class="scoreCategoryItem">
                    <div class="scoreCatLabel">Twitter Cards</div>
                    <div class="scoreCatValue" style="color: #fb923c;" id="cntTwFound">Active</div>
                </div>
            </div>
        </div>

        <!-- Result View Tabs -->
        <div class="resultNavTabs">
            <button type="button" class="resultNavBtn active" data-pane="panePrimary">
                <i class="fas fa-file-lines"></i> Primary SEO Tags
            </button>
            <button type="button" class="resultNavBtn" data-pane="paneSocial">
                <i class="fas fa-share-nodes"></i> Open Graph &amp; Twitter
            </button>
            <button type="button" class="resultNavBtn" data-pane="panePreviews">
                <i class="fas fa-eye"></i> SERP &amp; Social Previews
            </button>
            <button type="button" class="resultNavBtn" data-pane="paneDiagnostics">
                <i class="fas fa-clipboard-check"></i> SEO Diagnostics
            </button>
            <button type="button" class="resultNavBtn" data-pane="paneRaw">
                <i class="fas fa-table-list"></i> All Meta Tags (<span id="rawCountBadge">0</span>)
            </button>
        </div>

        <!-- Pane 1: Primary Tags -->
        <div class="resultPane active" id="panePrimary">
            <div class="tagGrid">
                <!-- Title -->
                <div class="tagCard" style="grid-column: 1 / -1;">
                    <div class="tagHeader">
                        <span class="tagName">&lt;title&gt; Page Title</span>
                        <span class="tagBadgeStatus badge-present" id="badgeTitle">Present</span>
                    </div>
                    <div class="tagContentVal" id="valTitle" style="font-size: 16px; font-weight: 800;">-</div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 6px;" id="metaTitleLen">0 chars (Optimal: 40-60)</div>
                </div>

                <!-- Description -->
                <div class="tagCard" style="grid-column: 1 / -1;">
                    <div class="tagHeader">
                        <span class="tagName">&lt;meta name="description"&gt;</span>
                        <span class="tagBadgeStatus badge-present" id="badgeDesc">Present</span>
                    </div>
                    <div class="tagContentVal" id="valDesc">-</div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 6px;" id="metaDescLen">0 chars (Optimal: 120-160)</div>
                </div>

                <!-- Canonical -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">Canonical Link</span>
                        <span class="tagBadgeStatus badge-present" id="badgeCanonical">Present</span>
                    </div>
                    <div class="tagContentVal font-code" id="valCanonical" style="font-size: 13px;">-</div>
                </div>

                <!-- Robots -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">Robots Meta</span>
                        <span class="tagBadgeStatus badge-present" id="badgeRobots">Present</span>
                    </div>
                    <div class="tagContentVal" id="valRobots">index, follow</div>
                </div>

                <!-- Viewport -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">Mobile Viewport</span>
                        <span class="tagBadgeStatus badge-present" id="badgeViewport">Present</span>
                    </div>
                    <div class="tagContentVal font-code" id="valViewport" style="font-size: 13px;">width=device-width, initial-scale=1</div>
                </div>

                <!-- Charset -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">Character Set</span>
                        <span class="tagBadgeStatus badge-present">Declared</span>
                    </div>
                    <div class="tagContentVal" id="valCharset">UTF-8</div>
                </div>

                <!-- Language -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">HTML Language</span>
                        <span class="tagBadgeStatus badge-present" id="badgeLang">Declared</span>
                    </div>
                    <div class="tagContentVal" id="valLang">en</div>
                </div>

                <!-- Author -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">Author</span>
                        <span class="tagBadgeStatus badge-present" id="badgeAuthor">Optional</span>
                    </div>
                    <div class="tagContentVal" id="valAuthor">-</div>
                </div>
            </div>
        </div>

        <!-- Pane 2: Open Graph & Twitter -->
        <div class="resultPane" id="paneSocial">
            <div class="tagGrid">
                <!-- OG Image Box -->
                <div class="tagCard" style="grid-column: 1 / -1; display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
                    <div style="width: 140px; height: 90px; background: #f1f5f9; border-radius: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <img src="" id="valOgImgThumb" style="width: 100%; height: 100%; object-fit: cover; display: none;" onerror="this.style.display='none'; document.getElementById('thumbPlaceholder').style.display='block';" onload="this.style.display='block'; document.getElementById('thumbPlaceholder').style.display='none';" />
                        <span style="font-size: 11px; color: #94a3b8; font-weight: 600;" id="thumbPlaceholder">No Image</span>
                    </div>
                    <div style="flex: 1; min-width: 240px;">
                        <div class="tagHeader">
                            <span class="tagName">og:image</span>
                            <span class="tagBadgeStatus badge-present" id="badgeOgImage">Present</span>
                        </div>
                        <div class="tagContentVal font-code" id="valOgImage" style="font-size: 13px;">-</div>
                        <div style="font-size: 11px; color: #64748b; margin-top: 4px;" id="valOgImageAlt">Alt: -</div>
                    </div>
                </div>

                <!-- og:title -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">og:title</span>
                        <span class="tagBadgeStatus badge-present" id="badgeOgTitle">Present</span>
                    </div>
                    <div class="tagContentVal" id="valOgTitle">-</div>
                </div>

                <!-- og:description -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">og:description</span>
                        <span class="tagBadgeStatus badge-present" id="badgeOgDesc">Present</span>
                    </div>
                    <div class="tagContentVal" id="valOgDesc">-</div>
                </div>

                <!-- og:url -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">og:url</span>
                        <span class="tagBadgeStatus badge-present" id="badgeOgUrl">Present</span>
                    </div>
                    <div class="tagContentVal font-code" id="valOgUrl" style="font-size: 13px;">-</div>
                </div>

                <!-- og:site_name -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">og:site_name</span>
                        <span class="tagBadgeStatus badge-present" id="badgeOgSite">Present</span>
                    </div>
                    <div class="tagContentVal" id="valOgSite">-</div>
                </div>

                <!-- og:type -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">og:type</span>
                        <span class="tagBadgeStatus badge-present">Present</span>
                    </div>
                    <div class="tagContentVal" id="valOgType">website</div>
                </div>

                <!-- twitter:card -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">twitter:card</span>
                        <span class="tagBadgeStatus badge-present" id="badgeTwCard">Present</span>
                    </div>
                    <div class="tagContentVal" id="valTwCard">summary_large_image</div>
                </div>

                <!-- twitter:site -->
                <div class="tagCard">
                    <div class="tagHeader">
                        <span class="tagName">twitter:site / :creator</span>
                        <span class="tagBadgeStatus badge-present" id="badgeTwSite">Present</span>
                    </div>
                    <div class="tagContentVal" id="valTwSite">-</div>
                </div>
            </div>
        </div>

        <!-- Pane 3: Previews -->
        <div class="resultPane" id="panePreviews">
            <div class="previewContainer">
                <!-- Google SERP -->
                <div>
                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 12px 0;">Google Search Result Snippet</h4>
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
                        <div style="font-size: 12px; color: #202124; display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span style="font-weight: 600;" id="prevSerpDomain">example.com</span>
                            <span style="color: #70757a;">› page</span>
                        </div>
                        <div style="font-size: 18px; font-weight: 500; color: #1a0dab; line-height: 1.3; margin-bottom: 4px;" id="prevSerpTitle">Your Webpage Title</div>
                        <div style="font-size: 13px; color: #4d5156; line-height: 1.5;" id="prevSerpDesc">Your webpage meta description snippet...</div>
                    </div>
                </div>

                <!-- Facebook Social Card -->
                <div>
                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 12px 0;">Social Link Preview (Facebook / LinkedIn)</h4>
                    <div class="previewCard">
                        <div class="previewImgBox">
                            <img src="" id="prevSocialImg" alt="OG Preview" onerror="this.style.display='none';" onload="this.style.display='block';" />
                        </div>
                        <div style="padding: 12px 16px; background: #f0f2f5;">
                            <div style="font-size: 11px; text-transform: uppercase; color: #65676b; font-weight: 700;" id="prevSocialDomain">EXAMPLE.COM</div>
                            <div style="font-size: 15px; font-weight: 700; color: #050505; line-height: 1.3; margin: 2px 0;" id="prevSocialTitle">Social Card Title</div>
                            <div style="font-size: 12px; color: #65676b; line-height: 1.4;" id="prevSocialDesc">Social card description...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pane 4: Diagnostics -->
        <div class="resultPane" id="paneDiagnostics">
            <div id="diagnosticsContainer">
                <!-- Dynamic Issues and Passed -->
            </div>
        </div>

        <!-- Pane 5: Raw Table -->
        <div class="resultPane" id="paneRaw">
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden;">
                <table class="rawTable">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th style="width: 200px;">Tag Name / Property</th>
                            <th>Content Value</th>
                        </tr>
                    </thead>
                    <tbody id="rawMetaTableBody">
                        <!-- Dynamic Raw Rows -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Generated Code Box -->
        <div class="codeBoxWrap">
            <div class="codeHeader">
                <span style="font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #ffffff;">Extracted HTML Meta Tags</span>
                <div style="display: flex; gap: 8px;">
                    <button type="button" class="btnCopyCode" id="btnCopyMeta">
                        <i class="fas fa-copy"></i>
                        <span>Copy Meta Tags</span>
                    </button>
                    <button type="button" class="btnCopyCode" id="btnDownloadMeta">
                        <i class="fas fa-download"></i>
                        <span>Download .html</span>
                    </button>
                </div>
            </div>
            <pre class="codeBox" id="metaOutputCode">&lt;!-- Meta tags will appear here --&gt;</pre>
        </div>

    </div>

    <!-- Educational Guide & FAQ -->
    <div class="guideSection">
        <h2 class="guideHeading">Why Meta Tag Inspection is Vital for On-Page SEO</h2>
        
        <div class="guideGrid">
            <div class="guideCard">
                <div class="guideCardIcon">
                    <i class="fas fa-magnifying-glass"></i>
                </div>
                <div class="guideCardTitle">Search Engine Snippet Control</div>
                <div class="guideCardText">
                    Your <code>&lt;title&gt;</code> and <code>&lt;meta name="description"&gt;</code> determine how your link appears in Google SERP results, directly impacting organic click-through rates.
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="fas fa-link"></i>
                </div>
                <div class="guideCardTitle">Canonical Authority &amp; Duplicate Prevention</div>
                <div class="guideCardText">
                    Specifying an explicit <code>&lt;link rel="canonical"&gt;</code> prevents self-cannibalization across HTTP/HTTPS, www vs non-www, and URL query tracking parameters.
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div class="guideCardTitle">Robots &amp; Indexing Guardrails</div>
                <div class="guideCardText">
                    Accidental <code>noindex</code> directives or missing mobile <code>viewport</code> tags can prevent search bots from indexing your pages or tank mobile-friendliness scores.
                </div>
            </div>
        </div>

        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 30px 0 16px 0;">Frequently Asked Questions</h3>
        
        <div class="faqList">
            <div class="faqItem">
                <div class="faqQuestion">
                    <span>What is the optimal length for an SEO title and meta description?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    The optimal length for an SEO <code>&lt;title&gt;</code> is <strong>40 to 60 characters</strong> (or under 600 pixels). The optimal length for a <code>&lt;meta name="description"&gt;</code> is <strong>120 to 160 characters</strong>. Exceeding these limits causes Google to truncate your snippet with an ellipsis (...).
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>What happens if my webpage is missing Open Graph tags?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    When links are shared on Facebook, LinkedIn, Twitter, or Discord, the platform crawlers attempt to guess thumbnail images and summary text. Without explicit <code>og:title</code>, <code>og:description</code>, and <code>og:image</code> tags, shares will often render broken, unstyled, or without an eye-catching thumbnail image.
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>Does Google use the keywords meta tag for search rankings?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    No. Google officially announced back in 2009 that it completely ignores the <code>&lt;meta name="keywords"&gt;</code> tag for search ranking purposes due to past historical spam abuse. However, clear title and description tags remain critical.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="toastNotify" id="toastNotify">
    <i class="fas fa-check-circle" style="color: #10b981;"></i>
    <span id="toastMsg">Meta tags copied to clipboard!</span>
</div>

<script>
    (function () {
        const tabBtnUrl = document.getElementById('tabBtnUrl');
        const tabBtnHtml = document.getElementById('tabBtnHtml');
        const tabContentUrl = document.getElementById('tabContentUrl');
        const tabContentHtml = document.getElementById('tabContentHtml');

        const metaForm = document.getElementById('metaForm');
        const targetUrl = document.getElementById('targetUrl');
        const rawHtmlInput = document.getElementById('rawHtmlInput');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnSubmitHtml = document.getElementById('btnSubmitHtml');

        const loadingCard = document.getElementById('loadingCard');
        const resultsSection = document.getElementById('resultsSection');

        const scoreCircleBox = document.getElementById('scoreCircleBox');
        const scoreVal = document.getElementById('scoreVal');
        const scoreLabel = document.getElementById('scoreLabel');
        const testedUrlDisplay = document.getElementById('testedUrlDisplay');
        const cntTotalMeta = document.getElementById('cntTotalMeta');
        const cntOgFound = document.getElementById('cntOgFound');
        const cntTwFound = document.getElementById('cntTwFound');

        const valTitle = document.getElementById('valTitle');
        const metaTitleLen = document.getElementById('metaTitleLen');
        const badgeTitle = document.getElementById('badgeTitle');

        const valDesc = document.getElementById('valDesc');
        const metaDescLen = document.getElementById('metaDescLen');
        const badgeDesc = document.getElementById('badgeDesc');

        const valCanonical = document.getElementById('valCanonical');
        const valRobots = document.getElementById('valRobots');
        const valViewport = document.getElementById('valViewport');
        const valCharset = document.getElementById('valCharset');
        const valLang = document.getElementById('valLang');
        const valAuthor = document.getElementById('valAuthor');

        const valOgImgThumb = document.getElementById('valOgImgThumb');
        const valOgImage = document.getElementById('valOgImage');
        const valOgImageAlt = document.getElementById('valOgImageAlt');
        const valOgTitle = document.getElementById('valOgTitle');
        const valOgDesc = document.getElementById('valOgDesc');
        const valOgUrl = document.getElementById('valOgUrl');
        const valOgSite = document.getElementById('valOgSite');
        const valOgType = document.getElementById('valOgType');

        const valTwCard = document.getElementById('valTwCard');
        const valTwSite = document.getElementById('valTwSite');

        const prevSerpDomain = document.getElementById('prevSerpDomain');
        const prevSerpTitle = document.getElementById('prevSerpTitle');
        const prevSerpDesc = document.getElementById('prevSerpDesc');

        const prevSocialImg = document.getElementById('prevSocialImg');
        const prevSocialDomain = document.getElementById('prevSocialDomain');
        const prevSocialTitle = document.getElementById('prevSocialTitle');
        const prevSocialDesc = document.getElementById('prevSocialDesc');

        const diagnosticsContainer = document.getElementById('diagnosticsContainer');
        const rawMetaTableBody = document.getElementById('rawMetaTableBody');
        const rawCountBadge = document.getElementById('rawCountBadge');
        const metaOutputCode = document.getElementById('metaOutputCode');

        const btnCopyMeta = document.getElementById('btnCopyMeta');
        const btnDownloadMeta = document.getElementById('btnDownloadMeta');

        const toastNotify = document.getElementById('toastNotify');
        const toastMsg = document.getElementById('toastMsg');

        let activeTab = 'url';
        let currentMetaReport = null;

        function showToast(msg) {
            toastMsg.textContent = msg;
            toastNotify.classList.add('show');
            setTimeout(() => toastNotify.classList.remove('show'), 2500);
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
                runExtraction({ url: targetUrl.value });
            });
        });

        // Result Pane Switcher
        document.querySelectorAll('.resultNavBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.resultNavBtn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const paneId = btn.getAttribute('data-pane');
                document.querySelectorAll('.resultPane').forEach(p => p.classList.remove('active'));
                document.getElementById(paneId).classList.add('active');
            });
        });

        // Form Submit
        metaForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (activeTab === 'url') {
                const url = targetUrl.value.trim();
                if (!url) return;
                runExtraction({ url: url });
            } else {
                const html = rawHtmlInput.value.trim();
                if (!html) {
                    alert('Please paste some HTML to inspect.');
                    return;
                }
                runExtraction({ html: html });
            }
        });

        async function runExtraction(payload) {
            loadingCard.style.display = 'block';
            resultsSection.style.display = 'none';
            btnSubmit.disabled = true;
            if (btnSubmitHtml) btnSubmitHtml.disabled = true;

            try {
                const response = await fetch('/api/seo/meta-tag-extractor', {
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
                    alert(res.message || 'Could not extract meta tags from this source.');
                    return;
                }

                currentMetaReport = res.data;
                renderReport(res.data, res.source);
            } catch (err) {
                console.error(err);
                alert('Network error while extracting meta tags.');
            } finally {
                loadingCard.style.display = 'none';
                btnSubmit.disabled = false;
                if (btnSubmitHtml) btnSubmitHtml.disabled = false;
            }
        }

        function renderReport(data, source) {
            // 1. Score & Overview
            const score = data.score ?? 85;
            scoreVal.textContent = score;
            scoreLabel.textContent = data.score_label || 'Meta Health';
            testedUrlDisplay.textContent = source || 'Inspected Page';
            cntTotalMeta.textContent = data.total_meta_count || 0;
            rawCountBadge.textContent = data.total_meta_count || 0;

            if (score >= 85) {
                scoreCircleBox.style.background = 'rgba(16, 185, 129, 0.15)';
                scoreCircleBox.style.color = '#10b981';
                scoreCircleBox.style.borderColor = 'rgba(16, 185, 129, 0.4)';
            } else if (score >= 60) {
                scoreCircleBox.style.background = 'rgba(245, 158, 11, 0.15)';
                scoreCircleBox.style.color = '#f59e0b';
                scoreCircleBox.style.borderColor = 'rgba(245, 158, 11, 0.4)';
            } else {
                scoreCircleBox.style.background = 'rgba(239, 68, 68, 0.15)';
                scoreCircleBox.style.color = '#ef4444';
                scoreCircleBox.style.borderColor = 'rgba(239, 68, 68, 0.4)';
            }

            const p = data.primary || {};
            const og = data.open_graph || {};
            const tw = data.twitter || {};

            cntOgFound.textContent = og['og:title'] ? 'Active' : 'Missing';
            cntOgFound.style.color = og['og:title'] ? '#10b981' : '#ef4444';

            cntTwFound.textContent = tw['twitter:card'] ? 'Active' : 'Missing';
            cntTwFound.style.color = tw['twitter:card'] ? '#10b981' : '#ef4444';

            // 2. Primary Meta
            valTitle.textContent = p.title || '[Missing <title> tag]';
            metaTitleLen.textContent = `${p.title_length || 0} characters (Optimal: 40-60)`;
            badgeTitle.className = p.title ? 'tagBadgeStatus badge-present' : 'tagBadgeStatus badge-missing';
            badgeTitle.textContent = p.title ? 'Present' : 'Missing';

            valDesc.textContent = p.description || '[Missing description]';
            metaDescLen.textContent = `${p.description_length || 0} characters (Optimal: 120-160)`;
            badgeDesc.className = p.description ? 'tagBadgeStatus badge-present' : 'tagBadgeStatus badge-missing';
            badgeDesc.textContent = p.description ? 'Present' : 'Missing';

            valCanonical.textContent = p.canonical || 'Not specified';
            valRobots.textContent = p.robots || 'index, follow (Default)';
            valViewport.textContent = p.viewport || 'Not specified';
            valCharset.textContent = p.charset || 'UTF-8';
            valLang.textContent = p.lang || 'Not declared';
            valAuthor.textContent = p.author || 'Not declared';

            // 3. Open Graph & Twitter
            if (og['og:image']) {
                valOgImgThumb.src = og['og:image'];
                valOgImage.textContent = og['og:image'];
                valOgImageAlt.textContent = 'Alt: ' + (og['og:image:alt'] || 'Not specified');
            } else {
                valOgImage.textContent = 'Not specified';
                valOgImgThumb.style.display = 'none';
                document.getElementById('thumbPlaceholder').style.display = 'block';
            }

            valOgTitle.textContent = og['og:title'] || 'Not specified';
            valOgDesc.textContent = og['og:description'] || 'Not specified';
            valOgUrl.textContent = og['og:url'] || 'Not specified';
            valOgSite.textContent = og['og:site_name'] || 'Not specified';
            valOgType.textContent = og['og:type'] || 'website';

            valTwCard.textContent = tw['twitter:card'] || 'Not specified';
            valTwSite.textContent = (tw['twitter:site'] || '') + (tw['twitter:creator'] ? ' / ' + tw['twitter:creator'] : '');

            // 4. Previews
            let host = 'example.com';
            try {
                if (source && /^https?:\/\//i.test(source)) {
                    host = new URL(source).hostname;
                }
            } catch(e) {}

            prevSerpDomain.textContent = host;
            prevSerpTitle.textContent = p.title || 'Webpage Title';
            prevSerpDesc.textContent = p.description || 'Meta description snippet...';

            prevSocialDomain.textContent = host.toUpperCase();
            prevSocialTitle.textContent = og['og:title'] || p.title || 'Social Card Title';
            prevSocialDesc.textContent = og['og:description'] || p.description || 'Social description snippet...';
            if (og['og:image']) {
                prevSocialImg.src = og['og:image'];
            } else {
                prevSocialImg.style.display = 'none';
            }

            // 5. Diagnostics
            diagnosticsContainer.innerHTML = '';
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
                        <i class="fas ${icon}" style="margin-top: 2px;"></i>
                        <div>
                            <strong>${escapeHtml(issue.title)}</strong>
                            <div>${escapeHtml(issue.description)}</div>
                        </div>
                    `;
                    diagnosticsContainer.appendChild(card);
                });
            }

            if (data.passed && data.passed.length > 0) {
                data.passed.forEach(p => {
                    const card = document.createElement('div');
                    card.className = 'issueCard issueSuccess';
                    card.innerHTML = `
                        <i class="fas fa-check-circle" style="margin-top: 2px;"></i>
                        <div>
                            <strong>${escapeHtml(p.title)}</strong>
                            <div>${escapeHtml(p.description)}</div>
                        </div>
                    `;
                    diagnosticsContainer.appendChild(card);
                });
            }

            // 6. Raw Meta Table
            rawMetaTableBody.innerHTML = '';
            const allTags = data.all_tags || [];
            allTags.forEach((t, idx) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td style="color: #94a3b8; font-weight: 700;">${idx + 1}</td>
                    <td style="font-family: ui-monospace, monospace; font-weight: 700; color: #2563eb;">${escapeHtml(t.name)}</td>
                    <td style="font-family: ui-monospace, monospace; font-size: 12px;">${escapeHtml(t.content || '')}</td>
                `;
                rawMetaTableBody.appendChild(tr);
            });

            // 7. Clean Output HTML
            let outHtml = `<!-- Primary SEO Tags -->\n`;
            if (p.title) outHtml += `<title>${escapeHtml(p.title)}</title>\n`;
            if (p.description) outHtml += `<meta name="description" content="${escapeHtml(p.description)}" />\n`;
            if (p.canonical) outHtml += `<link rel="canonical" href="${escapeHtml(p.canonical)}" />\n`;
            if (p.robots) outHtml += `<meta name="robots" content="${escapeHtml(p.robots)}" />\n`;
            if (p.viewport) outHtml += `<meta name="viewport" content="${escapeHtml(p.viewport)}" />\n\n`;

            if (og['og:title'] || og['og:image']) {
                outHtml += `<!-- Open Graph / Facebook -->\n`;
                for (const k in og) {
                    if (og[k]) outHtml += `<meta property="${k}" content="${escapeHtml(og[k])}" />\n`;
                }
                outHtml += `\n`;
            }

            if (tw['twitter:card'] || tw['twitter:title']) {
                outHtml += `<!-- Twitter / X -->\n`;
                for (const k in tw) {
                    if (tw[k]) outHtml += `<meta name="${k}" content="${escapeHtml(tw[k])}" />\n`;
                }
            }

            metaOutputCode.textContent = outHtml;

            resultsSection.style.display = 'block';
            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Copy Meta Tags
        btnCopyMeta.addEventListener('click', () => {
            navigator.clipboard.writeText(metaOutputCode.textContent).then(() => {
                showToast('Meta tags copied to clipboard!');
            }).catch(() => {
                const ta = document.createElement('textarea');
                ta.value = metaOutputCode.textContent;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                showToast('Meta tags copied!');
            });
        });

        // Download Meta Tags
        btnDownloadMeta.addEventListener('click', () => {
            const blob = new Blob([metaOutputCode.textContent], { type: 'text/html;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'extracted-meta-tags.html';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            showToast('Downloaded extracted-meta-tags.html');
        });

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

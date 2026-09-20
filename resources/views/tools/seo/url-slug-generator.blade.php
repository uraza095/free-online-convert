@extends('layouts.app', ['title' => ($tool['label'] ?? 'URL Slug Generator') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .slugToolWrap {
        max-width: 1200px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .slugHero {
        text-align: center;
        margin-bottom: 30px;
    }

    .slugBadge {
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
        border: 1px solid rgba(255, 107, 0, 0.2);
        margin-bottom: 12px;
    }

    .slugTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .slugSub {
        font-size: 15px;
        color: #64748b;
        max-width: 740px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .slugGrid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        gap: 28px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .slugGrid {
            grid-template-columns: 1fr;
        }
    }

    .slugCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 40px -10px rgba(15, 23, 42, 0.06);
    }

    .slugSectionHeading {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 16px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .slugTabsHeader {
        display: flex;
        gap: 6px;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 14px;
        margin-bottom: 18px;
        border: 1px solid #e2e8f0;
    }

    .slugTabBtn {
        flex: 1;
        padding: 8px 12px;
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
        background: transparent;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .slugTabBtn:hover {
        color: #0f172a;
    }

    .slugTabBtn.active {
        background: #ffffff;
        color: #ff6b00;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .slugFormGroup {
        margin-bottom: 16px;
    }

    .slugLabel {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        font-weight: 800;
        color: #334155;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .slugInput, .slugSelect, .slugTextarea {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 14px;
        font-size: 14px;
        color: #0f172a;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        font-family: inherit;
    }

    .slugInput:focus, .slugSelect:focus, .slugTextarea:focus {
        border-color: #ff6b00;
        box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.15);
    }

    .slugInput::placeholder, .slugTextarea::placeholder {
        color: #94a3b8;
    }

    .slugOptionGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .slugToggleBox {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        cursor: pointer;
        user-select: none;
        transition: all 0.15s;
    }

    .slugToggleBox:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .slugToggleBox input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #ff6b00;
        cursor: pointer;
    }

    .slugToggleLabel {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
    }

    /* Output Section Styles */
    .slugOutputWrap {
        display: flex;
        flex-direction: column;
        gap: 18px;
        position: sticky;
        top: 24px;
    }

    .slugResultCard {
        background: #ffffff;
        border: 1.5px solid #ff6b00;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 12px 32px -8px rgba(255, 107, 0, 0.15);
    }

    .slugResultHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .slugResultTitle {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #ff6b00;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .slugDisplayBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        word-break: break-all;
        line-height: 1.5;
        min-height: 24px;
    }

    .slugMetaRow {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 10px;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
        flex-wrap: wrap;
    }

    .slugMetaBadge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 800;
        font-size: 11px;
    }

    .slugBadgeOptimal { background: #dcfce7; color: #15803d; }
    .slugBadgeShort { background: #fef3c7; color: #b45309; }
    .slugBadgeLong { background: #fee2e2; color: #b91c1c; }

    .slugUrlPreviewBox {
        background: #0f172a;
        border-radius: 16px;
        padding: 16px;
        color: #e2e8f0;
        border: 1px solid #1e293b;
    }

    .slugUrlPreviewTitle {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #94a3b8;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .slugUrlText {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13px;
        color: #38bdf8;
        word-break: break-all;
        line-height: 1.5;
    }

    .slugUrlText .slugHighlight {
        color: #fb923c;
        font-weight: 800;
        background: rgba(251, 146, 60, 0.1);
        padding: 2px 4px;
        border-radius: 4px;
    }

    .slugBtnGroup {
        display: flex;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }

    .slugActionBtn {
        flex: 1;
        min-width: 140px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 800;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.15s ease;
        border: none;
    }

    .slugBtnPrimary {
        background: #ff6b00;
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(255, 107, 0, 0.3);
    }

    .slugBtnPrimary:hover {
        background: #e05e00;
    }

    .slugBtnPrimary.copied {
        background: #10b981;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
    }

    .slugBtnSecondary {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }

    .slugBtnSecondary:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .slugPresetsWrap {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }

    .slugPresetChip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }

    .slugPresetChip:hover {
        background: #fff7ed;
        border-color: #ffedd5;
        color: #c2410c;
    }

    .slugGuideSection {
        margin-top: 48px;
        padding-top: 36px;
        border-top: 1px solid #e2e8f0;
    }

    .slugGuideGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 18px;
        margin: 20px 0;
    }

    .slugGuideCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .slugGuideCardTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .slugGuideCardText {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.6;
        margin: 0;
    }

    .slugFaqItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .slugFaqQuest {
        width: 100%;
        text-align: left;
        background: transparent;
        border: none;
        padding: 16px 20px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }

    .slugFaqQuest:hover {
        color: #ff6b00;
    }

    .slugFaqAns {
        display: none;
        padding: 0 20px 16px 20px;
        font-size: 13px;
        color: #475569;
        line-height: 1.6;
        border-top: 1px solid #f1f5f9;
        margin-top: 4px;
        padding-top: 12px;
    }

    .slugFaqAns.open {
        display: block;
    }
</style>

<div class="slugToolWrap">
    <!-- Hero Header -->
    <div class="slugHero">
        <div class="slugBadge">
            <i class="fas fa-link"></i> SEO Permalinks &bull; Clean URL Formatting
        </div>
        <h1 class="slugTitle">URL Slug Generator</h1>
        <p class="slugSub">
            Transform article headlines, blog titles, and product names into clean, readable, and search engine-optimized URL permalinks. Filter stop words, customize separators, and transliterate accented characters.
        </p>
    </div>

    <!-- Main Workspace -->
    <div class="slugGrid">
        <!-- LEFT: Input & Controls -->
        <div class="slugCard">
            <!-- Mode Switcher -->
            <div class="slugTabsHeader">
                <button type="button" class="slugTabBtn active" id="modeSingleBtn">
                    <i class="fas fa-file-alt"></i> Single Title Mode
                </button>
                <button type="button" class="slugTabBtn" id="modeBulkBtn">
                    <i class="fas fa-list"></i> Bulk / Multi-Line Mode
                </button>
            </div>

            <!-- Single Input Form -->
            <div id="singleInputSection">
                <div class="slugFormGroup">
                    <div class="slugLabel">
                        <span>Article / Page Title</span>
                        <span style="font-size: 11px; color: #94a3b8; text-transform: none;" id="inputLength">65 chars</span>
                    </div>
                    <textarea class="slugTextarea" id="titleInput" rows="3" placeholder="e.g. 10 Proven SEO Strategies to Boost Organic Traffic in 2026!">10 Proven SEO Strategies to Boost Organic Traffic in 2026!</textarea>

                    <div style="margin-top: 8px;">
                        <span style="font-size: 11px; font-weight: 700; color: #64748b;">Quick Presets:</span>
                        <div class="slugPresetsWrap">
                            <span class="slugPresetChip" data-preset="10 Proven SEO Strategies to Boost Organic Traffic in 2026!">SEO Guide</span>
                            <span class="slugPresetChip" data-preset="Comment préparer un café espresso parfait à la maison?">Accented French</span>
                            <span class="slugPresetChip" data-preset="Python 3.12: The Ultimate Beginner's Complete Tutorial & Cheat Sheet (100% Free)">Tech Tutorial</span>
                            <span class="slugPresetChip" data-preset="Top 15 Best Noise-Cancelling Headphones Under $200 (2026 Review)">Ecommerce Review</span>
                        </div>
                    </div>
                </div>

                <div class="slugFormGroup">
                    <label class="slugLabel">Domain / Base URL Prefix (Optional)</label>
                    <input type="text" class="slugInput" id="domainPrefixInput" placeholder="https://example.com/blog/" value="https://example.com/blog/">
                </div>
            </div>

            <!-- Bulk Input Form -->
            <div id="bulkInputSection" style="display: none;">
                <div class="slugFormGroup">
                    <div class="slugLabel">
                        <span>Enter Titles (One Per Line)</span>
                        <span style="font-size: 11px; color: #94a3b8; text-transform: none;" id="bulkCount">4 lines</span>
                    </div>
                    <textarea class="slugTextarea" id="bulkInput" rows="7" placeholder="Paste multiple titles here, one per line...">10 Proven SEO Strategies to Boost Organic Traffic in 2026!
The Ultimate Guide to Schema Markup & JSON-LD
How to Choose the Best Running Shoes in 2026?
Top 5 Best Cloud Hosting Providers: Pros & Cons</textarea>
                </div>
            </div>

            <!-- Formatting Controls -->
            <div class="slugSectionHeading" style="margin-top: 20px;">
                <span><i class="fas fa-sliders-h" style="color: #ff6b00; margin-right: 6px;"></i> Formatting Options</span>
            </div>

            <div class="slugOptionGrid">
                <div class="slugFormGroup" style="margin-bottom: 0;">
                    <label class="slugLabel">Separator</label>
                    <select class="slugSelect" id="separatorSelect">
                        <option value="-" selected>Hyphen ( - ) [Recommended]</option>
                        <option value="_">Underscore ( _ )</option>
                        <option value=".">Dot ( . )</option>
                        <option value="/">Forward Slash ( / )</option>
                        <option value="">None (Concatenated)</option>
                    </select>
                </div>

                <div class="slugFormGroup" style="margin-bottom: 0;">
                    <label class="slugLabel">Letter Casing</label>
                    <select class="slugSelect" id="casingSelect">
                        <option value="lower" selected>lowercase (standard-seo)</option>
                        <option value="upper">UPPERCASE (STANDARD-SEO)</option>
                        <option value="title">Title Case (Standard-Seo)</option>
                        <option value="camel">camelCase (standardSeo)</option>
                        <option value="pascal">PascalCase (StandardSeo)</option>
                    </select>
                </div>
            </div>

            <div class="slugOptionGrid">
                <div class="slugFormGroup" style="margin-bottom: 0;">
                    <label class="slugLabel">Max Word / Char Limit</label>
                    <select class="slugSelect" id="lengthLimitSelect">
                        <option value="0" selected>Unlimited (Keep All)</option>
                        <option value="5">Trim to 5 Words</option>
                        <option value="7">Trim to 7 Words</option>
                        <option value="50">Trim to 50 Characters</option>
                        <option value="70">Trim to 70 Characters</option>
                    </select>
                </div>

                <div class="slugFormGroup" style="margin-bottom: 0;">
                    <label class="slugLabel">Number Handling</label>
                    <select class="slugSelect" id="numberHandlingSelect">
                        <option value="keep" selected>Keep Numbers (e.g. 2026)</option>
                        <option value="remove">Remove All Numbers</option>
                    </select>
                </div>
            </div>

            <!-- Filter Checkboxes -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 14px;">
                <label class="slugToggleBox">
                    <input type="checkbox" id="removeStopWordsCheck" checked>
                    <span class="slugToggleLabel">Remove Stop Words (a, the, in, to, for...)</span>
                </label>
                <label class="slugToggleBox">
                    <input type="checkbox" id="transliterateCheck" checked>
                    <span class="slugToggleLabel">Transliterate Accents (é &rarr; e, ü &rarr; u)</span>
                </label>
            </div>
        </div>

        <!-- RIGHT: Output & Live Preview -->
        <div class="slugOutputWrap">
            <!-- Single Mode Output -->
            <div id="singleOutputSection" class="slugResultCard">
                <div class="slugResultHeader">
                    <span class="slugResultTitle">
                        <i class="fas fa-check-circle"></i> Clean Generated URL Slug
                    </span>
                    <span class="slugMetaBadge slugBadgeOptimal" id="slugQualityBadge">Optimal Length</span>
                </div>

                <div class="slugDisplayBox" id="slugOutputDisplay">
                    10-proven-seo-strategies-boost-organic-traffic-2026
                </div>

                <div class="slugMetaRow">
                    <span><i class="fas fa-text-width"></i> <strong id="slugCharCount">51</strong> characters</span>
                    <span>&bull;</span>
                    <span><i class="fas fa-layer-group"></i> <strong id="slugWordCount">8</strong> words</span>
                </div>

                <div class="slugBtnGroup">
                    <button type="button" class="slugActionBtn slugBtnPrimary" id="copySlugBtn">
                        <i class="fas fa-copy"></i> <span id="copySlugBtnText">Copy Slug</span>
                    </button>
                    <button type="button" class="slugActionBtn slugBtnSecondary" id="copyFullUrlBtn">
                        <i class="fas fa-external-link-alt"></i> <span id="copyFullUrlBtnText">Copy Full URL</span>
                    </button>
                </div>

                <!-- Live URL Breadcrumb Simulator -->
                <div class="slugUrlPreviewBox" style="margin-top: 18px;">
                    <div class="slugUrlPreviewTitle">
                        <span>Full Browser URL Preview</span>
                        <i class="fas fa-globe" style="color: #38bdf8;"></i>
                    </div>
                    <div class="slugUrlText" id="fullUrlPreview">
                        https://example.com/blog/<span class="slugHighlight" id="fullUrlSlugPart">10-proven-seo-strategies-boost-organic-traffic-2026</span>
                    </div>
                </div>
            </div>

            <!-- Bulk Mode Output -->
            <div id="bulkOutputSection" class="slugResultCard" style="display: none;">
                <div class="slugResultHeader">
                    <span class="slugResultTitle">
                        <i class="fas fa-list-check"></i> Bulk Generated Slugs (<span id="bulkOutputCount">4</span>)
                    </span>
                </div>

                <textarea class="slugTextarea" id="bulkOutputDisplay" rows="9" readonly style="background: #f8fafc; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 13px; color: #0f172a;"></textarea>

                <div class="slugBtnGroup">
                    <button type="button" class="slugActionBtn slugBtnPrimary" id="copyBulkBtn">
                        <i class="fas fa-copy"></i> <span id="copyBulkBtnText">Copy All Slugs</span>
                    </button>
                    <button type="button" class="slugActionBtn slugBtnSecondary" id="downloadBulkCsvBtn">
                        <i class="fas fa-file-csv"></i> Download CSV
                    </button>
                </div>
            </div>

            <!-- Tips Box -->
            <div style="background: #fff7ed; border: 1px solid #fed7aa; border-radius: 16px; padding: 16px; color: #9a3412;">
                <div style="font-size: 13px; font-weight: 800; margin-bottom: 6px; display: flex; align-items: center; gap: 6px; color: #c2410c;">
                    <i class="fas fa-lightbulb"></i> SEO Permalinks Rule of Thumb
                </div>
                <p style="font-size: 12px; line-height: 1.5; color: #7c2d12; margin: 0;">
                    Keep URL permalinks between <strong>3 to 5 target words</strong> separated by hyphens. Avoid dates, uppercase characters, or query parameters in primary blog post slugs.
                </p>
            </div>
        </div>
    </div>

    <!-- Educational Guide & FAQs -->
    <div class="slugGuideSection">
        <h2 style="font-size: 24px; font-weight: 900; color: #0f172a; margin-bottom: 8px;">
            Best Practices for SEO-Friendly URL Slugs
        </h2>
        <p style="font-size: 14px; color: #64748b; line-height: 1.6; max-width: 900px; margin-bottom: 24px;">
            A well-structured URL slug is an important on-page SEO ranking signal. It helps search engines understand what your content is about and gives searchers a clear expectation of what page they will land on.
        </p>

        <div class="slugGuideGrid">
            <div class="slugGuideCard">
                <div class="slugGuideCardTitle">
                    <i class="fas fa-minus" style="color: #ff6b00;"></i> Hyphens Over Underscores
                </div>
                <p class="slugGuideCardText">
                    Google treats hyphens (<code style="color:#ff6b00;">-</code>) as space separators between individual words. Underscores (<code style="color:#ff6b00;">_</code>) are treated as characters connecting two tokens.
                </p>
            </div>
            <div class="slugGuideCard">
                <div class="slugGuideCardTitle">
                    <i class="fas fa-filter" style="color: #10b981;"></i> Filter Stop Words
                </div>
                <p class="slugGuideCardText">
                    Removing unnecessary filler words like "the", "a", "in", "with", "and" keeps your slug concise, memorable, and focused on core keywords.
                </p>
            </div>
            <div class="slugGuideCard">
                <div class="slugGuideCardTitle">
                    <i class="fas fa-font" style="color: #6366f1;"></i> Enforce Lowercase
                </div>
                <p class="slugGuideCardText">
                    Web servers (Linux, Nginx, Apache) are case-sensitive. Mixed casing can cause duplicate URL issues or 404 broken page errors.
                </p>
            </div>
            <div class="slugGuideCard">
                <div class="slugGuideCardTitle">
                    <i class="fas fa-globe-americas" style="color: #0284c7;"></i> Clean Accents &amp; Diacritics
                </div>
                <p class="slugGuideCardText">
                    Special international characters like <code style="color:#ff6b00;">café</code> should be transliterated into ASCII <code style="color:#ff6b00;">cafe</code> to prevent %20 encoded URL garbage.
                </p>
            </div>
        </div>

        <!-- FAQs Accordion -->
        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 36px 0 16px 0;">
            Frequently Asked Questions
        </h3>

        <div class="slugFaqItem">
            <button type="button" class="slugFaqQuest" onclick="toggleSlugFaq(this)">
                <span>Should I use hyphens or underscores in URL permalinks?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="slugFaqAns">
                Always use hyphens (<code style="color: #ff6b00;">-</code>). Google search algorithms explicitly treat hyphens as spaces between words (so "seo-tools" is understood as "seo tools"). Underscores (<code style="color: #ff6b00;">_</code>) are parsed as word joiners, so "seo_tools" is treated as one single continuous word.
            </div>
        </div>

        <div class="slugFaqItem">
            <button type="button" class="slugFaqQuest" onclick="toggleSlugFaq(this)">
                <span>How many words should an SEO URL slug contain?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="slugFaqAns">
                The recommended sweet spot is 3 to 5 words (approximately 30 to 60 characters). Shorter URLs have higher organic click-through rates (CTR), are easier to share on social media, and prevent mobile SERP truncation.
            </div>
        </div>

        <div class="slugFaqItem">
            <button type="button" class="slugFaqQuest" onclick="toggleSlugFaq(this)">
                <span>Does changing an existing page URL slug hurt SEO?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="slugFaqAns">
                If you modify an existing published URL slug, you MUST set up a <strong>301 Permanent Redirect</strong> from the old URL to the new URL. Without a 301 redirect, existing backlinks will break and lead to 404 errors, causing a drop in rankings.
            </div>
        </div>

        <div class="slugFaqItem">
            <button type="button" class="slugFaqQuest" onclick="toggleSlugFaq(this)">
                <span>Should I include dates or categories in URL slugs?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="slugFaqAns">
                Unless you run a high-volume news publication, avoid adding publish years or dates (like /2026/03/post-slug) to your permalink structure. Ever-green content with clean slug paths like /blog/post-slug allows you to update articles year after year without changing the URL.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let mode = 'single'; // 'single' or 'bulk'

    // English Stop Words List
    const STOP_WORDS = new Set([
        'a', 'about', 'above', 'after', 'again', 'against', 'all', 'am', 'an', 'and', 'any', 'are', 'aren\'t', 'as', 'at',
        'be', 'because', 'been', 'before', 'being', 'below', 'between', 'both', 'but', 'by',
        'can', 'can\'t', 'cannot', 'could', 'couldn\'t',
        'did', 'didn\'t', 'do', 'does', 'doesn\'t', 'doing', 'don\'t', 'down', 'during',
        'each', 'few', 'for', 'from', 'further',
        'had', 'hadn\'t', 'has', 'hasn\'t', 'have', 'haven\'t', 'having', 'he', 'he\'d', 'he\'ll', 'he\'s', 'her', 'here', 'here\'s', 'hers', 'herself', 'him', 'himself', 'his', 'how', 'how\'s',
        'i', 'i\'d', 'i\'ll', 'i\'m', 'i\'ve', 'if', 'in', 'into', 'is', 'isn\'t', 'it', 'it\'s', 'its', 'itself',
        'let\'s', 'me', 'more', 'most', 'mustn\'t', 'my', 'myself',
        'no', 'nor', 'not', 'of', 'off', 'on', 'once', 'only', 'or', 'other', 'ought', 'our', 'ours', 'ourselves', 'out', 'over', 'own',
        'same', 'shan\'t', 'she', 'she\'d', 'she\'ll', 'she\'s', 'should', 'shouldn\'t', 'so', 'some', 'such',
        'than', 'that', 'that\'s', 'the', 'their', 'theirs', 'them', 'themselves', 'then', 'there', 'there\'s', 'these', 'they', 'they\'d', 'they\'ll', 'they\'re', 'they\'ve', 'this', 'those', 'through', 'to', 'too',
        'under', 'until', 'up', 'very',
        'was', 'wasn\'t', 'we', 'we\'d', 'we\'ll', 'we\'re', 'we\'ve', 'were', 'weren\'t', 'what', 'what\'s', 'when', 'when\'s', 'where', 'where\'s', 'which', 'while', 'who', 'who\'s', 'whom', 'why', 'why\'s', 'with', 'won\'t', 'would', 'wouldn\'t',
        'you', 'you\'d', 'you\'ll', 'you\'re', 'you\'ve', 'your', 'yours', 'yourself', 'yourselves'
    ]);

    // DOM Elements
    const titleInput = document.getElementById('titleInput');
    const inputLength = document.getElementById('inputLength');
    const domainPrefixInput = document.getElementById('domainPrefixInput');
    const separatorSelect = document.getElementById('separatorSelect');
    const casingSelect = document.getElementById('casingSelect');
    const lengthLimitSelect = document.getElementById('lengthLimitSelect');
    const numberHandlingSelect = document.getElementById('numberHandlingSelect');
    const removeStopWordsCheck = document.getElementById('removeStopWordsCheck');
    const transliterateCheck = document.getElementById('transliterateCheck');

    const slugOutputDisplay = document.getElementById('slugOutputDisplay');
    const slugCharCount = document.getElementById('slugCharCount');
    const slugWordCount = document.getElementById('slugWordCount');
    const slugQualityBadge = document.getElementById('slugQualityBadge');
    const fullUrlPreview = document.getElementById('fullUrlPreview');
    const fullUrlSlugPart = document.getElementById('fullUrlSlugPart');

    const copySlugBtn = document.getElementById('copySlugBtn');
    const copySlugBtnText = document.getElementById('copySlugBtnText');
    const copyFullUrlBtn = document.getElementById('copyFullUrlBtn');
    const copyFullUrlBtnText = document.getElementById('copyFullUrlBtnText');

    const modeSingleBtn = document.getElementById('modeSingleBtn');
    const modeBulkBtn = document.getElementById('modeBulkBtn');
    const singleInputSection = document.getElementById('singleInputSection');
    const bulkInputSection = document.getElementById('bulkInputSection');
    const singleOutputSection = document.getElementById('singleOutputSection');
    const bulkOutputSection = document.getElementById('bulkOutputSection');

    const bulkInput = document.getElementById('bulkInput');
    const bulkCount = document.getElementById('bulkCount');
    const bulkOutputDisplay = document.getElementById('bulkOutputDisplay');
    const bulkOutputCount = document.getElementById('bulkOutputCount');
    const copyBulkBtn = document.getElementById('copyBulkBtn');
    const copyBulkBtnText = document.getElementById('copyBulkBtnText');
    const downloadBulkCsvBtn = document.getElementById('downloadBulkCsvBtn');

    // Transliteration Map
    function transliterate(str) {
        return str.normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/ß/g, 'ss')
            .replace(/æ/g, 'ae')
            .replace(/ø/g, 'o')
            .replace(/å/g, 'a')
            .replace(/ð/g, 'd')
            .replace(/þ/g, 'th')
            .replace(/ł/g, 'l');
    }

    // Slug generator function
    function generateSlug(text) {
        if (!text) return '';
        let s = text.trim();

        if (transliterateCheck.checked) {
            s = transliterate(s);
        }

        if (numberHandlingSelect.value === 'remove') {
            s = s.replace(/[0-9]/g, ' ');
        }

        // Replace non-alphanumeric (except spaces) with space
        s = s.replace(/[^a-zA-Z0-9\s-_]/g, ' ');

        // Split into words
        let words = s.split(/[\s-_]+/).filter(Boolean);

        if (removeStopWordsCheck.checked) {
            const filtered = words.filter(w => !STOP_WORDS.has(w.toLowerCase()));
            if (filtered.length > 0) {
                words = filtered;
            }
        }

        const limitVal = parseInt(lengthLimitSelect.value);
        if (limitVal === 5 || limitVal === 7) {
            words = words.slice(0, limitVal);
        }

        const sep = separatorSelect.value;
        const casing = casingSelect.value;

        let result = '';
        if (casing === 'camel') {
            result = words.map((w, i) => i === 0 ? w.toLowerCase() : (w.charAt(0).toUpperCase() + w.slice(1).toLowerCase())).join('');
        } else if (casing === 'pascal') {
            result = words.map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join('');
        } else if (casing === 'upper') {
            result = words.map(w => w.toUpperCase()).join(sep);
        } else if (casing === 'title') {
            result = words.map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase()).join(sep);
        } else {
            // Lowercase (default)
            result = words.map(w => w.toLowerCase()).join(sep);
        }

        if (limitVal === 50 || limitVal === 70) {
            if (result.length > limitVal) {
                result = result.substring(0, limitVal);
                if (sep && result.includes(sep)) {
                    result = result.substring(0, result.lastIndexOf(sep));
                }
            }
        }

        return result;
    }

    function updateSingleView() {
        const text = titleInput.value;
        inputLength.textContent = `${text.length} chars`;

        const slug = generateSlug(text);
        slugOutputDisplay.textContent = slug || '(slug will appear here)';
        slugCharCount.textContent = slug.length;

        const words = slug ? slug.split(/[-_./]+/).filter(Boolean).length : 0;
        slugWordCount.textContent = words;

        // Quality badge
        if (!slug) {
            slugQualityBadge.className = 'slugMetaBadge slugBadgeShort';
            slugQualityBadge.textContent = 'Empty';
        } else if (words >= 3 && words <= 6) {
            slugQualityBadge.className = 'slugMetaBadge slugBadgeOptimal';
            slugQualityBadge.textContent = 'Optimal Length (3-6 words)';
        } else if (words < 3) {
            slugQualityBadge.className = 'slugMetaBadge slugBadgeShort';
            slugQualityBadge.textContent = 'Short Slug';
        } else {
            slugQualityBadge.className = 'slugMetaBadge slugBadgeLong';
            slugQualityBadge.textContent = 'Long Slug';
        }

        // Full URL
        let prefix = domainPrefixInput.value.trim();
        if (prefix && !prefix.endsWith('/')) prefix += '/';
        fullUrlSlugPart.textContent = slug;
        fullUrlPreview.innerHTML = `${escapeHtml(prefix)}<span class="slugHighlight">${escapeHtml(slug)}</span>`;
    }

    function updateBulkView() {
        const lines = bulkInput.value.split('\n');
        const nonEmpty = lines.filter(l => l.trim().length > 0);
        bulkCount.textContent = `${nonEmpty.length} lines`;

        const slugs = lines.map(l => generateSlug(l));
        bulkOutputDisplay.value = slugs.join('\n');
        bulkOutputCount.textContent = slugs.filter(Boolean).length;
    }

    function updateAll() {
        if (mode === 'single') {
            updateSingleView();
        } else {
            updateBulkView();
        }
    }

    // Event Listeners
    titleInput.addEventListener('input', updateSingleView);
    domainPrefixInput.addEventListener('input', updateSingleView);
    bulkInput.addEventListener('input', updateBulkView);

    [separatorSelect, casingSelect, lengthLimitSelect, numberHandlingSelect, removeStopWordsCheck, transliterateCheck].forEach(el => {
        el.addEventListener('change', updateAll);
    });

    // Mode Switcher
    modeSingleBtn.addEventListener('click', function() {
        mode = 'single';
        modeSingleBtn.classList.add('active');
        modeBulkBtn.classList.remove('active');
        singleInputSection.style.display = 'block';
        bulkInputSection.style.display = 'none';
        singleOutputSection.style.display = 'block';
        bulkOutputSection.style.display = 'none';
        updateSingleView();
    });

    modeBulkBtn.addEventListener('click', function() {
        mode = 'bulk';
        modeBulkBtn.classList.add('active');
        modeSingleBtn.classList.remove('active');
        singleInputSection.style.display = 'none';
        bulkInputSection.style.display = 'block';
        singleOutputSection.style.display = 'none';
        bulkOutputSection.style.display = 'block';
        updateBulkView();
    });

    // Presets
    document.querySelectorAll('.slugPresetChip').forEach(chip => {
        chip.addEventListener('click', function() {
            titleInput.value = this.getAttribute('data-preset');
            updateSingleView();
        });
    });

    // Copy Single Slug
    copySlugBtn.addEventListener('click', function() {
        const slug = generateSlug(titleInput.value);
        if (!slug) return;
        navigator.clipboard.writeText(slug).then(() => {
            copySlugBtn.classList.add('copied');
            copySlugBtnText.textContent = 'Copied!';
            setTimeout(() => {
                copySlugBtn.classList.remove('copied');
                copySlugBtnText.textContent = 'Copy Slug';
            }, 2000);
        });
    });

    // Copy Full URL
    copyFullUrlBtn.addEventListener('click', function() {
        let prefix = domainPrefixInput.value.trim();
        if (prefix && !prefix.endsWith('/')) prefix += '/';
        const slug = generateSlug(titleInput.value);
        const full = prefix + slug;
        navigator.clipboard.writeText(full).then(() => {
            copyFullUrlBtn.classList.add('copied');
            copyFullUrlBtnText.textContent = 'Copied URL!';
            setTimeout(() => {
                copyFullUrlBtn.classList.remove('copied');
                copyFullUrlBtnText.textContent = 'Copy Full URL';
            }, 2000);
        });
    });

    // Copy Bulk Slugs
    copyBulkBtn.addEventListener('click', function() {
        const text = bulkOutputDisplay.value;
        if (!text) return;
        navigator.clipboard.writeText(text).then(() => {
            copyBulkBtn.classList.add('copied');
            copyBulkBtnText.textContent = 'Copied All!';
            setTimeout(() => {
                copyBulkBtn.classList.remove('copied');
                copyBulkBtnText.textContent = 'Copy All Slugs';
            }, 2000);
        });
    });

    // Download CSV
    downloadBulkCsvBtn.addEventListener('click', function() {
        const lines = bulkInput.value.split('\n');
        let csvContent = "data:text/csv;charset=utf-8,Original Title,Generated Slug\n";
        lines.forEach(line => {
            if (line.trim()) {
                const slug = generateSlug(line);
                const safeTitle = `"${line.replace(/"/g, '""')}"`;
                const safeSlug = `"${slug.replace(/"/g, '""')}"`;
                csvContent += `${safeTitle},${safeSlug}\n`;
            }
        });
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "url_slugs_export.csv");
        document.body.appendChild(link);
        link.click();
        link.remove();
    });

    function escapeHtml(str) {
        if (!str) return '';
        return str
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Initial render
    updateSingleView();
});

function toggleSlugFaq(btn) {
    const ans = btn.nextElementSibling;
    const icon = btn.querySelector('i');
    if (ans.classList.contains('open')) {
        ans.classList.remove('open');
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    } else {
        ans.classList.add('open');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    }
}
</script>
@endsection

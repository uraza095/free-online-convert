@extends('layouts.app', ['title' => ($tool['label'] ?? 'Robots.txt & Sitemap Generator') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .robotsToolWrap {
        max-width: 1200px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .robotsHero {
        text-align: center;
        margin-bottom: 30px;
    }

    .robotsBadge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 99px;
        background: rgba(14, 165, 233, 0.1);
        color: #0284c7;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 1px solid rgba(14, 165, 233, 0.2);
        margin-bottom: 12px;
    }

    .robotsTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .robotsSub {
        font-size: 15px;
        color: #64748b;
        max-width: 740px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .robotsGrid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        gap: 28px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .robotsGrid {
            grid-template-columns: 1fr;
        }
    }

    .robotsCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 40px -10px rgba(15, 23, 42, 0.06);
    }

    .robotsSectionHeading {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin: 20px 0 12px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .robotsSectionHeading:first-child {
        margin-top: 0;
    }

    .robotsFormGroup {
        margin-bottom: 16px;
    }

    .robotsLabel {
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

    .robotsInput, .robotsSelect, .robotsTextarea {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 14px;
        font-size: 13.5px;
        color: #0f172a;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        font-family: inherit;
    }

    .robotsInput:focus, .robotsSelect:focus, .robotsTextarea:focus {
        border-color: #ff6b00;
        box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.15);
    }

    .robotsOptionGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .robotsToggleBox {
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

    .robotsToggleBox:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .robotsToggleBox input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #ff6b00;
        cursor: pointer;
    }

    .robotsToggleLabel {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
    }

    .robotsItemBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .robotsAddBtn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 10px;
        background: rgba(255, 107, 0, 0.08);
        border: 1px dashed #ff6b00;
        color: #ff6b00;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .robotsAddBtn:hover {
        background: rgba(255, 107, 0, 0.15);
    }

    .robotsRemoveBtn {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 6px;
        font-size: 13px;
        transition: color 0.15s;
    }

    .robotsRemoveBtn:hover {
        color: #ef4444;
    }

    /* Output Editor Styles */
    .robotsOutputCard {
        background: #0f172a;
        border-radius: 24px;
        border: 1px solid #1e293b;
        overflow: hidden;
        box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.4);
        position: sticky;
        top: 24px;
    }

    .robotsTerminalBar {
        background: #020617;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #1e293b;
        flex-wrap: wrap;
        gap: 10px;
    }

    .robotsTerminalDots {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .robotsDot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .robotsDotRed { background: #ef4444; }
    .robotsDotYellow { background: #f59e0b; }
    .robotsDotGreen { background: #10b981; }

    .robotsTerminalTag {
        color: #94a3b8;
        font-size: 11px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        margin-left: 6px;
    }

    .robotsCodeViewer {
        padding: 20px;
        margin: 0;
        background: #0f172a;
        color: #38bdf8;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 13px;
        line-height: 1.65;
        overflow-x: auto;
        max-height: 520px;
        white-space: pre;
    }

    .robotsTerminalFooter {
        background: #020617;
        padding: 12px 18px;
        border-top: 1px solid #1e293b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .robotsActionBtn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 800;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
    }

    .robotsCopyBtn {
        background: #ff6b00;
        color: #ffffff;
        border: none;
    }

    .robotsCopyBtn:hover {
        background: #e05e00;
    }

    .robotsCopyBtn.copied {
        background: #10b981;
    }

    .robotsTestBtn {
        background: #1e293b;
        color: #f8fafc;
        border: 1px solid #334155;
    }

    .robotsTestBtn:hover {
        background: #334155;
        color: #ffffff;
    }

    .robotsPresetsWrap {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 16px;
    }

    .robotsPresetChip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }

    .robotsPresetChip:hover {
        background: #fff7ed;
        border-color: #ffedd5;
        color: #c2410c;
    }

    .robotsGuideSection {
        margin-top: 48px;
        padding-top: 36px;
        border-top: 1px solid #e2e8f0;
    }

    .robotsGuideGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 18px;
        margin: 20px 0;
    }

    .robotsGuideCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .robotsGuideCardTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .robotsGuideCardText {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.6;
        margin: 0;
    }

    .robotsFaqItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .robotsFaqQuest {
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

    .robotsFaqQuest:hover {
        color: #ff6b00;
    }

    .robotsFaqAns {
        display: none;
        padding: 0 20px 16px 20px;
        font-size: 13px;
        color: #475569;
        line-height: 1.6;
        border-top: 1px solid #f1f5f9;
        margin-top: 4px;
        padding-top: 12px;
    }

    .robotsFaqAns.open {
        display: block;
    }
</style>

<div class="robotsToolWrap">
    <!-- Hero Header -->
    <div class="robotsHero">
        <div class="robotsBadge">
            <i class="fas fa-robot"></i> Crawl Directives &bull; Search Indexing Rules
        </div>
        <h1 class="robotsTitle">Robots.txt &amp; Sitemap Generator</h1>
        <p class="robotsSub">
            Generate clean, valid, and search-engine-compliant <code style="background: rgba(0,0,0,0.06); padding: 2px 6px; border-radius: 4px;">robots.txt</code> files. Configure custom allow/disallow paths, XML sitemaps, crawl delays, and block unauthorized AI scrapers in 1-click.
        </p>
    </div>

    <!-- Workspace Grid -->
    <div class="robotsGrid">
        <!-- LEFT: Configuration Options -->
        <div class="robotsCard">
            <!-- Quick Presets -->
            <div class="robotsSectionHeading">
                <span><i class="fas fa-magic" style="color: #ff6b00; margin-right: 6px;"></i> Quick Framework Presets</span>
            </div>
            <div class="robotsPresetsWrap">
                <span class="robotsPresetChip" id="presetWordPress"><i class="fab fa-wordpress"></i> WordPress Standard</span>
                <span class="robotsPresetChip" id="presetShopify"><i class="fas fa-shopping-cart"></i> Shopify / Ecommerce</span>
                <span class="robotsPresetChip" id="presetBlockAI"><i class="fas fa-shield-virus"></i> Block All AI Bots</span>
                <span class="robotsPresetChip" id="presetAllowAll"><i class="fas fa-check"></i> Allow Everything</span>
                <span class="robotsPresetChip" id="presetBlockAll" style="color: #ef4444;"><i class="fas fa-ban"></i> Block Site (Staging)</span>
            </div>

            <!-- Global Crawl Settings -->
            <div class="robotsSectionHeading">
                <span><i class="fas fa-sliders-h" style="color: #ff6b00; margin-right: 6px;"></i> General Crawler Directives</span>
            </div>

            <div class="robotsOptionGrid">
                <div class="robotsFormGroup" style="margin-bottom: 0;">
                    <label class="robotsLabel">Default Access Policy</label>
                    <select class="robotsSelect" id="defaultPolicySelect">
                        <option value="allow" selected>Allow All (Default)</option>
                        <option value="disallow">Disallow / Block Everything</option>
                    </select>
                </div>

                <div class="robotsFormGroup" style="margin-bottom: 0;">
                    <label class="robotsLabel">Crawl-Delay Directive</label>
                    <select class="robotsSelect" id="crawlDelaySelect">
                        <option value="none" selected>No Delay (Fastest Crawl)</option>
                        <option value="5">5 Seconds</option>
                        <option value="10">10 Seconds</option>
                        <option value="20">20 Seconds</option>
                        <option value="30">30 Seconds</option>
                    </select>
                </div>
            </div>

            <!-- XML Sitemaps -->
            <div class="robotsSectionHeading">
                <span><i class="fas fa-sitemap" style="color: #0284c7; margin-right: 6px;"></i> XML Sitemap URL(s)</span>
                <button type="button" class="robotsAddBtn" id="addSitemapBtn">
                    <i class="fas fa-plus"></i> Add Sitemap
                </button>
            </div>
            <div id="sitemapContainer">
                <!-- Dynamic Sitemaps -->
            </div>

            <!-- Common Directory Restrictions -->
            <div class="robotsSectionHeading">
                <span><i class="fas fa-folder-minus" style="color: #ef4444; margin-right: 6px;"></i> Standard Disallowed Directories</span>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 16px;">
                <label class="robotsToggleBox">
                    <input type="checkbox" id="disallowAdmin" checked>
                    <span class="robotsToggleLabel">Admin (/wp-admin/, /admin/)</span>
                </label>
                <label class="robotsToggleBox">
                    <input type="checkbox" id="disallowSystem" checked>
                    <span class="robotsToggleLabel">System &amp; Scripts (/cgi-bin/, /tmp/)</span>
                </label>
                <label class="robotsToggleBox">
                    <input type="checkbox" id="disallowAccount">
                    <span class="robotsToggleLabel">Account &amp; Cart (/cart, /checkout)</span>
                </label>
                <label class="robotsToggleBox">
                    <input type="checkbox" id="disallowSearch">
                    <span class="robotsToggleLabel">Search Query URLs (/*?*, /search)</span>
                </label>
            </div>

            <!-- AI Bot Scraper Blocking -->
            <div class="robotsSectionHeading">
                <span><i class="fas fa-robot" style="color: #8b5cf6; margin-right: 6px;"></i> AI Crawlers &amp; Scrapers</span>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 16px;">
                <label class="robotsToggleBox">
                    <input type="checkbox" id="blockGPTBot" checked>
                    <span class="robotsToggleLabel">Block GPTBot (OpenAI)</span>
                </label>
                <label class="robotsToggleBox">
                    <input type="checkbox" id="blockChatGPTUser" checked>
                    <span class="robotsToggleLabel">Block ChatGPT-User</span>
                </label>
                <label class="robotsToggleBox">
                    <input type="checkbox" id="blockClaudeBot" checked>
                    <span class="robotsToggleLabel">Block ClaudeBot (Anthropic)</span>
                </label>
                <label class="robotsToggleBox">
                    <input type="checkbox" id="blockCCBot" checked>
                    <span class="robotsToggleLabel">Block CCBot (Common Crawl)</span>
                </label>
                <label class="robotsToggleBox">
                    <input type="checkbox" id="blockPerplexity" checked>
                    <span class="robotsToggleLabel">Block PerplexityBot</span>
                </label>
                <label class="robotsToggleBox">
                    <input type="checkbox" id="blockBytespider" checked>
                    <span class="robotsToggleLabel">Block Bytespider (TikTok/ByteDance)</span>
                </label>
            </div>

            <!-- Custom Directives -->
            <div class="robotsSectionHeading">
                <span><i class="fas fa-code" style="color: #ff6b00; margin-right: 6px;"></i> Custom Directives (Allow / Disallow)</span>
                <button type="button" class="robotsAddBtn" id="addDirectiveBtn">
                    <i class="fas fa-plus"></i> Add Path
                </button>
            </div>
            <div id="directivesContainer">
                <!-- Dynamic custom directive rows -->
            </div>
        </div>

        <!-- RIGHT: Live Output & Export -->
        <div>
            <div class="robotsOutputCard">
                <!-- Terminal Header Bar -->
                <div class="robotsTerminalBar">
                    <div class="robotsTerminalDots">
                        <span class="robotsDot robotsDotRed"></span>
                        <span class="robotsDot robotsDotYellow"></span>
                        <span class="robotsDot robotsDotGreen"></span>
                        <span class="robotsTerminalTag">robots.txt</span>
                    </div>

                    <div style="font-size: 11px; color: #94a3b8; font-family: monospace;" id="robotsLineCount">
                        0 lines
                    </div>
                </div>

                <!-- Code Display -->
                <pre class="robotsCodeViewer" id="robotsCodeDisplay"></pre>

                <!-- Actions Footer -->
                <div class="robotsTerminalFooter">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <button type="button" class="robotsActionBtn robotsCopyBtn" id="copyRobotsBtn">
                            <i class="fas fa-copy"></i> <span id="copyBtnText">Copy robots.txt</span>
                        </button>
                        <button type="button" class="robotsActionBtn robotsTestBtn" id="downloadRobotsBtn">
                            <i class="fas fa-download"></i> Download File
                        </button>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <a href="https://support.google.com/webmasters/answer/6062598" target="_blank" rel="noopener noreferrer" class="robotsActionBtn robotsTestBtn" title="Google Robots.txt Documentation">
                            <span>Google Guide</span> <i class="fas fa-external-link-alt" style="font-size: 10px;"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Implementation Tips Box -->
            <div style="margin-top: 20px; background: #fff7ed; border: 1px solid #fed7aa; border-radius: 16px; padding: 16px; color: #9a3412;">
                <div style="font-size: 13px; font-weight: 800; margin-bottom: 6px; display: flex; align-items: center; gap: 6px; color: #c2410c;">
                    <i class="fas fa-info-circle"></i> Where to Place Your robots.txt File
                </div>
                <p style="font-size: 12px; line-height: 1.5; color: #7c2d12; margin: 0;">
                    Upload the generated file directly to your website's root public directory so that it is accessible at <code style="background: rgba(255,107,0,0.15); padding: 2px 5px; border-radius: 4px; font-family: monospace;">https://yourwebsite.com/robots.txt</code>. Search engines inspect this exact URL before crawling your domain.
                </p>
            </div>
        </div>
    </div>

    <!-- EDUCATIONAL GUIDE & FAQS -->
    <div class="robotsGuideSection">
        <h2 style="font-size: 24px; font-weight: 900; color: #0f172a; margin-bottom: 8px;">
            Robots.txt Best Practices for Search Engines &amp; AI Bots
        </h2>
        <p style="font-size: 14px; color: #64748b; line-height: 1.6; max-width: 900px; margin-bottom: 24px;">
            The Robots Exclusion Protocol provides instructions to automated web crawlers about which sections of your site they should or should not index.
        </p>

        <div class="robotsGuideGrid">
            <div class="robotsGuideCard">
                <div class="robotsGuideCardTitle">
                    <i class="fas fa-shield-alt" style="color: #ff6b00;"></i> Never Hide Critical CSS/JS
                </div>
                <p class="robotsGuideCardText">
                    Do not disallow CSS, JavaScript, or asset folders. Googlebot needs them to render pages accurately for mobile friendliness and Core Web Vitals.
                </p>
            </div>
            <div class="robotsGuideCard">
                <div class="robotsGuideCardTitle">
                    <i class="fas fa-lock" style="color: #ef4444;"></i> Not a Security Mechanism
                </div>
                <p class="robotsGuideCardText">
                    Robots.txt is publicly readable by anyone. Never put sensitive URLs or secret folder names in disallow rules; use server password authentication instead.
                </p>
            </div>
            <div class="robotsGuideCard">
                <div class="robotsGuideCardTitle">
                    <i class="fas fa-sitemap" style="color: #0284c7;"></i> Declare Sitemap Indexes
                </div>
                <p class="robotsGuideCardText">
                    Always append full canonical sitemap URLs (<code style="color: #ff6b00;">Sitemap: https://...</code>) at the bottom of the file to accelerate indexing.
                </p>
            </div>
            <div class="robotsGuideCard">
                <div class="robotsGuideCardTitle">
                    <i class="fas fa-brain" style="color: #8b5cf6;"></i> Control AI Scrapers
                </div>
                <p class="robotsGuideCardText">
                    Target AI bot user-agents (<code style="color: #ff6b00;">GPTBot</code>, <code style="color: #ff6b00;">ClaudeBot</code>, <code style="color: #ff6b00;">CCBot</code>) individually to prevent scraping without hurting Google SEO.
                </p>
            </div>
        </div>

        <!-- FAQs Accordion -->
        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 36px 0 16px 0;">
            Frequently Asked Questions
        </h3>

        <div class="robotsFaqItem">
            <button type="button" class="robotsFaqQuest" onclick="toggleRobotsFaq(this)">
                <span>What is the difference between robots.txt Disallow and "noindex" meta tag?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="robotsFaqAns">
                <code style="color: #ff6b00;">Disallow</code> prevents crawlers from fetching the page content, but Google can still index the URL if other websites link to it. The <code style="color: #ff6b00;">&lt;meta name="robots" content="noindex"&gt;</code> tag allows crawlers to fetch the page but instructs them never to display it in search results.
            </div>
        </div>

        <div class="robotsFaqItem">
            <button type="button" class="robotsFaqQuest" onclick="toggleRobotsFaq(this)">
                <span>Should I block AI crawlers like GPTBot and ClaudeBot?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="robotsFaqAns">
                If you do not want your proprietary content used for training generative AI models or scraped by third-party LLMs, you can block <code style="color: #ff6b00;">GPTBot</code>, <code style="color: #ff6b00;">ClaudeBot</code>, and <code style="color: #ff6b00;">CCBot</code> without affecting your normal rankings on Google or Bing.
            </div>
        </div>

        <div class="robotsFaqItem">
            <button type="button" class="robotsFaqQuest" onclick="toggleRobotsFaq(this)">
                <span>Why doesn't Googlebot obey the Crawl-delay directive?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="robotsFaqAns">
                Googlebot does not support the <code style="color: #ff6b00;">Crawl-delay</code> parameter. Instead, Google automatically modulates its crawl rate based on your web server response speed. Other search engines like Bingbot and Yandex do respect Crawl-delay.
            </div>
        </div>

        <div class="robotsFaqItem">
            <button type="button" class="robotsFaqQuest" onclick="toggleRobotsFaq(this)">
                <span>Where should I upload my generated robots.txt file?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="robotsFaqAns">
                You must place the file in the highest-level root folder of your domain host (for example: <code style="color: #ff6b00;">public_html/robots.txt</code>). Search crawlers will check <code style="color: #ff6b00;">https://yourdomain.com/robots.txt</code>.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sitemaps State
    let sitemaps = ['https://example.com/sitemap.xml'];

    // Custom Directives State
    let customDirectives = [
        { type: 'Disallow', path: '/temp/' },
        { type: 'Allow', path: '/wp-admin/admin-ajax.php' }
    ];

    // DOM Elements
    const defaultPolicySelect = document.getElementById('defaultPolicySelect');
    const crawlDelaySelect = document.getElementById('crawlDelaySelect');
    const sitemapContainer = document.getElementById('sitemapContainer');
    const addSitemapBtn = document.getElementById('addSitemapBtn');
    const directivesContainer = document.getElementById('directivesContainer');
    const addDirectiveBtn = document.getElementById('addDirectiveBtn');

    const disallowAdmin = document.getElementById('disallowAdmin');
    const disallowSystem = document.getElementById('disallowSystem');
    const disallowAccount = document.getElementById('disallowAccount');
    const disallowSearch = document.getElementById('disallowSearch');

    const blockGPTBot = document.getElementById('blockGPTBot');
    const blockChatGPTUser = document.getElementById('blockChatGPTUser');
    const blockClaudeBot = document.getElementById('blockClaudeBot');
    const blockCCBot = document.getElementById('blockCCBot');
    const blockPerplexity = document.getElementById('blockPerplexity');
    const blockBytespider = document.getElementById('blockBytespider');

    const robotsCodeDisplay = document.getElementById('robotsCodeDisplay');
    const robotsLineCount = document.getElementById('robotsLineCount');
    const copyRobotsBtn = document.getElementById('copyRobotsBtn');
    const copyBtnText = document.getElementById('copyBtnText');
    const downloadRobotsBtn = document.getElementById('downloadRobotsBtn');

    // Presets Buttons
    const presetWordPress = document.getElementById('presetWordPress');
    const presetShopify = document.getElementById('presetShopify');
    const presetBlockAI = document.getElementById('presetBlockAI');
    const presetAllowAll = document.getElementById('presetAllowAll');
    const presetBlockAll = document.getElementById('presetBlockAll');

    // Render Sitemaps
    function renderSitemaps() {
        sitemapContainer.innerHTML = '';
        sitemaps.forEach((url, idx) => {
            const div = document.createElement('div');
            div.className = 'robotsItemBox';
            div.innerHTML = `
                <input type="url" class="robotsInput sitemap-input" data-index="${idx}" placeholder="https://example.com/sitemap.xml" value="${escapeHtml(url)}">
                ${sitemaps.length > 1 ? `<button type="button" class="robotsRemoveBtn" data-sitemap-remove="${idx}"><i class="fas fa-trash"></i></button>` : ''}
            `;
            sitemapContainer.appendChild(div);
        });

        sitemapContainer.querySelectorAll('.sitemap-input').forEach(inp => {
            inp.addEventListener('input', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                sitemaps[idx] = this.value;
                generateRobotsOutput();
            });
        });

        sitemapContainer.querySelectorAll('[data-sitemap-remove]').forEach(btn => {
            btn.addEventListener('click', function() {
                const idx = parseInt(this.getAttribute('data-sitemap-remove'));
                sitemaps.splice(idx, 1);
                renderSitemaps();
                generateRobotsOutput();
            });
        });
    }

    addSitemapBtn.addEventListener('click', function() {
        sitemaps.push('https://example.com/sitemap_index.xml');
        renderSitemaps();
        generateRobotsOutput();
    });

    // Render Directives
    function renderDirectives() {
        directivesContainer.innerHTML = '';
        customDirectives.forEach((dir, idx) => {
            const div = document.createElement('div');
            div.className = 'robotsItemBox';
            div.innerHTML = `
                <select class="robotsSelect directive-type" data-index="${idx}" style="max-width: 120px;">
                    <option value="Disallow" ${dir.type === 'Disallow' ? 'selected' : ''}>Disallow</option>
                    <option value="Allow" ${dir.type === 'Allow' ? 'selected' : ''}>Allow</option>
                </select>
                <input type="text" class="robotsInput directive-path" data-index="${idx}" placeholder="/path-to-restrict/" value="${escapeHtml(dir.path)}">
                <button type="button" class="robotsRemoveBtn" data-directive-remove="${idx}"><i class="fas fa-trash"></i></button>
            `;
            directivesContainer.appendChild(div);
        });

        directivesContainer.querySelectorAll('.directive-type').forEach(sel => {
            sel.addEventListener('change', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                customDirectives[idx].type = this.value;
                generateRobotsOutput();
            });
        });

        directivesContainer.querySelectorAll('.directive-path').forEach(inp => {
            inp.addEventListener('input', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                customDirectives[idx].path = this.value;
                generateRobotsOutput();
            });
        });

        directivesContainer.querySelectorAll('[data-directive-remove]').forEach(btn => {
            btn.addEventListener('click', function() {
                const idx = parseInt(this.getAttribute('data-directive-remove'));
                customDirectives.splice(idx, 1);
                renderDirectives();
                generateRobotsOutput();
            });
        });
    }

    addDirectiveBtn.addEventListener('click', function() {
        customDirectives.push({ type: 'Disallow', path: '/private/' });
        renderDirectives();
        generateRobotsOutput();
    });

    // Output Builder
    function generateRobotsOutput() {
        let lines = [];
        lines.push('# ========================================================');
        lines.push('# robots.txt generated by Free Online Convert SEO Tools');
        lines.push('# ========================================================');
        lines.push('');

        // Global User-agent
        lines.push('User-agent: *');

        if (defaultPolicySelect.value === 'disallow') {
            lines.push('Disallow: /');
        } else {
            lines.push('Allow: /');

            // Crawl-delay
            if (crawlDelaySelect.value !== 'none') {
                lines.push(`Crawl-delay: ${crawlDelaySelect.value}`);
            }

            // Common Directory Disallows
            if (disallowAdmin.checked) {
                lines.push('Disallow: /wp-admin/');
                lines.push('Disallow: /admin/');
                lines.push('Disallow: /backend/');
                lines.push('Disallow: /dashboard/');
            }
            if (disallowSystem.checked) {
                lines.push('Disallow: /cgi-bin/');
                lines.push('Disallow: /tmp/');
                lines.push('Disallow: /temp/');
                lines.push('Disallow: /includes/');
            }
            if (disallowAccount.checked) {
                lines.push('Disallow: /cart');
                lines.push('Disallow: /checkout');
                lines.push('Disallow: /account/');
                lines.push('Disallow: /my-account/');
                lines.push('Disallow: /login');
                lines.push('Disallow: /register');
            }
            if (disallowSearch.checked) {
                lines.push('Disallow: /*?*');
                lines.push('Disallow: /*?s=*');
                lines.push('Disallow: /search/');
                lines.push('Disallow: /*filter*');
            }

            // Custom Directives
            customDirectives.forEach(d => {
                if (d.path && d.path.trim()) {
                    lines.push(`${d.type}: ${d.path.trim()}`);
                }
            });
        }

        // AI Bots Section
        const aiBots = [
            { check: blockGPTBot, name: 'GPTBot' },
            { check: blockChatGPTUser, name: 'ChatGPT-User' },
            { check: blockClaudeBot, name: 'ClaudeBot' },
            { check: blockCCBot, name: 'CCBot' },
            { check: blockPerplexity, name: 'PerplexityBot' },
            { check: blockBytespider, name: 'Bytespider' }
        ];

        const blockedAi = aiBots.filter(b => b.check.checked);
        if (blockedAi.length > 0 && defaultPolicySelect.value !== 'disallow') {
            lines.push('');
            lines.push('# Block AI Scrapers & LLM Training Bots');
            blockedAi.forEach(b => {
                lines.push(`User-agent: ${b.name}`);
                lines.push('Disallow: /');
                lines.push('');
            });
            // remove last empty line if any
            if (lines[lines.length - 1] === '') lines.pop();
        }

        // Sitemaps Section
        const validSitemaps = sitemaps.filter(s => s && s.trim());
        if (validSitemaps.length > 0) {
            lines.push('');
            lines.push('# XML Sitemaps');
            validSitemaps.forEach(sm => {
                lines.push(`Sitemap: ${sm.trim()}`);
            });
        }

        const fullText = lines.join('\n');
        robotsCodeDisplay.textContent = fullText;
        robotsLineCount.textContent = `${lines.length} lines`;
    }

    // Attach Listeners
    [defaultPolicySelect, crawlDelaySelect, disallowAdmin, disallowSystem, disallowAccount, disallowSearch,
     blockGPTBot, blockChatGPTUser, blockClaudeBot, blockCCBot, blockPerplexity, blockBytespider].forEach(el => {
        el.addEventListener('change', generateRobotsOutput);
    });

    // Copy robots.txt
    copyRobotsBtn.addEventListener('click', function() {
        const text = robotsCodeDisplay.textContent;
        navigator.clipboard.writeText(text).then(() => {
            copyRobotsBtn.classList.add('copied');
            copyBtnText.textContent = 'Copied!';
            setTimeout(() => {
                copyRobotsBtn.classList.remove('copied');
                copyBtnText.textContent = 'Copy robots.txt';
            }, 2000);
        });
    });

    // Download robots.txt
    downloadRobotsBtn.addEventListener('click', function() {
        const text = robotsCodeDisplay.textContent;
        const element = document.createElement('a');
        element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
        element.setAttribute('download', 'robots.txt');
        document.body.appendChild(element);
        element.click();
        element.remove();
    });

    // Presets
    presetWordPress.addEventListener('click', function() {
        defaultPolicySelect.value = 'allow';
        crawlDelaySelect.value = 'none';
        disallowAdmin.checked = true;
        disallowSystem.checked = true;
        disallowAccount.checked = false;
        disallowSearch.checked = true;
        customDirectives = [
            { type: 'Allow', path: '/wp-admin/admin-ajax.php' },
            { type: 'Disallow', path: '/wp-includes/' }
        ];
        renderDirectives();
        generateRobotsOutput();
    });

    presetShopify.addEventListener('click', function() {
        defaultPolicySelect.value = 'allow';
        crawlDelaySelect.value = 'none';
        disallowAdmin.checked = true;
        disallowSystem.checked = true;
        disallowAccount.checked = true;
        disallowSearch.checked = true;
        customDirectives = [
            { type: 'Disallow', path: '/collections/*+*' },
            { type: 'Disallow', path: '/*?*sort_by=*' }
        ];
        renderDirectives();
        generateRobotsOutput();
    });

    presetBlockAI.addEventListener('click', function() {
        blockGPTBot.checked = true;
        blockChatGPTUser.checked = true;
        blockClaudeBot.checked = true;
        blockCCBot.checked = true;
        blockPerplexity.checked = true;
        blockBytespider.checked = true;
        generateRobotsOutput();
    });

    presetAllowAll.addEventListener('click', function() {
        defaultPolicySelect.value = 'allow';
        crawlDelaySelect.value = 'none';
        disallowAdmin.checked = false;
        disallowSystem.checked = false;
        disallowAccount.checked = false;
        disallowSearch.checked = false;
        blockGPTBot.checked = false;
        blockChatGPTUser.checked = false;
        blockClaudeBot.checked = false;
        blockCCBot.checked = false;
        blockPerplexity.checked = false;
        blockBytespider.checked = false;
        customDirectives = [];
        renderDirectives();
        generateRobotsOutput();
    });

    presetBlockAll.addEventListener('click', function() {
        defaultPolicySelect.value = 'disallow';
        crawlDelaySelect.value = 'none';
        generateRobotsOutput();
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
    renderSitemaps();
    renderDirectives();
    generateRobotsOutput();
});

function toggleRobotsFaq(btn) {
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

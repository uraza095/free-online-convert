@extends('layouts.app', ['title' => ($tool['label'] ?? 'XML Sitemap Generator') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .sitemapToolWrap {
        max-width: 1240px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .sitemapHero {
        text-align: center;
        margin-bottom: 28px;
    }

    .sitemapBadge {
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
        border: 1px solid rgba(14, 165, 233, 0.25);
        margin-bottom: 12px;
    }

    .sitemapTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .sitemapSub {
        font-size: 15px;
        color: #64748b;
        max-width: 760px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .sitemapCard {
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
    .crawlInputGroup {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .crawlInput {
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

    .crawlInput:focus {
        background: #ffffff;
        border-color: #0ea5e9;
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
    }

    .selectStyled {
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 13px 16px;
        background: #f8fafc;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .selectStyled:focus {
        border-color: #0ea5e9;
    }

    .btnAction {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        color: #ffffff;
        border: none;
        padding: 13px 26px;
        font-size: 14px;
        font-weight: 800;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
        box-shadow: 0 4px 14px rgba(14, 165, 233, 0.3);
    }

    .btnAction:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
    }

    .btnAction:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .bulkTextarea {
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
        min-height: 140px;
        resize: vertical;
        box-sizing: border-box;
        line-height: 1.6;
    }

    .bulkTextarea:focus {
        background: #ffffff;
        border-color: #0ea5e9;
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
    }

    /* Global Settings Bar */
    .settingsBar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        align-items: center;
    }

    .settingItem label {
        display: block;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #475569;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .settingSelect, .settingInput {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 8px 12px;
        background: #ffffff;
        font-size: 13px;
        color: #0f172a;
        outline: none;
        box-sizing: border-box;
    }

    /* URL Manager Table */
    .tableCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .tableHeadBar {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .tableActions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btnSm {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btnSm:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .btnSmDanger {
        color: #ef4444;
        border-color: #fecaca;
        background: #fef2f2;
    }

    .btnSmDanger:hover {
        background: #fee2e2;
        border-color: #fca5a5;
    }

    .urlTableWrap {
        max-height: 380px;
        overflow-y: auto;
    }

    .urlTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .urlTable th {
        background: #f8fafc;
        padding: 10px 16px;
        font-weight: 800;
        font-size: 11px;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
    }

    .urlTable td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
    }

    .urlTable tr:last-child td {
        border-bottom: none;
    }

    .urlTable tr:hover {
        background: #fbfcfe;
    }

    .badgePill {
        font-size: 11px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-block;
    }

    .badge-daily { background: #dcfce7; color: #15803d; }
    .badge-weekly { background: #e0f2fe; color: #0369a1; }
    .badge-monthly { background: #f3e8ff; color: #7e22ce; }
    .badge-priority { background: #fef3c7; color: #b45309; }

    .btnDelRow {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 6px;
        transition: all 0.15s ease;
    }

    .btnDelRow:hover {
        color: #ef4444;
        background: #fee2e2;
    }

    /* Output Codebox */
    .codeCard {
        background: #0f172a;
        border-radius: 20px;
        padding: 20px;
        color: #f8fafc;
        margin-bottom: 24px;
    }

    .codeHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        flex-wrap: wrap;
        gap: 8px;
    }

    .btnCodeAction {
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

    .btnCodeAction:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .xmlBox {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12px;
        line-height: 1.6;
        color: #38bdf8;
        white-space: pre-wrap;
        word-break: break-all;
        max-height: 380px;
        overflow-y: auto;
        margin: 0;
    }

    /* Presets toolbar */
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
        background: rgba(14, 165, 233, 0.1);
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

<div class="sitemapToolWrap">
    <div class="sitemapHero">
        <div class="sitemapBadge">
            <i class="fas fa-sitemap"></i> Protocol 0.9 XML Sitemap Builder
        </div>
        <h1 class="sitemapTitle">{{ $tool['label'] ?? 'XML Sitemap Generator' }}</h1>
        <p class="sitemapSub">
            Generate clean, valid XML sitemaps compliant with Google Search Console, Bing Webmaster, and standard sitemaps.org protocols. Auto-crawl websites or build custom URL lists.
        </p>
    </div>

    <!-- Input Section Card -->
    <div class="sitemapCard">
        <div class="tabButtons">
            <button class="tabBtn active" id="tabBtnCrawl" type="button">
                <i class="fas fa-spider"></i> Auto-Crawl Website
            </button>
            <button class="tabBtn" id="tabBtnBulk" type="button">
                <i class="fas fa-list-check"></i> Bulk Paste URLs
            </button>
            <button class="tabBtn" id="tabBtnSingle" type="button">
                <i class="fas fa-plus"></i> Add Single URL
            </button>
        </div>

        <!-- Tab 1: Crawl -->
        <div class="tabContent active" id="tabContentCrawl">
            <form id="crawlForm">
                <div class="crawlInputGroup">
                    <input 
                        type="url" 
                        class="crawlInput" 
                        id="crawlUrlInput" 
                        placeholder="https://example.com" 
                        value="https://free-online-convert.com"
                        required 
                    />
                    <select class="selectStyled" id="crawlMaxUrls">
                        <option value="15">Max 15 Pages</option>
                        <option value="30" selected>Max 30 Pages</option>
                        <option value="50">Max 50 Pages</option>
                        <option value="100">Max 100 Pages</option>
                    </select>
                    <button type="submit" class="btnAction" id="btnCrawl">
                        <i class="fas fa-network-wired"></i>
                        <span>Crawl &amp; Generate</span>
                    </button>
                </div>
            </form>
            <div class="presetBar">
                <span>Sample demo presets:</span>
                <button type="button" class="presetBtn" id="presetSaas">SaaS / Web App</button>
                <button type="button" class="presetBtn" id="presetBlog">Blog / Publication</button>
                <button type="button" class="presetBtn" id="presetStore">E-Commerce Store</button>
            </div>
        </div>

        <!-- Tab 2: Bulk Paste -->
        <div class="tabContent" id="tabContentBulk">
            <form id="bulkForm">
                <textarea 
                    class="bulkTextarea" 
                    id="bulkUrlsInput" 
                    placeholder="https://example.com/&#10;https://example.com/about&#10;https://example.com/services&#10;https://example.com/blog&#10;https://example.com/contact"
                ></textarea>
                <div style="margin-top: 12px; display: flex; justify-content: flex-end;">
                    <button type="submit" class="btnAction">
                        <i class="fas fa-plus"></i>
                        <span>Add URLs to List</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tab 3: Single Add -->
        <div class="tabContent" id="tabContentSingle">
            <form id="singleForm">
                <div class="crawlInputGroup">
                    <input 
                        type="url" 
                        class="crawlInput" 
                        id="singleUrlInput" 
                        placeholder="https://example.com/new-landing-page" 
                        required 
                    />
                    <select class="selectStyled" id="singleFreq">
                        <option value="daily">daily</option>
                        <option value="weekly" selected>weekly</option>
                        <option value="monthly">monthly</option>
                        <option value="yearly">yearly</option>
                    </select>
                    <select class="selectStyled" id="singlePriority">
                        <option value="1.0">1.0 (Highest)</option>
                        <option value="0.8" selected>0.8 (High)</option>
                        <option value="0.6">0.6 (Medium)</option>
                        <option value="0.4">0.4 (Low)</option>
                    </select>
                    <button type="submit" class="btnAction">
                        <i class="fas fa-plus"></i>
                        <span>Add URL</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Global Sitemap Settings Bar -->
    <div class="settingsBar">
        <div class="settingItem">
            <label for="globalChangeFreq">Default ChangeFreq</label>
            <select class="settingSelect" id="globalChangeFreq">
                <option value="always">always</option>
                <option value="hourly">hourly</option>
                <option value="daily">daily</option>
                <option value="weekly" selected>weekly</option>
                <option value="monthly">monthly</option>
                <option value="yearly">yearly</option>
                <option value="never">never</option>
            </select>
        </div>

        <div class="settingItem">
            <label for="globalPriority">Default Priority</label>
            <select class="settingSelect" id="globalPriority">
                <option value="1.0">1.0 (Homepage / Core)</option>
                <option value="0.9">0.9</option>
                <option value="0.8" selected>0.8 (Category / Feature)</option>
                <option value="0.7">0.7</option>
                <option value="0.6">0.6 (Blog / Content)</option>
                <option value="0.5">0.5 (Standard)</option>
                <option value="0.3">0.3 (Archive)</option>
            </select>
        </div>

        <div class="settingItem">
            <label for="globalLastmodMode">Last Modified Date</label>
            <select class="settingSelect" id="globalLastmodMode">
                <option value="today" selected>Today's Date (YYYY-MM-DD)</option>
                <option value="custom">Custom Date</option>
                <option value="omit">Omit &lt;lastmod&gt;</option>
            </select>
        </div>

        <div class="settingItem" id="customDateWrap" style="display: none;">
            <label for="customDateInput">Custom Date</label>
            <input type="date" class="settingInput" id="customDateInput" />
        </div>
    </div>

    <!-- URL Manager Table -->
    <div class="tableCard">
        <div class="tableHeadBar">
            <div style="font-size: 14px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-list-ol" style="color: #0ea5e9;"></i>
                <span>Sitemap URLs (<span id="urlCountBadge">0</span>)</span>
            </div>

            <div class="tableActions">
                <button type="button" class="btnSm" id="btnSetHome1">Make First 1.0</button>
                <button type="button" class="btnSm" id="btnDedupe">Deduplicate</button>
                <button type="button" class="btnSm btnSmDanger" id="btnClearUrls">Clear All</button>
            </div>
        </div>

        <div class="urlTableWrap">
            <table class="urlTable">
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th>Webpage URL</th>
                        <th style="width: 120px;">ChangeFreq</th>
                        <th style="width: 90px;">Priority</th>
                        <th style="width: 120px;">Lastmod</th>
                        <th style="width: 40px; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody id="urlTableBody">
                    <!-- Dynamic URL Rows -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- XML Output Card -->
    <div class="codeCard">
        <div class="codeHead">
            <div>
                <span style="font-size: 14px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #ffffff;">Generated sitemap.xml</span>
                <span style="font-size: 12px; color: #94a3b8; margin-left: 8px;" id="sitemapSizeInfo">0 KB &bull; 0 URLs</span>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="button" class="btnCodeAction" id="btnCopyXml">
                    <i class="fas fa-copy"></i>
                    <span>Copy XML</span>
                </button>
                <button type="button" class="btnCodeAction" id="btnDownloadXml">
                    <i class="fas fa-download"></i>
                    <span>Download .xml</span>
                </button>
                <button type="button" class="btnCodeAction" id="btnDownloadTxt">
                    <i class="fas fa-file-lines"></i>
                    <span>Download .txt</span>
                </button>
            </div>
        </div>
        <pre class="xmlBox" id="xmlOutputBox">&lt;?xml version="1.0" encoding="UTF-8"?&gt;
&lt;urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"&gt;
&lt;/urlset&gt;</pre>
    </div>

    <!-- Educational Guide & FAQ -->
    <div class="guideSection">
        <h2 class="guideHeading">How to Submit Your XML Sitemap to Google Search Console</h2>
        
        <div class="guideGrid">
            <div class="guideCard">
                <div class="guideCardIcon">
                    <i class="fas fa-cloud-arrow-up"></i>
                </div>
                <div class="guideCardTitle">1. Upload to Server Root</div>
                <div class="guideCardText">
                    Save the generated <code>sitemap.xml</code> and upload it directly into your website's root directory so it is accessible at <code>https://example.com/sitemap.xml</code>.
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="guideCardTitle">2. Add Sitemap to Robots.txt</div>
                <div class="guideCardText">
                    Add the following directive to your <code>robots.txt</code> file to help search bots discover it automatically:
                    <br><code style="font-size: 11px; background: #e2e8f0; padding: 2px 6px; border-radius: 4px; display: inline-block; margin-top: 4px;">Sitemap: https://example.com/sitemap.xml</code>
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                    <i class="fas fa-magnifying-glass-chart"></i>
                </div>
                <div class="guideCardTitle">3. Submit to Search Console</div>
                <div class="guideCardText">
                    Open <a href="https://search.google.com/search-console/sitemaps" target="_blank" rel="noopener" style="color: #0284c7; font-weight: 700;">Google Search Console</a>, navigate to <strong>Indexing &rarr; Sitemaps</strong>, enter <code>sitemap.xml</code> and click <strong>Submit</strong>.
                </div>
            </div>
        </div>

        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 30px 0 16px 0;">Frequently Asked Questions</h3>
        
        <div class="faqList">
            <div class="faqItem">
                <div class="faqQuestion">
                    <span>What are the size limits for an XML Sitemap?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    According to the official Sitemaps.org protocol, a single sitemap file can contain a maximum of <strong>50,000 URLs</strong> and must not exceed <strong>50 MB</strong> (uncompressed). If your site has more than 50,000 pages, use a Sitemap Index file referencing multiple sitemaps.
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>Does the priority tag guarantee higher ranking in Google?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    No. The <code>&lt;priority&gt;</code> tag is purely a relative hint telling search crawlers which pages on your domain you consider most important (ranging from 0.0 to 1.0). Google treats priority primarily as a crawling guideline rather than a direct ranking factor.
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>What is the difference between an XML Sitemap and an HTML Sitemap?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    An <strong>XML sitemap</strong> is structured specifically for search engine bots (Googlebot, Bingbot) to discover and index URLs efficiently. An <strong>HTML sitemap</strong> is a user-facing navigation page with links to help human visitors find sections of your website.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="toastNotify" id="toastNotify">
    <i class="fas fa-check-circle" style="color: #10b981;"></i>
    <span id="toastMsg">Sitemap copied to clipboard!</span>
</div>

<script>
    (function () {
        const tabBtnCrawl = document.getElementById('tabBtnCrawl');
        const tabBtnBulk = document.getElementById('tabBtnBulk');
        const tabBtnSingle = document.getElementById('tabBtnSingle');

        const tabContentCrawl = document.getElementById('tabContentCrawl');
        const tabContentBulk = document.getElementById('tabContentBulk');
        const tabContentSingle = document.getElementById('tabContentSingle');

        const crawlForm = document.getElementById('crawlForm');
        const crawlUrlInput = document.getElementById('crawlUrlInput');
        const crawlMaxUrls = document.getElementById('crawlMaxUrls');
        const btnCrawl = document.getElementById('btnCrawl');

        const bulkForm = document.getElementById('bulkForm');
        const bulkUrlsInput = document.getElementById('bulkUrlsInput');

        const singleForm = document.getElementById('singleForm');
        const singleUrlInput = document.getElementById('singleUrlInput');
        const singleFreq = document.getElementById('singleFreq');
        const singlePriority = document.getElementById('singlePriority');

        const globalChangeFreq = document.getElementById('globalChangeFreq');
        const globalPriority = document.getElementById('globalPriority');
        const globalLastmodMode = document.getElementById('globalLastmodMode');
        const customDateWrap = document.getElementById('customDateWrap');
        const customDateInput = document.getElementById('customDateInput');

        const urlCountBadge = document.getElementById('urlCountBadge');
        const urlTableBody = document.getElementById('urlTableBody');
        const sitemapSizeInfo = document.getElementById('sitemapSizeInfo');
        const xmlOutputBox = document.getElementById('xmlOutputBox');

        const btnCopyXml = document.getElementById('btnCopyXml');
        const btnDownloadXml = document.getElementById('btnDownloadXml');
        const btnDownloadTxt = document.getElementById('btnDownloadTxt');

        const btnSetHome1 = document.getElementById('btnSetHome1');
        const btnDedupe = document.getElementById('btnDedupe');
        const btnClearUrls = document.getElementById('btnClearUrls');

        const toastNotify = document.getElementById('toastNotify');
        const toastMsg = document.getElementById('toastMsg');

        // Set default custom date to today
        const todayStr = new Date().toISOString().split('T')[0];
        customDateInput.value = todayStr;

        // URLs State
        let urlsList = [];

        function showToast(msg) {
            toastMsg.textContent = msg;
            toastNotify.classList.add('show');
            setTimeout(() => toastNotify.classList.remove('show'), 2500);
        }

        // Tab Switching
        tabBtnCrawl.addEventListener('click', () => {
            tabBtnCrawl.classList.add('active');
            tabBtnBulk.classList.remove('active');
            tabBtnSingle.classList.remove('active');
            tabContentCrawl.classList.add('active');
            tabContentBulk.classList.remove('active');
            tabContentSingle.classList.remove('active');
        });

        tabBtnBulk.addEventListener('click', () => {
            tabBtnBulk.classList.add('active');
            tabBtnCrawl.classList.remove('active');
            tabBtnSingle.classList.remove('active');
            tabContentBulk.classList.add('active');
            tabContentCrawl.classList.remove('active');
            tabContentSingle.classList.remove('active');
        });

        tabBtnSingle.addEventListener('click', () => {
            tabBtnSingle.classList.add('active');
            tabBtnCrawl.classList.remove('active');
            tabBtnBulk.classList.remove('active');
            tabContentSingle.classList.add('active');
            tabContentCrawl.classList.remove('active');
            tabContentBulk.classList.remove('active');
        });

        globalLastmodMode.addEventListener('change', () => {
            if (globalLastmodMode.value === 'custom') {
                customDateWrap.style.display = 'block';
            } else {
                customDateWrap.style.display = 'none';
            }
            regenerateSitemap();
        });

        globalChangeFreq.addEventListener('change', () => {
            const val = globalChangeFreq.value;
            urlsList.forEach(u => u.changefreq = val);
            renderTable();
        });

        globalPriority.addEventListener('change', () => {
            const val = globalPriority.value;
            urlsList.forEach(u => u.priority = val);
            renderTable();
        });

        // Form Submit: Crawl
        crawlForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const url = crawlUrlInput.value.trim();
            if (!url) return;

            btnCrawl.disabled = true;
            btnCrawl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Crawling...';

            try {
                const response = await fetch('/api/seo/sitemap-generator/crawl', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        url: url,
                        max_urls: parseInt(crawlMaxUrls.value) || 30
                    })
                });

                const res = await response.json();
                if (res.urls && res.urls.length > 0) {
                    const defaultFreq = globalChangeFreq.value;
                    const defaultPrio = globalPriority.value;
                    
                    urlsList = res.urls.map((u, idx) => ({
                        url: u,
                        changefreq: idx === 0 ? 'daily' : defaultFreq,
                        priority: idx === 0 ? '1.0' : defaultPrio,
                    }));
                    renderTable();
                    showToast(`Discovered ${res.urls.length} internal pages!`);
                } else {
                    alert('No links could be discovered from this URL.');
                }
            } catch (err) {
                console.error(err);
                alert('Network error while crawling website.');
            } finally {
                btnCrawl.disabled = false;
                btnCrawl.innerHTML = '<i class="fas fa-network-wired"></i> <span>Crawl &amp; Generate</span>';
            }
        });

        // Form Submit: Bulk
        bulkForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const text = bulkUrlsInput.value.trim();
            if (!text) return;

            const lines = text.split(/\r?\n/).map(l => l.trim()).filter(Boolean);
            const defaultFreq = globalChangeFreq.value;
            const defaultPrio = globalPriority.value;

            lines.forEach(line => {
                let u = line;
                if (!/^https?:\/\//i.test(u)) u = 'https://' + u;
                if (!urlsList.some(item => item.url === u)) {
                    urlsList.push({
                        url: u,
                        changefreq: defaultFreq,
                        priority: defaultPrio
                    });
                }
            });

            bulkUrlsInput.value = '';
            renderTable();
            showToast(`Added ${lines.length} URLs!`);
        });

        // Form Submit: Single
        singleForm.addEventListener('submit', (e) => {
            e.preventDefault();
            let u = singleUrlInput.value.trim();
            if (!u) return;
            if (!/^https?:\/\//i.test(u)) u = 'https://' + u;

            urlsList.push({
                url: u,
                changefreq: singleFreq.value,
                priority: singlePriority.value
            });

            singleUrlInput.value = '';
            renderTable();
            showToast('URL added to sitemap!');
        });

        // Table Rendering & XML Generation
        function renderTable() {
            urlTableBody.innerHTML = '';
            urlCountBadge.textContent = urlsList.length;

            if (urlsList.length === 0) {
                urlTableBody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 24px; color: #94a3b8;">No URLs in sitemap. Crawl a site or add URLs above.</td></tr>';
                regenerateSitemap();
                return;
            }

            const lastmodDate = getLastmodDate();

            urlsList.forEach((item, index) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td style="font-weight: 700; color: #94a3b8;">${index + 1}</td>
                    <td style="font-family: ui-monospace, monospace; font-size: 12px; word-break: break-all; font-weight: 600;">${escapeHtml(item.url)}</td>
                    <td>
                        <span class="badgePill badge-${item.changefreq}">${escapeHtml(item.changefreq)}</span>
                    </td>
                    <td>
                        <span class="badgePill badge-priority">${escapeHtml(item.priority)}</span>
                    </td>
                    <td style="color: #64748b; font-size: 12px;">${lastmodDate || '<span style="color:#cbd5e1;">Omitted</span>'}</td>
                    <td style="text-align: center;">
                        <button type="button" class="btnDelRow" data-index="${index}" title="Remove URL">
                            <i class="fas fa-trash-can"></i>
                        </button>
                    </td>
                `;
                urlTableBody.appendChild(tr);
            });

            document.querySelectorAll('.btnDelRow').forEach(btn => {
                btn.addEventListener('click', () => {
                    const idx = parseInt(btn.getAttribute('data-index'));
                    urlsList.splice(idx, 1);
                    renderTable();
                });
            });

            regenerateSitemap();
        }

        function getLastmodDate() {
            const mode = globalLastmodMode.value;
            if (mode === 'today') return todayStr;
            if (mode === 'custom') return customDateInput.value || todayStr;
            return '';
        }

        function regenerateSitemap() {
            if (urlsList.length === 0) {
                xmlOutputBox.textContent = `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n</urlset>`;
                sitemapSizeInfo.textContent = '0 KB • 0 URLs';
                return;
            }

            const lastmodDate = getLastmodDate();
            let xml = `<?xml version="1.0" encoding="UTF-8"?>\n`;
            xml += `<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n`;

            urlsList.forEach(item => {
                xml += `  <url>\n`;
                xml += `    <loc>${escapeXml(item.url)}</loc>\n`;
                if (lastmodDate) {
                    xml += `    <lastmod>${lastmodDate}</lastmod>\n`;
                }
                xml += `    <changefreq>${item.changefreq}</changefreq>\n`;
                xml += `    <priority>${item.priority}</priority>\n`;
                xml += `  </url>\n`;
            });

            xml += `</urlset>`;
            xmlOutputBox.textContent = xml;

            const sizeBytes = new Blob([xml]).size;
            const sizeKb = (sizeBytes / 1024).toFixed(1);
            sitemapSizeInfo.textContent = `${sizeKb} KB • ${urlsList.length} URLs`;
        }

        // Table toolbar actions
        btnSetHome1.addEventListener('click', () => {
            if (urlsList.length > 0) {
                urlsList[0].priority = '1.0';
                urlsList[0].changefreq = 'daily';
                renderTable();
                showToast('First URL set to 1.0 Priority!');
            }
        });

        btnDedupe.addEventListener('click', () => {
            const seen = new Set();
            const deduped = [];
            urlsList.forEach(item => {
                if (!seen.has(item.url)) {
                    seen.add(item.url);
                    deduped.push(item);
                }
            });
            const diff = urlsList.length - deduped.length;
            urlsList = deduped;
            renderTable();
            showToast(`Removed ${diff} duplicate URLs!`);
        });

        btnClearUrls.addEventListener('click', () => {
            if (confirm('Are you sure you want to clear all URLs?')) {
                urlsList = [];
                renderTable();
            }
        });

        // Copy XML
        btnCopyXml.addEventListener('click', () => {
            navigator.clipboard.writeText(xmlOutputBox.textContent).then(() => {
                showToast('XML Sitemap copied to clipboard!');
            }).catch(() => {
                const ta = document.createElement('textarea');
                ta.value = xmlOutputBox.textContent;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                showToast('XML Sitemap copied!');
            });
        });

        // Download XML
        btnDownloadXml.addEventListener('click', () => {
            const blob = new Blob([xmlOutputBox.textContent], { type: 'application/xml;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'sitemap.xml';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            showToast('Downloaded sitemap.xml');
        });

        // Download TXT
        btnDownloadTxt.addEventListener('click', () => {
            const txt = urlsList.map(u => u.url).join('\n');
            const blob = new Blob([txt], { type: 'text/plain;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'urllist.txt';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            showToast('Downloaded urllist.txt');
        });

        // Presets
        document.getElementById('presetSaas').addEventListener('click', () => {
            urlsList = [
                { url: 'https://free-online-convert.com/', changefreq: 'daily', priority: '1.0' },
                { url: 'https://free-online-convert.com/features', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://free-online-convert.com/tools/page-speed-insights', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://free-online-convert.com/tools/open-graph-generator', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://free-online-convert.com/tools/schema-generator', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://free-online-convert.com/tools/heading-analyzer', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://free-online-convert.com/tools/serp-preview', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://free-online-convert.com/tools/robots-generator', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://free-online-convert.com/about', changefreq: 'monthly', priority: '0.5' },
                { url: 'https://free-online-convert.com/contact', changefreq: 'monthly', priority: '0.5' }
            ];
            renderTable();
        });

        document.getElementById('presetBlog').addEventListener('click', () => {
            urlsList = [
                { url: 'https://example.com/', changefreq: 'daily', priority: '1.0' },
                { url: 'https://example.com/blog', changefreq: 'daily', priority: '0.9' },
                { url: 'https://example.com/blog/core-web-vitals-guide-2026', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://example.com/blog/how-to-optimize-open-graph-tags', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://example.com/blog/clean-architecture-principles', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://example.com/category/seo', changefreq: 'weekly', priority: '0.7' },
                { url: 'https://example.com/category/development', changefreq: 'weekly', priority: '0.7' },
                { url: 'https://example.com/author/editorial-team', changefreq: 'monthly', priority: '0.5' }
            ];
            renderTable();
        });

        document.getElementById('presetStore').addEventListener('click', () => {
            urlsList = [
                { url: 'https://store.example.com/', changefreq: 'daily', priority: '1.0' },
                { url: 'https://store.example.com/category/electronics', changefreq: 'daily', priority: '0.9' },
                { url: 'https://store.example.com/category/accessories', changefreq: 'daily', priority: '0.9' },
                { url: 'https://store.example.com/product/mechanical-keyboard', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://store.example.com/product/ergonomic-mouse', changefreq: 'weekly', priority: '0.8' },
                { url: 'https://store.example.com/deals', changefreq: 'daily', priority: '0.8' },
                { url: 'https://store.example.com/shipping-policy', changefreq: 'monthly', priority: '0.3' }
            ];
            renderTable();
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

        function escapeXml(str) {
            if (!str) return '';
            return str
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&apos;');
        }

        // Initialize default SaaS preset
        document.getElementById('presetSaas').click();
    })();
</script>
@endsection

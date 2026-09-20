@extends('layouts.app', ['title' => ($tool['label'] ?? 'Open Graph Generator & Social Card Previewer') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .ogToolWrap {
        max-width: 1240px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .ogHero {
        text-align: center;
        margin-bottom: 28px;
    }

    .ogBadge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 99px;
        background: rgba(99, 102, 241, 0.1);
        color: #4f46e5;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 1px solid rgba(99, 102, 241, 0.25);
        margin-bottom: 12px;
    }

    .ogTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .ogSub {
        font-size: 15px;
        color: #64748b;
        max-width: 760px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* URL Fetcher Card */
    .fetchCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .fetchInputWrap {
        display: flex;
        gap: 10px;
        flex: 1;
        min-width: 280px;
    }

    .fetchInput {
        flex: 1;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 14px;
        background: #ffffff;
        outline: none;
        transition: all 0.2s ease;
    }

    .fetchInput:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    .btnFetch {
        background: #0f172a;
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btnFetch:hover {
        background: #1e293b;
    }

    /* Main 2-Column Grid */
    .ogGrid {
        display: grid;
        grid-template-columns: minmax(0, 540px) minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 1020px) {
        .ogGrid {
            grid-template-columns: 1fr;
        }
    }

    .ogCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 40px -10px rgba(15, 23, 42, 0.06);
    }

    .cardSectionHead {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 16px 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Form Fields */
    .formGroup {
        margin-bottom: 16px;
    }

    .formLabel {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #334155;
        margin-bottom: 6px;
    }

    .charCounter {
        font-size: 11px;
        font-weight: 700;
        color: #94a3b8;
        text-transform: none;
    }

    .charOptimal { color: #10b981; }
    .charWarning { color: #ef4444; }

    .ogInput, .ogSelect, .ogTextarea {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 11px 14px;
        background: #f8fafc;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .ogInput:focus, .ogSelect:focus, .ogTextarea:focus {
        background: #ffffff;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
    }

    .ogTextarea {
        min-height: 80px;
        resize: vertical;
        line-height: 1.5;
    }

    .inputRow2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    @media (max-width: 600px) {
        .inputRow2 {
            grid-template-columns: 1fr;
        }
    }

    /* Presets toolbar */
    .presetBar {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .presetBtn {
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .presetBtn:hover {
        background: #ede9fe;
        border-color: #c4b5fd;
        color: #4f46e5;
    }

    /* Preview Section */
    .previewTabs {
        display: flex;
        gap: 6px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 14px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
        overflow-x: auto;
    }

    .previewTabBtn {
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 12px;
        font-weight: 800;
        padding: 8px 14px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .previewTabBtn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .previewPlatformBox {
        display: none;
    }

    .previewPlatformBox.active {
        display: block;
    }

    /* Social Card Previews */
    .socialCardBase {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.2s ease;
    }

    .cardImgContainer {
        width: 100%;
        height: 240px;
        background: #e2e8f0;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cardImgContainer img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cardImgPlaceholder {
        color: #94a3b8;
        text-align: center;
        font-size: 13px;
        font-weight: 600;
    }

    /* Facebook Card */
    .fbCardBody {
        padding: 12px 16px;
        background: #f0f2f5;
        border-top: 1px solid #e4e6eb;
    }

    .fbDomain {
        font-size: 11px;
        text-transform: uppercase;
        color: #65676b;
        letter-spacing: 0.03em;
        margin-bottom: 2px;
        font-weight: 600;
    }

    .fbTitle {
        font-size: 16px;
        font-weight: 700;
        color: #050505;
        line-height: 1.3;
        margin-bottom: 4px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .fbDesc {
        font-size: 13px;
        color: #65676b;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Twitter / X Card */
    .xCard {
        border-radius: 16px;
        border: 1px solid #cfd9de;
        overflow: hidden;
        background: #ffffff;
    }

    .xCard.darkTheme {
        background: #000000;
        border-color: #2f3336;
        color: #e7e9ea;
    }

    .xCardBody {
        padding: 12px 14px;
    }

    .xDomainTag {
        font-size: 12px;
        color: #536471;
        margin-bottom: 3px;
    }

    .xCard.darkTheme .xDomainTag {
        color: #71767b;
    }

    .xTitle {
        font-size: 15px;
        font-weight: 700;
        color: #0f1419;
        margin-bottom: 3px;
        line-height: 1.3;
    }

    .xCard.darkTheme .xTitle {
        color: #e7e9ea;
    }

    .xDesc {
        font-size: 13px;
        color: #536471;
        line-height: 1.4;
    }

    .xCard.darkTheme .xDesc {
        color: #71767b;
    }

    /* LinkedIn Card */
    .liCard {
        background: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        overflow: hidden;
    }

    .liCardBody {
        padding: 12px 14px;
        background: #f9fafb;
    }

    .liTitle {
        font-size: 15px;
        font-weight: 700;
        color: rgba(0, 0, 0, 0.9);
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .liDomain {
        font-size: 12px;
        color: rgba(0, 0, 0, 0.6);
        font-weight: 500;
    }

    /* Discord Card */
    .discordCard {
        background: #2b2d31;
        border-radius: 8px;
        border-left: 4px solid #5865f2;
        padding: 12px 16px;
        color: #dbdee1;
        max-width: 520px;
    }

    .discordSite {
        font-size: 11px;
        color: #949ba4;
        margin-bottom: 4px;
        font-weight: 600;
    }

    .discordTitle {
        font-size: 15px;
        font-weight: 700;
        color: #00a8fc;
        margin-bottom: 6px;
        line-height: 1.3;
        text-decoration: none;
    }

    .discordDesc {
        font-size: 13px;
        color: #dbdee1;
        line-height: 1.4;
        margin-bottom: 10px;
    }

    .discordImg {
        border-radius: 6px;
        max-height: 200px;
        width: 100%;
        object-fit: cover;
    }

    /* Code Box */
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
        max-height: 320px;
        overflow-y: auto;
        margin: 0;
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
        background: rgba(99, 102, 241, 0.1);
        color: #4f46e5;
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

<div class="ogToolWrap">
    <div class="ogHero">
        <div class="ogBadge">
            <i class="fab fa-facebook-square"></i> Open Graph &amp; Social Meta Generator
        </div>
        <h1 class="ogTitle">{{ $tool['label'] ?? 'Open Graph & Social Card Generator' }}</h1>
        <p class="ogSub">
            Design, preview, and generate valid Open Graph and Twitter/X Card meta tags for Facebook, LinkedIn, X, and Discord with pixel-perfect real-time interactive previews.
        </p>
    </div>

    <!-- Quick Scraper / Preloader Bar -->
    <div class="fetchCard">
        <div style="font-size: 13px; font-weight: 700; color: #334155; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-magic" style="color: #6366f1;"></i>
            <span>Load tags from existing webpage:</span>
        </div>
        <div class="fetchInputWrap">
            <input 
                type="url" 
                class="fetchInput" 
                id="fetchUrlInput" 
                placeholder="https://example.com/article" 
                autocomplete="off"
            />
            <button type="button" class="btnFetch" id="btnFetchMeta">
                <i class="fas fa-cloud-arrow-down"></i>
                <span>Fetch Meta</span>
            </button>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="ogGrid">
        
        <!-- Left: Form Controls -->
        <div class="ogCard">
            <div class="cardSectionHead">
                <span>Meta Tag Properties</span>
                <span style="font-size: 12px; font-weight: 600; color: #64748b;">Live Updates</span>
            </div>

            <!-- Presets -->
            <div class="presetBar">
                <button type="button" class="presetBtn" id="presetArticle">Tech Article</button>
                <button type="button" class="presetBtn" id="presetSaas">SaaS Product</button>
                <button type="button" class="presetBtn" id="presetEcommerce">E-Commerce</button>
                <button type="button" class="presetBtn" id="presetVideo">Video / Media</button>
            </div>

            <form id="ogForm" onsubmit="return false;">
                <!-- Title -->
                <div class="formGroup">
                    <label class="formLabel" for="ogTitle">
                        <span>OG Title (<code style="text-transform:none;">og:title</code>) *</span>
                        <span class="charCounter" id="cntTitle">0 / 60 chars</span>
                    </label>
                    <input 
                        type="text" 
                        class="ogInput" 
                        id="ogTitle" 
                        placeholder="Ultimate Guide to Modern Web Development 2026" 
                        value="Free Online Convert — 100+ Free Online Developer & Productivity Tools"
                    />
                </div>

                <!-- Description -->
                <div class="formGroup">
                    <label class="formLabel" for="ogDesc">
                        <span>OG Description (<code style="text-transform:none;">og:description</code>) *</span>
                        <span class="charCounter" id="cntDesc">0 / 160 chars</span>
                    </label>
                    <textarea 
                        class="ogTextarea" 
                        id="ogDesc" 
                        placeholder="Discover 100+ fast, private, and free online conversion, SEO, generator, and calculator tools..."
                    >Fast, free, and privacy-focused online tools for SEO optimization, file conversion, code formatting, and social media creators with zero installation.</textarea>
                </div>

                <!-- URL & Site Name -->
                <div class="inputRow2 formGroup">
                    <div>
                        <label class="formLabel" for="ogUrl">
                            <span>Canonical URL (<code style="text-transform:none;">og:url</code>)</span>
                        </label>
                        <input 
                            type="url" 
                            class="ogInput" 
                            id="ogUrl" 
                            placeholder="https://free-online-convert.com" 
                            value="https://free-online-convert.com"
                        />
                    </div>
                    <div>
                        <label class="formLabel" for="ogSiteName">
                            <span>Site Name (<code style="text-transform:none;">og:site_name</code>)</span>
                        </label>
                        <input 
                            type="text" 
                            class="ogInput" 
                            id="ogSiteName" 
                            placeholder="Free Online Convert" 
                            value="Free Online Convert"
                        />
                    </div>
                </div>

                <!-- Image URL -->
                <div class="formGroup">
                    <label class="formLabel" for="ogImage">
                        <span>Image URL (<code style="text-transform:none;">og:image</code>) *</span>
                        <span class="charCounter">1200 &times; 630 px</span>
                    </label>
                    <input 
                        type="url" 
                        class="ogInput" 
                        id="ogImage" 
                        placeholder="https://example.com/assets/og-banner.jpg" 
                        value="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200&auto=format&fit=crop&q=80"
                    />
                </div>

                <!-- Image Alt -->
                <div class="formGroup">
                    <label class="formLabel" for="ogImageAlt">
                        <span>Image Alt Text (<code style="text-transform:none;">og:image:alt</code>)</span>
                    </label>
                    <input 
                        type="text" 
                        class="ogInput" 
                        id="ogImageAlt" 
                        placeholder="Free Online Convert Tools Suite Dashboard" 
                        value="Free Online Convert Tools Platform Preview"
                    />
                </div>

                <!-- Type & Locale -->
                <div class="inputRow2 formGroup">
                    <div>
                        <label class="formLabel" for="ogType">
                            <span>Content Type (<code style="text-transform:none;">og:type</code>)</span>
                        </label>
                        <select class="ogSelect" id="ogType">
                            <option value="website" selected>website</option>
                            <option value="article">article</option>
                            <option value="product">product</option>
                            <option value="profile">profile</option>
                            <option value="video.movie">video.movie</option>
                            <option value="music.song">music.song</option>
                            <option value="book">book</option>
                        </select>
                    </div>
                    <div>
                        <label class="formLabel" for="ogLocale">
                            <span>Locale (<code style="text-transform:none;">og:locale</code>)</span>
                        </label>
                        <select class="ogSelect" id="ogLocale">
                            <option value="en_US" selected>en_US (English US)</option>
                            <option value="en_GB">en_GB (English UK)</option>
                            <option value="es_ES">es_ES (Spanish)</option>
                            <option value="fr_FR">fr_FR (French)</option>
                            <option value="de_DE">de_DE (German)</option>
                            <option value="it_IT">it_IT (Italian)</option>
                            <option value="pt_BR">pt_BR (Portuguese Brazil)</option>
                            <option value="ja_JP">ja_JP (Japanese)</option>
                            <option value="zh_CN">zh_CN (Chinese Simplified)</option>
                            <option value="ar_AR">ar_AR (Arabic)</option>
                            <option value="ur_PK">ur_PK (Urdu Pakistan)</option>
                        </select>
                    </div>
                </div>

                <!-- Twitter Cards Section -->
                <div style="border-top: 1px solid #f1f5f9; padding-top: 16px; margin-top: 20px;">
                    <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                        <i class="fab fa-x-twitter"></i>
                        <span>Twitter / X Card Settings</span>
                    </div>

                    <div class="inputRow2 formGroup">
                        <div>
                            <label class="formLabel" for="twitterCard">
                                <span>Card Type (<code style="text-transform:none;">twitter:card</code>)</span>
                            </label>
                            <select class="ogSelect" id="twitterCard">
                                <option value="summary_large_image" selected>summary_large_image (Hero Card)</option>
                                <option value="summary">summary (Small Thumbnail)</option>
                                <option value="app">app</option>
                                <option value="player">player (Video/Audio)</option>
                            </select>
                        </div>
                        <div>
                            <label class="formLabel" for="twitterSite">
                                <span>Site Handle (<code style="text-transform:none;">twitter:site</code>)</span>
                            </label>
                            <input 
                                type="text" 
                                class="ogInput" 
                                id="twitterSite" 
                                placeholder="@YourBrand" 
                                value="@FreeOnlineConvert"
                            />
                        </div>
                    </div>

                    <div class="inputRow2 formGroup">
                        <div>
                            <label class="formLabel" for="twitterCreator">
                                <span>Author / Creator (<code style="text-transform:none;">twitter:creator</code>)</span>
                            </label>
                            <input 
                                type="text" 
                                class="ogInput" 
                                id="twitterCreator" 
                                placeholder="@author" 
                                value="@uraza"
                            />
                        </div>
                        <div>
                            <label class="formLabel" for="fbAppId">
                                <span>FB App ID (<code style="text-transform:none;">fb:app_id</code>)</span>
                            </label>
                            <input 
                                type="text" 
                                class="ogInput" 
                                id="fbAppId" 
                                placeholder="1234567890 (Optional)" 
                            />
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Right: Previews & Code Output -->
        <div>
            <div class="ogCard">
                <div class="cardSectionHead">
                    <span>Live Social Card Preview</span>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" class="presetBtn" id="btnToggleDark" style="padding: 4px 10px; font-size: 11px;">
                            <i class="fas fa-moon"></i> Dark Theme
                        </button>
                    </div>
                </div>

                <!-- Platform Switcher Tabs -->
                <div class="previewTabs">
                    <button type="button" class="previewTabBtn active" data-platform="facebook">
                        <i class="fab fa-facebook" style="color: #1877f2;"></i> Facebook
                    </button>
                    <button type="button" class="previewTabBtn" data-platform="twitter">
                        <i class="fab fa-x-twitter" style="color: #0f1419;"></i> X (Twitter)
                    </button>
                    <button type="button" class="previewTabBtn" data-platform="linkedin">
                        <i class="fab fa-linkedin" style="color: #0a66c2;"></i> LinkedIn
                    </button>
                    <button type="button" class="previewTabBtn" data-platform="discord">
                        <i class="fab fa-discord" style="color: #5865f2;"></i> Discord
                    </button>
                </div>

                <!-- Facebook Preview -->
                <div class="previewPlatformBox active" id="previewFacebook">
                    <div class="socialCardBase">
                        <div class="cardImgContainer" id="fbImgBox">
                            <img src="" id="fbImg" alt="OG Preview" onerror="this.style.display='none'; document.getElementById('fbPlaceholder').style.display='block';" onload="this.style.display='block'; document.getElementById('fbPlaceholder').style.display='none';" />
                            <div class="cardImgPlaceholder" id="fbPlaceholder">No valid image URL provided (1200 &times; 630 recommended)</div>
                        </div>
                        <div class="fbCardBody">
                            <div class="fbDomain" id="fbDomain">FREE-ONLINE-CONVERT.COM</div>
                            <div class="fbTitle" id="fbTitle">Card Title Will Appear Here</div>
                            <div class="fbDesc" id="fbDesc">Card description snippet will appear here...</div>
                        </div>
                    </div>
                </div>

                <!-- Twitter / X Preview -->
                <div class="previewPlatformBox" id="previewTwitter">
                    <div class="xCard" id="xCardBox">
                        <div class="cardImgContainer" id="xImgBox" style="height: 220px;">
                            <img src="" id="xImg" alt="Twitter Preview" onerror="this.style.display='none'; document.getElementById('xPlaceholder').style.display='block';" onload="this.style.display='block'; document.getElementById('xPlaceholder').style.display='none';" />
                            <div class="cardImgPlaceholder" id="xPlaceholder">Image preview placeholder</div>
                        </div>
                        <div class="xCardBody">
                            <div class="xDomainTag" id="xDomain">free-online-convert.com</div>
                            <div class="xTitle" id="xTitle">Twitter Card Title</div>
                            <div class="xDesc" id="xDesc">Twitter card description snippet...</div>
                        </div>
                    </div>
                </div>

                <!-- LinkedIn Preview -->
                <div class="previewPlatformBox" id="previewLinkedin">
                    <div class="liCard">
                        <div class="cardImgContainer" style="height: 220px;">
                            <img src="" id="liImg" alt="LinkedIn Preview" onerror="this.style.display='none'; document.getElementById('liPlaceholder').style.display='block';" onload="this.style.display='block'; document.getElementById('liPlaceholder').style.display='none';" />
                            <div class="cardImgPlaceholder" id="liPlaceholder">Image preview placeholder</div>
                        </div>
                        <div class="liCardBody">
                            <div class="liTitle" id="liTitle">LinkedIn Post Title</div>
                            <div class="liDomain" id="liDomain">free-online-convert.com</div>
                        </div>
                    </div>
                </div>

                <!-- Discord Preview -->
                <div class="previewPlatformBox" id="previewDiscord">
                    <div class="discordCard">
                        <div class="discordSite" id="discordSite">Free Online Convert</div>
                        <a href="#" class="discordTitle" id="discordTitle" onclick="return false;">Discord Embed Title</a>
                        <div class="discordDesc" id="discordDesc">Discord description text snippet...</div>
                        <img src="" class="discordImg" id="discordImg" onerror="this.style.display='none';" onload="this.style.display='block';" />
                    </div>
                </div>

                <!-- Generated HTML Meta Tags Box -->
                <div class="codeBoxWrap">
                    <div class="codeHeader">
                        <span style="font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #cbd5e1;">Generated HTML Meta Tags</span>
                        <div style="display: flex; gap: 8px;">
                            <button type="button" class="btnCopyCode" id="btnCopyMeta">
                                <i class="fas fa-copy"></i>
                                <span>Copy Code</span>
                            </button>
                            <button type="button" class="btnCopyCode" id="btnDownloadMeta">
                                <i class="fas fa-download"></i>
                                <span>Download</span>
                            </button>
                        </div>
                    </div>
                    <pre class="codeBox" id="metaOutputBox"></pre>
                </div>
            </div>
        </div>
    </div>

    <!-- Educational Guide & FAQ -->
    <div class="guideSection">
        <h2 class="guideHeading">Mastering Open Graph &amp; Social Cards for SEO</h2>
        
        <div class="guideGrid">
            <div class="guideCard">
                <div class="guideCardIcon">
                    <i class="fas fa-share-nodes"></i>
                </div>
                <div class="guideCardTitle">Maximize Social Click-Through Rates</div>
                <div class="guideCardText">
                    Posts shared with rich Open Graph preview cards generate up to <strong>300% more clicks and engagement</strong> compared to plain text link URLs on Facebook, Twitter, and LinkedIn.
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="fas fa-image"></i>
                </div>
                <div class="guideCardTitle">Ideal Image Dimensions (1200 &times; 630)</div>
                <div class="guideCardText">
                    The standard <strong>1.91:1 aspect ratio (1200&times;630 px)</strong> ensures your image renders sharply across all social platforms without being cropped or downscaled awkwardly.
                </div>
            </div>

            <div class="guideCard">
                <div class="guideCardIcon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                    <i class="fas fa-bug"></i>
                </div>
                <div class="guideCardTitle">Testing &amp; Cache Invalidation</div>
                <div class="guideCardText">
                    Social networks cache OG images. Use official debugging tools like <strong>Facebook Sharing Debugger</strong> and <strong>LinkedIn Post Inspector</strong> to refresh cached metadata.
                </div>
            </div>
        </div>

        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 30px 0 16px 0;">Frequently Asked Questions</h3>
        
        <div class="faqList">
            <div class="faqItem">
                <div class="faqQuestion">
                    <span>What is the Open Graph protocol?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    The Open Graph protocol was originally introduced by Facebook to allow web pages to become rich graph objects on social networks. By adding standardized <code>&lt;meta property="og:..."&gt;</code> tags into your HTML <code>&lt;head&gt;</code>, you control exactly how your title, description, and visual thumbnail display when shared.
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>Where should I place the generated Open Graph meta tags?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    Place all generated <code>&lt;meta&gt;</code> tags inside the <code>&lt;head&gt;</code> section of your HTML document, right above the closing <code>&lt;/head&gt;</code> tag.
                </div>
            </div>

            <div class="faqItem">
                <div class="faqQuestion">
                    <span>Why isn't my updated Open Graph image showing up on Facebook or Twitter?</span>
                    <i class="fas fa-chevron-down faqIcon"></i>
                </div>
                <div class="faqAnswer">
                    Social media crawlers heavily cache meta tags. When you update your image or description, visit the <a href="https://developers.facebook.com/tools/debug/" target="_blank" rel="noopener" style="color: #6366f1; font-weight: 700;">Facebook Sharing Debugger</a> or <a href="https://www.linkedin.com/post-inspector/" target="_blank" rel="noopener" style="color: #6366f1; font-weight: 700;">LinkedIn Post Inspector</a> and click "Scrape Again" to flush the cache.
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
        const ogTitle = document.getElementById('ogTitle');
        const ogDesc = document.getElementById('ogDesc');
        const ogUrl = document.getElementById('ogUrl');
        const ogSiteName = document.getElementById('ogSiteName');
        const ogImage = document.getElementById('ogImage');
        const ogImageAlt = document.getElementById('ogImageAlt');
        const ogType = document.getElementById('ogType');
        const ogLocale = document.getElementById('ogLocale');
        const twitterCard = document.getElementById('twitterCard');
        const twitterSite = document.getElementById('twitterSite');
        const twitterCreator = document.getElementById('twitterCreator');
        const fbAppId = document.getElementById('fbAppId');

        const cntTitle = document.getElementById('cntTitle');
        const cntDesc = document.getElementById('cntDesc');

        const fbTitle = document.getElementById('fbTitle');
        const fbDesc = document.getElementById('fbDesc');
        const fbDomain = document.getElementById('fbDomain');
        const fbImg = document.getElementById('fbImg');

        const xTitle = document.getElementById('xTitle');
        const xDesc = document.getElementById('xDesc');
        const xDomain = document.getElementById('xDomain');
        const xImg = document.getElementById('xImg');
        const xCardBox = document.getElementById('xCardBox');

        const liTitle = document.getElementById('liTitle');
        const liDomain = document.getElementById('liDomain');
        const liImg = document.getElementById('liImg');

        const discordTitle = document.getElementById('discordTitle');
        const discordDesc = document.getElementById('discordDesc');
        const discordSite = document.getElementById('discordSite');
        const discordImg = document.getElementById('discordImg');

        const metaOutputBox = document.getElementById('metaOutputBox');
        const btnCopyMeta = document.getElementById('btnCopyMeta');
        const btnDownloadMeta = document.getElementById('btnDownloadMeta');
        const toastNotify = document.getElementById('toastNotify');
        const toastMsg = document.getElementById('toastMsg');

        const fetchUrlInput = document.getElementById('fetchUrlInput');
        const btnFetchMeta = document.getElementById('btnFetchMeta');

        let isDark = false;

        function showToast(msg) {
            toastMsg.textContent = msg;
            toastNotify.classList.add('show');
            setTimeout(() => toastNotify.classList.remove('show'), 2500);
        }

        function extractHost(urlStr) {
            try {
                if (!/^https?:\/\//i.test(urlStr)) urlStr = 'https://' + urlStr;
                const u = new URL(urlStr);
                return u.hostname;
            } catch (e) {
                return 'example.com';
            }
        }

        function updateAll() {
            const title = ogTitle.value.trim() || 'Your Page Title';
            const desc = ogDesc.value.trim() || 'Your page description snippet...';
            const url = ogUrl.value.trim() || 'https://example.com';
            const siteName = ogSiteName.value.trim() || 'Site Name';
            const img = ogImage.value.trim();
            const imgAlt = ogImageAlt.value.trim();
            const type = ogType.value;
            const locale = ogLocale.value;
            const twCard = twitterCard.value;
            const twSite = twitterSite.value.trim();
            const twCreator = twitterCreator.value.trim();
            const fbId = fbAppId.value.trim();

            const domain = extractHost(url);

            // 1. Character counters
            const tLen = ogTitle.value.length;
            cntTitle.textContent = `${tLen} / 60 chars`;
            cntTitle.className = 'charCounter ' + (tLen >= 40 && tLen <= 65 ? 'charOptimal' : (tLen > 70 ? 'charWarning' : ''));

            const dLen = ogDesc.value.length;
            cntDesc.textContent = `${dLen} / 160 chars`;
            cntDesc.className = 'charCounter ' + (dLen >= 60 && dLen <= 180 ? 'charOptimal' : (dLen > 200 ? 'charWarning' : ''));

            // 2. Facebook Preview
            fbTitle.textContent = title;
            fbDesc.textContent = desc;
            fbDomain.textContent = domain.toUpperCase();
            if (img) {
                fbImg.src = img;
            } else {
                fbImg.style.display = 'none';
                document.getElementById('fbPlaceholder').style.display = 'block';
            }

            // 3. Twitter / X Preview
            xTitle.textContent = title;
            xDesc.textContent = desc;
            xDomain.textContent = domain;
            if (img) {
                xImg.src = img;
            } else {
                xImg.style.display = 'none';
                document.getElementById('xPlaceholder').style.display = 'block';
            }

            // 4. LinkedIn Preview
            liTitle.textContent = title;
            liDomain.textContent = domain;
            if (img) {
                liImg.src = img;
            } else {
                liImg.style.display = 'none';
                document.getElementById('liPlaceholder').style.display = 'block';
            }

            // 5. Discord Preview
            discordTitle.textContent = title;
            discordDesc.textContent = desc;
            discordSite.textContent = siteName;
            if (img) {
                discordImg.src = img;
            } else {
                discordImg.style.display = 'none';
            }

            // 6. Generate Meta Tags Code
            let tags = `<!-- Primary Meta Tags -->\n`;
            tags += `<title>${escapeHtml(title)}</title>\n`;
            tags += `<meta name="title" content="${escapeHtml(title)}" />\n`;
            tags += `<meta name="description" content="${escapeHtml(desc)}" />\n\n`;

            tags += `<!-- Open Graph / Facebook -->\n`;
            tags += `<meta property="og:type" content="${escapeHtml(type)}" />\n`;
            tags += `<meta property="og:url" content="${escapeHtml(url)}" />\n`;
            tags += `<meta property="og:title" content="${escapeHtml(title)}" />\n`;
            tags += `<meta property="og:description" content="${escapeHtml(desc)}" />\n`;
            if (img) tags += `<meta property="og:image" content="${escapeHtml(img)}" />\n`;
            if (imgAlt) tags += `<meta property="og:image:alt" content="${escapeHtml(imgAlt)}" />\n`;
            if (siteName) tags += `<meta property="og:site_name" content="${escapeHtml(siteName)}" />\n`;
            if (locale) tags += `<meta property="og:locale" content="${escapeHtml(locale)}" />\n`;
            if (fbId) tags += `<meta property="fb:app_id" content="${escapeHtml(fbId)}" />\n`;

            tags += `\n<!-- Twitter / X -->\n`;
            tags += `<meta name="twitter:card" content="${escapeHtml(twCard)}" />\n`;
            tags += `<meta name="twitter:url" content="${escapeHtml(url)}" />\n`;
            tags += `<meta name="twitter:title" content="${escapeHtml(title)}" />\n`;
            tags += `<meta name="twitter:description" content="${escapeHtml(desc)}" />\n`;
            if (img) tags += `<meta name="twitter:image" content="${escapeHtml(img)}" />\n`;
            if (twSite) tags += `<meta name="twitter:site" content="${escapeHtml(twSite)}" />\n`;
            if (twCreator) tags += `<meta name="twitter:creator" content="${escapeHtml(twCreator)}" />\n`;

            metaOutputBox.textContent = tags;
        }

        // Event listeners on all inputs
        [ogTitle, ogDesc, ogUrl, ogSiteName, ogImage, ogImageAlt, ogType, ogLocale, twitterCard, twitterSite, twitterCreator, fbAppId].forEach(el => {
            el.addEventListener('input', updateAll);
            el.addEventListener('change', updateAll);
        });

        // Platform preview tab switcher
        document.querySelectorAll('.previewTabBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.previewTabBtn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const platform = btn.getAttribute('data-platform');

                document.querySelectorAll('.previewPlatformBox').forEach(box => box.classList.remove('active'));
                if (platform === 'facebook') document.getElementById('previewFacebook').classList.add('active');
                if (platform === 'twitter') document.getElementById('previewTwitter').classList.add('active');
                if (platform === 'linkedin') document.getElementById('previewLinkedin').classList.add('active');
                if (platform === 'discord') document.getElementById('previewDiscord').classList.add('active');
            });
        });

        // Dark Theme Toggle
        document.getElementById('btnToggleDark').addEventListener('click', () => {
            isDark = !isDark;
            xCardBox.classList.toggle('darkTheme', isDark);
            document.getElementById('btnToggleDark').innerHTML = isDark ? '<i class="fas fa-sun"></i> Light Theme' : '<i class="fas fa-moon"></i> Dark Theme';
        });

        // Copy Meta Tags
        btnCopyMeta.addEventListener('click', () => {
            navigator.clipboard.writeText(metaOutputBox.textContent).then(() => {
                showToast('Meta tags copied to clipboard!');
            }).catch(() => {
                const ta = document.createElement('textarea');
                ta.value = metaOutputBox.textContent;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                showToast('Meta tags copied!');
            });
        });

        // Download Meta Tags
        btnDownloadMeta.addEventListener('click', () => {
            const blob = new Blob([metaOutputBox.textContent], { type: 'text/html;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'social-meta-tags.html';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            showToast('Downloaded social-meta-tags.html');
        });

        // Fetch Live Meta
        btnFetchMeta.addEventListener('click', async () => {
            const url = fetchUrlInput.value.trim();
            if (!url) {
                alert('Please enter a valid webpage URL to fetch.');
                return;
            }
            btnFetchMeta.disabled = true;
            btnFetchMeta.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Fetching...';

            try {
                const response = await fetch('/api/seo/open-graph-generator/fetch', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({ url: url })
                });

                const res = await response.json();
                if (res.success && res.data) {
                    if (res.data.title) ogTitle.value = res.data.title;
                    if (res.data.description) ogDesc.value = res.data.description;
                    if (res.data.url) ogUrl.value = res.data.url;
                    if (res.data.site_name) ogSiteName.value = res.data.site_name;
                    if (res.data.image) ogImage.value = res.data.image;
                    if (res.data.type) ogType.value = res.data.type;
                    if (res.data.twitter_card) twitterCard.value = res.data.twitter_card;
                    if (res.data.twitter_creator) twitterCreator.value = res.data.twitter_creator;
                    if (res.data.twitter_site) twitterSite.value = res.data.twitter_site;
                    updateAll();
                    showToast('Loaded existing Open Graph tags from URL!');
                } else {
                    alert(res.message || 'Could not extract OG tags from this URL.');
                }
            } catch (err) {
                alert('Failed to connect to the target website.');
            } finally {
                btnFetchMeta.disabled = false;
                btnFetchMeta.innerHTML = '<i class="fas fa-cloud-arrow-down"></i> <span>Fetch Meta</span>';
            }
        });

        // Presets
        document.getElementById('presetArticle').addEventListener('click', () => {
            ogTitle.value = '10 Essential Principles of Clean Code Architecture in 2026';
            ogDesc.value = 'Learn the battle-tested design patterns, SOLID principles, and refactoring techniques that transform legacy codebases into scalable systems.';
            ogType.value = 'article';
            ogImage.value = 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=1200&auto=format&fit=crop&q=80';
            ogImageAlt.value = 'Clean software architecture diagram on laptop screen';
            updateAll();
        });

        document.getElementById('presetSaas').addEventListener('click', () => {
            ogTitle.value = 'Free Online Convert — Complete Suite of 100+ Free Online Web Tools';
            ogDesc.value = 'Fast, privacy-focused online tools for file conversions, SEO analysis, code formatting, and content generation with zero installation required.';
            ogType.value = 'website';
            ogImage.value = 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200&auto=format&fit=crop&q=80';
            ogImageAlt.value = 'Free Online Convert Tools Platform Preview';
            updateAll();
        });

        document.getElementById('presetEcommerce').addEventListener('click', () => {
            ogTitle.value = 'Ultra-Light Pro Wireless Mechanical Keyboard — Custom RGB';
            ogDesc.value = 'Experience precision tactile switches, 2.4GHz wireless latency under 1ms, hot-swappable PCB, and premium aircraft-grade aluminum casing.';
            ogType.value = 'product';
            ogImage.value = 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=1200&auto=format&fit=crop&q=80';
            ogImageAlt.value = 'Custom mechanical keyboard on clean desk setup';
            updateAll();
        });

        document.getElementById('presetVideo').addEventListener('click', () => {
            ogTitle.value = 'How Search Engines Crawl & Index Next-Gen Single Page Apps';
            ogDesc.value = 'Watch our full technical breakdown of Googlebot rendering queues, SSR vs CSR hydration, and dynamic metadata injection strategies.';
            ogType.value = 'video.movie';
            ogImage.value = 'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?w=1200&auto=format&fit=crop&q=80';
            ogImageAlt.value = 'Video thumbnail covering search engine indexing';
            updateAll();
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

        updateAll();
    })();
</script>
@endsection

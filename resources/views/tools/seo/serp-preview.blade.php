@extends('layouts.app', ['title' => ($tool['label'] ?? 'SERP Preview & Google Snippet Simulator') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .serpToolWrap {
        max-width: 1200px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .serpHero {
        text-align: center;
        margin-bottom: 30px;
    }

    .serpBadge {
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

    .serpTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .serpSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .serpGrid {
        display: grid;
        grid-template-columns: minmax(0, 520px) minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 980px) {
        .serpGrid {
            grid-template-columns: 1fr;
        }
    }

    .serpCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 40px -10px rgba(15, 23, 42, 0.06);
    }

    .serpSectionHeading {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 16px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .serpFormGroup {
        margin-bottom: 18px;
    }

    .serpLabel {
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

    .serpHint {
        font-size: 11px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: none;
    }

    .serpInput,
    .serpTextarea {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 14px;
        background: #f8fafc;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .serpInput:focus,
    .serpTextarea:focus {
        background: #ffffff;
        border-color: #ff6b00;
        box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.12);
    }

    .serpTextarea {
        resize: vertical;
        min-height: 100px;
        line-height: 1.5;
    }

    /* Metric bars & badges */
    .serpMeterWrap {
        margin-top: 6px;
    }

    .serpMeterInfo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .serpBarBg {
        height: 7px;
        width: 100%;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }

    .serpBarFill {
        height: 100%;
        border-radius: 99px;
        transition: width 0.25s ease, background-color 0.25s ease;
    }

    .serpStatusBadge {
        font-size: 10px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 99px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .status-empty { background: #f1f5f9; color: #64748b; }
    .status-short { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
    .status-optimal { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .status-long { background: #ffe4e6; color: #be123c; border: 1px solid #fecdd3; }

    .bar-empty { background: #cbd5e1; }
    .bar-short { background: #f59e0b; }
    .bar-optimal { background: #10b981; }
    .bar-long { background: #f43f5e; }

    /* Quick Actions */
    .serpActions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        margin-top: 10px;
    }

    .serpBtnSm {
        border: none;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .serpBtnSample { background: #f1f5f9; color: #334155; }
    .serpBtnSample:hover { background: #e2e8f0; color: #0f172a; }
    .serpBtnClear { background: #fff1f2; color: #e11d48; }
    .serpBtnClear:hover { background: #ffe4e6; color: #be123c; }

    /* Device Switcher */
    .deviceSwitch {
        display: inline-flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        gap: 4px;
    }

    .deviceBtn {
        border: none;
        background: transparent;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .deviceBtn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }

    /* SERP Google Snippet Preview */
    .googleSnippetContainer {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        transition: all 0.3s ease;
    }

    .googleSnippetContainer.mobileView {
        max-width: 440px;
        margin: 0 auto;
        box-shadow: 0 0 0 10px #f8fafc, 0 18px 36px rgba(15, 23, 42, 0.08);
    }

    .serpFavicon {
        width: 28px;
        height: 28px;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 13px;
        flex-shrink: 0;
    }

    .serpUrlHierarchy {
        line-height: 1.25;
        overflow: hidden;
    }

    .serpSiteName {
        font-size: 13px;
        font-weight: 600;
        color: #202124;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .serpBreadcrumb {
        font-size: 11px;
        color: #5f6368;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .serpSnippetTitle {
        font-family: Arial, sans-serif;
        color: #1a0dab;
        font-size: 20px;
        line-height: 1.3;
        font-weight: 400;
        margin: 6px 0 4px 0;
        word-break: break-word;
        cursor: pointer;
    }

    .serpSnippetTitle:hover {
        text-decoration: underline;
    }

    .mobileView .serpSnippetTitle {
        font-size: 18px;
        line-height: 1.35;
    }

    .serpSnippetDesc {
        font-family: Arial, sans-serif;
        font-size: 14px;
        line-height: 1.58;
        color: #4d5156;
        word-break: break-word;
    }

    .mobileView .serpSnippetDesc {
        font-size: 13px;
        line-height: 1.5;
    }

    /* Notice Card */
    .serpNoticeCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        font-size: 13px;
        color: #475569;
        line-height: 1.55;
        margin-top: 16px;
    }

    .serpNoticeCard strong {
        color: #0f172a;
    }
</style>

<div class="serpToolWrap">
    <div class="serpHero">
        <div class="serpBadge">
            <i class="fas fa-magnifying-glass"></i> Google SERP Snippet Simulator
        </div>
        <h1 class="serpTitle">{{ $tool['label'] ?? 'SERP Preview & Meta Tag Counter' }}</h1>
        <p class="serpSub">
            Preview how your webpage appears in Google search results on desktop and mobile. Real-time character and pixel-width counter for title tags and meta descriptions.
        </p>
    </div>

    <div class="serpGrid">
        <!-- Left: Input Controls -->
        <div class="serpCard">
            <div class="serpSectionHeading">
                <span>Snippet Configuration</span>
                <span class="serpHint"><i class="fas fa-bolt text-amber-500"></i> Real-time calculation</span>
            </div>

            <!-- Page URL Input -->
            <div class="serpFormGroup">
                <label for="serpUrl" class="serpLabel">
                    <span>Page URL</span>
                    <span class="serpHint">Domain & path structure</span>
                </label>
                <input
                    type="url"
                    id="serpUrl"
                    class="serpInput"
                    placeholder="https://example.com/blog/how-to-boost-seo"
                    value="https://example.com/blog/how-to-boost-seo"
                />
            </div>

            <!-- Title Tag Input -->
            <div class="serpFormGroup">
                <label for="serpTitleInput" class="serpLabel">
                    <span>Title Tag</span>
                    <span class="serpHint">Recommended: 50–60 chars</span>
                </label>
                <input
                    type="text"
                    id="serpTitleInput"
                    class="serpInput"
                    maxlength="120"
                    placeholder="Your Page Title — Primary Keyword | Brand"
                    value="How to Optimize SEO for Your Website — Complete 2026 Guide"
                />
                
                <div class="serpMeterWrap">
                    <div class="serpMeterInfo">
                        <span>
                            <strong id="titleCharCount" class="text-slate-900">58</strong> chars &middot;
                            <strong id="titlePxCount" class="text-slate-900">490</strong>px / <span id="titleMaxPxLabel">600px</span>
                        </span>
                        <span id="titleStatusBadge" class="serpStatusBadge status-optimal">
                            <i class="fas fa-check-circle"></i> Optimal
                        </span>
                    </div>
                    <div class="serpBarBg">
                        <div id="titleProgressBar" class="serpBarFill bar-optimal" style="width: 81%;"></div>
                    </div>
                </div>
            </div>

            <!-- Meta Description Input -->
            <div class="serpFormGroup">
                <label for="serpDescInput" class="serpLabel">
                    <span>Meta Description</span>
                    <span class="serpHint">Recommended: 140–160 chars</span>
                </label>
                <textarea
                    id="serpDescInput"
                    class="serpTextarea"
                    maxlength="320"
                    placeholder="Write a clear, compelling meta description that drives organic clicks..."
                >Learn actionable strategies to boost your search rankings, improve click-through rates, and master technical and on-page SEO with this detailed step-by-step tutorial.</textarea>

                <div class="serpMeterWrap">
                    <div class="serpMeterInfo">
                        <span>
                            <strong id="descCharCount" class="text-slate-900">158</strong> chars &middot;
                            <strong id="descPxCount" class="text-slate-900">890</strong>px / <span id="descMaxPxLabel">960px</span>
                        </span>
                        <span id="descStatusBadge" class="serpStatusBadge status-optimal">
                            <i class="fas fa-check-circle"></i> Optimal
                        </span>
                    </div>
                    <div class="serpBarBg">
                        <div id="descProgressBar" class="serpBarFill bar-optimal" style="width: 92%;"></div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="serpActions">
                <span class="serpHint">Quick presets:</span>
                <div style="display: flex; gap: 8px;">
                    <button type="button" id="btnFillSample" class="serpBtnSm serpBtnSample">
                        <i class="fas fa-wand-magic-sparkles"></i> Sample
                    </button>
                    <button type="button" id="btnClearAll" class="serpBtnSm serpBtnClear">
                        <i class="fas fa-trash"></i> Clear
                    </button>
                </div>
            </div>
        </div>

        <!-- Right: Live SERP Simulation -->
        <div class="space-y-4">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div class="deviceSwitch">
                    <button type="button" id="btnDesktop" class="deviceBtn active">
                        <i class="fas fa-desktop"></i> Desktop SERP
                    </button>
                    <button type="button" id="btnMobile" class="deviceBtn">
                        <i class="fas fa-mobile-screen"></i> Mobile SERP
                    </button>
                </div>
                <span class="serpHint"><i class="fab fa-google text-blue-500"></i> Live Search View</span>
            </div>

            <!-- Google Snippet Card -->
            <div id="snippetContainer" class="googleSnippetContainer">
                <!-- Site Identity -->
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                    <div class="serpFavicon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="serpUrlHierarchy">
                        <div id="snippetSiteName" class="serpSiteName">example.com</div>
                        <div id="snippetBreadcrumb" class="serpBreadcrumb">example.com › blog › how-to-boost-seo</div>
                    </div>
                    <div style="margin-left: auto; color: #94a3b8; font-size: 14px;">
                        <i class="fas fa-ellipsis-vertical"></i>
                    </div>
                </div>

                <!-- Clickable Title -->
                <div id="snippetTitle" class="serpSnippetTitle">
                    How to Optimize SEO for Your Website — Complete 2026 Guide
                </div>

                <!-- Description -->
                <div id="snippetDesc" class="serpSnippetDesc">
                    Learn actionable strategies to boost your search rankings, improve click-through rates, and master technical and on-page SEO with this detailed step-by-step tutorial.
                </div>
            </div>

            <!-- Disclaimer Notice -->
            <div class="serpNoticeCard">
                <div style="font-weight: 800; color: #0f172a; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                    <i class="fas fa-circle-info text-blue-500"></i> Google Rendering Guidelines
                </div>
                Google may rewrite title tags or descriptions depending on user search queries, device resolutions, and search intent. Staying under <strong>600px</strong> for titles and <strong>960px</strong> for descriptions prevents unwanted truncation (...).
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        let currentDevice = 'desktop'; // 'desktop' | 'mobile'

        const serpUrl = document.getElementById('serpUrl');
        const serpTitleInput = document.getElementById('serpTitleInput');
        const serpDescInput = document.getElementById('serpDescInput');

        const btnDesktop = document.getElementById('btnDesktop');
        const btnMobile = document.getElementById('btnMobile');
        const btnFillSample = document.getElementById('btnFillSample');
        const btnClearAll = document.getElementById('btnClearAll');

        const snippetContainer = document.getElementById('snippetContainer');
        const snippetSiteName = document.getElementById('snippetSiteName');
        const snippetBreadcrumb = document.getElementById('snippetBreadcrumb');
        const snippetTitle = document.getElementById('snippetTitle');
        const snippetDesc = document.getElementById('snippetDesc');

        const titleCharCount = document.getElementById('titleCharCount');
        const titlePxCount = document.getElementById('titlePxCount');
        const titleMaxPxLabel = document.getElementById('titleMaxPxLabel');
        const titleStatusBadge = document.getElementById('titleStatusBadge');
        const titleProgressBar = document.getElementById('titleProgressBar');

        const descCharCount = document.getElementById('descCharCount');
        const descPxCount = document.getElementById('descPxCount');
        const descMaxPxLabel = document.getElementById('descMaxPxLabel');
        const descStatusBadge = document.getElementById('descStatusBadge');
        const descProgressBar = document.getElementById('descProgressBar');

        let canvas = null;

        function measureTextPx(text, font) {
            if (!text) return 0;
            if (!canvas) canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            ctx.font = font;
            return Math.round(ctx.measureText(text).width);
        }

        function formatDisplayUrl(rawUrl) {
            if (!rawUrl || !rawUrl.trim()) return { site: 'example.com', breadcrumb: 'example.com' };
            try {
                let u = rawUrl.trim();
                if (!/^https?:\/\//i.test(u)) {
                    u = 'https://' + u;
                }
                const parsed = new URL(u);
                const host = parsed.hostname;
                const pathParts = parsed.pathname.split('/').filter(Boolean);
                if (pathParts.length === 0) {
                    return { site: host, breadcrumb: host };
                }
                return { site: host, breadcrumb: host + ' › ' + pathParts.join(' › ') };
            } catch (e) {
                return { site: 'example.com', breadcrumb: rawUrl };
            }
        }

        function updateAll() {
            const urlVal = serpUrl.value.trim();
            const titleVal = serpTitleInput.value.trim();
            const descVal = serpDescInput.value.trim();

            const isMobile = currentDevice === 'mobile';
            const titleMaxPx = isMobile ? 540 : 600;
            const descMaxPx = isMobile ? 750 : 960;

            titleMaxPxLabel.textContent = titleMaxPx + 'px';
            descMaxPxLabel.textContent = descMaxPx + 'px';

            // Title measurements (Arial 20px desktop, 18px mobile)
            const titleFont = isMobile ? '400 18px Arial, sans-serif' : '400 20px Arial, sans-serif';
            const titlePx = measureTextPx(titleVal, titleFont);
            const titleChars = titleVal.length;

            titleCharCount.textContent = titleChars;
            titlePxCount.textContent = titlePx;

            let titleStatus = { label: 'Optimal', icon: 'fa-check-circle', classBadge: 'status-optimal', classBar: 'bar-optimal', pct: Math.min(100, Math.round((titlePx / titleMaxPx) * 100)) };
            if (titleChars === 0) {
                titleStatus = { label: 'Empty', icon: 'fa-circle', classBadge: 'status-empty', classBar: 'bar-empty', pct: 0 };
            } else if (titlePx > titleMaxPx || titleChars > 70) {
                titleStatus = { label: 'Too Long (Will Truncate)', icon: 'fa-triangle-exclamation', classBadge: 'status-long', classBar: 'bar-long', pct: 100 };
            } else if (titleChars < 40 || titlePx < 320) {
                titleStatus = { label: 'Too Short', icon: 'fa-circle-info', classBadge: 'status-short', classBar: 'bar-short', pct: Math.min(100, Math.round((titlePx / titleMaxPx) * 100)) };
            }

            titleStatusBadge.className = 'serpStatusBadge ' + titleStatus.classBadge;
            titleStatusBadge.innerHTML = `<i class="fas ${titleStatus.icon}"></i> ${titleStatus.label}`;
            titleProgressBar.className = 'serpBarFill ' + titleStatus.classBar;
            titleProgressBar.style.width = titleStatus.pct + '%';

            // Description measurements (Arial 14px desktop, 13px mobile)
            const descFont = isMobile ? '400 13px Arial, sans-serif' : '400 14px Arial, sans-serif';
            const descPx = measureTextPx(descVal, descFont);
            const descChars = descVal.length;

            descCharCount.textContent = descChars;
            descPxCount.textContent = descPx;

            let descStatus = { label: 'Optimal', icon: 'fa-check-circle', classBadge: 'status-optimal', classBar: 'bar-optimal', pct: Math.min(100, Math.round((descPx / descMaxPx) * 100)) };
            if (descChars === 0) {
                descStatus = { label: 'Empty', icon: 'fa-circle', classBadge: 'status-empty', classBar: 'bar-empty', pct: 0 };
            } else if (descPx > descMaxPx || descChars > 165) {
                descStatus = { label: 'Too Long (Will Truncate)', icon: 'fa-triangle-exclamation', classBadge: 'status-long', classBar: 'bar-long', pct: 100 };
            } else if (descChars < 100 || descPx < 550) {
                descStatus = { label: 'Too Short', icon: 'fa-circle-info', classBadge: 'status-short', classBar: 'bar-short', pct: Math.min(100, Math.round((descPx / descMaxPx) * 100)) };
            }

            descStatusBadge.className = 'serpStatusBadge ' + descStatus.classBadge;
            descStatusBadge.innerHTML = `<i class="fas ${descStatus.icon}"></i> ${descStatus.label}`;
            descProgressBar.className = 'serpBarFill ' + descStatus.classBar;
            descProgressBar.style.width = descStatus.pct + '%';

            // Live snippet preview updates
            const urlParsed = formatDisplayUrl(urlVal);
            snippetSiteName.textContent = urlParsed.site;
            snippetBreadcrumb.textContent = urlParsed.breadcrumb;
            snippetTitle.textContent = titleVal || 'Your SEO Title Appears Here — Keyword | Brand';
            snippetDesc.textContent = descVal || 'Your meta description will appear here as a compelling search snippet in Google SERP.';
        }

        serpUrl.addEventListener('input', updateAll);
        serpTitleInput.addEventListener('input', updateAll);
        serpDescInput.addEventListener('input', updateAll);

        btnDesktop.addEventListener('click', function () {
            currentDevice = 'desktop';
            btnDesktop.classList.add('active');
            btnMobile.classList.remove('active');
            snippetContainer.classList.remove('mobileView');
            updateAll();
        });

        btnMobile.addEventListener('click', function () {
            currentDevice = 'mobile';
            btnMobile.classList.add('active');
            btnDesktop.classList.remove('active');
            snippetContainer.classList.add('mobileView');
            updateAll();
        });

        btnFillSample.addEventListener('click', function () {
            serpUrl.value = 'https://free-online-convert.com/seo/serp-preview';
            serpTitleInput.value = 'Free SERP Preview Tool & Google Search Snippet Simulator';
            serpDescInput.value = 'Simulate how your webpage appears in Google search results on desktop and mobile with instant pixel and character counters for title tags and descriptions.';
            updateAll();
        });

        btnClearAll.addEventListener('click', function () {
            serpUrl.value = '';
            serpTitleInput.value = '';
            serpDescInput.value = '';
            updateAll();
        });

        updateAll();
    })();
</script>
@endsection

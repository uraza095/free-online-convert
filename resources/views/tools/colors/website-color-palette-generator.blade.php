@extends('layouts.app', ['title' => 'Website Color Palette Generator - Web Design Color Schemes & Templates', 'platforms' => $platforms])

@section('content')
<style>
    .wcpWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .wcpHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .wcpBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .wcpTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .wcpSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .wcpCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Industry Preset Buttons */
    .wcpPresetsBar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .wcpPresetBtn {
        padding: 7px 14px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .wcpPresetBtn:hover {
        border-color: #0284c7;
        background: #f0f9ff;
        color: #0284c7;
    }

    /* Palette Color Inputs */
    .wcpGrid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 900px) {
        .wcpGrid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .wcpGrid { grid-template-columns: 1fr; }
    }
    .wcpGridItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .wcpRoleLabel {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .wcpPickerRow {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .wcpPicker {
        width: 38px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .wcpInput {
        width: 100%;
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }

    /* Live Full Website Mockup Frame */
    .wcpSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .wcpBrowserFrame {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        box-shadow: 0 12px 30px rgba(0,0,0,0.06);
        margin-bottom: 28px;
    }
    .wcpBrowserHeader {
        background: #e2e8f0;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .wcpDot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }
    .wcpBrowserAddress {
        background: #ffffff;
        border-radius: 6px;
        padding: 4px 12px;
        font-size: 11px;
        color: #64748b;
        font-family: monospace;
        flex: 1;
        max-width: 320px;
        margin-left: 8px;
    }
    .wcpPageCanvas {
        padding: 28px 24px;
        transition: all 0.2s;
    }
    .wcpPageNav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 18px;
        border-radius: 10px;
        margin-bottom: 24px;
    }
    .wcpPageHero {
        padding: 32px 24px;
        border-radius: 14px;
        margin-bottom: 20px;
        text-align: center;
    }
    .wcpPageCardsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .wcpPageCardsGrid { grid-template-columns: 1fr; }
    }
    .wcpPageCard {
        padding: 18px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .wcpPageFooter {
        padding: 16px;
        border-radius: 10px;
        text-align: center;
        font-size: 12px;
    }

    /* Multi-Tab Code Export */
    .wcpTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .wcpTabBtn {
        padding: 6px 16px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        cursor: pointer;
        transition: all 0.15s;
    }
    .wcpTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .wcpCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .wcpCodeText {
        color: #7dd3fc;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .wcpCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #7dd3fc;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .wcpCopyBtn:hover { opacity: 0.9; }

    .wcpGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .wcpGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="wcpWrap">
    <div class="wcpHeader">
        <div class="wcpBadge"><i class="fas fa-globe"></i> Website Theme & Color Harmony Engine</div>
        <h1 class="wcpTitle">Website Color Palette Generator</h1>
        <p class="wcpSub">Design balanced, high-converting website color schemes with curated industry presets and a live full-page browser preview.</p>
    </div>

    <div class="wcpCard">
        <!-- Curated Industry Presets -->
        <div class="wcpSectionTitle">
            <span>Curated Website Themes</span>
            <button type="button" class="btn btn-sm btn-light" id="wcpRandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                <i class="fas fa-arrows-rotate"></i> Random Theme
            </button>
        </div>

        <div class="wcpPresetsBar">
            <button type="button" class="wcpPresetBtn" data-p="#0284C7" data-s="#FFFFFF" data-b="#F8FAFC" data-t="#0F172A" data-a="#F59E0B">SaaS Modern</button>
            <button type="button" class="wcpPresetBtn" data-p="#0F172A" data-s="#FFFFFF" data-b="#F1F5F9" data-t="#1E293B" data-a="#6366F1">Minimalist Tech</button>
            <button type="button" class="wcpPresetBtn" data-p="#16A34A" data-s="#FFFFFF" data-b="#F0FDF4" data-t="#14532D" data-a="#F97316">Eco & Organic</button>
            <button type="button" class="wcpPresetBtn" data-p="#9333EA" data-s="#1E1B4B" data-b="#0F0E26" data-t="#F8FAFC" data-a="#EC4899">Creative Agency (Dark)</button>
            <button type="button" class="wcpPresetBtn" data-p="#D97706" data-s="#FFFBEB" data-b="#FEF3C7" data-t="#78350F" data-a="#DC2626">Warm Coffee / Food</button>
        </div>

        <!-- Color Roles Grid -->
        <div class="wcpGrid">
            <div class="wcpGridItem">
                <span class="wcpRoleLabel">Primary (Brand / CTA)</span>
                <div class="wcpPickerRow">
                    <input type="color" id="colPrimary" class="wcpPicker" value="#0284C7">
                    <input type="text" id="txtPrimary" class="wcpInput" value="#0284C7" maxlength="7">
                </div>
            </div>

            <div class="wcpGridItem">
                <span class="wcpRoleLabel">Surface (Cards / Nav)</span>
                <div class="wcpPickerRow">
                    <input type="color" id="colSurface" class="wcpPicker" value="#FFFFFF">
                    <input type="text" id="txtSurface" class="wcpInput" value="#FFFFFF" maxlength="7">
                </div>
            </div>

            <div class="wcpGridItem">
                <span class="wcpRoleLabel">Background (Canvas)</span>
                <div class="wcpPickerRow">
                    <input type="color" id="colBg" class="wcpPicker" value="#F8FAFC">
                    <input type="text" id="txtBg" class="wcpInput" value="#F8FAFC" maxlength="7">
                </div>
            </div>

            <div class="wcpGridItem">
                <span class="wcpRoleLabel">Text (Headings)</span>
                <div class="wcpPickerRow">
                    <input type="color" id="colText" class="wcpPicker" value="#0F172A">
                    <input type="text" id="txtText" class="wcpInput" value="#0F172A" maxlength="7">
                </div>
            </div>

            <div class="wcpGridItem">
                <span class="wcpRoleLabel">Accent (Highlight)</span>
                <div class="wcpPickerRow">
                    <input type="color" id="colAccent" class="wcpPicker" value="#F59E0B">
                    <input type="text" id="txtAccent" class="wcpInput" value="#F59E0B" maxlength="7">
                </div>
            </div>
        </div>

        <!-- Full Website Page Browser Mockup -->
        <div class="wcpSectionTitle">Website Page Live Preview</div>
        <div class="wcpBrowserFrame">
            <div class="wcpBrowserHeader">
                <span class="wcpDot" style="background: #ef4444;"></span>
                <span class="wcpDot" style="background: #f59e0b;"></span>
                <span class="wcpDot" style="background: #10b981;"></span>
                <div class="wcpBrowserAddress">https://www.yourdomain.com</div>
            </div>

            <div class="wcpPageCanvas" id="pageCanvas" style="background-color: #F8FAFC;">
                <!-- Navbar -->
                <div class="wcpPageNav" id="pageNav" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
                    <div style="font-weight: 800; font-size: 16px;" id="pageLogo">MyWebsite.com</div>
                    <div style="display: flex; gap: 14px; align-items: center;">
                        <span id="pageNavLink" style="font-size: 13px; font-weight: 700; cursor: pointer;">Solutions</span>
                        <button type="button" class="btn btn-sm" id="pageNavBtn" style="background-color: #0284C7; color: #FFFFFF; font-weight: 800; font-size: 12px; border-radius: 8px;">Contact Us</button>
                    </div>
                </div>

                <!-- Hero Section -->
                <div class="wcpPageHero" id="pageHero" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
                    <span class="badge" id="pageBadge" style="background-color: #F59E0B; color: #000000; font-weight: 800; padding: 4px 10px; font-size: 11px; margin-bottom: 12px; display: inline-block;">
                        New Launch 2026
                    </span>
                    <h2 id="pageHeroTitle" style="margin: 0 0 10px; font-size: 26px; font-weight: 800; color: #0F172A;">
                        Build stunning web experiences
                    </h2>
                    <p id="pageHeroSub" style="margin: 0 auto 20px auto; font-size: 14px; opacity: 0.75; max-width: 520px; line-height: 1.5;">
                        Create visually engaging website layouts with harmonized colors that drive customer engagement and high conversion rates.
                    </p>
                    <button type="button" class="btn" id="pageHeroCta" style="background-color: #0284C7; color: #FFFFFF; font-weight: 800; font-size: 14px; padding: 10px 24px; border-radius: 10px;">
                        Explore Products
                    </button>
                </div>

                <!-- Cards Grid -->
                <div class="wcpPageCardsGrid">
                    <div class="wcpPageCard" id="card1" style="background-color: #FFFFFF;">
                        <i class="fas fa-bolt" id="cardIcon1" style="color: #0284C7; font-size: 20px; margin-bottom: 8px;"></i>
                        <h4 id="cardTitle1" style="margin: 0 0 6px; font-size: 15px; font-weight: 800; color: #0F172A;">Fast Delivery</h4>
                        <p id="cardDesc1" style="margin: 0; font-size: 12.5px; opacity: 0.75; line-height: 1.4;">Optimized speed and responsive layout structure across all devices.</p>
                    </div>

                    <div class="wcpPageCard" id="card2" style="background-color: #FFFFFF;">
                        <i class="fas fa-shield-halved" id="cardIcon2" style="color: #0284C7; font-size: 20px; margin-bottom: 8px;"></i>
                        <h4 id="cardTitle2" style="margin: 0 0 6px; font-size: 15px; font-weight: 800; color: #0F172A;">Enterprise Security</h4>
                        <p id="cardDesc2" style="margin: 0; font-size: 12.5px; opacity: 0.75; line-height: 1.4;">Robust security architecture ensuring maximum protection.</p>
                    </div>

                    <div class="wcpPageCard" id="card3" style="background-color: #FFFFFF;">
                        <i class="fas fa-heart" id="cardIcon3" style="color: #0284C7; font-size: 20px; margin-bottom: 8px;"></i>
                        <h4 id="cardTitle3" style="margin: 0 0 6px; font-size: 15px; font-weight: 800; color: #0F172A;">24/7 Support</h4>
                        <p id="cardDesc3" style="margin: 0; font-size: 12.5px; opacity: 0.75; line-height: 1.4;">Dedicated support team ready to assist your growth anytime.</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="wcpPageFooter" id="pageFooter" style="background-color: #FFFFFF; color: #0F172A; border: 1px solid #E2E8F0;">
                    © 2026 MyWebsite.com. All rights reserved. Powered by Online-Convert Tools.
                </div>
            </div>
        </div>

        <!-- Multi-Tab Code Export -->
        <div class="wcpSectionTitle">Website Stylesheet & Config Exports</div>
        <div class="wcpTabsNav">
            <button type="button" class="wcpTabBtn active" data-tab="css">CSS Variables (:root)</button>
            <button type="button" class="wcpTabBtn" data-tab="tailwind">Tailwind Config</button>
            <button type="button" class="wcpTabBtn" data-tab="scss">SCSS Variables</button>
            <button type="button" class="wcpTabBtn" data-tab="json">Website JSON</button>
        </div>

        <!-- Code Display Box -->
        <div class="wcpCodeBox">
            <pre class="wcpCodeText" id="wcpCodeText">// Website Palette Code</pre>
            <button type="button" class="wcpCopyBtn" id="wcpCopyBtn"><i class="fas fa-copy"></i> Copy Code</button>
        </div>

        <div class="wcpGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-compass-drafting" style="color: #0284c7;"></i> Website Visual Hierarchy</h4>
            <ul class="wcpGuideList">
                <li><strong>Contrast Ratio:</strong> Ensure text color achieves at least $4.5:1$ contrast against the surface background for optimal WCAG accessibility.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roles = {
        primary: { p: document.getElementById('colPrimary'), t: document.getElementById('txtPrimary') },
        surface: { p: document.getElementById('colSurface'), t: document.getElementById('txtSurface') },
        bg: { p: document.getElementById('colBg'), t: document.getElementById('txtBg') },
        text: { p: document.getElementById('colText'), t: document.getElementById('txtText') },
        accent: { p: document.getElementById('colAccent'), t: document.getElementById('txtAccent') }
    };

    const presetBtns = document.querySelectorAll('.wcpPresetBtn');
    const randomBtn = document.getElementById('wcpRandomBtn');

    const pageCanvas = document.getElementById('pageCanvas');
    const pageNav = document.getElementById('pageNav');
    const pageLogo = document.getElementById('pageLogo');
    const pageNavLink = document.getElementById('pageNavLink');
    const pageNavBtn = document.getElementById('pageNavBtn');
    const pageHero = document.getElementById('pageHero');
    const pageBadge = document.getElementById('pageBadge');
    const pageHeroTitle = document.getElementById('pageHeroTitle');
    const pageHeroSub = document.getElementById('pageHeroSub');
    const pageHeroCta = document.getElementById('pageHeroCta');
    const pageFooter = document.getElementById('pageFooter');

    const cards = [document.getElementById('card1'), document.getElementById('card2'), document.getElementById('card3')];
    const cardTitles = [document.getElementById('cardTitle1'), document.getElementById('cardTitle2'), document.getElementById('cardTitle3')];
    const cardDescs = [document.getElementById('cardDesc1'), document.getElementById('cardDesc2'), document.getElementById('cardDesc3')];
    const cardIcons = [document.getElementById('cardIcon1'), document.getElementById('cardIcon2'), document.getElementById('cardIcon3')];

    const tabBtns = document.querySelectorAll('.wcpTabBtn');
    const codeText = document.getElementById('wcpCodeText');
    const copyBtn = document.getElementById('wcpCopyBtn');

    let currentTab = 'css';

    function render() {
        const cPrimary = roles.primary.t.value.toUpperCase();
        const cSurface = roles.surface.t.value.toUpperCase();
        const cBg = roles.bg.t.value.toUpperCase();
        const cText = roles.text.t.value.toUpperCase();
        const cAccent = roles.accent.t.value.toUpperCase();

        // Update live browser preview
        pageCanvas.style.backgroundColor = cBg;
        pageNav.style.backgroundColor = cSurface;
        pageLogo.style.color = cText;
        pageNavLink.style.color = cText;
        pageNavBtn.style.backgroundColor = cPrimary;

        pageHero.style.backgroundColor = cSurface;
        pageBadge.style.backgroundColor = cAccent;
        pageHeroTitle.style.color = cText;
        pageHeroSub.style.color = cText;
        pageHeroCta.style.backgroundColor = cPrimary;

        cards.forEach(card => { card.style.backgroundColor = cSurface; });
        cardTitles.forEach(t => { t.style.color = cText; });
        cardDescs.forEach(d => { d.style.color = cText; });
        cardIcons.forEach(i => { i.style.color = cPrimary; });

        pageFooter.style.backgroundColor = cSurface;
        pageFooter.style.color = cText;

        // Render code
        if (currentTab === 'css') {
            codeText.textContent = `:root {\n  --site-primary: ${cPrimary};\n  --site-surface: ${cSurface};\n  --site-bg: ${cBg};\n  --site-text: ${cText};\n  --site-accent: ${cAccent};\n}`;
        } else if (currentTab === 'tailwind') {
            codeText.textContent = `// tailwind.config.js\nmodule.exports = {\n  theme: {\n    extend: {\n      colors: {\n        site: {\n          primary: '${cPrimary}',\n          surface: '${cSurface}',\n          bg: '${cBg}',\n          text: '${cText}',\n          accent: '${cAccent}',\n        }\n      }\n    }\n  }\n};`;
        } else if (currentTab === 'scss') {
            codeText.textContent = `$site-primary: ${cPrimary};\n$site-surface: ${cSurface};\n$site-bg: ${cBg};\n$site-text: ${cText};\n$site-accent: ${cAccent};`;
        } else if (currentTab === 'json') {
            const jsonObj = {
                "website_palette": {
                    "primary": cPrimary,
                    "surface": cSurface,
                    "background": cBg,
                    "text": cText,
                    "accent": cAccent
                }
            };
            codeText.textContent = JSON.stringify(jsonObj, null, 2);
        }
    }

    Object.keys(roles).forEach(k => {
        const r = roles[k];
        r.p.addEventListener('input', () => { r.t.value = r.p.value.toUpperCase(); render(); });
        r.t.addEventListener('input', () => { if (/^#[0-9A-Fa-f]{6}$/.test(r.t.value)) { r.p.value = r.t.value; render(); } });
    });

    presetBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            roles.primary.t.value = roles.primary.p.value = this.dataset.p;
            roles.surface.t.value = roles.surface.p.value = this.dataset.s;
            roles.bg.t.value = roles.bg.p.value = this.dataset.b;
            roles.text.t.value = roles.text.p.value = this.dataset.t;
            roles.accent.t.value = roles.accent.p.value = this.dataset.a;
            render();
        });
    });

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

    randomBtn.addEventListener('click', function() {
        function randHex() { return "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase(); }
        roles.primary.t.value = roles.primary.p.value = randHex();
        roles.accent.t.value = roles.accent.p.value = randHex();
        render();
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied Website Color Palette to clipboard!');
        });
    });

    render();
});
</script>
@endsection

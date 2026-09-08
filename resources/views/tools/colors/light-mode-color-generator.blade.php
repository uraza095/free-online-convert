@extends('layouts.app', ['title' => 'Light Mode Color Generator - High-Contrast Daylight UI Themes', 'platforms' => $platforms])

@section('content')
<style>
    .lmcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .lmcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .lmcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(234, 88, 12, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .lmcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .lmcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .lmcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Configuration Bar */
    .lmcConfigBar {
        display: grid;
        grid-template-columns: auto auto 1fr auto;
        gap: 16px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .lmcConfigBar { grid-template-columns: 1fr; }
    }
    .lmcPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .lmcInput {
        width: 140px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }

    /* Generated Light Mode Palette Grid */
    .lmcSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .lmcPaletteGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .lmcPaletteGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .lmcColorCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .lmcColorCard:hover {
        transform: translateY(-2px);
        border-color: #d97706;
        background: #ffffff;
    }
    .lmcColorPreview {
        height: 48px;
        border-radius: 8px;
        margin-bottom: 10px;
        border: 1px solid rgba(0,0,0,0.08);
    }
    .lmcColorRole {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .lmcColorHex {
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
    }

    /* Comparison Mockup Panels */
    .lmcComparisonGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .lmcComparisonGrid { grid-template-columns: 1fr; }
    }
    .lmcMockPanel {
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #e2e8f0;
    }

    /* Multi-Tab Code Export */
    .lmcTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .lmcTabBtn {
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
    .lmcTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .lmcCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .lmcCodeText {
        color: #fcd34d;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .lmcCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #fcd34d;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .lmcCopyBtn:hover { opacity: 0.9; }

    .lmcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .lmcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="lmcWrap">
    <div class="lmcHeader">
        <div class="lmcBadge"><i class="fas fa-sun"></i> Daylight UI & High-Contrast Light Theme Engine</div>
        <h1 class="lmcTitle">Light Mode Color Generator</h1>
        <p class="lmcSub">Convert dark theme colors or generate crisp, daylight-optimized light mode palettes with calibrated contrast and surface tiers.</p>
    </div>

    <div class="lmcCard">
        <!-- Configuration Bar -->
        <div class="lmcConfigBar">
            <input type="color" id="lmcPicker" class="lmcPicker" value="#2563EB">
            <input type="text" id="lmcInput" class="lmcInput" value="#2563EB" maxlength="7">

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Light Theme Surface Backdrop</span>
                <select id="lmcLightBase" class="form-select" style="font-size: 13.5px; font-weight: 800; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; cursor: pointer;">
                    <option value="#F8FAFC" selected>Cool Slate Canvas (#F8FAFC)</option>
                    <option value="#FFFFFF">Pure Clean White (#FFFFFF)</option>
                    <option value="#FAFAF9">Warm Stone / Cream (#FAFAF9)</option>
                    <option value="#F3F4F6">Neutral Gray (#F3F4F6)</option>
                </select>
            </div>

            <button type="button" class="btn btn-light" id="lmcRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Generated Light Mode Palette Grid -->
        <div class="lmcSectionTitle">Calibrated Light Mode Palette</div>
        <div class="lmcPaletteGrid">
            <div class="lmcColorCard" onclick="copyCardHex(this)">
                <div class="lmcColorPreview" id="prevPrimary"></div>
                <div>
                    <div class="lmcColorRole">Primary Brand (Vibrant)</div>
                    <div class="lmcColorHex" id="hexPrimary">#2563EB</div>
                </div>
            </div>

            <div class="lmcColorCard" onclick="copyCardHex(this)">
                <div class="lmcColorPreview" id="prevBg"></div>
                <div>
                    <div class="lmcColorRole">Background (Canvas)</div>
                    <div class="lmcColorHex" id="hexBg">#F8FAFC</div>
                </div>
            </div>

            <div class="lmcColorCard" onclick="copyCardHex(this)">
                <div class="lmcColorPreview" id="prevSurface"></div>
                <div>
                    <div class="lmcColorRole">Surface (Card Module)</div>
                    <div class="lmcColorHex" id="hexSurface">#FFFFFF</div>
                </div>
            </div>

            <div class="lmcColorCard" onclick="copyCardHex(this)">
                <div class="lmcColorPreview" id="prevText"></div>
                <div>
                    <div class="lmcColorRole">Primary Typography</div>
                    <div class="lmcColorHex" id="hexText">#0F172A</div>
                </div>
            </div>
        </div>

        <!-- Real-Time UI Component Preview -->
        <div class="lmcSectionTitle">Daylight Component Preview</div>
        <div class="lmcComparisonGrid">
            <!-- Light Panel -->
            <div class="lmcMockPanel" id="lightPanel" style="background-color: #F8FAFC; color: #0F172A;">
                <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 12px;">Light Mode View</div>
                <div style="padding: 16px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; margin-bottom: 14px;" id="lightCard">
                    <h4 style="margin: 0 0 6px; font-size: 15px; font-weight: 800;" id="lightCardTitle">Modern Dashboard</h4>
                    <p style="margin: 0; font-size: 12.5px; color: #64748B;">High readability and daylight contrast clarity.</p>
                </div>
                <button type="button" class="btn btn-sm" id="lightBtn" style="font-weight: 800; font-size: 12px; border-radius: 8px; padding: 6px 14px; color: #FFFFFF;">
                    Primary Action
                </button>
            </div>

            <!-- Inverted Dark Comparison -->
            <div class="lmcMockPanel" id="darkPanel" style="background-color: #0F172A; color: #F8FAFC; border-color: #1E293B;">
                <div style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 12px;">Inverted Dark Reference</div>
                <div style="padding: 16px; background: #1E293B; border: 1px solid #334155; border-radius: 12px; margin-bottom: 14px;">
                    <h4 style="margin: 0 0 6px; font-size: 15px; font-weight: 800;">Modern Dashboard</h4>
                    <p style="margin: 0; font-size: 12.5px; color: #94A3B8;">Dark mode alternative view.</p>
                </div>
                <button type="button" class="btn btn-sm" id="darkBtn" style="font-weight: 800; font-size: 12px; border-radius: 8px; padding: 6px 14px; color: #FFFFFF; background-color: #3B82F6;">
                    Primary Action
                </button>
            </div>
        </div>

        <!-- Multi-Tab Code Export -->
        <div class="lmcSectionTitle">Light Theme Code Exports</div>
        <div class="lmcTabsNav">
            <button type="button" class="lmcTabBtn active" data-tab="css">CSS Variables (:root)</button>
            <button type="button" class="lmcTabBtn" data-tab="tailwind">Tailwind Config</button>
            <button type="button" class="lmcTabBtn" data-tab="json">Theme JSON</button>
        </div>

        <!-- Code Display Box -->
        <div class="lmcCodeBox">
            <pre class="lmcCodeText" id="lmcCodeText">// Light Mode Styles</pre>
            <button type="button" class="lmcCopyBtn" id="lmcCopyBtn"><i class="fas fa-copy"></i> Copy Code</button>
        </div>

        <div class="lmcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-sun" style="color: #d97706;"></i> Light Mode Design Principles</h4>
            <ul class="lmcGuideList">
                <li><strong>Off-White Backgrounds:</strong> Using soft tinted grays (`#F8FAFC`, `#FAFAF9`) reduces glare compared to pure `#FFFFFF` while letting pure white card containers stand out cleanly.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('lmcPicker');
    const input = document.getElementById('lmcInput');
    const lightBaseSelect = document.getElementById('lmcLightBase');
    const randomBtn = document.getElementById('lmcRandomBtn');

    const prevPrimary = document.getElementById('prevPrimary');
    const hexPrimary = document.getElementById('hexPrimary');
    const prevBg = document.getElementById('prevBg');
    const hexBg = document.getElementById('hexBg');
    const prevSurface = document.getElementById('prevSurface');
    const hexSurface = document.getElementById('hexSurface');
    const prevText = document.getElementById('prevText');
    const hexText = document.getElementById('hexText');

    const lightPanel = document.getElementById('lightPanel');
    const lightCard = document.getElementById('lightCard');
    const lightBtn = document.getElementById('lightBtn');

    const tabBtns = document.querySelectorAll('.lmcTabBtn');
    const codeText = document.getElementById('lmcCodeText');
    const copyBtn = document.getElementById('lmcCopyBtn');

    let currentTab = 'css';

    function render() {
        let hex = input.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;

        const baseLight = lightBaseSelect.value;
        const cSurface = baseLight === '#FFFFFF' ? '#F8FAFC' : '#FFFFFF';
        const cText = '#0F172A';

        // Update cards
        prevPrimary.style.backgroundColor = hex;
        hexPrimary.textContent = hex;

        prevBg.style.backgroundColor = baseLight;
        hexBg.textContent = baseLight;

        prevSurface.style.backgroundColor = cSurface;
        hexSurface.textContent = cSurface;

        prevText.style.backgroundColor = cText;
        hexText.textContent = cText;

        // Mockups
        lightPanel.style.backgroundColor = baseLight;
        lightCard.style.backgroundColor = cSurface;
        lightBtn.style.backgroundColor = hex;

        // Render code
        if (currentTab === 'css') {
            codeText.textContent = `:root {\n  --color-primary: ${hex};\n  --color-bg: ${baseLight};\n  --color-surface: ${cSurface};\n  --color-text: ${cText};\n  --color-border: #E2E8F0;\n}`;
        } else if (currentTab === 'tailwind') {
            codeText.textContent = `// tailwind.config.js\nmodule.exports = {\n  theme: {\n    extend: {\n      colors: {\n        light: {\n          primary: '${hex}',\n          bg: '${baseLight}',\n          surface: '${cSurface}',\n          text: '${cText}',\n        }\n      }\n    }\n  }\n};`;
        } else if (currentTab === 'json') {
            const jsonObj = {
                "light_theme": {
                    "primary": hex,
                    "background": baseLight,
                    "surface": cSurface,
                    "text": cText,
                    "border": "#E2E8F0"
                }
            };
            codeText.textContent = JSON.stringify(jsonObj, null, 2);
        }
    }

    picker.addEventListener('input', function() {
        input.value = this.value.toUpperCase();
        render();
    });

    input.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker.value = this.value;
            render();
        }
    });

    lightBaseSelect.addEventListener('change', render);

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

    randomBtn.addEventListener('click', function() {
        const hex = "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        input.value = picker.value = hex;
        render();
    });

    window.copyCardHex = function(el) {
        const hexEl = el.querySelector('.lmcColorHex');
        if (hexEl) {
            navigator.clipboard.writeText(hexEl.textContent).then(() => {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1000);
            });
        }
    };

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied Light Mode code to clipboard!');
        });
    });

    render();
});
</script>
@endsection

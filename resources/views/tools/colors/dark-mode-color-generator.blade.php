@extends('layouts.app', ['title' => 'Dark Mode Color Generator - Convert Light Colors & Surface Elevation', 'platforms' => $platforms])

@section('content')
<style>
    .dmcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .dmcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .dmcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .dmcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .dmcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .dmcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Light Theme Input Controls */
    .dmcConfigBar {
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
        .dmcConfigBar { grid-template-columns: 1fr; }
    }
    .dmcPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .dmcInput {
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

    /* Dark Mode Palette Grid */
    .dmcSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .dmcPaletteGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .dmcPaletteGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .dmcColorCard {
        background: #0f172a;
        border: 1px solid #1e293b;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .dmcColorCard:hover {
        transform: translateY(-2px);
        border-color: #6366f1;
    }
    .dmcColorPreview {
        height: 48px;
        border-radius: 8px;
        margin-bottom: 10px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .dmcColorRole {
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
    }
    .dmcColorHex {
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #ffffff;
    }

    /* Side-by-Side Comparison Mockup */
    .dmcComparisonGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .dmcComparisonGrid { grid-template-columns: 1fr; }
    }
    .dmcMockPanel {
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #e2e8f0;
    }

    /* Multi-Tab Code Export */
    .dmcTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .dmcTabBtn {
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
    .dmcTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .dmcCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .dmcCodeText {
        color: #a5b4fc;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .dmcCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #a5b4fc;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .dmcCopyBtn:hover { opacity: 0.9; }

    .dmcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .dmcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="dmcWrap">
    <div class="dmcHeader">
        <div class="dmcBadge"><i class="fas fa-moon"></i> Dark Theme & Perceptual Desaturation Engine</div>
        <h1 class="dmcTitle">Dark Mode Color Generator</h1>
        <p class="dmcSub">Convert light mode brand colors into accessible dark mode palettes with automated saturation reduction and surface elevation tones.</p>
    </div>

    <div class="dmcCard">
        <!-- Configuration Bar -->
        <div class="dmcConfigBar">
            <input type="color" id="dmcPicker" class="dmcPicker" value="#4F46E5">
            <input type="text" id="dmcInput" class="dmcInput" value="#4F46E5" maxlength="7">

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Dark Theme Surface Base</span>
                <select id="dmcDarkBase" class="form-select" style="font-size: 13.5px; font-weight: 800; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; cursor: pointer;">
                    <option value="#0F172A" selected>Deep Slate (#0F172A - Modern SaaS)</option>
                    <option value="#121212">Material Dark (#121212 - Material Design)</option>
                    <option value="#000000">True OLED Black (#000000)</option>
                    <option value="#18181B">Zinc Neutral (#18181B)</option>
                </select>
            </div>

            <button type="button" class="btn btn-light" id="dmcRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Generated Dark Mode Palette Grid -->
        <div class="dmcSectionTitle">Derived Dark Mode System Palette</div>
        <div class="dmcPaletteGrid">
            <div class="dmcColorCard" onclick="copyCardHex(this)">
                <div class="dmcColorPreview" id="prevPrimary"></div>
                <div>
                    <div class="dmcColorRole">Dark Brand (Desaturated)</div>
                    <div class="dmcColorHex" id="hexPrimary">#818CF8</div>
                </div>
            </div>

            <div class="dmcColorCard" onclick="copyCardHex(this)">
                <div class="dmcColorPreview" id="prevBg"></div>
                <div>
                    <div class="dmcColorRole">Background Canvas</div>
                    <div class="dmcColorHex" id="hexBg">#0F172A</div>
                </div>
            </div>

            <div class="dmcColorCard" onclick="copyCardHex(this)">
                <div class="dmcColorPreview" id="prevSurface"></div>
                <div>
                    <div class="dmcColorRole">Surface (Elevation 1)</div>
                    <div class="dmcColorHex" id="hexSurface">#1E293B</div>
                </div>
            </div>

            <div class="dmcColorCard" onclick="copyCardHex(this)">
                <div class="dmcColorPreview" id="prevText"></div>
                <div>
                    <div class="dmcColorRole">High-Emphasis Text</div>
                    <div class="dmcColorHex" id="hexText">#F8FAFC</div>
                </div>
            </div>
        </div>

        <!-- Side-by-Side Comparison Mockup -->
        <div class="dmcSectionTitle">Light vs Dark Mode Real-Time Comparison</div>
        <div class="dmcComparisonGrid">
            <!-- Light Panel -->
            <div class="dmcMockPanel" id="lightPanel" style="background-color: #F8FAFC; color: #0F172A;">
                <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 12px;">Light Mode</div>
                <div style="padding: 16px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; margin-bottom: 14px;">
                    <h4 style="margin: 0 0 6px; font-size: 15px; font-weight: 800;" id="lightCardTitle">Active Subscription</h4>
                    <p style="margin: 0; font-size: 12.5px; color: #64748B;">Standard daylight high-contrast presentation.</p>
                </div>
                <button type="button" class="btn btn-sm" id="lightBtn" style="font-weight: 800; font-size: 12px; border-radius: 8px; padding: 6px 14px; color: #FFFFFF;">
                    Primary Action
                </button>
            </div>

            <!-- Dark Panel -->
            <div class="dmcMockPanel" id="darkPanel" style="background-color: #0F172A; color: #F8FAFC; border-color: #1E293B;">
                <div style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 12px;">Dark Mode (Calibrated)</div>
                <div style="padding: 16px; background: #1E293B; border: 1px solid #334155; border-radius: 12px; margin-bottom: 14px;" id="darkCard">
                    <h4 style="margin: 0 0 6px; font-size: 15px; font-weight: 800;" id="darkCardTitle">Active Subscription</h4>
                    <p style="margin: 0; font-size: 12.5px; color: #94A3B8;" id="darkCardSub">Calibrated low eye-strain desaturated colors.</p>
                </div>
                <button type="button" class="btn btn-sm" id="darkBtn" style="font-weight: 800; font-size: 12px; border-radius: 8px; padding: 6px 14px; color: #0F172A;">
                    Primary Action
                </button>
            </div>
        </div>

        <!-- Multi-Tab Code Export -->
        <div class="dmcSectionTitle">Dark Mode Code & Theme Exports</div>
        <div class="dmcTabsNav">
            <button type="button" class="dmcTabBtn active" data-tab="css-mq">CSS @media (prefers-color-scheme)</button>
            <button type="button" class="dmcTabBtn" data-tab="css-class">CSS [data-theme="dark"]</button>
            <button type="button" class="dmcTabBtn" data-tab="tailwind">Tailwind Dark Classes</button>
            <button type="button" class="dmcTabBtn" data-tab="json">Theme JSON</button>
        </div>

        <!-- Code Display Box -->
        <div class="dmcCodeBox">
            <pre class="dmcCodeText" id="dmcCodeText">// Dark Mode Styles</pre>
            <button type="button" class="dmcCopyBtn" id="dmcCopyBtn"><i class="fas fa-copy"></i> Copy Code</button>
        </div>

        <div class="dmcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-eye" style="color: #4f46e5;"></i> Material Design Dark Theme Best Practices</h4>
            <ul class="dmcGuideList">
                <li><strong>Desaturate Primary Colors:</strong> Saturated primary brand colors vibrate uncomfortably against dark backgrounds. Reducing saturation while boosting lightness ensures optimal readability and passes WCAG AAA contrast.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('dmcPicker');
    const input = document.getElementById('dmcInput');
    const darkBaseSelect = document.getElementById('dmcDarkBase');
    const randomBtn = document.getElementById('dmcRandomBtn');

    const prevPrimary = document.getElementById('prevPrimary');
    const hexPrimary = document.getElementById('hexPrimary');
    const prevBg = document.getElementById('prevBg');
    const hexBg = document.getElementById('hexBg');
    const prevSurface = document.getElementById('prevSurface');
    const hexSurface = document.getElementById('hexSurface');
    const prevText = document.getElementById('prevText');
    const hexText = document.getElementById('hexText');

    const lightBtn = document.getElementById('lightBtn');
    const darkPanel = document.getElementById('darkPanel');
    const darkCard = document.getElementById('darkCard');
    const darkBtn = document.getElementById('darkBtn');

    const tabBtns = document.querySelectorAll('.dmcTabBtn');
    const codeText = document.getElementById('dmcCodeText');
    const copyBtn = document.getElementById('dmcCopyBtn');

    let currentTab = 'css-mq';

    function hexToHsl(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { h: 240, s: 70, l: 50 };
        const r = parseInt(clean.substring(0, 2), 16) / 255;
        const g = parseInt(clean.substring(2, 4), 16) / 255;
        const b = parseInt(clean.substring(4, 6), 16) / 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, l = (max + min) / 2;
        if (max === min) {
            h = s = 0;
        } else {
            const d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return { h: Math.round(h * 360), s: Math.round(s * 100), l: Math.round(l * 100) };
    }

    function hslToHex(h, s, l) {
        s /= 100; l /= 100;
        const a = s * Math.min(l, 1 - l);
        const f = n => {
            const k = (n + h / 30) % 12;
            const color = l - a * Math.max(Math.min(k - 3, 9 - k, 1), -1);
            return Math.round(255 * color).toString(16).padStart(2, '0');
        };
        return `#${f(0)}${f(8)}${f(4)}`.toUpperCase();
    }

    function render() {
        let hex = input.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;

        const baseDark = darkBaseSelect.value;
        const hsl = hexToHsl(hex);

        // Desaturate and elevate lightness for dark mode
        const darkPrimaryHsl = {
            h: hsl.h,
            s: Math.max(25, Math.round(hsl.s * 0.75)),
            l: Math.min(85, Math.max(65, hsl.l + 15))
        };
        const cDarkPrimary = hslToHex(darkPrimaryHsl.h, darkPrimaryHsl.s, darkPrimaryHsl.l);

        let cSurface = '#1E293B';
        if (baseDark === '#121212') cSurface = '#1E1E1E';
        else if (baseDark === '#000000') cSurface = '#121212';
        else if (baseDark === '#18181B') cSurface = '#27272A';

        const cText = '#F8FAFC';

        // Update cards
        prevPrimary.style.backgroundColor = cDarkPrimary;
        hexPrimary.textContent = cDarkPrimary;

        prevBg.style.backgroundColor = baseDark;
        hexBg.textContent = baseDark;

        prevSurface.style.backgroundColor = cSurface;
        hexSurface.textContent = cSurface;

        prevText.style.backgroundColor = cText;
        hexText.textContent = cText;

        // Mockups
        lightBtn.style.backgroundColor = hex;
        darkPanel.style.backgroundColor = baseDark;
        darkCard.style.backgroundColor = cSurface;
        darkBtn.style.backgroundColor = cDarkPrimary;

        // Render code
        if (currentTab === 'css-mq') {
            codeText.textContent = `/* Light Theme Defaults */\n:root {\n  --color-primary: ${hex};\n  --color-bg: #FFFFFF;\n  --color-surface: #F8FAFC;\n  --color-text: #0F172A;\n}\n\n/* Dark Mode Auto-Detection */\n@media (prefers-color-scheme: dark) {\n  :root {\n    --color-primary: ${cDarkPrimary};\n    --color-bg: ${baseDark};\n    --color-surface: ${cSurface};\n    --color-text: ${cText};\n  }\n}`;
        } else if (currentTab === 'css-class') {
            codeText.textContent = `/* CSS Attribute / Class Dark Mode Switcher */\n[data-theme="dark"], .dark {\n  --color-primary: ${cDarkPrimary};\n  --color-bg: ${baseDark};\n  --color-surface: ${cSurface};\n  --color-text: ${cText};\n}`;
        } else if (currentTab === 'tailwind') {
            codeText.textContent = `<!-- Tailwind Dark Utility Examples -->\n<div class="bg-white dark:bg-[${baseDark}] text-slate-900 dark:text-slate-100">\n  <div class="bg-slate-50 dark:bg-[${cSurface}] p-6 rounded-xl">\n    <button class="bg-[${hex}] dark:bg-[${cDarkPrimary}] text-white dark:text-slate-900 font-bold px-4 py-2 rounded-lg">\n      Action\n    </button>\n  </div>\n</div>`;
        } else if (currentTab === 'json') {
            const jsonObj = {
                "light": {
                    "primary": hex,
                    "background": "#FFFFFF",
                    "surface": "#F8FAFC",
                    "text": "#0F172A"
                },
                "dark": {
                    "primary": cDarkPrimary,
                    "background": baseDark,
                    "surface": cSurface,
                    "text": cText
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

    darkBaseSelect.addEventListener('change', render);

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
        const hexEl = el.querySelector('.dmcColorHex');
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
            alert('Copied Dark Mode code to clipboard!');
        });
    });

    render();
});
</script>
@endsection

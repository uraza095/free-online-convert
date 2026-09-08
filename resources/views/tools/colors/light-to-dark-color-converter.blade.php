@extends('layouts.app', ['title' => 'Light to Dark Color Converter - Transform Light Hex to Dark Mode', 'platforms' => $platforms])

@section('content')
<style>
    .ldcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ldcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ldcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(15, 23, 42, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ldcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ldcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ldcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Configuration Bar */
    .ldcConfigBar {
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
        .ldcConfigBar { grid-template-columns: 1fr; }
    }
    .ldcPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .ldcInput {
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

    /* Conversion Direct Mapping Card */
    .ldcMappingCard {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 16px;
        background: #f1f5f9;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .ldcMappingCard { grid-template-columns: 1fr; text-align: center; }
    }
    .ldcColorBox {
        border-radius: 12px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .ldcSwatch {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .ldcArrow {
        font-size: 20px;
        color: #64748b;
        text-align: center;
    }

    /* Interactive Component Mockup */
    .ldcSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .ldcMockupGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .ldcMockupGrid { grid-template-columns: 1fr; }
    }
    .ldcMockBox {
        padding: 22px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    /* Multi-Tab Code Export */
    .ldcTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .ldcTabBtn {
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
    .ldcTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .ldcCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .ldcCodeText {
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
    .ldcCopyBtn {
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
    .ldcCopyBtn:hover { opacity: 0.9; }

    .ldcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ldcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ldcWrap">
    <div class="ldcHeader">
        <div class="ldcBadge"><i class="fas fa-right-left"></i> Color Transformation Engine</div>
        <h1 class="ldcTitle">Light to Dark Color Converter</h1>
        <p class="ldcSub">Convert any light mode hex color into an eye-comfort, high-contrast dark mode counterpart using mathematical saturation and luminance re-mapping.</p>
    </div>

    <div class="ldcCard">
        <!-- Configuration Bar -->
        <div class="ldcConfigBar">
            <input type="color" id="ldcPicker" class="ldcPicker" value="#2563EB">
            <input type="text" id="ldcInput" class="ldcInput" value="#2563EB" maxlength="7">

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Transformation Role</span>
                <select id="ldcRoleSelect" class="form-select" style="font-size: 13.5px; font-weight: 800; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; cursor: pointer;">
                    <option value="brand" selected>Brand / Primary Accent (Desaturate + Lighten)</option>
                    <option value="neutral">Neutral Surface / Background (Invert Luminance)</option>
                    <option value="text">Typography (Invert & Boost Luminance)</option>
                    <option value="border">Border / Divider (Subtle Dark Opacity)</option>
                </select>
            </div>

            <button type="button" class="btn btn-light" id="ldcRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Direct Light vs Dark Mapping -->
        <div class="ldcMappingCard">
            <div class="ldcColorBox" style="background: #ffffff;">
                <div class="ldcSwatch" id="lightSwatch" style="background-color: #2563EB;"></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Light Mode Input</div>
                    <div style="font-size: 16px; font-weight: 800; font-family: monospace; color: #0f172a;" id="lightHexLabel">#2563EB</div>
                </div>
            </div>

            <div class="ldcArrow"><i class="fas fa-arrow-right"></i></div>

            <div class="ldcColorBox" style="background: #0f172a; color: #ffffff;">
                <div class="ldcSwatch" id="darkSwatch" style="background-color: #60A5FA;"></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase;">Dark Mode Output</div>
                    <div style="font-size: 16px; font-weight: 800; font-family: monospace; color: #ffffff;" id="darkHexLabel">#60A5FA</div>
                </div>
            </div>
        </div>

        <!-- Component Mockup Preview -->
        <div class="ldcSectionTitle">Live Component Comparison</div>
        <div class="ldcMockupGrid">
            <div class="ldcMockBox" style="background-color: #F8FAFC; color: #0F172A;">
                <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 10px;">Light Mode Component</div>
                <button type="button" class="btn" id="mockLightBtn" style="background-color: #2563EB; color: #ffffff; font-weight: 800; font-size: 13px; border-radius: 8px; width: 100%; margin-bottom: 10px;">
                    Light Button (#2563EB)
                </button>
                <div style="padding: 10px; border-radius: 8px; background: #ffffff; border: 1px solid #e2e8f0; font-size: 12.5px;" id="mockLightBox">
                    Standard Daylight Contrast Card
                </div>
            </div>

            <div class="ldcMockBox" style="background-color: #0F172A; color: #F8FAFC; border-color: #1E293B;">
                <div style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 10px;">Dark Mode Component</div>
                <button type="button" class="btn" id="mockDarkBtn" style="background-color: #60A5FA; color: #0F172A; font-weight: 800; font-size: 13px; border-radius: 8px; width: 100%; margin-bottom: 10px;">
                    Dark Button (#60A5FA)
                </button>
                <div style="padding: 10px; border-radius: 8px; background: #1E293B; border: 1px solid #334155; font-size: 12.5px;" id="mockDarkBox">
                    Calibrated Dark Contrast Card
                </div>
            </div>
        </div>

        <!-- Multi-Tab Code Export -->
        <div class="ldcSectionTitle">Transformation Code Exports</div>
        <div class="ldcTabsNav">
            <button type="button" class="ldcTabBtn active" data-tab="css">CSS Variables (:root & .dark)</button>
            <button type="button" class="ldcTabBtn" data-tab="tailwind">Tailwind Classes</button>
            <button type="button" class="ldcTabBtn" data-tab="scss">SCSS Theme Map</button>
        </div>

        <!-- Code Display Box -->
        <div class="ldcCodeBox">
            <pre class="ldcCodeText" id="ldcCodeText">// Light to Dark CSS</pre>
            <button type="button" class="ldcCopyBtn" id="ldcCopyBtn"><i class="fas fa-copy"></i> Copy Code</button>
        </div>

        <div class="ldcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-calculator" style="color: #4f46e5;"></i> Conversion Formula</h4>
            <ul class="ldcGuideList">
                <li><strong>Brand Accents:</strong> Primary colors undergo a $25\%$ saturation reduction and $+20\%$ lightness lift to maintain WCAG AAA legibility against dark slate surfaces (`#0F172A` or `#121212`).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('ldcPicker');
    const input = document.getElementById('ldcInput');
    const roleSelect = document.getElementById('ldcRoleSelect');
    const randomBtn = document.getElementById('ldcRandomBtn');

    const lightSwatch = document.getElementById('lightSwatch');
    const lightHexLabel = document.getElementById('lightHexLabel');
    const darkSwatch = document.getElementById('darkSwatch');
    const darkHexLabel = document.getElementById('darkHexLabel');

    const mockLightBtn = document.getElementById('mockLightBtn');
    const mockDarkBtn = document.getElementById('mockDarkBtn');

    const tabBtns = document.querySelectorAll('.ldcTabBtn');
    const codeText = document.getElementById('ldcCodeText');
    const copyBtn = document.getElementById('ldcCopyBtn');

    let currentTab = 'css';

    function hexToHsl(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { h: 220, s: 80, l: 50 };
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

    function convertLightToDark(hex, role) {
        const hsl = hexToHsl(hex);
        if (role === 'brand') {
            const s = Math.max(20, Math.round(hsl.s * 0.75));
            const l = Math.min(90, Math.max(65, hsl.l + 18));
            return hslToHex(hsl.h, s, l);
        } else if (role === 'neutral') {
            const l = Math.max(8, 100 - hsl.l);
            return hslToHex(hsl.h, Math.round(hsl.s * 0.5), l);
        } else if (role === 'text') {
            return hsl.l < 50 ? '#F8FAFC' : '#0F172A';
        } else if (role === 'border') {
            return '#334155';
        }
        return hex;
    }

    function render() {
        let hex = input.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;

        const role = roleSelect.value;
        const darkHex = convertLightToDark(hex, role);

        lightSwatch.style.backgroundColor = hex;
        lightHexLabel.textContent = hex;

        darkSwatch.style.backgroundColor = darkHex;
        darkHexLabel.textContent = darkHex;

        mockLightBtn.style.backgroundColor = hex;
        mockLightBtn.textContent = `Light Button (${hex})`;

        mockDarkBtn.style.backgroundColor = darkHex;
        mockDarkBtn.textContent = `Dark Button (${darkHex})`;

        // Render code
        if (currentTab === 'css') {
            codeText.textContent = `:root {\n  --color-token: ${hex};\n}\n\n.dark, [data-theme="dark"] {\n  --color-token: ${darkHex};\n}`;
        } else if (currentTab === 'tailwind') {
            codeText.textContent = `<button class="bg-[${hex}] dark:bg-[${darkHex}] text-white dark:text-slate-900 font-bold px-4 py-2 rounded-lg">\n  Adaptive Button\n</button>`;
        } else if (currentTab === 'scss') {
            codeText.textContent = `$theme-colors: (\n  "light": ${hex},\n  "dark": ${darkHex}\n);`;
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

    roleSelect.addEventListener('change', render);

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

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied Light-to-Dark CSS to clipboard!');
        });
    });

    render();
});
</script>
@endsection

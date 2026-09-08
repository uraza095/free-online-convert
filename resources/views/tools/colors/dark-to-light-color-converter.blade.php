@extends('layouts.app', ['title' => 'Dark to Light Color Converter - Transform Dark Hex to Light Mode', 'platforms' => $platforms])

@section('content')
<style>
    .dlcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .dlcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .dlcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(245, 158, 11, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .dlcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .dlcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .dlcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Configuration Bar */
    .dlcConfigBar {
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
        .dlcConfigBar { grid-template-columns: 1fr; }
    }
    .dlcPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .dlcInput {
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

    /* Direct Mapping Card */
    .dlcMappingCard {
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
        .dlcMappingCard { grid-template-columns: 1fr; text-align: center; }
    }
    .dlcColorBox {
        border-radius: 12px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .dlcSwatch {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .dlcArrow {
        font-size: 20px;
        color: #64748b;
        text-align: center;
    }

    /* Interactive Component Mockup */
    .dlcSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .dlcMockupGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .dlcMockupGrid { grid-template-columns: 1fr; }
    }
    .dlcMockBox {
        padding: 22px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    /* Multi-Tab Code Export */
    .dlcTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .dlcTabBtn {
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
    .dlcTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .dlcCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .dlcCodeText {
        color: #fed7aa;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .dlcCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #fed7aa;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .dlcCopyBtn:hover { opacity: 0.9; }

    .dlcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .dlcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="dlcWrap">
    <div class="dlcHeader">
        <div class="dlcBadge"><i class="fas fa-sun"></i> Daylight Transformation Engine</div>
        <h1 class="dlcTitle">Dark to Light Color Converter</h1>
        <p class="dlcSub">Transform dark mode pastel accents and deep background tones into rich, high-contrast daylight colors calibrated for light theme interfaces.</p>
    </div>

    <div class="dlcCard">
        <!-- Configuration Bar -->
        <div class="dlcConfigBar">
            <input type="color" id="dlcPicker" class="dlcPicker" value="#818CF8">
            <input type="text" id="dlcInput" class="dlcInput" value="#818CF8" maxlength="7">

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Transformation Role</span>
                <select id="dlcRoleSelect" class="form-select" style="font-size: 13.5px; font-weight: 800; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; cursor: pointer;">
                    <option value="brand" selected>Dark Accent (Deepen & Boost Saturation)</option>
                    <option value="neutral">Dark Surface (Invert to Light Canvas)</option>
                    <option value="text">Light Typography (Invert to Deep Slate)</option>
                    <option value="border">Dark Border (Invert to Clean Subtle Border)</option>
                </select>
            </div>

            <button type="button" class="btn btn-light" id="dlcRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Direct Dark vs Light Mapping -->
        <div class="dlcMappingCard">
            <div class="dlcColorBox" style="background: #0f172a; color: #ffffff;">
                <div class="dlcSwatch" id="darkSwatch" style="background-color: #818CF8;"></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase;">Dark Mode Input</div>
                    <div style="font-size: 16px; font-weight: 800; font-family: monospace; color: #ffffff;" id="darkHexLabel">#818CF8</div>
                </div>
            </div>

            <div class="dlcArrow"><i class="fas fa-arrow-right"></i></div>

            <div class="dlcColorBox" style="background: #ffffff;">
                <div class="dlcSwatch" id="lightSwatch" style="background-color: #4F46E5;"></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Light Mode Output</div>
                    <div style="font-size: 16px; font-weight: 800; font-family: monospace; color: #0f172a;" id="lightHexLabel">#4F46E5</div>
                </div>
            </div>
        </div>

        <!-- Component Mockup Preview -->
        <div class="dlcSectionTitle">Live Component Comparison</div>
        <div class="dlcMockupGrid">
            <div class="dlcMockBox" style="background-color: #0F172A; color: #F8FAFC; border-color: #1E293B;">
                <div style="font-size: 11px; font-weight: 800; color: #94A3B8; text-transform: uppercase; margin-bottom: 10px;">Dark Mode Source</div>
                <button type="button" class="btn" id="mockDarkBtn" style="background-color: #818CF8; color: #0F172A; font-weight: 800; font-size: 13px; border-radius: 8px; width: 100%; margin-bottom: 10px;">
                    Dark Button (#818CF8)
                </button>
                <div style="padding: 10px; border-radius: 8px; background: #1E293B; border: 1px solid #334155; font-size: 12.5px;">
                    Night Presentation Card
                </div>
            </div>

            <div class="dlcMockBox" style="background-color: #F8FAFC; color: #0F172A;">
                <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 10px;">Light Mode Target</div>
                <button type="button" class="btn" id="mockLightBtn" style="background-color: #4F46E5; color: #ffffff; font-weight: 800; font-size: 13px; border-radius: 8px; width: 100%; margin-bottom: 10px;">
                    Light Button (#4F46E5)
                </button>
                <div style="padding: 10px; border-radius: 8px; background: #ffffff; border: 1px solid #e2e8f0; font-size: 12.5px;">
                    Daylight Calibrated Card
                </div>
            </div>
        </div>

        <!-- Multi-Tab Code Export -->
        <div class="dlcSectionTitle">Transformation Code Exports</div>
        <div class="dlcTabsNav">
            <button type="button" class="dlcTabBtn active" data-tab="css">CSS Variables (:root & .dark)</button>
            <button type="button" class="dlcTabBtn" data-tab="tailwind">Tailwind Classes</button>
            <button type="button" class="dlcTabBtn" data-tab="json">Theme JSON</button>
        </div>

        <!-- Code Display Box -->
        <div class="dlcCodeBox">
            <pre class="dlcCodeText" id="dlcCodeText">// Dark to Light CSS</pre>
            <button type="button" class="dlcCopyBtn" id="dlcCopyBtn"><i class="fas fa-copy"></i> Copy Code</button>
        </div>

        <div class="dlcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-sun" style="color: #ea580c;"></i> Daylight Saturation Boost</h4>
            <ul class="dlcGuideList">
                <li><strong>Contrast Grounding:</strong> Desaturated dark mode pastels look washed out in daylight. Deepening luminance and restoring $+25\%$ saturation ensures high punchiness and clarity on light canvas backgrounds.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('dlcPicker');
    const input = document.getElementById('dlcInput');
    const roleSelect = document.getElementById('dlcRoleSelect');
    const randomBtn = document.getElementById('dlcRandomBtn');

    const darkSwatch = document.getElementById('darkSwatch');
    const darkHexLabel = document.getElementById('darkHexLabel');
    const lightSwatch = document.getElementById('lightSwatch');
    const lightHexLabel = document.getElementById('lightHexLabel');

    const mockDarkBtn = document.getElementById('mockDarkBtn');
    const mockLightBtn = document.getElementById('mockLightBtn');

    const tabBtns = document.querySelectorAll('.dlcTabBtn');
    const codeText = document.getElementById('dlcCodeText');
    const copyBtn = document.getElementById('dlcCopyBtn');

    let currentTab = 'css';

    function hexToHsl(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { h: 240, s: 70, l: 70 };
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

    function convertDarkToLight(hex, role) {
        const hsl = hexToHsl(hex);
        if (role === 'brand') {
            const s = Math.min(100, Math.round(hsl.s * 1.3));
            const l = Math.max(30, Math.min(55, hsl.l - 18));
            return hslToHex(hsl.h, s, l);
        } else if (role === 'neutral') {
            const l = Math.min(98, 100 - hsl.l);
            return hslToHex(hsl.h, Math.round(hsl.s * 0.4), l);
        } else if (role === 'text') {
            return hsl.l > 50 ? '#0F172A' : '#F8FAFC';
        } else if (role === 'border') {
            return '#E2E8F0';
        }
        return hex;
    }

    function render() {
        let hex = input.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;

        const role = roleSelect.value;
        const lightHex = convertDarkToLight(hex, role);

        darkSwatch.style.backgroundColor = hex;
        darkHexLabel.textContent = hex;

        lightSwatch.style.backgroundColor = lightHex;
        lightHexLabel.textContent = lightHex;

        mockDarkBtn.style.backgroundColor = hex;
        mockDarkBtn.textContent = `Dark Button (${hex})`;

        mockLightBtn.style.backgroundColor = lightHex;
        mockLightBtn.textContent = `Light Button (${lightHex})`;

        // Render code
        if (currentTab === 'css') {
            codeText.textContent = `:root {\n  --color-token: ${lightHex};\n}\n\n.dark, [data-theme="dark"] {\n  --color-token: ${hex};\n}`;
        } else if (currentTab === 'tailwind') {
            codeText.textContent = `<button class="bg-[${lightHex}] dark:bg-[${hex}] text-white dark:text-slate-900 font-bold px-4 py-2 rounded-lg">\n  Daylight Button\n</button>`;
        } else if (currentTab === 'json') {
            const jsonObj = {
                "light": lightHex,
                "dark": hex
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
            alert('Copied Dark-to-Light CSS to clipboard!');
        });
    });

    render();
});
</script>
@endsection

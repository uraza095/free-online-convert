@extends('layouts.app', ['title' => 'Color to Tailwind Converter - Match Nearest Color & Generate Tailwind Config', 'platforms' => $platforms])

@section('content')
<style>
    .cttWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cttHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cttBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cttTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cttSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cttCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Configuration Bar */
    .cttConfigBar {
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
        .cttConfigBar { grid-template-columns: 1fr; }
    }
    .cttPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .cttInput {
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
    .cttTokenInput {
        padding: 9px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0284c7;
        outline: none;
    }

    /* Nearest Tailwind Color Matcher Box */
    .cttMatchCard {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 14px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .cttMatchInfo {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .cttMatchDot {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .cttMatchName {
        font-size: 15px;
        font-weight: 800;
        color: #0369a1;
        font-family: monospace;
    }

    /* 10-Step Scale Strip */
    .cttScaleStrip {
        display: grid;
        grid-template-columns: repeat(10, 1fr);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }
    .cttScaleStep {
        height: 48px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 4px;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    /* Arbitrary Classes Grid */
    .cttSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cttClassesGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .cttClassesGrid { grid-template-columns: 1fr; }
    }
    .cttClassCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cttClassCard:hover {
        border-color: #0284c7;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .cttClassVal {
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
    }
    .cttClassLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Multi-Tab Config Export */
    .cttTabsNav {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }
    .cttTabBtn {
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
    .cttTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .cttCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .cttCodeText {
        color: #38bdf8;
        font-family: monospace;
        font-size: 13px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .cttCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #38bdf8;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .cttCopyBtn:hover { opacity: 0.9; }

    .cttGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cttGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cttWrap">
    <div class="cttHeader">
        <div class="cttBadge"><i class="fab fa-css3-alt"></i> Tailwind CSS v3 & v4 Token Generator</div>
        <h1 class="cttTitle">Color to Tailwind Converter</h1>
        <p class="cttSub">Convert any custom hex color into arbitrary Tailwind classes, find the nearest official Tailwind color match, and generate complete theme configs.</p>
    </div>

    <div class="cttCard">
        <!-- Configuration Bar -->
        <div class="cttConfigBar">
            <input type="color" id="cttPicker" class="cttPicker" value="#0EA5E9">
            <input type="text" id="cttInput" class="cttInput" value="#0EA5E9" maxlength="7">

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Tailwind Color Name</span>
                <input type="text" id="cttTokenName" class="cttTokenInput" value="brand" placeholder="brand">
            </div>

            <button type="button" class="btn btn-light" id="cttRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Nearest Tailwind Official Color Matcher -->
        <div class="cttMatchCard">
            <div class="cttMatchInfo">
                <div class="cttMatchDot" id="cttMatchDot" style="background-color: #0284c7;"></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #0369a1; text-transform: uppercase;">Nearest Official Tailwind Match</div>
                    <div class="cttMatchName" id="cttMatchName">sky-600 (#0284C7)</div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-light" id="cttApplyMatchBtn" style="font-weight: 800; border: 1px solid #bae6fd; color: #0284c7;">
                Apply Match
            </button>
        </div>

        <!-- 10-Step Scale Strip -->
        <div class="cttSectionTitle">Generated 50–900 Palette Scale</div>
        <div class="cttScaleStrip" id="cttScaleStrip">
            <!-- Rendered by JS -->
        </div>

        <!-- Arbitrary Value Classes (Click to Copy) -->
        <div class="cttSectionTitle">Arbitrary Value Utility Classes (Click to Copy)</div>
        <div class="cttClassesGrid">
            <div class="cttClassCard" onclick="copyClass(this)">
                <div>
                    <div class="cttClassVal" id="clsBg">bg-[#0EA5E9]</div>
                    <div class="cttClassLabel">Background Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="cttClassCard" onclick="copyClass(this)">
                <div>
                    <div class="cttClassVal" id="clsText">text-[#0EA5E9]</div>
                    <div class="cttClassLabel">Text Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="cttClassCard" onclick="copyClass(this)">
                <div>
                    <div class="cttClassVal" id="clsBorder">border-[#0EA5E9]</div>
                    <div class="cttClassLabel">Border Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="cttClassCard" onclick="copyClass(this)">
                <div>
                    <div class="cttClassVal" id="clsRing">ring-[#0EA5E9]</div>
                    <div class="cttClassLabel">Focus Ring Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>
        </div>

        <!-- Export Tabs -->
        <div class="cttSectionTitle">Tailwind Configuration Export</div>
        <div class="cttTabsNav">
            <button type="button" class="cttTabBtn active" data-tab="v3">Tailwind v3 (tailwind.config.js)</button>
            <button type="button" class="cttTabBtn" data-tab="v4">Tailwind v4 (CSS @theme)</button>
        </div>

        <!-- Code Display Box -->
        <div class="cttCodeBox">
            <pre class="cttCodeText" id="cttCodeText">// tailwind.config.js</pre>
            <button type="button" class="cttCopyBtn" id="cttCopyBtn"><i class="fas fa-copy"></i> Copy</button>
        </div>

        <div class="cttGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Tailwind CSS Palette Best Practices</h4>
            <ul class="cttGuideList">
                <li><strong>Arbitrary vs Config:</strong> For one-off designs, arbitrary values like <code>bg-[#0EA5E9]</code> work without build-step edits. For design systems, pasting the generated scale into <code>tailwind.config.js</code> unlocks automatic opacity modifiers like <code>bg-brand-500/50</code>.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('cttPicker');
    const input = document.getElementById('cttInput');
    const tokenNameInput = document.getElementById('cttTokenName');
    const randomBtn = document.getElementById('cttRandomBtn');
    const scaleStrip = document.getElementById('cttScaleStrip');

    const matchDot = document.getElementById('cttMatchDot');
    const matchName = document.getElementById('cttMatchName');
    const applyMatchBtn = document.getElementById('cttApplyMatchBtn');

    const clsBg = document.getElementById('clsBg');
    const clsText = document.getElementById('clsText');
    const clsBorder = document.getElementById('clsBorder');
    const clsRing = document.getElementById('clsRing');

    const tabBtns = document.querySelectorAll('.cttTabBtn');
    const codeText = document.getElementById('cttCodeText');
    const copyBtn = document.getElementById('cttCopyBtn');

    let currentTab = 'v3';
    let nearestColorHex = '#0284C7';

    // Curated standard Tailwind palette sample points for matching
    const tailwindPalette = [
        { name: 'slate-500', hex: '#64748B' }, { name: 'gray-500', hex: '#6B7280' }, { name: 'zinc-500', hex: '#71717A' },
        { name: 'neutral-500', hex: '#737373' }, { name: 'stone-500', hex: '#78716C' }, { name: 'red-500', hex: '#EF4444' },
        { name: 'orange-500', hex: '#F97316' }, { name: 'amber-500', hex: '#F59E0B' }, { name: 'yellow-500', hex: '#EAB308' },
        { name: 'lime-500', hex: '#84CC16' }, { name: 'green-500', hex: '#22C55E' }, { name: 'emerald-500', hex: '#10B981' },
        { name: 'teal-500', hex: '#14B8A6' }, { name: 'cyan-500', hex: '#06B6D4' }, { name: 'sky-500', hex: '#0EA5E9' },
        { name: 'blue-500', hex: '#3B82F6' }, { name: 'indigo-500', hex: '#6366F1' }, { name: 'violet-500', hex: '#8B5CF6' },
        { name: 'purple-500', hex: '#A855F7' }, { name: 'fuchsia-500', hex: '#D946EF' }, { name: 'pink-500', hex: '#EC4899' },
        { name: 'rose-500', hex: '#F43F5E' }
    ];

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 14, g: 165, b: 233 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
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
        h /= 360; s /= 100; l /= 100;
        let r, g, b;
        if (s === 0) {
            r = g = b = l;
        } else {
            const hue2rgb = (p, q, t) => {
                if (t < 0) t += 1;
                if (t > 1) t -= 1;
                if (t < 1/6) return p + (q - p) * 6 * t;
                if (t < 1/2) return q;
                if (t < 2/3) return p + (q - p) * (2/3 - t) * 6;
                return p;
            };
            const q = l < 0.5 ? l * (1 + s) : l + s - l * s;
            const p = 2 * l - q;
            r = hue2rgb(p, q, h + 1/3);
            g = hue2rgb(p, q, h);
            b = hue2rgb(p, q, h - 1/3);
        }
        return "#" + [Math.round(r*255), Math.round(g*255), Math.round(b*255)].map(x => x.toString(16).padStart(2, '0')).join('').toUpperCase();
    }

    function findNearestMatch(r, g, b) {
        let bestDist = Infinity;
        let bestMatch = tailwindPalette[0];

        tailwindPalette.forEach(tw => {
            const twRgb = hexToRgb(tw.hex);
            const dist = Math.sqrt(Math.pow(r - twRgb.r, 2) + Math.pow(g - twRgb.g, 2) + Math.pow(b - twRgb.b, 2));
            if (dist < bestDist) {
                bestDist = dist;
                bestMatch = tw;
            }
        });
        return bestMatch;
    }

    function generateScale(h, s) {
        const weights = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900];
        const lightness = [95, 90, 80, 70, 60, 50, 40, 30, 20, 12];
        return weights.map((w, i) => ({
            weight: w,
            hex: hslToHex(h, s, lightness[i])
        }));
    }

    function render() {
        let hex = input.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;

        let tokenName = tokenNameInput.value.trim() || 'brand';

        const rgb = hexToRgb(hex);
        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
        const scale = generateScale(hsl.h, hsl.s);

        // Match
        const match = findNearestMatch(rgb.r, rgb.g, rgb.b);
        nearestColorHex = match.hex;
        matchDot.style.backgroundColor = match.hex;
        matchName.textContent = `${match.name} (${match.hex})`;

        // Scale strip
        scaleStrip.innerHTML = '';
        scale.forEach(step => {
            const el = document.createElement('div');
            el.className = 'cttScaleStep';
            el.style.backgroundColor = step.hex;
            el.style.color = step.weight > 400 ? '#ffffff' : '#0f172a';
            el.textContent = step.weight;
            el.title = `${step.weight}: ${step.hex}`;
            scaleStrip.appendChild(el);
        });

        // Arbitrary classes
        clsBg.textContent = `bg-[${hex}]`;
        clsText.textContent = `text-[${hex}]`;
        clsBorder.textContent = `border-[${hex}]`;
        clsRing.textContent = `ring-[${hex}]`;

        // Export tabs
        if (currentTab === 'v3') {
            const scaleLines = scale.map(s => `        ${s.weight}: '${s.hex}',`).join('\n');
            codeText.textContent = `// tailwind.config.js\nmodule.exports = {\n  theme: {\n    extend: {\n      colors: {\n        '${tokenName}': {\n${scaleLines}\n        }\n      }\n    }\n  }\n};`;
        } else if (currentTab === 'v4') {
            const v4Lines = scale.map(s => `  --color-${tokenName}-${s.weight}: ${s.hex};`).join('\n');
            codeText.textContent = `/* Tailwind v4 @theme directive */\n@theme {\n${v4Lines}\n}`;
        }
    }

    applyMatchBtn.addEventListener('click', function() {
        input.value = picker.value = nearestColorHex;
        render();
    });

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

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

    tokenNameInput.addEventListener('input', render);

    randomBtn.addEventListener('click', function() {
        const hex = "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        input.value = picker.value = hex;
        render();
    });

    window.copyClass = function(el) {
        const valEl = el.querySelector('.cttClassVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied Tailwind configuration to clipboard!');
        });
    });

    render();
});
</script>
@endsection

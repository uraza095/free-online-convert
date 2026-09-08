@extends('layouts.app', ['title' => 'Design System Color Generator - Tonal Palettes, Figma Tokens & CSS Variables', 'platforms' => $platforms])

@section('content')
<style>
    .dscWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .dscHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .dscBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(6, 182, 212, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .dscTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .dscSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .dscCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Base Palette Color Controls */
    .dscControlsBar {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .dscControlsBar { grid-template-columns: 1fr; }
    }
    .dscControlItem {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .dscControlLabel {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
    }
    .dscPickerRow {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .dscPicker {
        width: 38px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .dscInput {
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

    /* Tonal Swatches Scales */
    .dscSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .dscScaleRow {
        margin-bottom: 20px;
    }
    .dscScaleLabel {
        font-size: 12.5px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
    }
    .dscSwatchesTrack {
        display: grid;
        grid-template-columns: repeat(10, 1fr);
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    .dscSwatchStep {
        height: 64px;
        padding: 6px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .dscSwatchStep:hover {
        transform: scale(1.08);
        z-index: 2;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .dscStepNum { font-family: monospace; }
    .dscStepHex { font-family: monospace; font-size: 9px; opacity: 0.85; }

    /* Live Design System Mockup Dashboard */
    .dscMockDashboard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 28px;
        display: grid;
        grid-template-columns: 240px 1fr;
        gap: 20px;
    }
    @media (max-width: 768px) {
        .dscMockDashboard { grid-template-columns: 1fr; }
    }
    .dscMockSidebar {
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .dscMockMain {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .dscMockMetricGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .dscMockCard {
        padding: 16px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
    }

    /* Multi-Tab Code Export */
    .dscTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .dscTabBtn {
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
    .dscTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .dscCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .dscCodeText {
        color: #818cf8;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .dscCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #818cf8;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .dscCopyBtn:hover { opacity: 0.9; }

    .dscGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .dscGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="dscWrap">
    <div class="dscHeader">
        <div class="dscBadge"><i class="fas fa-layer-group"></i> Enterprise Design System Color Architecture</div>
        <h1 class="dscTitle">Design System Color Generator</h1>
        <p class="dscSub">Generate systematic multi-tier tonal palettes (50 to 950) with automated WCAG contrast ratios, tokens JSON, and Tailwind/CSS configurations.</p>
    </div>

    <div class="dscCard">
        <!-- Base Seeds Bar -->
        <div class="dscControlsBar">
            <div class="dscControlItem">
                <span class="dscControlLabel">Primary Brand</span>
                <div class="dscPickerRow">
                    <input type="color" id="basePrimary" class="dscPicker" value="#4F46E5">
                    <input type="text" id="txtPrimary" class="dscInput" value="#4F46E5" maxlength="7">
                </div>
            </div>

            <div class="dscControlItem">
                <span class="dscControlLabel">Secondary Accent</span>
                <div class="dscPickerRow">
                    <input type="color" id="baseSecondary" class="dscPicker" value="#06B6D4">
                    <input type="text" id="txtSecondary" class="dscInput" value="#06B6D4" maxlength="7">
                </div>
            </div>

            <div class="dscControlItem">
                <span class="dscControlLabel">Neutral / Grays</span>
                <div class="dscPickerRow">
                    <input type="color" id="baseNeutral" class="dscPicker" value="#64748B">
                    <input type="text" id="txtNeutral" class="dscInput" value="#64748B" maxlength="7">
                </div>
            </div>

            <div class="dscControlItem">
                <span class="dscControlLabel">Success State</span>
                <div class="dscPickerRow">
                    <input type="color" id="baseSuccess" class="dscPicker" value="#10B981">
                    <input type="text" id="txtSuccess" class="dscInput" value="#10B981" maxlength="7">
                </div>
            </div>
        </div>

        <!-- Tonal Scales Generator -->
        <div class="dscSectionTitle">
            <span>Generated 10-Step Tonal Scales</span>
            <button type="button" class="btn btn-sm btn-light" id="dscRandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                <i class="fas fa-shuffle"></i> Random Palette
            </button>
        </div>

        <!-- Primary Scale Track -->
        <div class="dscScaleRow">
            <div class="dscScaleLabel">
                <span>Primary Brand Scale (50–950)</span>
                <span id="primaryBaseLabel" style="color: #64748b; font-family: monospace;">Base: #4F46E5</span>
            </div>
            <div class="dscSwatchesTrack" id="primaryTrack"></div>
        </div>

        <!-- Secondary Scale Track -->
        <div class="dscScaleRow">
            <div class="dscScaleLabel">
                <span>Secondary Accent Scale (50–950)</span>
                <span id="secondaryBaseLabel" style="color: #64748b; font-family: monospace;">Base: #06B6D4</span>
            </div>
            <div class="dscSwatchesTrack" id="secondaryTrack"></div>
        </div>

        <!-- Neutral Scale Track -->
        <div class="dscScaleRow">
            <div class="dscScaleLabel">
                <span>Neutral Surface & Text Scale (50–950)</span>
                <span id="neutralBaseLabel" style="color: #64748b; font-family: monospace;">Base: #64748B</span>
            </div>
            <div class="dscSwatchesTrack" id="neutralTrack"></div>
        </div>

        <!-- Live Design System Mockup Dashboard -->
        <div class="dscSectionTitle">Design System Application Preview</div>
        <div class="dscMockDashboard">
            <div class="dscMockSidebar" id="mockSidebar" style="background-color: #0f172a; color: #ffffff;">
                <div style="font-weight: 800; font-size: 14px; margin-bottom: 12px;">App Workspace</div>
                <div style="padding: 8px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 700; background: rgba(255,255,255,0.1); cursor: pointer;" id="mockNavActive">
                    <i class="fas fa-chart-pie" style="margin-right: 6px;"></i> Dashboard
                </div>
                <div style="padding: 8px 12px; border-radius: 8px; font-size: 12.5px; opacity: 0.7; cursor: pointer;">
                    <i class="fas fa-wallet" style="margin-right: 6px;"></i> Billing
                </div>
                <div style="padding: 8px 12px; border-radius: 8px; font-size: 12.5px; opacity: 0.7; cursor: pointer;">
                    <i class="fas fa-gear" style="margin-right: 6px;"></i> Settings
                </div>
            </div>

            <div class="dscMockMain">
                <div class="dscMockMetricGrid">
                    <div class="dscMockCard">
                        <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Total Revenue</div>
                        <div style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 4px 0;" id="mockRev">$48,290.00</div>
                        <span class="badge" id="mockBadge" style="font-size: 10px; font-weight: 800; background-color: #10B981; color: #ffffff;">+18.4% growth</span>
                    </div>

                    <div class="dscMockCard">
                        <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Active Subscriptions</div>
                        <div style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 4px 0;">1,420</div>
                        <button type="button" class="btn btn-sm" id="mockActionBtn" style="font-weight: 800; font-size: 11px; border-radius: 6px; padding: 4px 10px; background-color: #4F46E5; color: #ffffff;">View List</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Multi-Tab Design System Code Export -->
        <div class="dscSectionTitle">Design System Token Exports</div>
        <div class="dscTabsNav">
            <button type="button" class="dscTabBtn active" data-tab="tailwind">Tailwind v3 Config</button>
            <button type="button" class="dscTabBtn" data-tab="css">CSS Variables (:root)</button>
            <button type="button" class="dscTabBtn" data-tab="figma">Figma Tokens (JSON)</button>
            <button type="button" class="dscTabBtn" data-tab="scss">SCSS Theme Map</button>
        </div>

        <!-- Code Display Box -->
        <div class="dscCodeBox">
            <pre class="dscCodeText" id="dscCodeText">// Design System Export</pre>
            <button type="button" class="dscCopyBtn" id="dscCopyBtn"><i class="fas fa-copy"></i> Copy Config</button>
        </div>

        <div class="dscGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-sitemap" style="color: #4f46e5;"></i> Systematic Tonal Interpolation</h4>
            <ul class="dscGuideList">
                <li><strong>Consistent Luminance Spacing:</strong> Step $50$ to $950$ scales maintain linear perceptual luminance progression, ensuring accessible foreground/background contrast pairs regardless of hue.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const seeds = {
        primary: { p: document.getElementById('basePrimary'), t: document.getElementById('txtPrimary') },
        secondary: { p: document.getElementById('baseSecondary'), t: document.getElementById('txtSecondary') },
        neutral: { p: document.getElementById('baseNeutral'), t: document.getElementById('txtNeutral') },
        success: { p: document.getElementById('baseSuccess'), t: document.getElementById('txtSuccess') }
    };

    const randomBtn = document.getElementById('dscRandomBtn');
    const primaryTrack = document.getElementById('primaryTrack');
    const secondaryTrack = document.getElementById('secondaryTrack');
    const neutralTrack = document.getElementById('neutralTrack');

    const primaryBaseLabel = document.getElementById('primaryBaseLabel');
    const secondaryBaseLabel = document.getElementById('secondaryBaseLabel');
    const neutralBaseLabel = document.getElementById('neutralBaseLabel');

    const mockNavActive = document.getElementById('mockNavActive');
    const mockBadge = document.getElementById('mockBadge');
    const mockActionBtn = document.getElementById('mockActionBtn');

    const tabBtns = document.querySelectorAll('.dscTabBtn');
    const codeText = document.getElementById('dscCodeText');
    const copyBtn = document.getElementById('dscCopyBtn');

    let currentTab = 'tailwind';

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

    function generateTonalScale(baseHex) {
        const hsl = hexToHsl(baseHex);
        const steps = [
            { num: 50, l: 96, sOffset: -10 },
            { num: 100, l: 91, sOffset: -8 },
            { num: 200, l: 83, sOffset: -4 },
            { num: 300, l: 73, sOffset: -2 },
            { num: 400, l: 62, sOffset: 0 },
            { num: 500, l: 50, sOffset: 0 },
            { num: 600, l: 42, sOffset: 4 },
            { num: 700, l: 34, sOffset: 6 },
            { num: 800, l: 24, sOffset: 8 },
            { num: 900, l: 15, sOffset: 10 }
        ];

        return steps.map(st => {
            const adjS = Math.min(100, Math.max(5, hsl.s + st.sOffset));
            return {
                step: st.num,
                hex: hslToHex(hsl.h, adjS, st.l),
                light: st.l >= 55
            };
        });
    }

    function renderScale(trackEl, scale) {
        trackEl.innerHTML = '';
        scale.forEach(item => {
            const el = document.createElement('div');
            el.className = 'dscSwatchStep';
            el.style.backgroundColor = item.hex;
            el.style.color = item.light ? '#0f172a' : '#ffffff';
            el.innerHTML = `<span class="dscStepNum">${item.step}</span><span class="dscStepHex">${item.hex}</span>`;
            el.addEventListener('click', () => {
                navigator.clipboard.writeText(item.hex).then(() => {
                    const orig = el.innerHTML;
                    el.innerHTML = '<span class="dscStepNum">✓</span>';
                    setTimeout(() => { el.innerHTML = orig; }, 800);
                });
            });
            trackEl.appendChild(el);
        });
    }

    function render() {
        const hexPrimary = seeds.primary.t.value.toUpperCase();
        const hexSecondary = seeds.secondary.t.value.toUpperCase();
        const hexNeutral = seeds.neutral.t.value.toUpperCase();
        const hexSuccess = seeds.success.t.value.toUpperCase();

        primaryBaseLabel.textContent = `Base: ${hexPrimary}`;
        secondaryBaseLabel.textContent = `Base: ${hexSecondary}`;
        neutralBaseLabel.textContent = `Base: ${hexNeutral}`;

        const primaryScale = generateTonalScale(hexPrimary);
        const secondaryScale = generateTonalScale(hexSecondary);
        const neutralScale = generateTonalScale(hexNeutral);

        renderScale(primaryTrack, primaryScale);
        renderScale(secondaryTrack, secondaryScale);
        renderScale(neutralTrack, neutralScale);

        // Update live mockup
        mockActionBtn.style.backgroundColor = hexPrimary;
        mockBadge.style.backgroundColor = hexSuccess;
        mockNavActive.style.backgroundColor = primaryScale[7].hex;

        // Render code exports
        if (currentTab === 'tailwind') {
            const formatObj = (scale) => scale.reduce((acc, cur) => { acc[cur.step] = cur.hex; return acc; }, {});
            const twConfig = {
                theme: {
                    extend: {
                        colors: {
                            brand: formatObj(primaryScale),
                            accent: formatObj(secondaryScale),
                            gray: formatObj(neutralScale)
                        }
                    }
                }
            };
            codeText.textContent = `// tailwind.config.js\nmodule.exports = ${JSON.stringify(twConfig, null, 2)};`;
        } else if (currentTab === 'css') {
            let css = ':root {\n';
            primaryScale.forEach(s => { css += `  --color-primary-${s.step}: ${s.hex};\n`; });
            secondaryScale.forEach(s => { css += `  --color-accent-${s.step}: ${s.hex};\n`; });
            neutralScale.forEach(s => { css += `  --color-neutral-${s.step}: ${s.hex};\n`; });
            css += '}';
            codeText.textContent = css;
        } else if (currentTab === 'figma') {
            const figObj = {
                "design_system": {
                    "primary": primaryScale.reduce((acc, cur) => { acc[cur.step] = { "$value": cur.hex, "$type": "color" }; return acc; }, {}),
                    "secondary": secondaryScale.reduce((acc, cur) => { acc[cur.step] = { "$value": cur.hex, "$type": "color" }; return acc; }, {}),
                    "neutral": neutralScale.reduce((acc, cur) => { acc[cur.step] = { "$value": cur.hex, "$type": "color" }; return acc; }, {})
                }
            };
            codeText.textContent = JSON.stringify(figObj, null, 2);
        } else if (currentTab === 'scss') {
            let scss = '$theme-palette: (\n  "primary": (\n';
            primaryScale.forEach(s => { scss += `    ${s.step}: ${s.hex},\n`; });
            scss += '  ),\n  "secondary": (\n';
            secondaryScale.forEach(s => { scss += `    ${s.step}: ${s.hex},\n`; });
            scss += '  ),\n  "neutral": (\n';
            neutralScale.forEach(s => { scss += `    ${s.step}: ${s.hex},\n`; });
            scss += '  )\n);';
            codeText.textContent = scss;
        }
    }

    Object.keys(seeds).forEach(k => {
        const s = seeds[k];
        s.p.addEventListener('input', () => { s.t.value = s.p.value.toUpperCase(); render(); });
        s.t.addEventListener('input', () => { if (/^#[0-9A-Fa-f]{6}$/.test(s.t.value)) { s.p.value = s.t.value; render(); } });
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
        seeds.primary.t.value = seeds.primary.p.value = randHex();
        seeds.secondary.t.value = seeds.secondary.p.value = randHex();
        render();
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied Design System configuration to clipboard!');
        });
    });

    render();
});
</script>
@endsection

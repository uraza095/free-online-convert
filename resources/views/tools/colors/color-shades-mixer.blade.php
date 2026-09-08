@extends('layouts.app', ['title' => 'Color Shades Mixer - Mix Pure Black into Any Base Color', 'platforms' => $platforms])

@section('content')
<style>
    .csmWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .csmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .csmBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.15) 0%, rgba(71, 85, 105, 0.15) 100%);
        color: #1e293b;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .csmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .csmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .csmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Main Mixer Control Board */
    .csmControlBar {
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
        .csmControlBar { grid-template-columns: 1fr; }
    }
    .csmPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .csmInput {
        width: 130px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .csmSliderBox {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .csmSliderLabel {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        display: flex;
        justify-content: space-between;
    }
    .csmSlider {
        accent-color: #0f172a;
        cursor: pointer;
    }

    /* Hero Mixed Result */
    .csmMixedHero {
        height: 130px;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        margin-bottom: 28px;
        cursor: pointer;
        transition: background-color 0.15s;
    }
    .csmHeroHex {
        font-size: 28px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
        margin-bottom: 4px;
    }
    .csmHeroRatio {
        font-size: 13.5px;
        font-family: monospace;
        opacity: 0.9;
    }

    /* 10-Step Shade Matrix Grid */
    .csmSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .csmGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 12px;
        margin-bottom: 28px;
    }
    .csmStepCard {
        border-radius: 14px;
        padding: 16px 12px;
        text-align: center;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .csmStepCard:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
    .csmStepHex {
        font-size: 14px;
        font-weight: 900;
        font-family: monospace;
        margin-bottom: 2px;
    }
    .csmStepPct {
        font-size: 11px;
        opacity: 0.85;
        font-family: monospace;
    }

    /* Output Formats */
    .csmOutputsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 14px;
    }
    .csmOutputCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.15s;
    }
    .csmOutputCard:hover {
        border-color: #0f172a;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .csmOutputVal {
        font-size: 15px;
        font-weight: 900;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .csmOutputLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    .csmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .csmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="csmWrap">
    <div class="csmHeader">
        <div class="csmBadge"><i class="fas fa-circle-half-stroke"></i> Subtractive Black Pigment Mixing</div>
        <h1 class="csmTitle">Color Shades Mixer</h1>
        <p class="csmSub">Mix pure black (#000000) into any base color with granular ratio control and complete 10-step shade matrices.</p>
    </div>

    <div class="csmCard">
        <!-- Main Mixer Control Board -->
        <div class="csmControlBar">
            <input type="color" id="csmPicker" class="csmPicker" value="#3B82F6">
            <input type="text" id="csmInput" class="csmInput" value="#3B82F6" maxlength="7">

            <div class="csmSliderBox">
                <div class="csmSliderLabel">
                    <span>Black Ratio ($k$)</span>
                    <span id="csmRatioVal">35% Black</span>
                </div>
                <input type="range" id="csmSlider" class="csmSlider" min="0" max="100" value="35">
            </div>

            <button type="button" class="btn btn-light" id="csmRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Hero Mixed Shade Banner -->
        <div class="csmMixedHero" id="csmMixedHero" style="background: #2655A0; color: #ffffff;" title="Click to copy HEX">
            <div class="csmHeroHex" id="csmHeroHex">#2655A0</div>
            <div class="csmHeroRatio" id="csmHeroRatio">65% Base Color + 35% Black</div>
        </div>

        <!-- 10-Step Shade Matrix -->
        <div class="csmSectionTitle">
            <span>Complete Shade Scale (0% to 90% Black Blend)</span>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="csmCopyAllBtn" style="font-size: 11px; font-weight: 800; border-radius: 6px; padding: 4px 10px; cursor: pointer;">
                <i class="fas fa-copy"></i> Copy All Shades
            </button>
        </div>

        <div class="csmGrid" id="csmGrid">
            <!-- Generated by JS -->
        </div>

        <!-- Multi-Format Output Cards -->
        <div class="csmSectionTitle">Active Shade Values (Click to Copy)</div>
        <div class="csmOutputsGrid">
            <div class="csmOutputCard" onclick="copyCardVal(this)">
                <div class="csmOutputVal" id="outHex">#2655A0</div>
                <div class="csmOutputLabel">HEX Code</div>
            </div>
            <div class="csmOutputCard" onclick="copyCardVal(this)">
                <div class="csmOutputVal" id="outRgb">rgb(38, 85, 160)</div>
                <div class="csmOutputLabel">RGB Value</div>
            </div>
            <div class="csmOutputCard" onclick="copyCardVal(this)">
                <div class="csmOutputVal" id="outHsl">hsl(217°, 62%, 39%)</div>
                <div class="csmOutputLabel">HSL Coordinates</div>
            </div>
            <div class="csmOutputCard" onclick="copyCardVal(this)">
                <div class="csmOutputVal" id="outCss">background: #2655A0;</div>
                <div class="csmOutputLabel">CSS Declaration</div>
            </div>
        </div>

        <div class="csmGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0f172a;"></i> What is a Color Shade?</h4>
            <ul class="csmGuideList">
                <li><strong>Shade Definition:</strong> In color theory, a <em>shade</em> is produced exclusively by mixing a pure base hue with black. This reduces lightness ($L$) while preserving the fundamental chromatic hue angle ($H$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('csmPicker');
    const input = document.getElementById('csmInput');
    const slider = document.getElementById('csmSlider');
    const ratioVal = document.getElementById('csmRatioVal');
    const randomBtn = document.getElementById('csmRandomBtn');
    const copyAllBtn = document.getElementById('csmCopyAllBtn');

    const hero = document.getElementById('csmMixedHero');
    const heroHex = document.getElementById('csmHeroHex');
    const heroRatio = document.getElementById('csmHeroRatio');
    const grid = document.getElementById('csmGrid');

    const outHex = document.getElementById('outHex');
    const outRgb = document.getElementById('outRgb');
    const outHsl = document.getElementById('outHsl');
    const outCss = document.getElementById('outCss');

    let allShades = [];

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 0, g: 0, b: 0 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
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

    function render() {
        const hex = input.value;
        const rgb = hexToRgb(hex);
        const blackPct = parseInt(slider.value);
        const basePct = 100 - blackPct;

        ratioVal.textContent = `${blackPct}% Black`;

        // Calculate Active Shade
        const factor = basePct / 100;
        const curR = Math.round(rgb.r * factor);
        const curG = Math.round(rgb.g * factor);
        const curB = Math.round(rgb.b * factor);
        const curHex = rgbToHex(curR, curG, curB);
        const curHsl = rgbToHsl(curR, curG, curB);

        const yiq = ((curR * 299) + (curG * 587) + (curB * 114)) / 1000;
        const textCol = yiq >= 128 ? '#0f172a' : '#ffffff';

        hero.style.backgroundColor = curHex;
        hero.style.color = textCol;
        heroHex.textContent = curHex;
        heroRatio.textContent = `${basePct}% Base + ${blackPct}% Black`;

        outHex.textContent = curHex;
        outRgb.textContent = `rgb(${curR}, ${curG}, ${curB})`;
        outHsl.textContent = `hsl(${curHsl.h}°, ${curHsl.s}%, ${curHsl.l}%)`;
        outCss.textContent = `background-color: ${curHex};`;

        // Generate 10-step scale (0% to 90% black)
        allShades = [];
        const cards = [];
        for (let b = 0; b <= 90; b += 10) {
            const f = (100 - b) / 100;
            const stepR = Math.round(rgb.r * f);
            const stepG = Math.round(rgb.g * f);
            const stepB = Math.round(rgb.b * f);
            const stepHex = rgbToHex(stepR, stepG, stepB);
            const stepYiq = ((stepR * 299) + (stepG * 587) + (stepB * 114)) / 1000;
            const stepText = stepYiq >= 128 ? '#0f172a' : '#ffffff';

            allShades.push(stepHex);

            cards.push(`
                <div class="csmStepCard" style="background: ${stepHex}; color: ${stepText};" onclick="setShade(${b})" title="Click to select ${b}% black shade">
                    <div class="csmStepHex">${stepHex}</div>
                    <div class="csmStepPct">${b}% Black</div>
                </div>
            `);
        }
        grid.innerHTML = cards.join('');
    }

    window.setShade = function(blackPct) {
        slider.value = blackPct;
        render();
    };

    window.copyCardVal = function(el) {
        const valEl = el.querySelector('.csmOutputVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    copyAllBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(allShades.join(', ')).then(() => {
            alert(`Copied all 10 shades to clipboard:\n${allShades.join(', ')}`);
        });
    });

    picker.addEventListener('input', function() { input.value = this.value.toUpperCase(); render(); });
    input.addEventListener('input', function() { if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { picker.value = this.value; render(); } });
    slider.addEventListener('input', render);

    randomBtn.addEventListener('click', function() {
        const r = Math.floor(Math.random() * 256);
        const g = Math.floor(Math.random() * 256);
        const b = Math.floor(Math.random() * 256);
        const hex = rgbToHex(r, g, b);
        input.value = hex;
        picker.value = hex;
        render();
    });

    render();
});
</script>
@endsection

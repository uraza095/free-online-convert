@extends('layouts.app', ['title' => 'HEX Color Mixer - Blend & Interpolate Hexadecimal Colors', 'platforms' => $platforms])

@section('content')
<style>
    .hcmWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hcmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hcmBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(168, 85, 247, 0.15) 100%);
        color: #6366f1;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hcmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hcmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hcmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dual / Multi HEX Input Controls */
    .hcmInputsList {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 24px;
    }
    .hcmInputRow {
        display: flex;
        gap: 12px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
    }
    .hcmPicker {
        width: 42px;
        height: 38px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .hcmInput {
        width: 120px;
        padding: 7px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .hcmInput:focus { border-color: #6366f1; }
    .hcmSlider {
        flex: 1;
        accent-color: #6366f1;
        cursor: pointer;
    }
    .hcmRatioLabel {
        width: 50px;
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #334155;
        text-align: right;
    }

    /* Mixed Hero Banner */
    .hcmHeroBanner {
        height: 120px;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 28px;
        cursor: pointer;
        transition: background-color 0.15s;
    }
    .hcmHeroHex {
        font-size: 28px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
        margin-bottom: 4px;
    }
    .hcmHeroRgb {
        font-size: 14px;
        font-family: monospace;
        opacity: 0.9;
    }

    /* Step Transition Interpolation Strip */
    .hcmSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .hcmStepsStrip {
        display: flex;
        height: 56px;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,0.08);
    }
    .hcmStepSlice {
        flex: 1;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        font-family: monospace;
        text-shadow: 0 1px 3px rgba(0,0,0,0.3);
        cursor: pointer;
        transition: transform 0.15s;
    }
    .hcmStepSlice:hover {
        transform: scaleY(1.15);
        z-index: 2;
    }

    /* Multi-Format Output Cards */
    .hcmOutputsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 14px;
    }
    .hcmOutputCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.15s;
    }
    .hcmOutputCard:hover {
        border-color: #6366f1;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .hcmOutputVal {
        font-size: 15px;
        font-weight: 900;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .hcmOutputLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    .hcmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hcmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hcmWrap">
    <div class="hcmHeader">
        <div class="hcmBadge"><i class="fas fa-shuffle"></i> Hexadecimal Color Blending</div>
        <h1 class="hcmTitle">HEX Color Mixer</h1>
        <p class="hcmSub">Mix and interpolate two or more HEX color codes with weighted percentage ratios and live transition steps.</p>
    </div>

    <div class="hcmCard">
        <!-- Mixed Output Hero Banner -->
        <div class="hcmHeroBanner" id="hcmHeroBanner" style="background: #A855F7; color: #ffffff;" title="Click to copy HEX">
            <div class="hcmHeroHex" id="hcmHeroHex">#A855F7</div>
            <div class="hcmHeroRgb" id="hcmHeroRgb">rgb(168, 85, 247)</div>
        </div>

        <!-- HEX Inputs with Ratio Sliders -->
        <div class="hcmSectionTitle">Input HEX Colors & Blend Ratios</div>
        <div class="hcmInputsList">
            <!-- Color 1 -->
            <div class="hcmInputRow">
                <input type="color" id="hcmPicker1" class="hcmPicker" value="#3B82F6">
                <input type="text" id="hcmInput1" class="hcmInput" value="#3B82F6" maxlength="7">
                <input type="range" id="hcmRatio1" class="hcmSlider" min="0" max="100" value="50">
                <div class="hcmRatioLabel" id="hcmLabel1">50%</div>
            </div>

            <!-- Color 2 -->
            <div class="hcmInputRow">
                <input type="color" id="hcmPicker2" class="hcmPicker" value="#EC4899">
                <input type="text" id="hcmInput2" class="hcmInput" value="#EC4899" maxlength="7">
                <input type="range" id="hcmRatio2" class="hcmSlider" min="0" max="100" value="50">
                <div class="hcmRatioLabel" id="hcmLabel2">50%</div>
            </div>
        </div>

        <!-- Linear Interpolation Strip (Color 1 -> Color 2) -->
        <div class="hcmSectionTitle">11-Step Transition Gradient (Click Swatch to Copy)</div>
        <div class="hcmStepsStrip" id="hcmStepsStrip">
            <!-- Generated by JS -->
        </div>

        <!-- Multi-Format Outputs -->
        <div class="hcmSectionTitle">Mixed Value Formats (Click to Copy)</div>
        <div class="hcmOutputsGrid">
            <div class="hcmOutputCard" onclick="copyCardVal(this)">
                <div class="hcmOutputVal" id="outHex">#A855F7</div>
                <div class="hcmOutputLabel">HEX Output</div>
            </div>
            <div class="hcmOutputCard" onclick="copyCardVal(this)">
                <div class="hcmOutputVal" id="outRgb">rgb(168, 85, 247)</div>
                <div class="hcmOutputLabel">RGB Value</div>
            </div>
            <div class="hcmOutputCard" onclick="copyCardVal(this)">
                <div class="hcmOutputVal" id="outHsl">hsl(271°, 91%, 65%)</div>
                <div class="hcmOutputLabel">HSL Vector</div>
            </div>
            <div class="hcmOutputCard" onclick="copyCardVal(this)">
                <div class="hcmOutputVal" id="outCss">background: #A855F7;</div>
                <div class="hcmOutputLabel">CSS Declaration</div>
            </div>
        </div>

        <div class="hcmGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #6366f1;"></i> Hex Color Mixing Logic</h4>
            <ul class="hcmGuideList">
                <li><strong>Weighted Linear Blending:</strong> Decodes hexadecimal RGB components, calculates $(w_1 R_1 + w_2 R_2) / (w_1 + w_2)$, and converts the resultant integer byte back to base-16 hex.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_dcc64648" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-palette"></i> Submit & Calculate
            </button>
            <button type="button" id="btnResetTool_dcc64648" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker1 = document.getElementById('hcmPicker1'), input1 = document.getElementById('hcmInput1'), ratio1 = document.getElementById('hcmRatio1'), label1 = document.getElementById('hcmLabel1');
    const picker2 = document.getElementById('hcmPicker2'), input2 = document.getElementById('hcmInput2'), ratio2 = document.getElementById('hcmRatio2'), label2 = document.getElementById('hcmLabel2');

    const heroBanner = document.getElementById('hcmHeroBanner');
    const heroHex = document.getElementById('hcmHeroHex');
    const heroRgb = document.getElementById('hcmHeroRgb');
    const stepsStrip = document.getElementById('hcmStepsStrip');

    const outHex = document.getElementById('outHex');
    const outRgb = document.getElementById('outRgb');
    const outHsl = document.getElementById('outHsl');
    const outCss = document.getElementById('outCss');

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

    function mix() {
        const hexA = input1.value;
        const hexB = input2.value;

        const rgbA = hexToRgb(hexA);
        const rgbB = hexToRgb(hexB);

        const w1 = parseInt(ratio1.value);
        const w2 = parseInt(ratio2.value);
        const total = (w1 + w2) || 1;

        label1.textContent = `${Math.round((w1/total)*100)}%`;
        label2.textContent = `${Math.round((w2/total)*100)}%`;

        const r = Math.round((rgbA.r * w1 + rgbB.r * w2) / total);
        const g = Math.round((rgbA.g * w1 + rgbB.g * w2) / total);
        const b = Math.round((rgbA.b * w1 + rgbB.b * w2) / total);

        const mixedHex = rgbToHex(r, g, b);
        const mixedHsl = rgbToHsl(r, g, b);

        const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
        const textCol = yiq >= 128 ? '#0f172a' : '#ffffff';

        heroBanner.style.backgroundColor = mixedHex;
        heroBanner.style.color = textCol;
        heroHex.textContent = mixedHex;
        heroRgb.textContent = `rgb(${r}, ${g}, ${b})`;

        outHex.textContent = mixedHex;
        outRgb.textContent = `rgb(${r}, ${g}, ${b})`;
        outHsl.textContent = `hsl(${mixedHsl.h}°, ${mixedHsl.s}%, ${mixedHsl.l}%)`;
        outCss.textContent = `background-color: ${mixedHex};`;

        // Generate 11-step strip
        const stepCount = 11;
        const slices = [];
        for (let i = 0; i < stepCount; i++) {
            const factor = i / (stepCount - 1);
            const stepR = Math.round(rgbA.r * (1 - factor) + rgbB.r * factor);
            const stepG = Math.round(rgbA.g * (1 - factor) + rgbB.g * factor);
            const stepB = Math.round(rgbA.b * (1 - factor) + rgbB.b * factor);
            const stepHex = rgbToHex(stepR, stepG, stepB);
            const stepYiq = ((stepR * 299) + (stepG * 587) + (stepB * 114)) / 1000;
            const sliceTextCol = stepYiq >= 128 ? '#0f172a' : '#ffffff';

            slices.push(`<div class="hcmStepSlice" style="background: ${stepHex}; color: ${sliceTextCol};" onclick="copyStepHex('${stepHex}')" title="Click to copy ${stepHex}">${stepHex}</div>`);
        }
        stepsStrip.innerHTML = slices.join('');
    }

    window.copyStepHex = function(hex) {
        navigator.clipboard.writeText(hex).then(() => {
            alert(`Copied HEX: ${hex}`);
        });
    };

    window.copyCardVal = function(el) {
        const valEl = el.querySelector('.hcmOutputVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    heroBanner.addEventListener('click', function() {
        navigator.clipboard.writeText(heroHex.textContent).then(() => {
            const orig = heroHex.textContent;
            heroHex.textContent = 'COPIED!';
            setTimeout(() => { heroHex.textContent = orig; }, 1000);
        });
    });

    picker1.addEventListener('input', function() { input1.value = this.value.toUpperCase(); mix(); });
    input1.addEventListener('input', function() { if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { picker1.value = this.value; mix(); } });
    ratio1.addEventListener('input', mix);

    picker2.addEventListener('input', function() { input2.value = this.value.toUpperCase(); mix(); });
    input2.addEventListener('input', function() { if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { picker2.value = this.value; mix(); } });
    ratio2.addEventListener('input', mix);

    mix();

    const btnSubmit = document.getElementById('btnSubmitTool_dcc64648');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            hexToRgb();
        });
    }
    const btnReset = document.getElementById('btnResetTool_dcc64648');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            hexToRgb();
        });
    }
});
</script>
@endsection

@extends('layouts.app', ['title' => 'RGB Color Mixer - Additive Light Simulation & Optical Venn Diagram', 'platforms' => $platforms])

@section('content')
<style>
    .rcmWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rcmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rcmBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(16, 185, 129, 0.15) 50%, rgba(59, 130, 246, 0.15) 100%);
        color: #ef4444;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rcmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rcmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rcmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Workspace 2-Column Grid */
    .rcmWorkspace {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
        margin-bottom: 28px;
    }
    @media (max-width: 840px) {
        .rcmWorkspace { grid-template-columns: 1fr; }
    }

    /* Venn Stage Column */
    .rcmVennStage {
        background: #0f172a;
        border-radius: 18px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 4px 20px rgba(0,0,0,0.5);
    }
    .rcmStageTitle {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.05em;
        margin-bottom: 16px;
    }
    .rcmSpotlightContainer {
        position: relative;
        width: 240px;
        height: 240px;
        margin-bottom: 16px;
    }
    .rcmSpotlight {
        position: absolute;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        mix-blend-mode: screen;
        transition: background 0.15s, opacity 0.15s;
        filter: blur(2px);
    }
    #rcmSpotRed {
        top: 10px;
        left: 50px;
    }
    #rcmSpotGreen {
        bottom: 20px;
        left: 10px;
    }
    #rcmSpotBlue {
        bottom: 20px;
        right: 10px;
    }

    /* Mixed Hero Output */
    .rcmMixedHero {
        width: 100%;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
        font-weight: 900;
        font-family: monospace;
        font-size: 18px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.2);
        transition: background-color 0.15s;
    }

    /* Sliders Form Column */
    .rcmSliderCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
        margin-bottom: 16px;
    }
    .rcmSliderHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .rcmSliderTitle {
        font-size: 13px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .rcmSliderControl {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .rcmRange {
        flex: 1;
        cursor: pointer;
    }
    .rcmNumInput {
        width: 64px;
        padding: 6px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        text-align: center;
        outline: none;
    }

    /* Multi-Format Output Cards */
    .rcmSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .rcmOutputsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 14px;
        margin-bottom: 28px;
    }
    .rcmOutputCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.15s;
    }
    .rcmOutputCard:hover {
        border-color: #ef4444;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .rcmOutputVal {
        font-size: 15px;
        font-weight: 900;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .rcmOutputLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Preset Secondary / Tertiary Combos */
    .rcmPresetsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 10px;
    }
    .rcmPresetPill {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px;
        background: #ffffff;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .rcmPresetPill:hover {
        border-color: #0f172a;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .rcmPresetDot {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        margin: 0 auto 6px;
        border: 1px solid rgba(0,0,0,0.1);
    }
    .rcmPresetName {
        font-size: 11.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .rcmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .rcmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="rcmWrap">
    <div class="rcmHeader">
        <div class="rcmBadge"><i class="fas fa-lightbulb"></i> Additive Light Physics Simulation</div>
        <h1 class="rcmTitle">RGB Color Mixer</h1>
        <p class="rcmSub">Simulate optical additive color mixing with overlapping Red, Green, and Blue light beams and real-time multi-color coordinate translation.</p>
    </div>

    <div class="rcmCard">
        <div class="rcmWorkspace">
            <!-- Left Column: Venn Spotlight Simulation Stage -->
            <div class="rcmVennStage">
                <div class="rcmStageTitle">Optical Additive Projection</div>
                <div class="rcmSpotlightContainer">
                    <div class="rcmSpotlight" id="rcmSpotRed" style="background: rgb(255, 0, 0);"></div>
                    <div class="rcmSpotlight" id="rcmSpotGreen" style="background: rgb(0, 255, 0);"></div>
                    <div class="rcmSpotlight" id="rcmSpotBlue" style="background: rgb(0, 0, 255);"></div>
                </div>
                <div class="rcmMixedHero" id="rcmMixedHero" style="background: rgb(255, 255, 255); color: #0f172a;">
                    rgb(255, 255, 255)
                </div>
            </div>

            <!-- Right Column: Channel Sliders -->
            <div>
                <!-- Red Channel -->
                <div class="rcmSliderCard">
                    <div class="rcmSliderHeader">
                        <span class="rcmSliderTitle" style="color: #ef4444;"><i class="fas fa-sun"></i> Red Light Beam</span>
                        <span id="rcmValR" style="font-weight: 800; font-family: monospace;">255</span>
                    </div>
                    <div class="rcmSliderControl">
                        <input type="range" id="rcmR" class="rcmRange" min="0" max="255" value="255" style="accent-color: #ef4444;">
                        <input type="number" id="rcmNumR" class="rcmNumInput" min="0" max="255" value="255">
                    </div>
                </div>

                <!-- Green Channel -->
                <div class="rcmSliderCard">
                    <div class="rcmSliderHeader">
                        <span class="rcmSliderTitle" style="color: #10b981;"><i class="fas fa-sun"></i> Green Light Beam</span>
                        <span id="rcmValG" style="font-weight: 800; font-family: monospace;">255</span>
                    </div>
                    <div class="rcmSliderControl">
                        <input type="range" id="rcmG" class="rcmRange" min="0" max="255" value="255" style="accent-color: #10b981;">
                        <input type="number" id="rcmNumG" class="rcmNumInput" min="0" max="255" value="255">
                    </div>
                </div>

                <!-- Blue Channel -->
                <div class="rcmSliderCard">
                    <div class="rcmSliderHeader">
                        <span class="rcmSliderTitle" style="color: #3b82f6;"><i class="fas fa-sun"></i> Blue Light Beam</span>
                        <span id="rcmValB" style="font-weight: 800; font-family: monospace;">255</span>
                    </div>
                    <div class="rcmSliderControl">
                        <input type="range" id="rcmB" class="rcmRange" min="0" max="255" value="255" style="accent-color: #3b82f6;">
                        <input type="number" id="rcmNumB" class="rcmNumInput" min="0" max="255" value="255">
                    </div>
                </div>

                <!-- Quick Presets Bar -->
                <div style="display: flex; gap: 8px; margin-top: 14px;">
                    <button type="button" class="btn btn-sm btn-light" onclick="setMix(255,255,255)" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">White Light</button>
                    <button type="button" class="btn btn-sm btn-light" onclick="setMix(0,0,0)" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">Black (Off)</button>
                    <button type="button" class="btn btn-sm btn-light" id="rcmRandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px; margin-left: auto;">Randomize</button>
                </div>
            </div>
        </div>

        <!-- Multi-Format Outputs -->
        <div class="rcmSectionTitle">Mixed Color Outputs (Click to Copy)</div>
        <div class="rcmOutputsGrid">
            <div class="rcmOutputCard" onclick="copyVal(this)">
                <div class="rcmOutputVal" id="outHex">#FFFFFF</div>
                <div class="rcmOutputLabel">HEX Code</div>
            </div>
            <div class="rcmOutputCard" onclick="copyVal(this)">
                <div class="rcmOutputVal" id="outRgb">rgb(255, 255, 255)</div>
                <div class="rcmOutputLabel">RGB Value</div>
            </div>
            <div class="rcmOutputCard" onclick="copyVal(this)">
                <div class="rcmOutputVal" id="outHsl">hsl(0°, 0%, 100%)</div>
                <div class="rcmOutputLabel">HSL Vector</div>
            </div>
            <div class="rcmOutputCard" onclick="copyVal(this)">
                <div class="rcmOutputVal" id="outCmyk">cmyk(0%, 0%, 0%, 0%)</div>
                <div class="rcmOutputLabel">CMYK Equivalent</div>
            </div>
        </div>

        <!-- Additive Secondary & Tertiary Presets -->
        <div class="rcmSectionTitle">Additive Primaries & Secondaries</div>
        <div class="rcmPresetsGrid">
            <div class="rcmPresetPill" onclick="setMix(255,255,0)">
                <div class="rcmPresetDot" style="background: #FFFF00;"></div>
                <div class="rcmPresetName">Yellow (R+G)</div>
            </div>
            <div class="rcmPresetPill" onclick="setMix(0,255,255)">
                <div class="rcmPresetDot" style="background: #00FFFF;"></div>
                <div class="rcmPresetName">Cyan (G+B)</div>
            </div>
            <div class="rcmPresetPill" onclick="setMix(255,0,255)">
                <div class="rcmPresetDot" style="background: #FF00FF;"></div>
                <div class="rcmPresetName">Magenta (R+B)</div>
            </div>
            <div class="rcmPresetPill" onclick="setMix(255,128,0)">
                <div class="rcmPresetDot" style="background: #FF8000;"></div>
                <div class="rcmPresetName">Orange</div>
            </div>
            <div class="rcmPresetPill" onclick="setMix(128,0,255)">
                <div class="rcmPresetDot" style="background: #8000FF;"></div>
                <div class="rcmPresetName">Violet</div>
            </div>
            <div class="rcmPresetPill" onclick="setMix(255,255,255)">
                <div class="rcmPresetDot" style="background: #FFFFFF;"></div>
                <div class="rcmPresetName">Pure White (All)</div>
            </div>
        </div>

        <div class="rcmGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ef4444;"></i> The Physics of Additive RGB Mixing</h4>
            <ul class="rcmGuideList">
                <li><strong>Additive Light:</strong> In digital displays (monitors, televisions, smartphones), mixing wavelengths of light adds luminance. Combining Red + Green yields <strong>Yellow</strong>, Green + Blue yields <strong>Cyan</strong>, and Red + Blue yields <strong>Magenta</strong>. Full power across all three creates <strong>White Light</strong>.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const r = document.getElementById('rcmR'), numR = document.getElementById('rcmNumR');
    const g = document.getElementById('rcmG'), numG = document.getElementById('rcmNumG');
    const b = document.getElementById('rcmB'), numB = document.getElementById('rcmNumB');

    const valR = document.getElementById('rcmValR');
    const valG = document.getElementById('rcmValG');
    const valB = document.getElementById('rcmValB');

    const spotRed = document.getElementById('rcmSpotRed');
    const spotGreen = document.getElementById('rcmSpotGreen');
    const spotBlue = document.getElementById('rcmSpotBlue');
    const mixedHero = document.getElementById('rcmMixedHero');

    const outHex = document.getElementById('outHex');
    const outRgb = document.getElementById('outRgb');
    const outHsl = document.getElementById('outHsl');
    const outCmyk = document.getElementById('outCmyk');
    const randomBtn = document.getElementById('rcmRandomBtn');

    function sync(slider, num) {
        slider.addEventListener('input', () => { num.value = slider.value; update(); });
        num.addEventListener('input', () => { slider.value = num.value; update(); });
    }

    sync(r, numR); sync(g, numG); sync(b, numB);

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

    function rgbToCmyk(r, g, b) {
        if (r === 0 && g === 0 && b === 0) return { c: 0, m: 0, y: 0, k: 100 };
        const c = 1 - (r / 255);
        const m = 1 - (g / 255);
        const y = 1 - (b / 255);
        const k = Math.min(c, Math.min(m, y));
        return {
            c: Math.round(((c - k) / (1 - k)) * 100),
            m: Math.round(((m - k) / (1 - k)) * 100),
            y: Math.round(((y - k) / (1 - k)) * 100),
            k: Math.round(k * 100)
        };
    }

    function update() {
        const red = parseInt(r.value);
        const grn = parseInt(g.value);
        const blu = parseInt(b.value);

        valR.textContent = red;
        valG.textContent = grn;
        valB.textContent = blu;

        // Spotlights colors
        spotRed.style.background = `rgb(${red}, 0, 0)`;
        spotGreen.style.background = `rgb(0, ${grn}, 0)`;
        spotBlue.style.background = `rgb(0, 0, ${blu})`;

        const hex = rgbToHex(red, grn, blu);
        const hsl = rgbToHsl(red, grn, blu);
        const cmyk = rgbToCmyk(red, grn, blu);

        const yiq = ((red * 299) + (grn * 587) + (blu * 114)) / 1000;
        const textCol = yiq >= 128 ? '#0f172a' : '#ffffff';

        mixedHero.style.backgroundColor = hex;
        mixedHero.style.color = textCol;
        mixedHero.textContent = `rgb(${red}, ${grn}, ${blu})`;

        outHex.textContent = hex;
        outRgb.textContent = `rgb(${red}, ${grn}, ${blu})`;
        outHsl.textContent = `hsl(${hsl.h}°, ${hsl.s}%, ${hsl.l}%)`;
        outCmyk.textContent = `cmyk(${cmyk.c}%, ${cmyk.m}%, ${cmyk.y}%, ${cmyk.k}%)`;
    }

    window.setMix = function(red, grn, blu) {
        r.value = numR.value = red;
        g.value = numG.value = grn;
        b.value = numB.value = blu;
        update();
    };

    window.copyVal = function(el) {
        const valEl = el.querySelector('.rcmOutputVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    randomBtn.addEventListener('click', function() {
        r.value = numR.value = Math.floor(Math.random() * 256);
        g.value = numG.value = Math.floor(Math.random() * 256);
        b.value = numB.value = Math.floor(Math.random() * 256);
        update();
    });

    update();
});
</script>
@endsection

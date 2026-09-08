@extends('layouts.app', ['title' => 'HSL to CMYK Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .htcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .htcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .htcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .htcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .htcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .htcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .htcGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .htcGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .htcPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .htcPreviewBox {
        height: 180px;
        border-radius: 12px;
        background: #0284C7;
        border: 1px solid rgba(0,0,0,0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 800;
        font-size: 26px;
        box-shadow: inset 0 2px 8px rgba(0,0,0,0.06);
        transition: background 0.15s;
    }

    /* Right Channels Controls */
    .htcChannels {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 20px;
    }
    .htcChannelRow {
        display: grid;
        grid-template-columns: 110px 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .htcChannelLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .htcRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .htcRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        background: #ffffff;
        border: 2px solid #0f172a;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #htcRngH {
        background: linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%);
    }
    #htcRngS, #htcRngL {
        background: #e2e8f0;
    }

    .htcNumInput {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        text-align: center;
        outline: none;
    }
    .htcNumInput:focus { border-color: #0284c7; }

    /* CMYK Inks Grid */
    .htcInksGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    @media (max-width: 500px) {
        .htcInksGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .htcInkCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 8px;
        text-align: center;
    }
    .htcInkKey {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .htcInkVal {
        font-size: 24px;
        font-weight: 800;
        line-height: 1;
    }

    /* Total Ink Coverage Meter */
    .htcTicMeter {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 20px;
    }
    .htcTicHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
    }
    .htcTicBarBg {
        height: 8px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }
    .htcTicBarFill {
        height: 100%;
        width: 30%;
        background: #10b981;
        transition: width 0.2s, background 0.2s;
    }

    /* Outputs */
    .htcOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .htcOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .htcOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .htcOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .htcCopyBtn {
        height: 40px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: all 0.15s;
    }
    .htcCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .htcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .htcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="htcWrap">
    <div class="htcHeader">
        <div class="htcBadge"><i class="fas fa-print"></i> Color Space Conversion</div>
        <h1 class="htcTitle">HSL to CMYK Converter</h1>
        <p class="htcSub">Convert Hue (0–360°), Saturation (0–100%), and Lightness (0–100%) coordinates into 4-color process printing ink formulations (CMYK).</p>
    </div>

    <div class="htcCard">
        <div class="htcGrid">
            <!-- Left Preview Area -->
            <div class="htcPreviewArea">
                <div class="htcPreviewBox" id="htcPreviewBox">
                    <span id="htcPreviewHsl">hsl(201, 96%, 39%)</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="htcPreviewCmyk">
                    cmyk(99%, 34%, 0%, 22%)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="htcChannels">
                    <div class="htcChannelRow">
                        <span class="htcChannelLabel">HUE (0-360°)</span>
                        <input type="range" id="htcRngH" class="htcRange" min="0" max="360" value="201">
                        <input type="number" id="htcNumH" class="htcNumInput" min="0" max="360" value="201">
                    </div>

                    <div class="htcChannelRow">
                        <span class="htcChannelLabel">SATURATION (%)</span>
                        <input type="range" id="htcRngS" class="htcRange" min="0" max="100" value="96">
                        <input type="number" id="htcNumS" class="htcNumInput" min="0" max="100" value="96">
                    </div>

                    <div class="htcChannelRow">
                        <span class="htcChannelLabel">LIGHTNESS (%)</span>
                        <input type="range" id="htcRngL" class="htcRange" min="0" max="100" value="39">
                        <input type="number" id="htcNumL" class="htcNumInput" min="0" max="100" value="39">
                    </div>
                </div>

                <!-- CMYK Inks Grid -->
                <div class="htcInksGrid">
                    <div class="htcInkCard">
                        <div class="htcInkKey" style="color: #0891b2;">CYAN (C)</div>
                        <div class="htcInkVal" style="color: #0891b2;" id="htcValC">99%</div>
                    </div>
                    <div class="htcInkCard">
                        <div class="htcInkKey" style="color: #db2777;">MAGENTA (M)</div>
                        <div class="htcInkVal" style="color: #db2777;" id="htcValM">34%</div>
                    </div>
                    <div class="htcInkCard">
                        <div class="htcInkKey" style="color: #ca8a04;">YELLOW (Y)</div>
                        <div class="htcInkVal" style="color: #ca8a04;" id="htcValY">0%</div>
                    </div>
                    <div class="htcInkCard">
                        <div class="htcInkKey" style="color: #0f172a;">BLACK (K)</div>
                        <div class="htcInkVal" style="color: #0f172a;" id="htcValK">22%</div>
                    </div>
                </div>

                <!-- Total Ink Coverage Meter -->
                <div class="htcTicMeter">
                    <div class="htcTicHeader">
                        <span>Total Ink Coverage (TIC/TAC):</span>
                        <span id="htcTicPercent" style="color: #10b981;">155% (Safe)</span>
                    </div>
                    <div class="htcTicBarBg">
                        <div class="htcTicBarFill" id="htcTicFill" style="width: 38.75%;"></div>
                    </div>
                </div>

                <div class="htcOutputs">
                    <div class="htcOutputRow">
                        <span class="htcOutputLabel">CMYK CODE</span>
                        <input type="text" id="outCmyk" class="htcOutputVal" value="cmyk(99%, 34%, 0%, 22%)" readonly>
                        <button type="button" class="htcCopyBtn" onclick="copyField('outCmyk', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="htcOutputRow">
                        <span class="htcOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="htcOutputVal" value="#0284C7" readonly>
                        <button type="button" class="htcCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="htcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0284c7;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> HSL to CMYK Conversion Bridge</h4>
            <ul class="htcGuideList">
                <li><strong>Conversion Path:</strong> HSL coordinates are first converted into standard normalized RGB color values, and then separated into subtractive Cyan, Magenta, Yellow, and Black process ink percentages.</li>
                <li><strong>Print Verification:</strong> Inspect the Total Ink Coverage (TIC) meter to ensure your digital color palette complies with printing standards (< 300%).</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const rngH = document.getElementById('htcRngH');
    const rngS = document.getElementById('htcRngS');
    const rngL = document.getElementById('htcRngL');

    const numH = document.getElementById('htcNumH');
    const numS = document.getElementById('htcNumS');
    const numL = document.getElementById('htcNumL');

    const valC = document.getElementById('htcValC');
    const valM = document.getElementById('htcValM');
    const valY = document.getElementById('htcValY');
    const valK = document.getElementById('htcValK');

    const ticPercent = document.getElementById('htcTicPercent');
    const ticFill = document.getElementById('htcTicFill');

    const previewBox = document.getElementById('htcPreviewBox');
    const previewHsl = document.getElementById('htcPreviewHsl');
    const previewCmyk = document.getElementById('htcPreviewCmyk');

    const outCmyk = document.getElementById('outCmyk');
    const outHex = document.getElementById('outHex');

    function hslToRgb(h, s, l) {
        h /= 360;
        s /= 100;
        l /= 100;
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

        return {
            r: Math.round(r * 255),
            g: Math.round(g * 255),
            b: Math.round(b * 255)
        };
    }

    function rgbToCmyk(r, g, b) {
        if (r === 0 && g === 0 && b === 0) return { c: 0, m: 0, y: 0, k: 100 };
        const rP = r / 255, gP = g / 255, bP = b / 255;
        const k = 1 - Math.max(rP, gP, bP);
        const c = (1 - rP - k) / (1 - k);
        const m = (1 - gP - k) / (1 - k);
        const y = (1 - bP - k) / (1 - k);
        return {
            c: Math.round(c * 100),
            m: Math.round(m * 100),
            y: Math.round(y * 100),
            k: Math.round(k * 100)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function update() {
        const h = parseInt(rngH.value);
        const s = parseInt(rngS.value);
        const l = parseInt(rngL.value);

        numH.value = h;
        numS.value = s;
        numL.value = l;

        const rgb = hslToRgb(h, s, l);
        const cmyk = rgbToCmyk(rgb.r, rgb.g, rgb.b);
        const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
        const hslStr = `hsl(${h}, ${s}%, ${l}%)`;
        const cmykStr = `cmyk(${cmyk.c}%, ${cmyk.m}%, ${cmyk.y}%, ${cmyk.k}%)`;

        valC.textContent = `${cmyk.c}%`;
        valM.textContent = `${cmyk.m}%`;
        valY.textContent = `${cmyk.y}%`;
        valK.textContent = `${cmyk.k}%`;

        const totalTic = cmyk.c + cmyk.m + cmyk.y + cmyk.k;
        const isSafe = totalTic <= 300;
        ticPercent.textContent = `${totalTic}% (${isSafe ? 'Safe' : 'High / Warning'})`;
        ticPercent.style.color = isSafe ? '#10b981' : '#ef4444';
        ticFill.style.width = `${Math.min(100, (totalTic / 400) * 100)}%`;
        ticFill.style.background = isSafe ? '#10b981' : '#ef4444';

        previewBox.style.background = hslStr;
        previewHsl.textContent = hslStr;
        previewCmyk.textContent = cmykStr;

        outCmyk.value = cmykStr;
        outHex.value = hex;

        // Dynamic slider tracks
        rngS.style.background = `linear-gradient(to right, hsl(${h}, 0%, ${l}%), hsl(${h}, 100%, ${l}%))`;
        rngL.style.background = `linear-gradient(to right, hsl(${h}, ${s}%, 0%), hsl(${h}, ${s}%, 50%), hsl(${h}, ${s}%, 100%))`;

        // Contrast
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        previewBox.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';
    }

    function syncInput(num, rng, max) {
        num.addEventListener('input', function() {
            let val = parseInt(num.value);
            if (isNaN(val)) val = 0;
            val = Math.max(0, Math.min(max, val));
            rng.value = val;
            update();
        });
    }

    syncInput(numH, rngH, 360);
    syncInput(numS, rngS, 100);
    syncInput(numL, rngL, 100);

    [rngH, rngS, rngL].forEach(s => s.addEventListener('input', update));

    window.copyField = function(id, btn) {
        const el = document.getElementById(id);
        navigator.clipboard.writeText(el.value).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i>';
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#fff';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#fff';
                btn.style.borderColor = '#cbd5e1';
                btn.style.color = '#334155';
            }, 1500);
        });
    };

    update();
});
</script>

@endsection

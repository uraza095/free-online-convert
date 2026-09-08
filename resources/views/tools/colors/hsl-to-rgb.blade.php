@extends('layouts.app', ['title' => 'HSL to RGB Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .htrWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .htrHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .htrBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(249, 115, 22, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .htrTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .htrSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .htrCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .htrGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .htrGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .htrPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .htrPreviewBox {
        height: 180px;
        border-radius: 12px;
        background: #F97316;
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
    .htrChannels {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 20px;
    }
    .htrChannelRow {
        display: grid;
        grid-template-columns: 110px 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .htrChannelLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .htrRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .htrRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        background: #ffffff;
        border: 2px solid #0f172a;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #htrRngH {
        background: linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%);
    }
    #htrRngS, #htrRngL {
        background: #e2e8f0;
    }

    .htrNumInput {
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
    .htrNumInput:focus { border-color: #ea580c; }

    /* Channels Summary Grid */
    .htrChannelsSummary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    .htrSummaryCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
    }
    .htrSummaryKey {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        margin-bottom: 4px;
    }
    .htrSummaryVal {
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
    }

    /* Outputs */
    .htrOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .htrOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .htrOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .htrOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .htrCopyBtn {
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
    .htrCopyBtn:hover {
        background: #ea580c;
        border-color: #ea580c;
        color: #fff;
    }

    .htrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .htrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="htrWrap">
    <div class="htrHeader">
        <div class="htrBadge"><i class="fas fa-arrows-rotate"></i> HSL to RGB Engine</div>
        <h1 class="htrTitle">HSL to RGB Converter</h1>
        <p class="htrSub">Convert cylindrical Hue, Saturation, and Lightness values into standard Red, Green, Blue integer components (0–255).</p>
    </div>

    <div class="htrCard">
        <div class="htrGrid">
            <!-- Left Preview Area -->
            <div class="htrPreviewArea">
                <div class="htrPreviewBox" id="htrPreviewBox">
                    <span id="htrPreviewRgb">rgb(249, 115, 22)</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="htrPreviewHsl">
                    hsl(25, 95%, 53%)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="htrChannels">
                    <div class="htrChannelRow">
                        <span class="htrChannelLabel">HUE (0-360°)</span>
                        <input type="range" id="htrRngH" class="htrRange" min="0" max="360" value="25">
                        <input type="number" id="htrNumH" class="htrNumInput" min="0" max="360" value="25">
                    </div>

                    <div class="htrChannelRow">
                        <span class="htrChannelLabel">SATURATION (%)</span>
                        <input type="range" id="htrRngS" class="htrRange" min="0" max="100" value="95">
                        <input type="number" id="htrNumS" class="htrNumInput" min="0" max="100" value="95">
                    </div>

                    <div class="htrChannelRow">
                        <span class="htrChannelLabel">LIGHTNESS (%)</span>
                        <input type="range" id="htrRngL" class="htrRange" min="0" max="100" value="53">
                        <input type="number" id="htrNumL" class="htrNumInput" min="0" max="100" value="53">
                    </div>
                </div>

                <div class="htrChannelsSummary">
                    <div class="htrSummaryCard">
                        <div class="htrSummaryKey" style="color:#ef4444;">RED (R)</div>
                        <div class="htrSummaryVal" style="color:#ef4444;" id="htrValR">249</div>
                    </div>
                    <div class="htrSummaryCard">
                        <div class="htrSummaryKey" style="color:#10b981;">GREEN (G)</div>
                        <div class="htrSummaryVal" style="color:#10b981;" id="htrValG">115</div>
                    </div>
                    <div class="htrSummaryCard">
                        <div class="htrSummaryKey" style="color:#3b82f6;">BLUE (B)</div>
                        <div class="htrSummaryVal" style="color:#3b82f6;" id="htrValB">22</div>
                    </div>
                </div>

                <div class="htrOutputs">
                    <div class="htrOutputRow">
                        <span class="htrOutputLabel">CSS RGB</span>
                        <input type="text" id="outRgb" class="htrOutputVal" value="rgb(249, 115, 22)" readonly>
                        <button type="button" class="htrCopyBtn" onclick="copyField('outRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="htrOutputRow">
                        <span class="htrOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="htrOutputVal" value="#F97316" readonly>
                        <button type="button" class="htrCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="htrOutputRow">
                        <span class="htrOutputLabel">CSS CODE</span>
                        <input type="text" id="outCss" class="htrOutputVal" value="color: rgb(249, 115, 22);" readonly>
                        <button type="button" class="htrCopyBtn" onclick="copyField('outCss', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="htrGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ea580c;"></i> Why Convert HSL to RGB?</h4>
            <ul class="htrGuideList">
                <li><strong>Canvas & Graphic Frameworks:</strong> HTML5 `<canvas>`, WebGL, and image processing libraries (e.g. OpenCV, Pillow) operate with discrete Red, Green, and Blue pixel arrays.</li>
                <li><strong>Hardware Calibration:</strong> Direct RGB channels map 1-to-1 with sub-pixel emitter elements on LED and OLED displays.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const rngH = document.getElementById('htrRngH');
    const rngS = document.getElementById('htrRngS');
    const rngL = document.getElementById('htrRngL');

    const numH = document.getElementById('htrNumH');
    const numS = document.getElementById('htrNumS');
    const numL = document.getElementById('htrNumL');

    const valR = document.getElementById('htrValR');
    const valG = document.getElementById('htrValG');
    const valB = document.getElementById('htrValB');

    const previewBox = document.getElementById('htrPreviewBox');
    const previewRgb = document.getElementById('htrPreviewRgb');
    const previewHsl = document.getElementById('htrPreviewHsl');

    const outRgb = document.getElementById('outRgb');
    const outHex = document.getElementById('outHex');
    const outCss = document.getElementById('outCss');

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
        const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
        const hslStr = `hsl(${h}, ${s}%, ${l}%)`;
        const rgbStr = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;

        valR.textContent = rgb.r;
        valG.textContent = rgb.g;
        valB.textContent = rgb.b;

        previewBox.style.background = rgbStr;
        previewRgb.textContent = rgbStr;
        previewHsl.textContent = hslStr;

        outRgb.value = rgbStr;
        outHex.value = hex;
        outCss.value = `color: ${rgbStr};`;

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

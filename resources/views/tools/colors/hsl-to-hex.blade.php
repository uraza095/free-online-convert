@extends('layouts.app', ['title' => 'HSL to HEX Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .hthWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hthHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hthBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hthTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hthSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hthCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .hthGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .hthGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .hthPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .hthPreviewBox {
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
    .hthChannels {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 20px;
    }
    .hthChannelRow {
        display: grid;
        grid-template-columns: 110px 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .hthChannelLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .hthRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .hthRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        background: #ffffff;
        border: 2px solid #0f172a;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #hthRngH {
        background: linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%);
    }
    #hthRngS, #hthRngL {
        background: #e2e8f0;
    }

    .hthNumInput {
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
    .hthNumInput:focus { border-color: #0284c7; }

    /* Outputs */
    .hthOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .hthOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .hthOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .hthOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .hthCopyBtn {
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
    .hthCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .hthGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hthGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .hthGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hthWrap">
    <div class="hthHeader">
        <div class="hthBadge"><i class="fas fa-arrow-right-arrow-left"></i> Color Space Conversion</div>
        <h1 class="hthTitle">HSL to HEX Converter</h1>
        <p class="hthSub">Convert Hue (0–360°), Saturation (0–100%), and Lightness (0–100%) parameters into web-standard 6-digit Hexadecimal color codes (#RRGGBB).</p>
    </div>

    <div class="hthCard">
        <div class="hthGrid">
            <!-- Left Preview Area -->
            <div class="hthPreviewArea">
                <div class="hthPreviewBox" id="hthPreviewBox">
                    <span id="hthPreviewHex">#0284C7</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="hthPreviewHsl">
                    hsl(201, 96%, 39%)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="hthChannels">
                    <div class="hthChannelRow">
                        <span class="hthChannelLabel">HUE (0-360°)</span>
                        <input type="range" id="hthRngH" class="hthRange" min="0" max="360" value="201">
                        <input type="number" id="hthNumH" class="hthNumInput" min="0" max="360" value="201">
                    </div>

                    <div class="hthChannelRow">
                        <span class="hthChannelLabel">SATURATION (%)</span>
                        <input type="range" id="hthRngS" class="hthRange" min="0" max="100" value="96">
                        <input type="number" id="hthNumS" class="hthNumInput" min="0" max="100" value="96">
                    </div>

                    <div class="hthChannelRow">
                        <span class="hthChannelLabel">LIGHTNESS (%)</span>
                        <input type="range" id="hthRngL" class="hthRange" min="0" max="100" value="39">
                        <input type="number" id="hthNumL" class="hthNumInput" min="0" max="100" value="39">
                    </div>
                </div>

                <div class="hthOutputs">
                    <div class="hthOutputRow">
                        <span class="hthOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="hthOutputVal" value="#0284C7" readonly>
                        <button type="button" class="hthCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hthOutputRow">
                        <span class="hthOutputLabel">RGB CODE</span>
                        <input type="text" id="outRgb" class="hthOutputVal" value="rgb(2, 132, 199)" readonly>
                        <button type="button" class="hthCopyBtn" onclick="copyField('outRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hthOutputRow">
                        <span class="hthOutputLabel">CSS CODE</span>
                        <input type="text" id="outCss" class="hthOutputVal" value="background-color: #0284C7;" readonly>
                        <button type="button" class="hthCopyBtn" onclick="copyField('outCss', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="hthGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> HSL to HEX Conversion Algorithm</h4>
            <ul class="hthGuideList">
                <li><strong>Chroma Calculation:</strong> Calculate chroma \(C = (1 - |2L - 1|) \times S\) where \(L\) and \(S\) are expressed as decimals from 0 to 1.</li>
                <li><strong>RGB Intermediate Values:</strong> Convert cylindrical angle coordinates into Red, Green, and Blue intensities (0–255), then convert to 2-digit Hex pairs.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const rngH = document.getElementById('hthRngH');
    const rngS = document.getElementById('hthRngS');
    const rngL = document.getElementById('hthRngL');

    const numH = document.getElementById('hthNumH');
    const numS = document.getElementById('hthNumS');
    const numL = document.getElementById('hthNumL');

    const previewBox = document.getElementById('hthPreviewBox');
    const previewHex = document.getElementById('hthPreviewHex');
    const previewHsl = document.getElementById('hthPreviewHsl');

    const outHex = document.getElementById('outHex');
    const outRgb = document.getElementById('outRgb');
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

        previewBox.style.background = hslStr;
        previewHex.textContent = hex;
        previewHsl.textContent = hslStr;

        outHex.value = hex;
        outRgb.value = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
        outCss.value = `background-color: ${hex};`;

        // Dynamic slider tracks for Saturation & Lightness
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

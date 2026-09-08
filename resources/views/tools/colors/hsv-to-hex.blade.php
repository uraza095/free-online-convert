@extends('layouts.app', ['title' => 'HSV to HEX Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .hvhWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hvhHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hvhBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hvhTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hvhSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hvhCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .hvhGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .hvhGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .hvhPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .hvhPreviewBox {
        height: 180px;
        border-radius: 12px;
        background: #EC4899;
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
    .hvhChannels {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 20px;
    }
    .hvhChannelRow {
        display: grid;
        grid-template-columns: 110px 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .hvhChannelLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .hvhRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .hvhRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        background: #ffffff;
        border: 2px solid #0f172a;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #hvhRngH {
        background: linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%);
    }
    #hvhRngS, #hvhRngV {
        background: #e2e8f0;
    }

    .hvhNumInput {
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
    .hvhNumInput:focus { border-color: #db2777; }

    /* Outputs */
    .hvhOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .hvhOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .hvhOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .hvhOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .hvhCopyBtn {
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
    .hvhCopyBtn:hover {
        background: #db2777;
        border-color: #db2777;
        color: #fff;
    }

    .hvhGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hvhGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hvhWrap">
    <div class="hvhHeader">
        <div class="hvhBadge"><i class="fas fa-arrows-rotate"></i> HSV / HSB Color Space</div>
        <h1 class="hvhTitle">HSV to HEX Converter</h1>
        <p class="hvhSub">Convert Hue (0–360°), Saturation (0–100%), and Value / Brightness (0–100%) parameters into digital Hexadecimal codes (#RRGGBB).</p>
    </div>

    <div class="hvhCard">
        <div class="hvhGrid">
            <!-- Left Preview Area -->
            <div class="hvhPreviewArea">
                <div class="hvhPreviewBox" id="hvhPreviewBox">
                    <span id="hvhPreviewHex">#EC4899</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="hvhPreviewHsv">
                    hsv(330, 70%, 93%)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="hvhChannels">
                    <div class="hvhChannelRow">
                        <span class="hvhChannelLabel">HUE (0-360°)</span>
                        <input type="range" id="hvhRngH" class="hvhRange" min="0" max="360" value="330">
                        <input type="number" id="hvhNumH" class="hvhNumInput" min="0" max="360" value="330">
                    </div>

                    <div class="hvhChannelRow">
                        <span class="hvhChannelLabel">SATURATION (%)</span>
                        <input type="range" id="hvhRngS" class="hvhRange" min="0" max="100" value="70">
                        <input type="number" id="hvhNumS" class="hvhNumInput" min="0" max="100" value="70">
                    </div>

                    <div class="hvhChannelRow">
                        <span class="hvhChannelLabel">VALUE / BRIGHT</span>
                        <input type="range" id="hvhRngV" class="hvhRange" min="0" max="100" value="93">
                        <input type="number" id="hvhNumV" class="hvhNumInput" min="0" max="100" value="93">
                    </div>
                </div>

                <div class="hvhOutputs">
                    <div class="hvhOutputRow">
                        <span class="hvhOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="hvhOutputVal" value="#EC4899" readonly>
                        <button type="button" class="hvhCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hvhOutputRow">
                        <span class="hvhOutputLabel">RGB CODE</span>
                        <input type="text" id="outRgb" class="hvhOutputVal" value="rgb(236, 72, 153)" readonly>
                        <button type="button" class="hvhCopyBtn" onclick="copyField('outRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hvhOutputRow">
                        <span class="hvhOutputLabel">CSS CODE</span>
                        <input type="text" id="outCss" class="hvhOutputVal" value="background-color: #EC4899;" readonly>
                        <button type="button" class="hvhCopyBtn" onclick="copyField('outCss', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="hvhGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #db2777;"></i> HSV (HSB) vs HSL Differences</h4>
            <ul class="hvhGuideList">
                <li><strong>Value vs Lightness:</strong> In HSV/HSB, maximum Value (100%) produces pure bright colors at 100% saturation, whereas in HSL, 100% Lightness is always pure white.</li>
                <li><strong>Graphic Design Software:</strong> Adobe Photoshop, Illustrator, and Figma use HSB/HSV color pickers natively for intuitive tint/shade manipulation.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const rngH = document.getElementById('hvhRngH');
    const rngS = document.getElementById('hvhRngS');
    const rngV = document.getElementById('hvhRngV');

    const numH = document.getElementById('hvhNumH');
    const numS = document.getElementById('hvhNumS');
    const numV = document.getElementById('hvhNumV');

    const previewBox = document.getElementById('hvhPreviewBox');
    const previewHex = document.getElementById('hvhPreviewHex');
    const previewHsv = document.getElementById('hvhPreviewHsv');

    const outHex = document.getElementById('outHex');
    const outRgb = document.getElementById('outRgb');
    const outCss = document.getElementById('outCss');

    function hsvToRgb(h, s, v) {
        h /= 360;
        s /= 100;
        v /= 100;

        let r, g, b;
        const i = Math.floor(h * 6);
        const f = h * 6 - i;
        const p = v * (1 - s);
        const q = v * (1 - f * s);
        const t = v * (1 - (1 - f) * s);

        switch (i % 6) {
            case 0: r = v; g = t; b = p; break;
            case 1: r = q; g = v; b = p; break;
            case 2: r = p; g = v; b = t; break;
            case 3: r = p; g = q; b = v; break;
            case 4: r = t; g = p; b = v; break;
            case 5: r = v; g = p; b = q; break;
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
        const v = parseInt(rngV.value);

        numH.value = h;
        numS.value = s;
        numV.value = v;

        const rgb = hsvToRgb(h, s, v);
        const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
        const hsvStr = `hsv(${h}, ${s}%, ${v}%)`;

        previewBox.style.background = hex;
        previewHex.textContent = hex;
        previewHsv.textContent = hsvStr;

        outHex.value = hex;
        outRgb.value = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
        outCss.value = `background-color: ${hex};`;

        // Dynamic slider tracks for Saturation & Value
        rngS.style.background = `linear-gradient(to right, #ffffff, hsl(${h}, 100%, 50%))`;
        rngV.style.background = `linear-gradient(to right, #000000, hsl(${h}, ${s}%, 50%))`;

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
    syncInput(numV, rngV, 100);

    [rngH, rngS, rngV].forEach(s => s.addEventListener('input', update));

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

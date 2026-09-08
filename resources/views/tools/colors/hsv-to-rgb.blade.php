@extends('layouts.app', ['title' => 'HSV to RGB Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .hvrWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hvrHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hvrBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        color: #8b5cf6;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hvrTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hvrSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hvrCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .hvrGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .hvrGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .hvrPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .hvrPreviewBox {
        height: 180px;
        border-radius: 12px;
        background: #8B5CF6;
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
    .hvrChannels {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 20px;
    }
    .hvrChannelRow {
        display: grid;
        grid-template-columns: 110px 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .hvrChannelLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .hvrRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .hvrRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        background: #ffffff;
        border: 2px solid #0f172a;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #hvrRngH {
        background: linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%);
    }
    #hvrRngS, #hvrRngV {
        background: #e2e8f0;
    }

    .hvrNumInput {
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
    .hvrNumInput:focus { border-color: #8b5cf6; }

    /* RGB Summary Cards */
    .hvrRgbSummary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    .hvrSummaryCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
    }
    .hvrSummaryKey {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        margin-bottom: 4px;
    }
    .hvrSummaryVal {
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
    }

    /* Outputs */
    .hvrOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .hvrOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .hvrOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .hvrOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .hvrCopyBtn {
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
    .hvrCopyBtn:hover {
        background: #8b5cf6;
        border-color: #8b5cf6;
        color: #fff;
    }

    .hvrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hvrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hvrWrap">
    <div class="hvrHeader">
        <div class="hvrBadge"><i class="fas fa-arrows-rotate"></i> HSV to RGB Engine</div>
        <h1 class="hvrTitle">HSV to RGB Converter</h1>
        <p class="hvrSub">Convert cylindrical Hue (0–360°), Saturation (0–100%), and Value / Brightness (0–100%) coordinates into discrete Red, Green, Blue channel intensities (0–255).</p>
    </div>

    <div class="hvrCard">
        <div class="hvrGrid">
            <!-- Left Preview Area -->
            <div class="hvrPreviewArea">
                <div class="hvrPreviewBox" id="hvrPreviewBox">
                    <span id="hvrPreviewRgb">rgb(139, 92, 246)</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="hvrPreviewHsv">
                    hsv(258, 63%, 96%)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="hvrChannels">
                    <div class="hvrChannelRow">
                        <span class="hvrChannelLabel">HUE (0-360°)</span>
                        <input type="range" id="hvrRngH" class="hvrRange" min="0" max="360" value="258">
                        <input type="number" id="hvrNumH" class="hvrNumInput" min="0" max="360" value="258">
                    </div>

                    <div class="hvrChannelRow">
                        <span class="hvrChannelLabel">SATURATION (%)</span>
                        <input type="range" id="hvrRngS" class="hvrRange" min="0" max="100" value="63">
                        <input type="number" id="hvrNumS" class="hvrNumInput" min="0" max="100" value="63">
                    </div>

                    <div class="hvrChannelRow">
                        <span class="hvrChannelLabel">VALUE / BRIGHT</span>
                        <input type="range" id="hvrRngV" class="hvrRange" min="0" max="100" value="96">
                        <input type="number" id="hvrNumV" class="hvrNumInput" min="0" max="100" value="96">
                    </div>
                </div>

                <!-- RGB Summary Cards -->
                <div class="hvrRgbSummary">
                    <div class="hvrSummaryCard">
                        <div class="hvrSummaryKey" style="color:#ef4444;">RED (R)</div>
                        <div class="hvrSummaryVal" style="color:#ef4444;" id="hvrValR">139</div>
                    </div>
                    <div class="hvrSummaryCard">
                        <div class="hvrSummaryKey" style="color:#10b981;">GREEN (G)</div>
                        <div class="hvrSummaryVal" style="color:#10b981;" id="hvrValG">92</div>
                    </div>
                    <div class="hvrSummaryCard">
                        <div class="hvrSummaryKey" style="color:#3b82f6;">BLUE (B)</div>
                        <div class="hvrSummaryVal" style="color:#3b82f6;" id="hvrValB">246</div>
                    </div>
                </div>

                <div class="hvrOutputs">
                    <div class="hvrOutputRow">
                        <span class="hvrOutputLabel">CSS RGB</span>
                        <input type="text" id="outRgb" class="hvrOutputVal" value="rgb(139, 92, 246)" readonly>
                        <button type="button" class="hvrCopyBtn" onclick="copyField('outRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hvrOutputRow">
                        <span class="hvrOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="hvrOutputVal" value="#8B5CF6" readonly>
                        <button type="button" class="hvrCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hvrOutputRow">
                        <span class="hvrOutputLabel">CSS CODE</span>
                        <input type="text" id="outCss" class="hvrOutputVal" value="background-color: #8B5CF6;" readonly>
                        <button type="button" class="hvrCopyBtn" onclick="copyField('outCss', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="hvrGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #8b5cf6;"></i> Converting HSV/HSB to RGB Channels</h4>
            <ul class="hvrGuideList">
                <li><strong>Sector Algorithm:</strong> The 360-degree color wheel is divided into 6 distinct 60-degree sectors to determine primary and secondary channel coefficients based on Saturation and Value factors.</li>
                <li><strong>UI Framework Compatibility:</strong> HSV/HSB models are widely used across Flutter, Android Color, Unity shaders, and graphics pipelines to programmatically manipulate color intensity.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const rngH = document.getElementById('hvrRngH');
    const rngS = document.getElementById('hvrRngS');
    const rngV = document.getElementById('hvrRngV');

    const numH = document.getElementById('hvrNumH');
    const numS = document.getElementById('hvrNumS');
    const numV = document.getElementById('hvrNumV');

    const valR = document.getElementById('hvrValR');
    const valG = document.getElementById('hvrValG');
    const valB = document.getElementById('hvrValB');

    const previewBox = document.getElementById('hvrPreviewBox');
    const previewRgb = document.getElementById('hvrPreviewRgb');
    const previewHsv = document.getElementById('hvrPreviewHsv');

    const outRgb = document.getElementById('outRgb');
    const outHex = document.getElementById('outHex');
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
        const rgbStr = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
        const hsvStr = `hsv(${h}, ${s}%, ${v}%)`;

        valR.textContent = rgb.r;
        valG.textContent = rgb.g;
        valB.textContent = rgb.b;

        previewBox.style.background = rgbStr;
        previewRgb.textContent = rgbStr;
        previewHsv.textContent = hsvStr;

        outRgb.value = rgbStr;
        outHex.value = hex;
        outCss.value = `background-color: ${hex};`;

        // Dynamic slider tracks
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

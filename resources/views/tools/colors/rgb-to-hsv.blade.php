@extends('layouts.app', ['title' => 'RGB to HSV Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .rthWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rthHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rthBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);
        color: #ef4444;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rthTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rthSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rthCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .rthGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .rthGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .rthPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .rthPreviewBox {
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
    .rthChannels {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 20px;
    }
    .rthChannelRow {
        display: grid;
        grid-template-columns: 75px 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .rthChannelLabel {
        font-size: 12.5px;
        font-weight: 800;
    }
    .rthRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        background: #e2e8f0;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .rthRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #rthRngR::-webkit-slider-thumb { background: #ef4444; }
    #rthRngG::-webkit-slider-thumb { background: #10b981; }
    #rthRngB::-webkit-slider-thumb { background: #3b82f6; }

    .rthNumInput {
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
    .rthNumInput:focus { border-color: #ec4899; }

    /* HSV Metric Cards */
    .rthHsvGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    .rthHsvCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .rthHsvKey {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #64748b;
        margin-bottom: 4px;
    }
    .rthHsvVal {
        font-size: 26px;
        font-weight: 800;
        color: #db2777;
        line-height: 1;
    }

    /* Outputs */
    .rthOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .rthOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .rthOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .rthOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .rthCopyBtn {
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
    .rthCopyBtn:hover {
        background: #db2777;
        border-color: #db2777;
        color: #fff;
    }

    .rthGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .rthGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="rthWrap">
    <div class="rthHeader">
        <div class="rthBadge"><i class="fas fa-arrows-rotate"></i> Screen to HSV Transformation</div>
        <h1 class="rthTitle">RGB to HSV Converter</h1>
        <p class="rthSub">Convert Red, Green, Blue monitor intensities (0–255) into Hue (0–360°), Saturation (0–100%), and Value / Brightness (0–100%).</p>
    </div>

    <div class="rthCard">
        <div class="rthGrid">
            <!-- Left Preview Area -->
            <div class="rthPreviewArea">
                <div class="rthPreviewBox" id="rthPreviewBox">
                    <span id="rthPreviewRgb">rgb(236, 72, 153)</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="rthPreviewHsv">
                    hsv(330, 70%, 93%)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="rthChannels">
                    <div class="rthChannelRow">
                        <span class="rthChannelLabel" style="color:#ef4444;">RED (R)</span>
                        <input type="range" id="rthRngR" class="rthRange" min="0" max="255" value="236">
                        <input type="number" id="rthNumR" class="rthNumInput" min="0" max="255" value="236">
                    </div>

                    <div class="rthChannelRow">
                        <span class="rthChannelLabel" style="color:#10b981;">GREEN (G)</span>
                        <input type="range" id="rthRngG" class="rthRange" min="0" max="255" value="72">
                        <input type="number" id="rthNumG" class="rthNumInput" min="0" max="255" value="72">
                    </div>

                    <div class="rthChannelRow">
                        <span class="rthChannelLabel" style="color:#3b82f6;">BLUE (B)</span>
                        <input type="range" id="rthRngB" class="rthRange" min="0" max="255" value="153">
                        <input type="number" id="rthNumB" class="rthNumInput" min="0" max="255" value="153">
                    </div>
                </div>

                <!-- HSV Breakdown Cards -->
                <div class="rthHsvGrid">
                    <div class="rthHsvCard">
                        <div class="rthHsvKey">HUE (H)</div>
                        <div class="rthHsvVal" id="rthValH">330°</div>
                    </div>
                    <div class="rthHsvCard">
                        <div class="rthHsvKey">SATURATION (S)</div>
                        <div class="rthHsvVal" id="rthValS">70%</div>
                    </div>
                    <div class="rthHsvCard">
                        <div class="rthHsvKey">VALUE / BRIGHT (V)</div>
                        <div class="rthHsvVal" id="rthValV">93%</div>
                    </div>
                </div>

                <div class="rthOutputs">
                    <div class="rthOutputRow">
                        <span class="rthOutputLabel">HSV CODE</span>
                        <input type="text" id="outHsv" class="rthOutputVal" value="hsv(330, 70%, 93%)" readonly>
                        <button type="button" class="rthCopyBtn" onclick="copyField('outHsv', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="rthOutputRow">
                        <span class="rthOutputLabel">HSB CODE</span>
                        <input type="text" id="outHsb" class="rthOutputVal" value="hsb(330, 70%, 93%)" readonly>
                        <button type="button" class="rthCopyBtn" onclick="copyField('outHsb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="rthOutputRow">
                        <span class="rthOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="rthOutputVal" value="#EC4899" readonly>
                        <button type="button" class="rthCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="rthGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #db2777;"></i> RGB to HSV Conversion Math</h4>
            <ul class="rthGuideList">
                <li><strong>Value (Brightness):</strong> \(V = \max(R', G', B')\) where \(R', G', B'\) are normalized from 0 to 1.</li>
                <li><strong>Saturation:</strong> \(S = \frac{\max - \min}{\max}\) (or 0 if \(\max = 0\)).</li>
                <li><strong>Hue:</strong> Calculated from the dominant RGB channel angle across the 360-degree color wheel.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const rngR = document.getElementById('rthRngR');
    const rngG = document.getElementById('rthRngG');
    const rngB = document.getElementById('rthRngB');

    const numR = document.getElementById('rthNumR');
    const numG = document.getElementById('rthNumG');
    const numB = document.getElementById('rthNumB');

    const valH = document.getElementById('rthValH');
    const valS = document.getElementById('rthValS');
    const valV = document.getElementById('rthValV');

    const previewBox = document.getElementById('rthPreviewBox');
    const previewRgb = document.getElementById('rthPreviewRgb');
    const previewHsv = document.getElementById('rthPreviewHsv');

    const outHsv = document.getElementById('outHsv');
    const outHsb = document.getElementById('outHsb');
    const outHex = document.getElementById('outHex');

    function rgbToHsv(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, v = max;
        const d = max - min;
        s = max === 0 ? 0 : d / max;
        if (max === min) {
            h = 0;
        } else {
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return {
            h: Math.round(h * 360),
            s: Math.round(s * 100),
            v: Math.round(v * 100)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function update() {
        const r = parseInt(rngR.value);
        const g = parseInt(rngG.value);
        const b = parseInt(rngB.value);

        numR.value = r;
        numG.value = g;
        numB.value = b;

        const hsv = rgbToHsv(r, g, b);
        const hex = rgbToHex(r, g, b);
        const rgbStr = `rgb(${r}, ${g}, ${b})`;
        const hsvStr = `hsv(${hsv.h}, ${hsv.s}%, ${hsv.v}%)`;
        const hsbStr = `hsb(${hsv.h}, ${hsv.s}%, ${hsv.v}%)`;

        valH.textContent = `${hsv.h}°`;
        valS.textContent = `${hsv.s}%`;
        valV.textContent = `${hsv.v}%`;

        previewBox.style.background = rgbStr;
        previewRgb.textContent = rgbStr;
        previewHsv.textContent = hsvStr;

        outHsv.value = hsvStr;
        outHsb.value = hsbStr;
        outHex.value = hex;

        // Contrast
        const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
        previewBox.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';
    }

    function syncInput(num, rng) {
        num.addEventListener('input', function() {
            let val = parseInt(num.value);
            if (isNaN(val)) val = 0;
            val = Math.max(0, Math.min(255, val));
            rng.value = val;
            update();
        });
    }

    syncInput(numR, rngR);
    syncInput(numG, rngG);
    syncInput(numB, rngB);

    [rngR, rngG, rngB].forEach(s => s.addEventListener('input', update));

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

@extends('layouts.app', ['title' => 'RGB to HSL Converter - Free Online Color Code Tool', 'platforms' => $platforms])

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
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%);
        color: #2563eb;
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
        background: #10B981;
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
    .rthNumInput:focus { border-color: #2563eb; }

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
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .rthGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hthGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="rthWrap">
    <div class="rthHeader">
        <div class="rthBadge"><i class="fas fa-arrows-rotate"></i> RGB to HSL Converter</div>
        <h1 class="rthTitle">RGB to HSL Converter</h1>
        <p class="rthSub">Convert Red, Green, Blue monitor intensities (0–255) into Hue angle (0–360°), Saturation percentage, and Lightness percentage.</p>
    </div>

    <div class="rthCard">
        <div class="rthGrid">
            <!-- Left Preview Area -->
            <div class="rthPreviewArea">
                <div class="rthPreviewBox" id="rthPreviewBox">
                    <span id="rthPreviewHsl">hsl(160, 84%, 39%)</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="rthPreviewRgb">
                    rgb(16, 185, 129)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="rthChannels">
                    <div class="rthChannelRow">
                        <span class="rthChannelLabel" style="color:#ef4444;">RED (R)</span>
                        <input type="range" id="rthRngR" class="rthRange" min="0" max="255" value="16">
                        <input type="number" id="rthNumR" class="rthNumInput" min="0" max="255" value="16">
                    </div>

                    <div class="rthChannelRow">
                        <span class="rthChannelLabel" style="color:#10b981;">GREEN (G)</span>
                        <input type="range" id="rthRngG" class="rthRange" min="0" max="255" value="185">
                        <input type="number" id="rthNumG" class="rthNumInput" min="0" max="255" value="185">
                    </div>

                    <div class="rthChannelRow">
                        <span class="rthChannelLabel" style="color:#3b82f6;">BLUE (B)</span>
                        <input type="range" id="rthRngB" class="rthRange" min="0" max="255" value="129">
                        <input type="number" id="rthNumB" class="rthNumInput" min="0" max="255" value="129">
                    </div>
                </div>

                <div class="rthOutputs">
                    <div class="rthOutputRow">
                        <span class="rthOutputLabel">CSS HSL</span>
                        <input type="text" id="outHsl" class="rthOutputVal" value="hsl(160, 84%, 39%)" readonly>
                        <button type="button" class="rthCopyBtn" onclick="copyField('outHsl', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="rthOutputRow">
                        <span class="rthOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="rthOutputVal" value="#10B981" readonly>
                        <button type="button" class="rthCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="rthOutputRow">
                        <span class="rthOutputLabel">CSS CODE</span>
                        <input type="text" id="outCss" class="rthOutputVal" value="color: hsl(160, 84%, 39%);" readonly>
                        <button type="button" class="rthCopyBtn" onclick="copyField('outCss', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="rthGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #2563eb;"></i> Understanding HSL Values</h4>
            <ul class="hthGuideList">
                <li><strong>Hue (0-360°):</strong> The base color angle on the color wheel (0° = Red, 120° = Green, 240° = Blue).</li>
                <li><strong>Saturation (0-100%):</strong> Color intensity (0% = Grayscale, 100% = Pure vivid pigment).</li>
                <li><strong>Lightness (0-100%):</strong> Luminance level (0% = Pure Black, 50% = Normal, 100% = Pure White).</li>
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

    const previewBox = document.getElementById('rthPreviewBox');
    const previewHsl = document.getElementById('rthPreviewHsl');
    const previewRgb = document.getElementById('rthPreviewRgb');

    const outHsl = document.getElementById('outHsl');
    const outHex = document.getElementById('outHex');
    const outCss = document.getElementById('outCss');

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

        const hsl = rgbToHsl(r, g, b);
        const hex = rgbToHex(r, g, b);
        const hslStr = `hsl(${hsl.h}, ${hsl.s}%, ${hsl.l}%)`;
        const rgbStr = `rgb(${r}, ${g}, ${b})`;

        previewBox.style.background = rgbStr;
        previewHsl.textContent = hslStr;
        previewRgb.textContent = rgbStr;

        outHsl.value = hslStr;
        outHex.value = hex;
        outCss.value = `color: ${hslStr};`;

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

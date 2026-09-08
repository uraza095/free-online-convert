@extends('layouts.app', ['title' => 'CMYK to HEX Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .cthWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cthHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cthBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
        color: #0891b2;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cthTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cthSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cthCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .cthGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .cthGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .cthPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .cthPreviewBox {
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
    .cthChannels {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 20px;
    }
    .cthChannelRow {
        display: grid;
        grid-template-columns: 110px 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .cthChannelLabel {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }
    .cthRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        background: #e2e8f0;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .cthRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #cthRngC::-webkit-slider-thumb { background: #06b6d4; }
    #cthRngM::-webkit-slider-thumb { background: #ec4899; }
    #cthRngY::-webkit-slider-thumb { background: #eab308; }
    #cthRngK::-webkit-slider-thumb { background: #0f172a; }

    .cthNumInput {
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
    .cthNumInput:focus { border-color: #0891b2; }

    /* Total Ink Coverage Meter */
    .cthTicMeter {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 20px;
    }
    .cthTicHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
    }
    .cthTicBarBg {
        height: 8px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }
    .cthTicBarFill {
        height: 100%;
        width: 30%;
        background: #10b981;
        transition: width 0.2s, background 0.2s;
    }

    /* Outputs */
    .cthOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .cthOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .cthOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .cthOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .cthCopyBtn {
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
    .cthCopyBtn:hover {
        background: #0891b2;
        border-color: #0891b2;
        color: #fff;
    }

    .cthGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cthGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cthWrap">
    <div class="cthHeader">
        <div class="cthBadge"><i class="fas fa-arrows-rotate"></i> Print to Digital Transformer</div>
        <h1 class="cthTitle">CMYK to HEX Converter</h1>
        <p class="cthSub">Convert 4-color process ink percentages (Cyan, Magenta, Yellow, Key/Black) into digital 6-digit HTML & CSS Hexadecimal codes.</p>
    </div>

    <div class="cthCard">
        <div class="cthGrid">
            <!-- Left Preview Area -->
            <div class="cthPreviewArea">
                <div class="cthPreviewBox" id="cthPreviewBox">
                    <span id="cthPreviewHex">#0284C7</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="cthPreviewCmyk">
                    cmyk(99%, 34%, 0%, 22%)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="cthChannels">
                    <div class="cthChannelRow">
                        <span class="cthChannelLabel" style="color: #0891b2;">CYAN (C %)</span>
                        <input type="range" id="cthRngC" class="cthRange" min="0" max="100" value="99">
                        <input type="number" id="cthNumC" class="cthNumInput" min="0" max="100" value="99">
                    </div>

                    <div class="cthChannelRow">
                        <span class="cthChannelLabel" style="color: #db2777;">MAGENTA (M %)</span>
                        <input type="range" id="cthRngM" class="cthRange" min="0" max="100" value="34">
                        <input type="number" id="cthNumM" class="cthNumInput" min="0" max="100" value="34">
                    </div>

                    <div class="cthChannelRow">
                        <span class="cthChannelLabel" style="color: #ca8a04;">YELLOW (Y %)</span>
                        <input type="range" id="cthRngY" class="cthRange" min="0" max="100" value="0">
                        <input type="number" id="cthNumY" class="cthNumInput" min="0" max="100" value="0">
                    </div>

                    <div class="cthChannelRow">
                        <span class="cthChannelLabel" style="color: #0f172a;">BLACK (K %)</span>
                        <input type="range" id="cthRngK" class="cthRange" min="0" max="100" value="22">
                        <input type="number" id="cthNumK" class="cthNumInput" min="0" max="100" value="22">
                    </div>
                </div>

                <!-- Total Ink Coverage Meter -->
                <div class="cthTicMeter">
                    <div class="cthTicHeader">
                        <span>Total Ink Coverage (TIC/TAC):</span>
                        <span id="cthTicPercent" style="color: #10b981;">155% (Safe)</span>
                    </div>
                    <div class="cthTicBarBg">
                        <div class="cthTicBarFill" id="cthTicFill" style="width: 38.75%;"></div>
                    </div>
                </div>

                <div class="cthOutputs">
                    <div class="cthOutputRow">
                        <span class="cthOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="cthOutputVal" value="#0284C7" readonly>
                        <button type="button" class="cthCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="cthOutputRow">
                        <span class="cthOutputLabel">RGB CODE</span>
                        <input type="text" id="outRgb" class="cthOutputVal" value="rgb(2, 132, 199)" readonly>
                        <button type="button" class="cthCopyBtn" onclick="copyField('outRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="cthOutputRow">
                        <span class="cthOutputLabel">CSS CODE</span>
                        <input type="text" id="outCss" class="cthOutputVal" value="background-color: #0284C7;" readonly>
                        <button type="button" class="cthCopyBtn" onclick="copyField('outCss', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="cthGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0891b2;"></i> CMYK to Screen Color Conversion</h4>
            <ul class="cthGuideList">
                <li><strong>Math Formulation:</strong> Red is calculated as \(255 \times (1 - C) \times (1 - K)\), Green as \(255 \times (1 - M) \times (1 - K)\), and Blue as \(255 \times (1 - Y) \times (1 - K)\).</li>
                <li><strong>Gamut Variance:</strong> Subtractive print inks have a narrower gamut than illuminated RGB monitors. This tool provides accurate standard sRGB approximations for digital display.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const rngC = document.getElementById('cthRngC');
    const rngM = document.getElementById('cthRngM');
    const rngY = document.getElementById('cthRngY');
    const rngK = document.getElementById('cthRngK');

    const numC = document.getElementById('cthNumC');
    const numM = document.getElementById('cthNumM');
    const numY = document.getElementById('cthNumY');
    const numK = document.getElementById('cthNumK');

    const previewBox = document.getElementById('cthPreviewBox');
    const previewHex = document.getElementById('cthPreviewHex');
    const previewCmyk = document.getElementById('cthPreviewCmyk');

    const ticPercent = document.getElementById('cthTicPercent');
    const ticFill = document.getElementById('cthTicFill');

    const outHex = document.getElementById('outHex');
    const outRgb = document.getElementById('outRgb');
    const outCss = document.getElementById('outCss');

    function cmykToRgb(c, m, y, k) {
        c /= 100;
        m /= 100;
        y /= 100;
        k /= 100;

        const r = Math.round(255 * (1 - c) * (1 - k));
        const g = Math.round(255 * (1 - m) * (1 - k));
        const b = Math.round(255 * (1 - y) * (1 - k));

        return { r, g, b };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function update() {
        const c = parseInt(rngC.value);
        const m = parseInt(rngM.value);
        const y = parseInt(rngY.value);
        const k = parseInt(rngK.value);

        numC.value = c;
        numM.value = m;
        numY.value = y;
        numK.value = k;

        const rgb = cmykToRgb(c, m, y, k);
        const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
        const cmykStr = `cmyk(${c}%, ${m}%, ${y}%, ${k}%)`;

        const totalTic = c + m + y + k;
        const isSafe = totalTic <= 300;
        ticPercent.textContent = `${totalTic}% (${isSafe ? 'Safe' : 'High / Warning'})`;
        ticPercent.style.color = isSafe ? '#10b981' : '#ef4444';
        ticFill.style.width = `${Math.min(100, (totalTic / 400) * 100)}%`;
        ticFill.style.background = isSafe ? '#10b981' : '#ef4444';

        previewBox.style.background = hex;
        previewHex.textContent = hex;
        previewCmyk.textContent = cmykStr;

        outHex.value = hex;
        outRgb.value = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
        outCss.value = `background-color: ${hex};`;

        // Contrast
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        previewBox.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';
    }

    function syncInput(num, rng) {
        num.addEventListener('input', function() {
            let val = parseInt(num.value);
            if (isNaN(val)) val = 0;
            val = Math.max(0, Math.min(100, val));
            rng.value = val;
            update();
        });
    }

    syncInput(numC, rngC);
    syncInput(numM, rngM);
    syncInput(numY, rngY);
    syncInput(numK, rngK);

    [rngC, rngM, rngY, rngK].forEach(s => s.addEventListener('input', update));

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

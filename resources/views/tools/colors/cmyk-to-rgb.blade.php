@extends('layouts.app', ['title' => 'CMYK to RGB Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .ctrWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ctrHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ctrBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        color: #0891b2;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ctrTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ctrSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ctrCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ctrGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .ctrGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .ctrPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .ctrPreviewBox {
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
    .ctrChannels {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 20px;
    }
    .ctrChannelRow {
        display: grid;
        grid-template-columns: 110px 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .ctrChannelLabel {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }
    .ctrRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        background: #e2e8f0;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .ctrRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #ctrRngC::-webkit-slider-thumb { background: #06b6d4; }
    #ctrRngM::-webkit-slider-thumb { background: #ec4899; }
    #ctrRngY::-webkit-slider-thumb { background: #eab308; }
    #ctrRngK::-webkit-slider-thumb { background: #0f172a; }

    .ctrNumInput {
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
    .ctrNumInput:focus { border-color: #0891b2; }

    /* Total Ink Coverage Meter */
    .ctrTicMeter {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 20px;
    }
    .ctrTicHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
    }
    .ctrTicBarBg {
        height: 8px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }
    .ctrTicBarFill {
        height: 100%;
        width: 30%;
        background: #10b981;
        transition: width 0.2s, background 0.2s;
    }

    /* RGB Summary Cards */
    .ctrRgbSummary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    .ctrSummaryCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
    }
    .ctrSummaryKey {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        margin-bottom: 4px;
    }
    .ctrSummaryVal {
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
    }

    /* Outputs */
    .ctrOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .ctrOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .ctrOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .ctrOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .ctrCopyBtn {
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
    .ctrCopyBtn:hover {
        background: #0891b2;
        border-color: #0891b2;
        color: #fff;
    }

    .ctrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ctrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ctrWrap">
    <div class="ctrHeader">
        <div class="ctrBadge"><i class="fas fa-arrows-rotate"></i> CMYK to Screen Engine</div>
        <h1 class="ctrTitle">CMYK to RGB Converter</h1>
        <p class="ctrSub">Convert 4-color process print ink percentages (Cyan, Magenta, Yellow, Key/Black) into Red, Green, Blue monitor intensities (0–255).</p>
    </div>

    <div class="ctrCard">
        <div class="ctrGrid">
            <!-- Left Preview Area -->
            <div class="ctrPreviewArea">
                <div class="ctrPreviewBox" id="ctrPreviewBox">
                    <span id="ctrPreviewRgb">rgb(2, 132, 199)</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="ctrPreviewCmyk">
                    cmyk(99%, 34%, 0%, 22%)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="ctrChannels">
                    <div class="ctrChannelRow">
                        <span class="ctrChannelLabel" style="color: #0891b2;">CYAN (C %)</span>
                        <input type="range" id="ctrRngC" class="ctrRange" min="0" max="100" value="99">
                        <input type="number" id="ctrNumC" class="ctrNumInput" min="0" max="100" value="99">
                    </div>

                    <div class="ctrChannelRow">
                        <span class="ctrChannelLabel" style="color: #db2777;">MAGENTA (M %)</span>
                        <input type="range" id="ctrRngM" class="ctrRange" min="0" max="100" value="34">
                        <input type="number" id="ctrNumM" class="ctrNumInput" min="0" max="100" value="34">
                    </div>

                    <div class="ctrChannelRow">
                        <span class="ctrChannelLabel" style="color: #ca8a04;">YELLOW (Y %)</span>
                        <input type="range" id="ctrRngY" class="ctrRange" min="0" max="100" value="0">
                        <input type="number" id="ctrNumY" class="ctrNumInput" min="0" max="100" value="0">
                    </div>

                    <div class="ctrChannelRow">
                        <span class="ctrChannelLabel" style="color: #0f172a;">BLACK (K %)</span>
                        <input type="range" id="ctrRngK" class="ctrRange" min="0" max="100" value="22">
                        <input type="number" id="ctrNumK" class="ctrNumInput" min="0" max="100" value="22">
                    </div>
                </div>

                <!-- Total Ink Coverage Meter -->
                <div class="ctrTicMeter">
                    <div class="ctrTicHeader">
                        <span>Total Ink Coverage (TIC/TAC):</span>
                        <span id="ctrTicPercent" style="color: #10b981;">155% (Safe)</span>
                    </div>
                    <div class="ctrTicBarBg">
                        <div class="ctrTicBarFill" id="ctrTicFill" style="width: 38.75%;"></div>
                    </div>
                </div>

                <!-- RGB Summary Cards -->
                <div class="ctrRgbSummary">
                    <div class="ctrSummaryCard">
                        <div class="ctrSummaryKey" style="color:#ef4444;">RED (R)</div>
                        <div class="ctrSummaryVal" style="color:#ef4444;" id="ctrValR">2</div>
                    </div>
                    <div class="ctrSummaryCard">
                        <div class="ctrSummaryKey" style="color:#10b981;">GREEN (G)</div>
                        <div class="ctrSummaryVal" style="color:#10b981;" id="ctrValG">132</div>
                    </div>
                    <div class="ctrSummaryCard">
                        <div class="ctrSummaryKey" style="color:#3b82f6;">BLUE (B)</div>
                        <div class="ctrSummaryVal" style="color:#3b82f6;" id="ctrValB">199</div>
                    </div>
                </div>

                <div class="ctrOutputs">
                    <div class="ctrOutputRow">
                        <span class="ctrOutputLabel">CSS RGB</span>
                        <input type="text" id="outRgb" class="ctrOutputVal" value="rgb(2, 132, 199)" readonly>
                        <button type="button" class="ctrCopyBtn" onclick="copyField('outRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="ctrOutputRow">
                        <span class="ctrOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="ctrOutputVal" value="#0284C7" readonly>
                        <button type="button" class="ctrCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="ctrGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0891b2;"><i class="fas fa-lightbulb" style="color: #0891b2;"></i> Subtractive to Additive Formula</h4>
            <ul class="ctrGuideList">
                <li><strong>Algorithm:</strong> \(R = 255 \times (1 - C) \times (1 - K)\), \(G = 255 \times (1 - M) \times (1 - K)\), and \(B = 255 \times (1 - Y) \times (1 - K)\) where channel values are decimals between 0 and 1.</li>
                <li><strong>Print Emulation:</strong> This formula precisely simulates how light bounces off four-color printed substrates into an illuminated screen space.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const rngC = document.getElementById('ctrRngC');
    const rngM = document.getElementById('ctrRngM');
    const rngY = document.getElementById('ctrRngY');
    const rngK = document.getElementById('ctrRngK');

    const numC = document.getElementById('ctrNumC');
    const numM = document.getElementById('ctrNumM');
    const numY = document.getElementById('ctrNumY');
    const numK = document.getElementById('ctrNumK');

    const valR = document.getElementById('ctrValR');
    const valG = document.getElementById('ctrValG');
    const valB = document.getElementById('ctrValB');

    const previewBox = document.getElementById('ctrPreviewBox');
    const previewRgb = document.getElementById('ctrPreviewRgb');
    const previewCmyk = document.getElementById('ctrPreviewCmyk');

    const ticPercent = document.getElementById('ctrTicPercent');
    const ticFill = document.getElementById('ctrTicFill');

    const outRgb = document.getElementById('outRgb');
    const outHex = document.getElementById('outHex');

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
        const rgbStr = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;

        valR.textContent = rgb.r;
        valG.textContent = rgb.g;
        valB.textContent = rgb.b;

        const totalTic = c + m + y + k;
        const isSafe = totalTic <= 300;
        ticPercent.textContent = `${totalTic}% (${isSafe ? 'Safe' : 'High / Warning'})`;
        ticPercent.style.color = isSafe ? '#10b981' : '#ef4444';
        ticFill.style.width = `${Math.min(100, (totalTic / 400) * 100)}%`;
        ticFill.style.background = isSafe ? '#10b981' : '#ef4444';

        previewBox.style.background = rgbStr;
        previewRgb.textContent = rgbStr;
        previewCmyk.textContent = cmykStr;

        outRgb.value = rgbStr;
        outHex.value = hex;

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

@extends('layouts.app', ['title' => 'RGB to CMYK Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .rtcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rtcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rtcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(6, 182, 212, 0.1) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rtcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rtcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rtcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .rtcGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .rtcGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .rtcPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .rtcPreviewBox {
        height: 180px;
        border-radius: 12px;
        background: #2563EB;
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
    .rtcChannels {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 20px;
    }
    .rtcChannelRow {
        display: grid;
        grid-template-columns: 75px 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .rtcChannelLabel {
        font-size: 12.5px;
        font-weight: 800;
    }
    .rtcRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        background: #e2e8f0;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .rtcRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #rtcRngR::-webkit-slider-thumb { background: #ef4444; }
    #rtcRngG::-webkit-slider-thumb { background: #10b981; }
    #rtcRngB::-webkit-slider-thumb { background: #3b82f6; }

    .rtcNumInput {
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
    .rtcNumInput:focus { border-color: #2563eb; }

    /* CMYK Ink Breakdown Cards */
    .rtcInksGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    @media (max-width: 500px) {
        .rtcInksGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .rtcInkCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 8px;
        text-align: center;
    }
    .rtcInkKey {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .rtcInkVal {
        font-size: 24px;
        font-weight: 800;
        line-height: 1;
    }

    /* Total Ink Coverage Meter */
    .rtcTicMeter {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 20px;
    }
    .rtcTicHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
    }
    .rtcTicBarBg {
        height: 8px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }
    .rtcTicBarFill {
        height: 100%;
        width: 30%;
        background: #10b981;
        transition: width 0.2s, background 0.2s;
    }

    /* Outputs */
    .rtcOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .rtcOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .rtcOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .rtcOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .rtcCopyBtn {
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
    .rtcCopyBtn:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .rtcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .rtcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="rtcWrap">
    <div class="rtcHeader">
        <div class="rtcBadge"><i class="fas fa-print"></i> RGB to Print Formulation</div>
        <h1 class="rtcTitle">RGB to CMYK Converter</h1>
        <p class="rtcSub">Convert digital Red, Green, Blue screen color values (0–255) into commercial 4-color process printing ink percentages (Cyan, Magenta, Yellow, Black).</p>
    </div>

    <div class="rtcCard">
        <div class="rtcGrid">
            <!-- Left Preview Area -->
            <div class="rtcPreviewArea">
                <div class="rtcPreviewBox" id="rtcPreviewBox">
                    <span id="rtcPreviewRgb">rgb(37, 99, 235)</span>
                </div>

                <div style="text-align: center; font-size: 13px; font-weight: 700; color: #64748b;" id="rtcPreviewCmyk">
                    cmyk(84%, 58%, 0%, 8%)
                </div>
            </div>

            <!-- Right Controls Area -->
            <div>
                <div class="rtcChannels">
                    <div class="rtcChannelRow">
                        <span class="rtcChannelLabel" style="color:#ef4444;">RED (R)</span>
                        <input type="range" id="rtcRngR" class="rtcRange" min="0" max="255" value="37">
                        <input type="number" id="rtcNumR" class="rtcNumInput" min="0" max="255" value="37">
                    </div>

                    <div class="rtcChannelRow">
                        <span class="rtcChannelLabel" style="color:#10b981;">GREEN (G)</span>
                        <input type="range" id="rtcRngG" class="rtcRange" min="0" max="255" value="99">
                        <input type="number" id="rtcNumG" class="rtcNumInput" min="0" max="255" value="99">
                    </div>

                    <div class="rtcChannelRow">
                        <span class="rtcChannelLabel" style="color:#3b82f6;">BLUE (B)</span>
                        <input type="range" id="rtcRngB" class="rtcRange" min="0" max="255" value="235">
                        <input type="number" id="rtcNumB" class="rtcNumInput" min="0" max="255" value="235">
                    </div>
                </div>

                <!-- CMYK Inks Grid -->
                <div class="rtcInksGrid">
                    <div class="rtcInkCard">
                        <div class="rtcInkKey" style="color: #0891b2;">CYAN (C)</div>
                        <div class="rtcInkVal" style="color: #0891b2;" id="rtcValC">84%</div>
                    </div>
                    <div class="rtcInkCard">
                        <div class="rtcInkKey" style="color: #db2777;">MAGENTA (M)</div>
                        <div class="rtcInkVal" style="color: #db2777;" id="rtcValM">58%</div>
                    </div>
                    <div class="rtcInkCard">
                        <div class="rtcInkKey" style="color: #ca8a04;">YELLOW (Y)</div>
                        <div class="rtcInkVal" style="color: #ca8a04;" id="rtcValY">0%</div>
                    </div>
                    <div class="rtcInkCard">
                        <div class="rtcInkKey" style="color: #0f172a;">BLACK (K)</div>
                        <div class="rtcInkVal" style="color: #0f172a;" id="rtcValK">8%</div>
                    </div>
                </div>

                <!-- Total Ink Coverage Meter -->
                <div class="rtcTicMeter">
                    <div class="rtcTicHeader">
                        <span>Total Ink Coverage (TIC/TAC):</span>
                        <span id="rtcTicPercent" style="color: #10b981;">150% (Safe)</span>
                    </div>
                    <div class="rtcTicBarBg">
                        <div class="rtcTicBarFill" id="rtcTicFill" style="width: 37.5%;"></div>
                    </div>
                </div>

                <div class="rtcOutputs">
                    <div class="rtcOutputRow">
                        <span class="rtcOutputLabel">CMYK CODE</span>
                        <input type="text" id="outCmyk" class="rtcOutputVal" value="cmyk(84%, 58%, 0%, 8%)" readonly>
                        <button type="button" class="rtcCopyBtn" onclick="copyField('outCmyk', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="rtcOutputRow">
                        <span class="rtcOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="rtcOutputVal" value="#2563EB" readonly>
                        <button type="button" class="rtcCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="rtcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #2563eb;"></i> Converting RGB to CMYK for Offset Printing</h4>
            <ul class="rtcGuideList">
                <li><strong>Black Separation (Key):</strong> \(K = 1 - \max(R', G', B')\) where \(R', G', B'\) are normalized from 0 to 1.</li>
                <li><strong>Ink Subtraction:</strong> Cyan is calculated as \((1 - R' - K) / (1 - K)\), Magenta as \((1 - G' - K) / (1 - K)\), and Yellow as \((1 - B' - K) / (1 - K)\).</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const rngR = document.getElementById('rtcRngR');
    const rngG = document.getElementById('rtcRngG');
    const rngB = document.getElementById('rtcRngB');

    const numR = document.getElementById('rtcNumR');
    const numG = document.getElementById('rtcNumG');
    const numB = document.getElementById('rtcNumB');

    const valC = document.getElementById('rtcValC');
    const valM = document.getElementById('rtcValM');
    const valY = document.getElementById('rtcValY');
    const valK = document.getElementById('rtcValK');

    const ticPercent = document.getElementById('rtcTicPercent');
    const ticFill = document.getElementById('rtcTicFill');

    const previewBox = document.getElementById('rtcPreviewBox');
    const previewRgb = document.getElementById('rtcPreviewRgb');
    const previewCmyk = document.getElementById('rtcPreviewCmyk');

    const outCmyk = document.getElementById('outCmyk');
    const outHex = document.getElementById('outHex');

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
        const r = parseInt(rngR.value);
        const g = parseInt(rngG.value);
        const b = parseInt(rngB.value);

        numR.value = r;
        numG.value = g;
        numB.value = b;

        const cmyk = rgbToCmyk(r, g, b);
        const hex = rgbToHex(r, g, b);
        const rgbStr = `rgb(${r}, ${g}, ${b})`;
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

        previewBox.style.background = rgbStr;
        previewRgb.textContent = rgbStr;
        previewCmyk.textContent = cmykStr;

        outCmyk.value = cmykStr;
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

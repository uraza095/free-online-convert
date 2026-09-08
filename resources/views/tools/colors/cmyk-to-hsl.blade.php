@extends('layouts.app', ['title' => 'CMYK to HSL Converter - Free Online Color Code Tool', 'platforms' => $platforms])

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
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);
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

    /* HSL Breakdown Cards */
    .cthHslSummary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    .cthSummaryCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
    }
    .cthSummaryKey {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #64748b;
        margin-bottom: 4px;
    }
    .cthSummaryVal {
        font-size: 26px;
        font-weight: 800;
        color: #0891b2;
        line-height: 1;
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
        <div class="cthBadge"><i class="fas fa-arrows-rotate"></i> CMYK to HSL Converter</div>
        <h1 class="cthTitle">CMYK to HSL Converter</h1>
        <p class="cthSub">Convert subtractive process ink percentages (Cyan, Magenta, Yellow, Key/Black) into Hue (0–360°), Saturation (0–100%), and Lightness (0–100%).</p>
    </div>

    <div class="cthCard">
        <div class="cthGrid">
            <!-- Left Preview Area -->
            <div class="cthPreviewArea">
                <div class="cthPreviewBox" id="cthPreviewBox">
                    <span id="cthPreviewHsl">hsl(201, 96%, 39%)</span>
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

                <!-- HSL Summary Cards -->
                <div class="cthHslSummary">
                    <div class="cthSummaryCard">
                        <div class="cthSummaryKey">HUE (H)</div>
                        <div class="cthSummaryVal" id="cthValH">201°</div>
                    </div>
                    <div class="cthSummaryCard">
                        <div class="cthSummaryKey">SATURATION (S)</div>
                        <div class="cthSummaryVal" id="cthValS">96%</div>
                    </div>
                    <div class="cthSummaryCard">
                        <div class="cthSummaryKey">LIGHTNESS (L)</div>
                        <div class="cthSummaryVal" id="cthValL">39%</div>
                    </div>
                </div>

                <div class="cthOutputs">
                    <div class="cthOutputRow">
                        <span class="cthOutputLabel">CSS HSL</span>
                        <input type="text" id="outHsl" class="cthOutputVal" value="hsl(201, 96%, 39%)" readonly>
                        <button type="button" class="cthCopyBtn" onclick="copyField('outHsl', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="cthOutputRow">
                        <span class="cthOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="cthOutputVal" value="#0284C7" readonly>
                        <button type="button" class="cthCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="cthGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0891b2;"><i class="fas fa-lightbulb" style="color: #0891b2;"></i> Subtractive Print to Cylindrical Color</h4>
            <ul class="cthGuideList">
                <li><strong>Conversion Logic:</strong> CMYK ink values are mapped into standard normalized RGB components, then transformed into the cylindrical coordinate space to extract Hue angle, Saturation, and Lightness percentages.</li>
                <li><strong>Design System Portability:</strong> Enables print brand guidelines to be seamlessly converted into modern CSS HSL variables and Tailwind configurations.</li>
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

    const valH = document.getElementById('cthValH');
    const valS = document.getElementById('cthValS');
    const valL = document.getElementById('cthValL');

    const previewBox = document.getElementById('cthPreviewBox');
    const previewHsl = document.getElementById('cthPreviewHsl');
    const previewCmyk = document.getElementById('cthPreviewCmyk');

    const ticPercent = document.getElementById('cthTicPercent');
    const ticFill = document.getElementById('cthTicFill');

    const outHsl = document.getElementById('outHsl');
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
        const c = parseInt(rngC.value);
        const m = parseInt(rngM.value);
        const y = parseInt(rngY.value);
        const k = parseInt(rngK.value);

        numC.value = c;
        numM.value = m;
        numY.value = y;
        numK.value = k;

        const rgb = cmykToRgb(c, m, y, k);
        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
        const hex = rgbToHex(rgb.r, rgb.g, rgb.b);

        const hslStr = `hsl(${hsl.h}, ${hsl.s}%, ${hsl.l}%)`;
        const cmykStr = `cmyk(${c}%, ${m}%, ${y}%, ${k}%)`;

        valH.textContent = `${hsl.h}°`;
        valS.textContent = `${hsl.s}%`;
        valL.textContent = `${hsl.l}%`;

        const totalTic = c + m + y + k;
        const isSafe = totalTic <= 300;
        ticPercent.textContent = `${totalTic}% (${isSafe ? 'Safe' : 'High / Warning'})`;
        ticPercent.style.color = isSafe ? '#10b981' : '#ef4444';
        ticFill.style.width = `${Math.min(100, (totalTic / 400) * 100)}%`;
        ticFill.style.background = isSafe ? '#10b981' : '#ef4444';

        previewBox.style.background = hex;
        previewHsl.textContent = hslStr;
        previewCmyk.textContent = cmykStr;

        outHsl.value = hslStr;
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

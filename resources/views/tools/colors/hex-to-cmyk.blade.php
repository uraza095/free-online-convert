@extends('layouts.app', ['title' => 'HEX to CMYK Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .htcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .htcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .htcBadge {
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
    .htcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .htcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .htcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .htcGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .htcGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .htcPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .htcPreviewBox {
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
        font-size: 24px;
        box-shadow: inset 0 2px 8px rgba(0,0,0,0.06);
        transition: background 0.15s;
    }
    .htcPickerRow {
        display: grid;
        grid-template-columns: 50px 1fr;
        gap: 10px;
        align-items: center;
    }
    .htcNativePicker {
        width: 50px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 3px;
        background: #fff;
        cursor: pointer;
    }
    .htcNativePicker::-webkit-color-swatch-wrapper { padding: 0; }
    .htcNativePicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .htcInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .htcInput:focus {
        border-color: #0891b2;
        box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.15);
    }

    /* Right Channels */
    .htcChannelsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 20px;
    }
    @media (max-width: 500px) {
        .htcChannelsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .htcChannelCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 8px;
        text-align: center;
    }
    .htcChannelKey {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .htcChannelVal {
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
    }

    /* Total Ink Coverage Meter */
    .htcTicMeter {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 20px;
    }
    .htcTicHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
    }
    .htcTicBarBg {
        height: 8px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }
    .htcTicBarFill {
        height: 100%;
        width: 30%;
        background: #10b981;
        transition: width 0.2s, background 0.2s;
    }

    /* Outputs */
    .htcOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .htcOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .htcOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .htcOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .htcCopyBtn {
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
    .htcCopyBtn:hover {
        background: #0891b2;
        border-color: #0891b2;
        color: #fff;
    }

    .htcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .htcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="htcWrap">
    <div class="htcHeader">
        <div class="htcBadge"><i class="fas fa-print"></i> Print Ink Formulation</div>
        <h1 class="htcTitle">HEX to CMYK Converter</h1>
        <p class="htcSub">Convert web Hexadecimal colors into 4-color process ink percentages (Cyan, Magenta, Yellow, Black) with Total Ink Coverage (TIC) safety calculation.</p>
    </div>

    <div class="htcCard">
        <div class="htcGrid">
            <!-- Left Preview -->
            <div class="htcPreviewArea">
                <div class="htcPreviewBox" id="htcPreviewBox">
                    <span id="htcPreviewHex">#0284C7</span>
                </div>

                <div class="htcPickerRow">
                    <input type="color" id="htcPicker" class="htcNativePicker" value="#0284C7">
                    <input type="text" id="htcInput" class="htcInput" value="#0284C7" placeholder="#0284C7" spellcheck="false">
                </div>
            </div>

            <!-- Right Results -->
            <div>
                <div class="htcChannelsGrid">
                    <div class="htcChannelCard">
                        <div class="htcChannelKey" style="color: #0891b2;">CYAN (C)</div>
                        <div class="htcChannelVal" style="color: #0891b2;" id="htcValC">99%</div>
                    </div>
                    <div class="htcChannelCard">
                        <div class="htcChannelKey" style="color: #db2777;">MAGENTA (M)</div>
                        <div class="htcChannelVal" style="color: #db2777;" id="htcValM">34%</div>
                    </div>
                    <div class="htcChannelCard">
                        <div class="htcChannelKey" style="color: #ca8a04;">YELLOW (Y)</div>
                        <div class="htcChannelVal" style="color: #ca8a04;" id="htcValY">0%</div>
                    </div>
                    <div class="htcChannelCard">
                        <div class="htcChannelKey" style="color: #0f172a;">BLACK (K)</div>
                        <div class="htcChannelVal" style="color: #0f172a;" id="htcValK">22%</div>
                    </div>
                </div>

                <!-- Total Ink Coverage Meter -->
                <div class="htcTicMeter">
                    <div class="htcTicHeader">
                        <span>Total Ink Coverage (TIC/TAC):</span>
                        <span id="htcTicPercent" style="color: #10b981;">155% (Safe)</span>
                    </div>
                    <div class="htcTicBarBg">
                        <div class="htcTicBarFill" id="htcTicFill" style="width: 38.75%;"></div>
                    </div>
                </div>

                <div class="htcOutputs">
                    <div class="htcOutputRow">
                        <span class="htcOutputLabel">CMYK CODE</span>
                        <input type="text" id="outCmyk" class="htcOutputVal" value="cmyk(99%, 34%, 0%, 22%)" readonly>
                        <button type="button" class="htcCopyBtn" onclick="copyInput('outCmyk', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="htcOutputRow">
                        <span class="htcOutputLabel">CSS RGB</span>
                        <input type="text" id="outRgb" class="htcOutputVal" value="rgb(2, 132, 199)" readonly>
                        <button type="button" class="htcCopyBtn" onclick="copyInput('outRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="htcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0891b2;"></i> Subtractive Print Process (CMYK)</h4>
            <ul class="htcGuideList">
                <li><strong>Additive vs Subtractive:</strong> HEX/RGB emit light (additive), while CMYK inks reflect light off paper by absorbing (subtracting) specific wavelengths.</li>
                <li><strong>Press Safety:</strong> Commercial offset lithography presses typically recommend keeping Total Ink Coverage under 300% to prevent ink smudging and paper warping.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('htcInput');
    const picker = document.getElementById('htcPicker');
    const previewBox = document.getElementById('htcPreviewBox');
    const previewHex = document.getElementById('htcPreviewHex');

    const valC = document.getElementById('htcValC');
    const valM = document.getElementById('htcValM');
    const valY = document.getElementById('htcValY');
    const valK = document.getElementById('htcValK');

    const ticPercent = document.getElementById('htcTicPercent');
    const ticFill = document.getElementById('htcTicFill');

    const outCmyk = document.getElementById('outCmyk');
    const outRgb = document.getElementById('outRgb');

    function parseHex(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) {
            clean = clean.split('').map(x => x + x).join('');
        }
        if (clean.length === 6) {
            return {
                r: parseInt(clean.substring(0, 2), 16),
                g: parseInt(clean.substring(2, 4), 16),
                b: parseInt(clean.substring(4, 6), 16)
            };
        }
        return null;
    }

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

    function update(hex) {
        const rgb = parseHex(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const cmyk = rgbToCmyk(rgb.r, rgb.g, rgb.b);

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

        const hexFormatted = hex.startsWith('#') ? hex.toUpperCase() : '#' + hex.toUpperCase();
        previewHex.textContent = hexFormatted;

        outCmyk.value = `cmyk(${cmyk.c}%, ${cmyk.m}%, ${cmyk.y}%, ${cmyk.k}%)`;
        outRgb.value = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;

        previewBox.style.background = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;

        // Contrast
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        previewBox.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = hexFormatted.substring(0, 7);
        }
    }

    window.copyInput = function(id, btn) {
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

    input.addEventListener('input', function() {
        update(input.value.trim());
    });

    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        update(picker.value);
    });

    update('#0284C7');
});
</script>

@endsection

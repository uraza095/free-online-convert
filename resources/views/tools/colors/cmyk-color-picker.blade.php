@extends('layouts.app', ['title' => 'CMYK Color Picker - Cyan Magenta Yellow Key Print Ink Calculator', 'platforms' => $platforms])

@section('content')
<style>
    .cmykWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cmykHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cmykBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.1) 0%, rgba(236, 72, 153, 0.1) 33%, rgba(234, 179, 8, 0.1) 66%, rgba(15, 23, 42, 0.1) 100%);
        color: #0891b2;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cmykTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cmykSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cmykCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .cmykGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 860px) {
        .cmykGrid { grid-template-columns: 1fr; }
    }

    /* Preview Canvas */
    .cmykPreview {
        height: 220px;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.08);
        background: #0284c7;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 800;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.06);
        transition: background 0.1s;
    }
    .cmykPreviewCode {
        font-size: 20px;
        letter-spacing: -0.01em;
        margin-bottom: 4px;
    }
    .cmykPreviewHex {
        font-size: 14px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Ink Density Meter */
    .cmykDensityBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        margin-top: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .cmykDensityVal {
        font-weight: 800;
        font-size: 16px;
        color: #0f172a;
    }
    .cmykDensityStatus {
        font-size: 12px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .cmykStatusSafe { background: #dcfce7; color: #15803d; }
    .cmykStatusWarn { background: #fef3c7; color: #b45309; }

    /* Controls */
    .cmykControls {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .cmykSliderGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cmykSliderLabel {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .cmykSliderRow {
        display: grid;
        grid-template-columns: 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .cmykRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
        background: #e2e8f0;
    }
    .cmykRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }
    #cmykSliderC::-webkit-slider-thumb { background: #06b6d4; }
    #cmykSliderM::-webkit-slider-thumb { background: #ec4899; }
    #cmykSliderY::-webkit-slider-thumb { background: #eab308; }
    #cmykSliderK::-webkit-slider-thumb { background: #0f172a; }

    .cmykNumInput {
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
    .cmykNumInput:focus {
        border-color: #0891b2;
    }

    /* Quick Inputs */
    .cmykInputRow {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 10px;
        margin-top: 10px;
    }
    .cmykCodeInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        outline: none;
    }
    .cmykCodeInput:focus {
        border-color: #0891b2;
        box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.15);
    }
    .cmykCopyBtn {
        background: #0891b2;
        color: #fff;
        border: none;
        padding: 0 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .cmykCopyBtn:hover { background: #0e7490; }

    /* Presets */
    .cmykPresets {
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    .cmykPresetsTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cmykPresetGrid {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        gap: 8px;
    }
    @media (max-width: 640px) {
        .cmykPresetGrid { grid-template-columns: repeat(4, 1fr); }
    }
    .cmykPresetSwatch {
        height: 44px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.08);
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .cmykPresetSwatch:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    }

    .cmykGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cmykGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .cmykGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cmykWrap">
    <div class="cmykHeader">
        <div class="cmykBadge"><i class="fas fa-print"></i> 4-Color Process & Print Suite</div>
        <h1 class="cmykTitle">CMYK Color Picker</h1>
        <p class="cmykSub">Adjust Cyan, Magenta, Yellow, and Key (Black) ink percentages for offset printing, packaging design, and Total Ink Coverage (TIC) validation.</p>
    </div>

    <div class="cmykCard">
        <div class="cmykGrid">
            <!-- Left Preview -->
            <div>
                <div class="cmykPreview" id="cmykPreview">
                    <span class="cmykPreviewCode" id="cmykPreviewCode">cmyk(80%, 30%, 0%, 10%)</span>
                    <span class="cmykPreviewHex" id="cmykPreviewHex">#2E9FE6</span>
                </div>

                <div class="cmykDensityBox">
                    <div>
                        <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Ink Coverage (TIC)</div>
                        <div class="cmykDensityVal" id="cmykTicVal">120%</div>
                    </div>
                    <span class="cmykDensityStatus cmykStatusSafe" id="cmykTicBadge">✓ Offset Print Safe (< 300%)</span>
                </div>

                <div class="cmykInputRow">
                    <input type="text" id="cmykInputVal" class="cmykCodeInput" value="cmyk(80%, 30%, 0%, 10%)" spellcheck="false">
                    <button type="button" class="cmykCopyBtn" id="cmykCopyBtn">
                        <i class="far fa-copy"></i> Copy
                    </button>
                </div>
            </div>

            <!-- Right Ink Sliders -->
            <div class="cmykControls">
                <div class="cmykSliderGroup">
                    <div class="cmykSliderLabel">
                        <span style="color:#0891b2;"><strong>Cyan (C):</strong> <span id="cmykTxtC">80</span>%</span>
                    </div>
                    <div class="cmykSliderRow">
                        <input type="range" id="cmykSliderC" class="cmykRange" min="0" max="100" value="80">
                        <input type="number" id="cmykNumC" class="cmykNumInput" min="0" max="100" value="80">
                    </div>
                </div>

                <div class="cmykSliderGroup">
                    <div class="cmykSliderLabel">
                        <span style="color:#db2777;"><strong>Magenta (M):</strong> <span id="cmykTxtM">30</span>%</span>
                    </div>
                    <div class="cmykSliderRow">
                        <input type="range" id="cmykSliderM" class="cmykRange" min="0" max="100" value="30">
                        <input type="number" id="cmykNumM" class="cmykNumInput" min="0" max="100" value="30">
                    </div>
                </div>

                <div class="cmykSliderGroup">
                    <div class="cmykSliderLabel">
                        <span style="color:#ca8a04;"><strong>Yellow (Y):</strong> <span id="cmykTxtY">0</span>%</span>
                    </div>
                    <div class="cmykSliderRow">
                        <input type="range" id="cmykSliderY" class="cmykRange" min="0" max="100" value="0">
                        <input type="number" id="cmykNumY" class="cmykNumInput" min="0" max="100" value="0">
                    </div>
                </div>

                <div class="cmykSliderGroup">
                    <div class="cmykSliderLabel">
                        <span style="color:#0f172a;"><strong>Key / Black (K):</strong> <span id="cmykTxtK">10</span>%</span>
                    </div>
                    <div class="cmykSliderRow">
                        <input type="range" id="cmykSliderK" class="cmykRange" min="0" max="100" value="10">
                        <input type="number" id="cmykNumK" class="cmykNumInput" min="0" max="100" value="10">
                    </div>
                </div>
            </div>
        </div>

        <!-- Presets -->
        <div class="cmykPresets">
            <div class="cmykPresetsTitle"><i class="fas fa-palette" style="color: #0891b2;"></i> Standard Print Process Presets</div>
            <div class="cmykPresetGrid" id="cmykPresets">
                <!-- Populated via JS -->
            </div>
        </div>

        <div class="cmykGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0891b2;"></i> Subtractive CMYK Print Best Practices</h4>
            <ul class="cmykGuideList">
                <li><strong>Rich Black vs Pure Black:</strong> Standard black text should use <code>C:0 M:0 Y:0 K:100</code> to prevent registration ghosting. Large dark backgrounds should use <em>Rich Black</em> (e.g., <code>C:60 M:40 Y:40 K:100</code>).</li>
                <li><strong>Total Ink Coverage (TIC/TAC):</strong> Most commercial offset printers enforce a strict <strong>300% maximum total ink limit</strong> (C+M+Y+K) to prevent paper soggy smudging.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderC = document.getElementById('cmykSliderC');
    const sliderM = document.getElementById('cmykSliderM');
    const sliderY = document.getElementById('cmykSliderY');
    const sliderK = document.getElementById('cmykSliderK');

    const numC = document.getElementById('cmykNumC');
    const numM = document.getElementById('cmykNumM');
    const numY = document.getElementById('cmykNumY');
    const numK = document.getElementById('cmykNumK');

    const txtC = document.getElementById('cmykTxtC');
    const txtM = document.getElementById('cmykTxtM');
    const txtY = document.getElementById('cmykTxtY');
    const txtK = document.getElementById('cmykTxtK');

    const preview = document.getElementById('cmykPreview');
    const previewCode = document.getElementById('cmykPreviewCode');
    const previewHex = document.getElementById('cmykPreviewHex');
    const ticVal = document.getElementById('cmykTicVal');
    const ticBadge = document.getElementById('cmykTicBadge');
    const inputVal = document.getElementById('cmykInputVal');
    const copyBtn = document.getElementById('cmykCopyBtn');
    const presetsGrid = document.getElementById('cmykPresets');

    const printPresets = [
        [100, 0, 0, 0],    // Pure Cyan
        [0, 100, 0, 0],    // Pure Magenta
        [0, 0, 100, 0],    // Pure Yellow
        [0, 0, 0, 100],    // Pure Black
        [60, 40, 40, 100], // Rich Black
        [0, 80, 100, 0],   // Warm Red
        [70, 0, 100, 0],   // Leaf Green
        [90, 70, 0, 0],    // Royal Navy
        [10, 100, 50, 0],  // Magenta Pink
        [0, 50, 100, 0],   // Orange
        [75, 5, 0, 0],     // Sky Blue
        [40, 80, 0, 0],    // Purple
        [15, 10, 10, 0],   // Light Grey
        [30, 20, 20, 50],  // Charcoal Grey
        [0, 20, 80, 0],    // Warm Gold
        [80, 20, 90, 10]   // Forest Green
    ];

    function cmykToRgb(c, m, y, k) {
        c /= 100; m /= 100; y /= 100; k /= 100;
        const r = Math.round(255 * (1 - c) * (1 - k));
        const g = Math.round(255 * (1 - m) * (1 - k));
        const b = Math.round(255 * (1 - y) * (1 - k));
        return { r, g, b };
    }

    function toHex(n) {
        const hex = Math.max(0, Math.min(255, Math.round(n))).toString(16).toUpperCase();
        return hex.length === 1 ? '0' + hex : hex;
    }

    presetsGrid.innerHTML = printPresets.map(p => {
        const rgb = cmykToRgb(p[0], p[1], p[2], p[3]);
        return `<div class="cmykPresetSwatch" style="background: rgb(${rgb.r}, ${rgb.g}, ${rgb.b});" title="cmyk(${p[0]}%, ${p[1]}%, ${p[2]}%, ${p[3]}%)" onclick="setFromCmyk(${p[0]}, ${p[1]}, ${p[2]}, ${p[3]})"></div>`;
    }).join('');

    function update() {
        const c = parseInt(sliderC.value);
        const m = parseInt(sliderM.value);
        const y = parseInt(sliderY.value);
        const k = parseInt(sliderK.value);

        numC.value = c;
        numM.value = m;
        numY.value = y;
        numK.value = k;

        txtC.textContent = c;
        txtM.textContent = m;
        txtY.textContent = y;
        txtK.textContent = k;

        const totalTic = c + m + y + k;
        ticVal.textContent = `${totalTic}%`;
        if (totalTic > 300) {
            ticBadge.className = 'cmykDensityStatus cmykStatusWarn';
            ticBadge.textContent = '⚠️ Exceeds 300% Offset TAC Limit';
        } else {
            ticBadge.className = 'cmykDensityStatus cmykStatusSafe';
            ticBadge.textContent = '✓ Offset Print Safe (< 300%)';
        }

        const rgb = cmykToRgb(c, m, y, k);
        const hexStr = `#${toHex(rgb.r)}${toHex(rgb.g)}${toHex(rgb.b)}`;
        const cmykStr = `cmyk(${c}%, ${m}%, ${y}%, ${k}%)`;

        preview.style.background = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
        previewCode.textContent = cmykStr;
        previewHex.textContent = hexStr;

        // Contrast
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        preview.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';

        inputVal.value = cmykStr;
    }

    window.setFromCmyk = function(c, m, y, k) {
        sliderC.value = c;
        sliderM.value = m;
        sliderY.value = y;
        sliderK.value = k;
        update();
    };

    function syncNumToSlider(numInput, slider) {
        numInput.addEventListener('input', function() {
            slider.value = numInput.value;
            update();
        });
    }

    syncNumToSlider(numC, sliderC);
    syncNumToSlider(numM, sliderM);
    syncNumToSlider(numY, sliderY);
    syncNumToSlider(numK, sliderK);

    [sliderC, sliderM, sliderY, sliderK].forEach(s => s.addEventListener('input', update));

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(inputVal.value).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            copyBtn.style.background = '#16a34a';
            setTimeout(() => {
                copyBtn.innerHTML = orig;
                copyBtn.style.background = '#0891b2';
            }, 1800);
        });
    });

    update();
});
</script>

@endsection

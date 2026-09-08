@extends('layouts.app', ['title' => 'RGB Color Picker - Red Green Blue & RGBA CSS Code Generator', 'platforms' => $platforms])

@section('content')
<style>
    .rcpWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rcpHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rcpBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(16, 185, 129, 0.1) 50%, rgba(59, 130, 246, 0.1) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rcpTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rcpSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rcpCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .rcpGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 860px) {
        .rcpGrid { grid-template-columns: 1fr; }
    }

    /* Preview Canvas */
    .rcpPreview {
        height: 220px;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.08);
        background: rgb(99, 102, 241);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 800;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.06);
        transition: background 0.1s;
    }
    .rcpPreviewCode {
        font-size: 26px;
        letter-spacing: -0.01em;
        margin-bottom: 4px;
    }
    .rcpPreviewHex {
        font-size: 14px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Controls */
    .rcpControls {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .rcpSliderGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .rcpSliderLabel {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .rcpSliderRow {
        display: grid;
        grid-template-columns: 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .rcpRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        background: #e2e8f0;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .rcpRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #0284c7;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .rcpNumInput {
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
    .rcpNumInput:focus {
        border-color: #0284c7;
    }

    /* Quick Inputs */
    .rcpInputRow {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 10px;
        margin-top: 10px;
    }
    .rcpRgbInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        outline: none;
    }
    .rcpRgbInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .rcpCopyBtn {
        background: #0284c7;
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
    .rcpCopyBtn:hover { background: #0369a1; }

    /* Palettes */
    .rcpPresets {
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    .rcpPresetsTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .rcpPresetGrid {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        gap: 8px;
    }
    @media (max-width: 640px) {
        .rcpPresetGrid { grid-template-columns: repeat(4, 1fr); }
    }
    .rcpPresetSwatch {
        height: 44px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.08);
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .rcpPresetSwatch:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    }

    .rcpGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .rcpGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .rcpGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="rcpWrap">
    <div class="rcpHeader">
        <div class="rcpBadge"><i class="fas fa-sliders"></i> Additive Color Engine</div>
        <h1 class="rcpTitle">RGB Color Picker</h1>
        <p class="rcpSub">Adjust Red, Green, and Blue light channels (0–255) with alpha transparency to generate CSS <code>rgb()</code> and <code>rgba()</code> color declarations.</p>
    </div>

    <div class="rcpCard">
        <div class="rcpGrid">
            <!-- Left Preview -->
            <div>
                <div class="rcpPreview" id="rcpPreview">
                    <span class="rcpPreviewCode" id="rcpPreviewCode">rgb(99, 102, 241)</span>
                    <span class="rcpPreviewHex" id="rcpPreviewHex">#6366F1</span>
                </div>

                <div class="rcpInputRow">
                    <input type="text" id="rcpInputVal" class="rcpRgbInput" value="rgb(99, 102, 241)" spellcheck="false">
                    <button type="button" class="rcpCopyBtn" id="rcpCopyBtn">
                        <i class="far fa-copy"></i> Copy CSS
                    </button>
                </div>
            </div>

            <!-- Right Channel Sliders -->
            <div class="rcpControls">
                <div class="rcpSliderGroup">
                    <div class="rcpSliderLabel">
                        <span style="color:#ef4444;"><strong>Red (R):</strong> <span id="rcpPctR">39</span>% intensity</span>
                    </div>
                    <div class="rcpSliderRow">
                        <input type="range" id="rcpSliderR" class="rcpRange" min="0" max="255" value="99">
                        <input type="number" id="rcpNumR" class="rcpNumInput" min="0" max="255" value="99">
                    </div>
                </div>

                <div class="rcpSliderGroup">
                    <div class="rcpSliderLabel">
                        <span style="color:#10b981;"><strong>Green (G):</strong> <span id="rcpPctG">40</span>% intensity</span>
                    </div>
                    <div class="rcpSliderRow">
                        <input type="range" id="rcpSliderG" class="rcpRange" min="0" max="255" value="102">
                        <input type="number" id="rcpNumG" class="rcpNumInput" min="0" max="255" value="102">
                    </div>
                </div>

                <div class="rcpSliderGroup">
                    <div class="rcpSliderLabel">
                        <span style="color:#3b82f6;"><strong>Blue (B):</strong> <span id="rcpPctB">95</span>% intensity</span>
                    </div>
                    <div class="rcpSliderRow">
                        <input type="range" id="rcpSliderB" class="rcpRange" min="0" max="255" value="241">
                        <input type="number" id="rcpNumB" class="rcpNumInput" min="0" max="255" value="241">
                    </div>
                </div>

                <div class="rcpSliderGroup">
                    <div class="rcpSliderLabel">
                        <span><strong>Alpha Opacity (A):</strong> <span id="rcpPctA">1.00</span></span>
                    </div>
                    <div class="rcpSliderRow">
                        <input type="range" id="rcpSliderA" class="rcpRange" min="0" max="100" value="100">
                        <input type="number" id="rcpNumA" class="rcpNumInput" min="0" max="1" step="0.05" value="1">
                    </div>
                </div>
            </div>
        </div>

        <!-- Presets -->
        <div class="rcpPresets">
            <div class="rcpPresetsTitle"><i class="fas fa-palette" style="color: #0284c7;"></i> Core RGB Color Presets</div>
            <div class="rcpPresetGrid" id="rcpPresets">
                <!-- Populated via JS -->
            </div>
        </div>

        <div class="rcpGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The RGB Additive Light Model</h4>
            <ul class="rcpGuideList">
                <li><strong>How RGB Works:</strong> Computer monitors produce every color by combining Red, Green, and Blue light beams. When all 3 are at max <code>(255, 255, 255)</code>, you get Pure White. When all 3 are <code>(0, 0, 0)</code>, you get Pure Black.</li>
                <li><strong>RGBA Syntax:</strong> <code>rgba(R, G, B, A)</code> where A is a floating decimal from <code>0.0</code> (fully transparent) to <code>1.0</code> (fully opaque).</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderR = document.getElementById('rcpSliderR');
    const sliderG = document.getElementById('rcpSliderG');
    const sliderB = document.getElementById('rcpSliderB');
    const sliderA = document.getElementById('rcpSliderA');

    const numR = document.getElementById('rcpNumR');
    const numG = document.getElementById('rcpNumG');
    const numB = document.getElementById('rcpNumB');
    const numA = document.getElementById('rcpNumA');

    const pctR = document.getElementById('rcpPctR');
    const pctG = document.getElementById('rcpPctG');
    const pctB = document.getElementById('rcpPctB');
    const pctA = document.getElementById('rcpPctA');

    const preview = document.getElementById('rcpPreview');
    const previewCode = document.getElementById('rcpPreviewCode');
    const previewHex = document.getElementById('rcpPreviewHex');
    const inputVal = document.getElementById('rcpInputVal');
    const copyBtn = document.getElementById('rcpCopyBtn');
    const presetsGrid = document.getElementById('rcpPresets');

    const popularRgb = [
        [239, 68, 68], [249, 115, 22], [245, 158, 11], [16, 185, 129],
        [6, 182, 212], [59, 130, 246], [99, 102, 241], [139, 92, 246],
        [236, 72, 153], [15, 23, 42], [51, 65, 85], [100, 116, 139],
        [20, 184, 166], [132, 204, 22], [234, 179, 8], [107, 114, 128]
    ];

    presetsGrid.innerHTML = popularRgb.map(c => `
        <div class="rcpPresetSwatch" style="background: rgb(${c[0]}, ${c[1]}, ${c[2]});" title="rgb(${c[0]}, ${c[1]}, ${c[2]})" onclick="setFromRgb(${c[0]}, ${c[1]}, ${c[2]}, 1)"></div>
    `).join('');

    function toHex(n) {
        const hex = Math.max(0, Math.min(255, Math.round(n))).toString(16).toUpperCase();
        return hex.length === 1 ? '0' + hex : hex;
    }

    function update() {
        const r = parseInt(sliderR.value);
        const g = parseInt(sliderG.value);
        const b = parseInt(sliderB.value);
        const aVal = parseInt(sliderA.value);
        const a = (aVal / 100).toFixed(2);

        numR.value = r;
        numG.value = g;
        numB.value = b;
        numA.value = (aVal / 100);

        pctR.textContent = Math.round((r / 255) * 100);
        pctG.textContent = Math.round((g / 255) * 100);
        pctB.textContent = Math.round((b / 255) * 100);
        pctA.textContent = a;

        const hexStr = `#${toHex(r)}${toHex(g)}${toHex(b)}`;

        let cssVal = `rgb(${r}, ${g}, ${b})`;
        if (aVal < 100) {
            cssVal = `rgba(${r}, ${g}, ${b}, ${a})`;
        }

        preview.style.background = `rgba(${r}, ${g}, ${b}, ${a})`;
        previewCode.textContent = cssVal;
        previewHex.textContent = hexStr;

        // Dynamic text contrast
        const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
        preview.style.color = (yiq >= 128 || aVal < 40) ? '#0f172a' : '#ffffff';

        inputVal.value = cssVal;
    }

    window.setFromRgb = function(r, g, b, a = 1) {
        sliderR.value = r;
        sliderG.value = g;
        sliderB.value = b;
        sliderA.value = Math.round(a * 100);
        update();
    };

    function syncNumToSlider(numInput, slider) {
        numInput.addEventListener('input', function() {
            slider.value = numInput.value;
            update();
        });
    }

    syncNumToSlider(numR, sliderR);
    syncNumToSlider(numG, sliderG);
    syncNumToSlider(numB, sliderB);

    numA.addEventListener('input', function() {
        sliderA.value = Math.round(parseFloat(numA.value || 1) * 100);
        update();
    });

    [sliderR, sliderG, sliderB, sliderA].forEach(s => s.addEventListener('input', update));

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(inputVal.value).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            copyBtn.style.background = '#16a34a';
            setTimeout(() => {
                copyBtn.innerHTML = orig;
                copyBtn.style.background = '#0284c7';
            }, 1800);
        });
    });

    update();
});
</script>

@endsection

@extends('layouts.app', ['title' => 'HSL Color Picker - Hue Saturation Lightness & HSLA CSS Generator', 'platforms' => $platforms])

@section('content')
<style>
    .hslWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hslHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hslBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(139, 92, 246, 0.1) 50%, rgba(59, 130, 246, 0.1) 100%);
        color: #8b5cf6;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hslTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hslSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hslCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .hslGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 860px) {
        .hslGrid { grid-template-columns: 1fr; }
    }

    /* Preview Canvas */
    .hslPreview {
        height: 220px;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.08);
        background: hsl(270, 75%, 60%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 800;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.06);
        transition: background 0.1s;
    }
    .hslPreviewCode {
        font-size: 24px;
        letter-spacing: -0.01em;
        margin-bottom: 4px;
    }
    .hslPreviewHex {
        font-size: 14px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Controls */
    .hslControls {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .hslSliderGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .hslSliderLabel {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .hslSliderRow {
        display: grid;
        grid-template-columns: 1fr 65px;
        gap: 12px;
        align-items: center;
    }
    .hslRange {
        width: 100%;
        height: 10px;
        border-radius: 5px;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .hslRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #ffffff;
        border: 2px solid #0f172a;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }

    /* Gradient tracks for HSL sliders */
    #hslSliderH {
        background: linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%);
    }
    #hslSliderS {
        background: linear-gradient(to right, #808080, #8b5cf6);
    }
    #hslSliderL {
        background: linear-gradient(to right, #000000, #8b5cf6, #ffffff);
    }
    #hslSliderA {
        background: linear-gradient(to right, rgba(139, 92, 246, 0), rgba(139, 92, 246, 1));
    }

    .hslNumInput {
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
    .hslNumInput:focus {
        border-color: #8b5cf6;
    }

    /* Quick Inputs */
    .hslInputRow {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 10px;
        margin-top: 10px;
    }
    .hslCssInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        outline: none;
    }
    .hslCssInput:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
    }
    .hslCopyBtn {
        background: #8b5cf6;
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
    .hslCopyBtn:hover { background: #7c3aed; }

    /* Presets */
    .hslPresets {
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    .hslPresetsTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .hslPresetGrid {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        gap: 8px;
    }
    @media (max-width: 640px) {
        .hslPresetGrid { grid-template-columns: repeat(4, 1fr); }
    }
    .hslPresetSwatch {
        height: 44px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.08);
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .hslPresetSwatch:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    }

    .hslGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hslGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .hslGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hslWrap">
    <div class="hslHeader">
        <div class="hslBadge"><i class="fas fa-circle-notch"></i> Cylindrical Color Model</div>
        <h1 class="hslTitle">HSL Color Picker</h1>
        <p class="hslSub">Easily pick colors by adjusting Hue angle (0–360°), Saturation purity (0–100%), Lightness balance (0–100%), and Alpha transparency.</p>
    </div>

    <div class="hslCard">
        <div class="hslGrid">
            <!-- Left Preview -->
            <div>
                <div class="hslPreview" id="hslPreview">
                    <span class="hslPreviewCode" id="hslPreviewCode">hsl(270, 75%, 60%)</span>
                    <span class="hslPreviewHex" id="hslPreviewHex">#994DE6</span>
                </div>

                <div class="hslInputRow">
                    <input type="text" id="hslInputVal" class="hslCssInput" value="hsl(270, 75%, 60%)" spellcheck="false">
                    <button type="button" class="hslCopyBtn" id="hslCopyBtn">
                        <i class="far fa-copy"></i> Copy CSS
                    </button>
                </div>
            </div>

            <!-- Right Sliders -->
            <div class="hslControls">
                <div class="hslSliderGroup">
                    <div class="hslSliderLabel">
                        <span><strong>Hue (H):</strong> <span id="hslTxtH">270</span>°</span>
                    </div>
                    <div class="hslSliderRow">
                        <input type="range" id="hslSliderH" class="hslRange" min="0" max="360" value="270">
                        <input type="number" id="hslNumH" class="hslNumInput" min="0" max="360" value="270">
                    </div>
                </div>

                <div class="hslSliderGroup">
                    <div class="hslSliderLabel">
                        <span><strong>Saturation (S):</strong> <span id="hslTxtS">75</span>%</span>
                    </div>
                    <div class="hslSliderRow">
                        <input type="range" id="hslSliderS" class="hslRange" min="0" max="100" value="75">
                        <input type="number" id="hslNumS" class="hslNumInput" min="0" max="100" value="75">
                    </div>
                </div>

                <div class="hslSliderGroup">
                    <div class="hslSliderLabel">
                        <span><strong>Lightness (L):</strong> <span id="hslTxtL">60</span>%</span>
                    </div>
                    <div class="hslSliderRow">
                        <input type="range" id="hslSliderL" class="hslRange" min="0" max="100" value="60">
                        <input type="number" id="hslNumL" class="hslNumInput" min="0" max="100" value="60">
                    </div>
                </div>

                <div class="hslSliderGroup">
                    <div class="hslSliderLabel">
                        <span><strong>Alpha Opacity (A):</strong> <span id="hslTxtA">1.00</span></span>
                    </div>
                    <div class="hslSliderRow">
                        <input type="range" id="hslSliderA" class="hslRange" min="0" max="100" value="100">
                        <input type="number" id="hslNumA" class="hslNumInput" min="0" max="1" step="0.05" value="1">
                    </div>
                </div>
            </div>
        </div>

        <!-- Presets -->
        <div class="hslPresets">
            <div class="hslPresetsTitle"><i class="fas fa-palette" style="color: #8b5cf6;"></i> Popular HSL Harmony Presets</div>
            <div class="hslPresetGrid" id="hslPresets">
                <!-- Populated via JS -->
            </div>
        </div>

        <div class="hslGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #8b5cf6;"></i> Why Designers Prefer HSL</h4>
            <ul class="hslGuideList">
                <li><strong>Intuitive Hue (0–360°):</strong> 0° = Red, 120° = Green, 240° = Blue, 300° = Magenta. Rotating the angle changes the root color without losing consistency.</li>
                <li><strong>Effortless Tonal Scales:</strong> Keep Hue & Saturation constant and simply increment Lightness (e.g., 20%, 40%, 60%, 80%) to generate perfect design system shades.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderH = document.getElementById('hslSliderH');
    const sliderS = document.getElementById('hslSliderS');
    const sliderL = document.getElementById('hslSliderL');
    const sliderA = document.getElementById('hslSliderA');

    const numH = document.getElementById('hslNumH');
    const numS = document.getElementById('hslNumS');
    const numL = document.getElementById('hslNumL');
    const numA = document.getElementById('hslNumA');

    const txtH = document.getElementById('hslTxtH');
    const txtS = document.getElementById('hslTxtS');
    const txtL = document.getElementById('hslTxtL');
    const txtA = document.getElementById('hslTxtA');

    const preview = document.getElementById('hslPreview');
    const previewCode = document.getElementById('hslPreviewCode');
    const previewHex = document.getElementById('hslPreviewHex');
    const inputVal = document.getElementById('hslInputVal');
    const copyBtn = document.getElementById('hslCopyBtn');
    const presetsGrid = document.getElementById('hslPresets');

    const presets = [
        [0, 84, 60], [24, 95, 53], [45, 93, 47], [142, 71, 45],
        [187, 92, 41], [217, 91, 60], [239, 84, 67], [270, 75, 60],
        [330, 81, 60], [222, 47, 11], [215, 25, 27], [215, 16, 47],
        [173, 80, 40], [84, 81, 44], [48, 96, 53], [220, 9, 46]
    ];

    presetsGrid.innerHTML = presets.map(c => `
        <div class="hslPresetSwatch" style="background: hsl(${c[0]}, ${c[1]}%, ${c[2]}%);" title="hsl(${c[0]}, ${c[1]}%, ${c[2]}%)" onclick="setFromHsl(${c[0]}, ${c[1]}, ${c[2]}, 1)"></div>
    `).join('');

    function hslToRgb(h, s, l) {
        s /= 100;
        l /= 100;
        const k = n => (n + h / 30) % 12;
        const a = s * Math.min(l, 1 - l);
        const f = n => l - a * Math.max(-1, Math.min(k(n) - 3, Math.min(9 - k(n), 1)));
        return {
            r: Math.round(255 * f(0)),
            g: Math.round(255 * f(8)),
            b: Math.round(255 * f(4))
        };
    }

    function toHex(n) {
        const hex = Math.max(0, Math.min(255, Math.round(n))).toString(16).toUpperCase();
        return hex.length === 1 ? '0' + hex : hex;
    }

    function update() {
        const h = parseInt(sliderH.value);
        const s = parseInt(sliderS.value);
        const l = parseInt(sliderL.value);
        const aVal = parseInt(sliderA.value);
        const a = (aVal / 100).toFixed(2);

        numH.value = h;
        numS.value = s;
        numL.value = l;
        numA.value = (aVal / 100);

        txtH.textContent = h;
        txtS.textContent = s;
        txtL.textContent = l;
        txtA.textContent = a;

        // Dynamic slider tracks
        sliderS.style.background = `linear-gradient(to right, hsl(${h}, 0%, ${l}%), hsl(${h}, 100%, ${l}%))`;
        sliderL.style.background = `linear-gradient(to right, #000, hsl(${h}, ${s}%, 50%), #fff)`;
        sliderA.style.background = `linear-gradient(to right, hsla(${h}, ${s}%, ${l}%, 0), hsla(${h}, ${s}%, ${l}%, 1))`;

        const rgb = hslToRgb(h, s, l);
        const hexStr = `#${toHex(rgb.r)}${toHex(rgb.g)}${toHex(rgb.b)}`;

        let cssVal = `hsl(${h}, ${s}%, ${l}%)`;
        if (aVal < 100) {
            cssVal = `hsla(${h}, ${s}%, ${l}%, ${a})`;
        }

        preview.style.background = `hsla(${h}, ${s}%, ${l}%, ${a})`;
        previewCode.textContent = cssVal;
        previewHex.textContent = hexStr;

        // Contrast
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        preview.style.color = (yiq >= 128 || aVal < 40) ? '#0f172a' : '#ffffff';

        inputVal.value = cssVal;
    }

    window.setFromHsl = function(h, s, l, a = 1) {
        sliderH.value = h;
        sliderS.value = s;
        sliderL.value = l;
        sliderA.value = Math.round(a * 100);
        update();
    };

    function syncNumToSlider(numInput, slider) {
        numInput.addEventListener('input', function() {
            slider.value = numInput.value;
            update();
        });
    }

    syncNumToSlider(numH, sliderH);
    syncNumToSlider(numS, sliderS);
    syncNumToSlider(numL, sliderL);

    numA.addEventListener('input', function() {
        sliderA.value = Math.round(parseFloat(numA.value || 1) * 100);
        update();
    });

    [sliderH, sliderS, sliderL, sliderA].forEach(s => s.addEventListener('input', update));

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(inputVal.value).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            copyBtn.style.background = '#16a34a';
            setTimeout(() => {
                copyBtn.innerHTML = orig;
                copyBtn.style.background = '#8b5cf6';
            }, 1800);
        });
    });

    update();
});
</script>

@endsection

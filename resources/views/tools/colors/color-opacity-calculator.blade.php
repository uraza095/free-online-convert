@extends('layouts.app', ['title' => 'Color Opacity Calculator - Alpha Channel & 8-Digit HEX8 Converter', 'platforms' => $platforms])

@section('content')
<style>
    .cocWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cocHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cocBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(236, 72, 153, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cocTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cocSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cocCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Checkerboard Transparency Preview Banner */
    .cocPreviewContainer {
        position: relative;
        height: 120px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 28px;
        background-color: #f1f5f9;
        background-image:
            linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
            linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 20px 20px;
        background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
        border: 1px solid rgba(0,0,0,0.08);
        box-shadow: inset 0 2px 6px rgba(0,0,0,0.04);
    }
    .cocPreviewOverlay {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 900;
        font-family: monospace;
        text-shadow: 0 1px 3px rgba(0,0,0,0.2);
        transition: background-color 0.15s;
    }

    /* Dual Control Sliders */
    .cocControlsGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 680px) {
        .cocControlsGrid { grid-template-columns: 1fr; }
    }
    .cocControlBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        background: #f8fafc;
    }
    .cocControlTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
    }
    .cocSlider {
        width: 100%;
        accent-color: #9333ea;
        cursor: pointer;
    }

    /* Quick Preset Percentage Pills */
    .cocPresetsBar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }
    .cocPresetPill {
        padding: 6px 14px;
        border-radius: 99px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cocPresetPill:hover {
        background: #9333ea;
        color: #ffffff;
        border-color: #9333ea;
    }

    /* Output Formats Grid */
    .cocSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cocOutputsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }
    .cocOutputCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cocOutputCard:hover {
        border-color: #9333ea;
        background: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    }
    .cocOutputVal {
        font-size: 15px;
        font-weight: 900;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 4px;
        word-break: break-all;
    }
    .cocOutputLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    .cocGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cocGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cocWrap">
    <div class="cocHeader">
        <div class="cocBadge"><i class="fas fa-droplet-half"></i> Alpha Channel & Transparency</div>
        <h1 class="cocTitle">Color Opacity Calculator</h1>
        <p class="cocSub">Convert color opacity and alpha transparency levels into 8-digit HEX (#RRGGBBAA), RGBA, HSLA, and Android ARGB hexadecimal codes.</p>
    </div>

    <div class="cocCard">
        <!-- Checkerboard Live Preview Banner -->
        <div class="cocPreviewContainer">
            <div class="cocPreviewOverlay" id="cocPreviewOverlay" style="background-color: rgba(147, 51, 234, 0.75); color: #ffffff;">
                rgba(147, 51, 234, 0.75) — 75% Opacity
            </div>
        </div>

        <!-- Dual Control Boxes -->
        <div class="cocControlsGrid">
            <!-- Base Color Picker -->
            <div class="cocControlBox">
                <div class="cocControlTitle">
                    <span>Base Solid Color</span>
                    <span id="cocHexDisplay">#9333EA</span>
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" id="cocPicker" style="width: 44px; height: 38px; border-radius: 8px; border: 1px solid #cbd5e1; padding: 2px; cursor: pointer;" value="#9333EA">
                    <input type="text" id="cocHexInput" style="flex: 1; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-weight: 800; font-family: monospace; font-size: 14px;" value="#9333EA" maxlength="7">
                </div>
            </div>

            <!-- Opacity Slider -->
            <div class="cocControlBox">
                <div class="cocControlTitle">
                    <span>Opacity Level</span>
                    <span id="cocPctDisplay">75% (Alpha: 0.75 / 191)</span>
                </div>
                <div style="margin-top: 10px;">
                    <input type="range" id="cocSlider" class="cocSlider" min="0" max="100" value="75">
                </div>
            </div>
        </div>

        <!-- Quick Preset Percentage Buttons -->
        <div class="cocPresetsBar">
            <div class="cocPresetPill" onclick="setOpacity(10)">10% Opacity</div>
            <div class="cocPresetPill" onclick="setOpacity(20)">20% Opacity</div>
            <div class="cocPresetPill" onclick="setOpacity(25)">25% Opacity (Quarter)</div>
            <div class="cocPresetPill" onclick="setOpacity(50)">50% Opacity (Half)</div>
            <div class="cocPresetPill" onclick="setOpacity(75)">75% Opacity</div>
            <div class="cocPresetPill" onclick="setOpacity(80)">80% Opacity</div>
            <div class="cocPresetPill" onclick="setOpacity(90)">90% Opacity</div>
            <div class="cocPresetPill" onclick="setOpacity(100)">100% Solid</div>
        </div>

        <!-- Formats Breakdown Grid -->
        <div class="cocSectionTitle">Calculated Transparent Color Formats (Click to Copy)</div>
        <div class="cocOutputsGrid">
            <div class="cocOutputCard" onclick="copyCardVal(this)">
                <div class="cocOutputVal" id="outHex8">#9333EABF</div>
                <div class="cocOutputLabel">8-Digit HEX8 (#RRGGBBAA)</div>
            </div>
            <div class="cocOutputCard" onclick="copyCardVal(this)">
                <div class="cocOutputVal" id="outRgba">rgba(147, 51, 234, 0.75)</div>
                <div class="cocOutputLabel">CSS RGBA</div>
            </div>
            <div class="cocOutputCard" onclick="copyCardVal(this)">
                <div class="cocOutputVal" id="outHsla">hsla(271°, 81%, 56%, 0.75)</div>
                <div class="cocOutputLabel">CSS HSLA</div>
            </div>
            <div class="cocOutputCard" onclick="copyCardVal(this)">
                <div class="cocOutputVal" id="outAndroid">#BF9333EA</div>
                <div class="cocOutputLabel">Android / Flutter ARGB (#AARRGGBB)</div>
            </div>
        </div>

        <div class="cocGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #9333ea;"></i> Hexadecimal Alpha Value Reference</h4>
            <ul class="cocGuideList">
                <li><strong>8-Digit CSS Hex (#RRGGBBAA):</strong> The last two hex digits represent the 8-bit alpha channel byte ($0 \text{ to } 255$). For example, $75\% \times 255 = 191 = \text{0xBF}$.</li>
                <li><strong>Android / Flutter (#AARRGGBB):</strong> The alpha byte is positioned at the start before red, green, and blue.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_7f52a1c3" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-palette"></i> Calculate Color Opacity
            </button>
            <button type="button" id="btnResetTool_7f52a1c3" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('cocPicker');
    const hexInput = document.getElementById('cocHexInput');
    const slider = document.getElementById('cocSlider');

    const previewOverlay = document.getElementById('cocPreviewOverlay');
    const hexDisplay = document.getElementById('cocHexDisplay');
    const pctDisplay = document.getElementById('cocPctDisplay');

    const outHex8 = document.getElementById('outHex8');
    const outRgba = document.getElementById('outRgba');
    const outHsla = document.getElementById('outHsla');
    const outAndroid = document.getElementById('outAndroid');

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 0, g: 0, b: 0 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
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

    function calculate() {
        const hex = hexInput.value;
        const opacityPct = parseInt(slider.value);
        const alphaFloat = (opacityPct / 100).toFixed(2);
        const alphaByte = Math.round((opacityPct / 100) * 255);
        const alphaHex = (alphaByte < 16 ? "0" : "") + alphaByte.toString(16).toUpperCase();

        const rgb = hexToRgb(hex);
        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);

        hexDisplay.textContent = hex;
        pctDisplay.textContent = `${opacityPct}% (Alpha: ${alphaFloat} / ${alphaByte})`;

        // Preview
        const rgbaVal = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${alphaFloat})`;
        previewOverlay.style.backgroundColor = rgbaVal;
        previewOverlay.textContent = `${rgbaVal} — ${opacityPct}% Opacity`;

        // Contrast text
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        previewOverlay.style.color = (yiq >= 128 && opacityPct > 40) ? '#0f172a' : '#ffffff';

        // Outputs
        const cleanHex = hex.replace('#', '').toUpperCase();
        outHex8.textContent = `#${cleanHex}${alphaHex}`;
        outRgba.textContent = rgbaVal;
        outHsla.textContent = `hsla(${hsl.h}°, ${hsl.s}%, ${hsl.l}%, ${alphaFloat})`;
        outAndroid.textContent = `#${alphaHex}${cleanHex}`;
    }

    window.setOpacity = function(pct) {
        slider.value = pct;
        calculate();
    };

    window.copyCardVal = function(el) {
        const valEl = el.querySelector('.cocOutputVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    picker.addEventListener('input', function() {
        hexInput.value = this.value.toUpperCase();
        calculate();
    });

    hexInput.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker.value = this.value;
            calculate();
        }
    });

    slider.addEventListener('input', calculate);

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_7f52a1c3');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_7f52a1c3');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection

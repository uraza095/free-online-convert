@extends('layouts.app', ['title' => 'CSS Color Generator - Generate CSS & Tailwind Color Codes', 'platforms' => $platforms])

@section('content')
<style>
    .ccgWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ccgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ccgBadge {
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
    .ccgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ccgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ccgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ccgGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .ccgGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .ccgPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .ccgPreviewBox {
        height: 200px;
        border-radius: 12px;
        background: #3B82F6;
        border: 1px solid rgba(0,0,0,0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 16px;
        text-align: center;
        color: #ffffff;
        box-shadow: inset 0 2px 8px rgba(0,0,0,0.06);
        transition: background 0.15s;
    }
    .ccgBoxHex {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.01em;
        margin-bottom: 4px;
    }
    .ccgBoxRgba {
        font-size: 13px;
        font-weight: 700;
        opacity: 0.9;
    }

    .ccgPickerRow {
        display: grid;
        grid-template-columns: 50px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .ccgNativePicker {
        width: 50px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 3px;
        background: #fff;
        cursor: pointer;
    }
    .ccgNativePicker::-webkit-color-swatch-wrapper { padding: 0; }
    .ccgNativePicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .ccgInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .ccgInput:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .ccgRandomBtn {
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: all 0.15s;
    }
    .ccgRandomBtn:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    /* Alpha Slider */
    .ccgAlphaBlock {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
    }
    .ccgAlphaHeader {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        margin-bottom: 6px;
    }
    .ccgRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        background: #e2e8f0;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .ccgRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        cursor: pointer;
        background: #2563eb;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }

    /* Outputs */
    .ccgOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .ccgOutputRow {
        display: grid;
        grid-template-columns: 120px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .ccgOutputLabel {
        font-size: 11.5px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .ccgOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
        font-family: monospace;
    }
    .ccgCopyBtn {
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
    .ccgCopyBtn:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .ccgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ccgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ccgWrap">
    <div class="ccgHeader">
        <div class="ccgBadge"><i class="fas fa-code"></i> Frontend CSS Snippet Engine</div>
        <h1 class="ccgTitle">CSS Color Generator</h1>
        <p class="ccgSub">Pick, formulate, and copy ready-to-use CSS color rules across Hex, RGBA, HSLA, modern OKLCH, CSS Custom Properties, and Tailwind CSS classes.</p>
    </div>

    <div class="ccgCard">
        <div class="ccgGrid">
            <!-- Left Preview Area -->
            <div class="ccgPreviewArea">
                <div class="ccgPreviewBox" id="ccgPreviewBox">
                    <div class="ccgBoxHex" id="ccgBoxHex">#3B82F6</div>
                    <div class="ccgBoxRgba" id="ccgBoxRgba">rgba(59, 130, 246, 1)</div>
                </div>

                <div class="ccgPickerRow">
                    <input type="color" id="ccgPicker" class="ccgNativePicker" value="#3b82f6">
                    <input type="text" id="ccgInput" class="ccgInput" value="#3B82F6" placeholder="#3B82F6" spellcheck="false">
                    <button type="button" class="ccgRandomBtn" id="ccgRandomBtn" title="Random Color">
                        <i class="fas fa-dice"></i>
                    </button>
                </div>

                <!-- Alpha Transparency Slider -->
                <div class="ccgAlphaBlock">
                    <div class="ccgAlphaHeader">
                        <span>OPACITY / ALPHA</span>
                        <span id="ccgAlphaVal">100%</span>
                    </div>
                    <input type="range" id="ccgAlpha" class="ccgRange" min="0" max="100" value="100">
                </div>
            </div>

            <!-- Right Results Area -->
            <div>
                <div class="ccgOutputs">
                    <div class="ccgOutputRow">
                        <span class="ccgOutputLabel">CSS HEX</span>
                        <input type="text" id="outHex" class="ccgOutputVal" value="#3B82F6" readonly>
                        <button type="button" class="ccgCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="ccgOutputRow">
                        <span class="ccgOutputLabel">CSS RGBA</span>
                        <input type="text" id="outRgba" class="ccgOutputVal" value="rgba(59, 130, 246, 1)" readonly>
                        <button type="button" class="ccgCopyBtn" onclick="copyField('outRgba', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="ccgOutputRow">
                        <span class="ccgOutputLabel">CSS HSLA</span>
                        <input type="text" id="outHsla" class="ccgOutputVal" value="hsla(217, 91%, 60%, 1)" readonly>
                        <button type="button" class="ccgCopyBtn" onclick="copyField('outHsla', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="ccgOutputRow">
                        <span class="ccgOutputLabel">MODERN OKLCH</span>
                        <input type="text" id="outOklch" class="ccgOutputVal" value="oklch(0.62 0.18 250)" readonly>
                        <button type="button" class="ccgCopyBtn" onclick="copyField('outOklch', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="ccgOutputRow">
                        <span class="ccgOutputLabel">CSS VARIABLE</span>
                        <input type="text" id="outVar" class="ccgOutputVal" value="--color-primary: #3B82F6;" readonly>
                        <button type="button" class="ccgCopyBtn" onclick="copyField('outVar', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="ccgOutputRow">
                        <span class="ccgOutputLabel">BACKGROUND RULE</span>
                        <input type="text" id="outBg" class="ccgOutputVal" value="background-color: #3B82F6;" readonly>
                        <button type="button" class="ccgCopyBtn" onclick="copyField('outBg', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="ccgOutputRow">
                        <span class="ccgOutputLabel">BORDER RULE</span>
                        <input type="text" id="outBorder" class="ccgOutputVal" value="border: 1px solid #3B82F6;" readonly>
                        <button type="button" class="ccgCopyBtn" onclick="copyField('outBorder', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="ccgOutputRow">
                        <span class="ccgOutputLabel">TAILWIND CLASS</span>
                        <input type="text" id="outTw" class="ccgOutputVal" value="bg-[#3B82F6] text-white" readonly>
                        <button type="button" class="ccgCopyBtn" onclick="copyField('outTw', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="ccgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #2563eb;"></i> Modern CSS Color Formats</h4>
            <ul class="ccgGuideList">
                <li><strong>OKLCH:</strong> Provides perceptual uniformity across brightness changes, ensuring contrast holds up accurately when modifying lightness in modern browsers.</li>
                <li><strong>Custom Properties:</strong> Use `--color-name` declarations to create centralized design tokens for design systems and CSS theming.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ccgInput');
    const picker = document.getElementById('ccgPicker');
    const alphaRng = document.getElementById('ccgAlpha');
    const alphaVal = document.getElementById('ccgAlphaVal');
    const randomBtn = document.getElementById('ccgRandomBtn');

    const previewBox = document.getElementById('ccgPreviewBox');
    const boxHex = document.getElementById('ccgBoxHex');
    const boxRgba = document.getElementById('ccgBoxRgba');

    const outHex = document.getElementById('outHex');
    const outRgba = document.getElementById('outRgba');
    const outHsla = document.getElementById('outHsla');
    const outOklch = document.getElementById('outOklch');
    const outVar = document.getElementById('outVar');
    const outBg = document.getElementById('outBg');
    const outBorder = document.getElementById('outBorder');
    const outTw = document.getElementById('outTw');

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x + x).join('');
        if (clean.length !== 6) return null;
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

    function update() {
        const hex = input.value.trim();
        const rgb = hexToRgb(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const a = parseInt(alphaRng.value) / 100;
        alphaVal.textContent = `${alphaRng.value}%`;

        const formattedHex = hex.startsWith('#') ? hex.toUpperCase() : '#' + hex.toUpperCase();
        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);

        const rgbaStr = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${a})`;
        const hslaStr = `hsla(${hsl.h}, ${hsl.s}%, ${hsl.l}%, ${a})`;

        // Approximate OKLCH
        const oklchL = (hsl.l / 100).toFixed(2);
        const oklchC = ((hsl.s / 100) * 0.25).toFixed(2);
        const oklchStr = `oklch(${oklchL} ${oklchC} ${hsl.h}${a < 1 ? ' / ' + a : ''})`;

        previewBox.style.background = rgbaStr;
        boxHex.textContent = formattedHex;
        boxRgba.textContent = rgbaStr;

        outHex.value = formattedHex;
        outRgba.value = rgbaStr;
        outHsla.value = hslaStr;
        outOklch.value = oklchStr;
        outVar.value = `--color-primary: ${formattedHex};`;
        outBg.value = `background-color: ${rgbaStr};`;
        outBorder.value = `border: 1px solid ${rgbaStr};`;
        outTw.value = `bg-[${formattedHex}] text-white`;

        // Contrast
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        previewBox.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = formattedHex.substring(0, 7);
        }
    }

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

    input.addEventListener('input', update);
    alphaRng.addEventListener('input', update);

    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        update();
    });

    randomBtn.addEventListener('click', function() {
        const rHex = '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        input.value = rHex;
        picker.value = rHex;
        update();
    });

    update();
});
</script>

@endsection

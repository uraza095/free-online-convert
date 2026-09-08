@extends('layouts.app', ['title' => 'HEX to HSL Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .hthWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hthHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hthBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hthTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hthSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hthCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .hthGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .hthGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .hthPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .hthPreviewBox {
        height: 180px;
        border-radius: 12px;
        background: #9333EA;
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
    .hthPickerRow {
        display: grid;
        grid-template-columns: 50px 1fr;
        gap: 10px;
        align-items: center;
    }
    .hthNativePicker {
        width: 50px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 3px;
        background: #fff;
        cursor: pointer;
    }
    .hthNativePicker::-webkit-color-swatch-wrapper { padding: 0; }
    .hthNativePicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .hthInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .hthInput:focus {
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }

    /* Right Channels */
    .hthChannelsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    .hthChannelCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .hthChannelKey {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        letter-spacing: 0.1em;
        margin-bottom: 6px;
    }
    .hthChannelVal {
        font-size: 30px;
        font-weight: 800;
        color: #9333ea;
        line-height: 1;
    }

    /* Outputs */
    .hthOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .hthOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .hthOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .hthOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .hthCopyBtn {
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
    .hthCopyBtn:hover {
        background: #9333ea;
        border-color: #9333ea;
        color: #fff;
    }

    .hthGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hthGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .hthGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hthWrap">
    <div class="hthHeader">
        <div class="hthBadge"><i class="fas fa-arrows-rotate"></i> Color Space Conversion</div>
        <h1 class="hthTitle">HEX to HSL Converter</h1>
        <p class="hthSub">Convert Hexadecimal colors (#RRGGBB) into Hue (0–360°), Saturation (0–100%), and Lightness (0–100%) values for modern CSS design systems.</p>
    </div>

    <div class="hthCard">
        <div class="hthGrid">
            <!-- Left Preview -->
            <div class="hthPreviewArea">
                <div class="hthPreviewBox" id="hthPreviewBox">
                    <span id="hthPreviewHex">#9333EA</span>
                </div>

                <div class="hthPickerRow">
                    <input type="color" id="hthPicker" class="hthNativePicker" value="#9333EA">
                    <input type="text" id="hthInput" class="hthInput" value="#9333EA" placeholder="#9333EA" spellcheck="false">
                </div>
            </div>

            <!-- Right Results -->
            <div>
                <div class="hthChannelsGrid">
                    <div class="hthChannelCard">
                        <div class="hthChannelKey">HUE (H)</div>
                        <div class="hthChannelVal" id="hthValH">271°</div>
                    </div>
                    <div class="hthChannelCard">
                        <div class="hthChannelKey">SATURATION (S)</div>
                        <div class="hthChannelVal" id="hthValS">81%</div>
                    </div>
                    <div class="hthChannelCard">
                        <div class="hthChannelKey">LIGHTNESS (L)</div>
                        <div class="hthChannelVal" id="hthValL">56%</div>
                    </div>
                </div>

                <div class="hthOutputs">
                    <div class="hthOutputRow">
                        <span class="hthOutputLabel">CSS HSL</span>
                        <input type="text" id="outCssHsl" class="hthOutputVal" value="hsl(271, 81%, 56%)" readonly>
                        <button type="button" class="hthCopyBtn" onclick="copyInput('outCssHsl', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hthOutputRow">
                        <span class="hthOutputLabel">HSLA</span>
                        <input type="text" id="outCssHsla" class="hthOutputVal" value="hsla(271, 81%, 56%, 1)" readonly>
                        <button type="button" class="hthCopyBtn" onclick="copyInput('outCssHsla', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hthOutputRow">
                        <span class="hthOutputLabel">CSS RGB</span>
                        <input type="text" id="outCssRgb" class="hthOutputVal" value="rgb(147, 51, 234)" readonly>
                        <button type="button" class="hthCopyBtn" onclick="copyInput('outCssRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="hthGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #9333ea;"></i> Why Convert HEX to HSL?</h4>
            <ul class="hthGuideList">
                <li><strong>Intuitive Theming:</strong> HSL makes generating lighter hover tints (increasing Lightness) or darker active shades far simpler than calculating hex offsets.</li>
                <li><strong>Design Tokens:</strong> You can keep constant Hue angles across your design system while toggling dark mode via Lightness percentages.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('hthInput');
    const picker = document.getElementById('hthPicker');
    const previewBox = document.getElementById('hthPreviewBox');
    const previewHex = document.getElementById('hthPreviewHex');

    const valH = document.getElementById('hthValH');
    const valS = document.getElementById('hthValS');
    const valL = document.getElementById('hthValL');

    const outCssHsl = document.getElementById('outCssHsl');
    const outCssHsla = document.getElementById('outCssHsla');
    const outCssRgb = document.getElementById('outCssRgb');

    function parseHex(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) {
            clean = clean.split('').map(x => x + x).join('');
        }
        if (clean.length === 6) {
            return {
                r: parseInt(clean.substring(0, 2), 16),
                g: parseInt(clean.substring(2, 4), 16),
                b: parseInt(clean.substring(4, 6), 16),
                a: 1
            };
        }
        if (clean.length === 8) {
            return {
                r: parseInt(clean.substring(0, 2), 16),
                g: parseInt(clean.substring(2, 4), 16),
                b: parseInt(clean.substring(4, 6), 16),
                a: (parseInt(clean.substring(6, 8), 16) / 255).toFixed(2)
            };
        }
        return null;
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

    function update(hex) {
        const rgb = parseHex(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);

        valH.textContent = `${hsl.h}°`;
        valS.textContent = `${hsl.s}%`;
        valL.textContent = `${hsl.l}%`;

        const hexFormatted = hex.startsWith('#') ? hex.toUpperCase() : '#' + hex.toUpperCase();
        previewHex.textContent = hexFormatted;

        outCssHsl.value = `hsl(${hsl.h}, ${hsl.s}%, ${hsl.l}%)`;
        outCssHsla.value = `hsla(${hsl.h}, ${hsl.s}%, ${hsl.l}%, ${rgb.a})`;
        outCssRgb.value = rgb.a < 1 ? `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${rgb.a})` : `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;

        previewBox.style.background = `hsl(${hsl.h}, ${hsl.s}%, ${hsl.l}%)`;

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

    update('#9333EA');
});
</script>

@endsection

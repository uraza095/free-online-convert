@extends('layouts.app', ['title' => 'HEX to HSV Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
<style>
    .hvhWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hvhHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hvhBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hvhTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hvhSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hvhCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .hvhGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .hvhGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .hvhPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .hvhPreviewBox {
        height: 180px;
        border-radius: 12px;
        background: #EC4899;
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
    .hvhPickerRow {
        display: grid;
        grid-template-columns: 50px 1fr;
        gap: 10px;
        align-items: center;
    }
    .hvhNativePicker {
        width: 50px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 3px;
        background: #fff;
        cursor: pointer;
    }
    .hvhNativePicker::-webkit-color-swatch-wrapper { padding: 0; }
    .hvhNativePicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .hvhInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .hvhInput:focus {
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(219, 39, 119, 0.15);
    }

    /* Right Channels */
    .hvhChannelsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    .hvhChannelCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .hvhChannelKey {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        letter-spacing: 0.1em;
        margin-bottom: 6px;
    }
    .hvhChannelVal {
        font-size: 30px;
        font-weight: 800;
        color: #db2777;
        line-height: 1;
    }

    /* Outputs */
    .hvhOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .hvhOutputRow {
        display: grid;
        grid-template-columns: 90px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .hvhOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .hvhOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .hvhCopyBtn {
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
    .hvhCopyBtn:hover {
        background: #db2777;
        border-color: #db2777;
        color: #fff;
    }

    .hvhGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hvhGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .hvhGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hvhWrap">
    <div class="hvhHeader">
        <div class="hvhBadge"><i class="fas fa-arrows-rotate"></i> Color Space Conversion</div>
        <h1 class="hvhTitle">HEX to HSV Converter</h1>
        <p class="hvhSub">Convert Hexadecimal colors (#RRGGBB) into Hue (0–360°), Saturation (0–100%), and Value / Brightness (0–100%) for Figma, Photoshop, and UI design.</p>
    </div>

    <div class="hvhCard">
        <div class="hvhGrid">
            <!-- Left Preview -->
            <div class="hvhPreviewArea">
                <div class="hvhPreviewBox" id="hvhPreviewBox">
                    <span id="hvhPreviewHex">#EC4899</span>
                </div>

                <div class="hvhPickerRow">
                    <input type="color" id="hvhPicker" class="hvhNativePicker" value="#EC4899">
                    <input type="text" id="hvhInput" class="hvhInput" value="#EC4899" placeholder="#EC4899" spellcheck="false">
                </div>
            </div>

            <!-- Right Results -->
            <div>
                <div class="hvhChannelsGrid">
                    <div class="hvhChannelCard">
                        <div class="hvhChannelKey">HUE (H)</div>
                        <div class="hvhChannelVal" id="hvhValH">330°</div>
                    </div>
                    <div class="hvhChannelCard">
                        <div class="hvhChannelKey">SATURATION (S)</div>
                        <div class="hvhChannelVal" id="hvhValS">70%</div>
                    </div>
                    <div class="hvhChannelCard">
                        <div class="hvhChannelKey">VALUE / BRIGHT (V)</div>
                        <div class="hvhChannelVal" id="hvhValV">93%</div>
                    </div>
                </div>

                <div class="hvhOutputs">
                    <div class="hvhOutputRow">
                        <span class="hvhOutputLabel">HSV CODE</span>
                        <input type="text" id="outHsv" class="hvhOutputVal" value="hsv(330, 70%, 93%)" readonly>
                        <button type="button" class="hvhCopyBtn" onclick="copyInput('outHsv', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hvhOutputRow">
                        <span class="hvhOutputLabel">HSB CODE</span>
                        <input type="text" id="outHsb" class="hvhOutputVal" value="hsb(330, 70%, 93%)" readonly>
                        <button type="button" class="hvhCopyBtn" onclick="copyInput('outHsb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hvhOutputRow">
                        <span class="hvhOutputLabel">CSS RGB</span>
                        <input type="text" id="outRgb" class="hvhOutputVal" value="rgb(236, 72, 153)" readonly>
                        <button type="button" class="hvhCopyBtn" onclick="copyInput('outRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="hvhGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #db2777;"></i> Why Use HSV/HSB in Design?</h4>
            <ul class="hvhGuideList">
                <li><strong>Photoshop & Figma Alignment:</strong> Graphic suites configure color panels around HSB (Hue, Saturation, Brightness), which matches the HSV color coordinate model.</li>
                <li><strong>Tints and Shades:</strong> Lowering Brightness generates realistic drop shadows, while lowering Saturation creates sophisticated pastel variants without shifting the baseline Hue.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('hvhInput');
    const picker = document.getElementById('hvhPicker');
    const previewBox = document.getElementById('hvhPreviewBox');
    const previewHex = document.getElementById('hvhPreviewHex');

    const valH = document.getElementById('hvhValH');
    const valS = document.getElementById('hvhValS');
    const valV = document.getElementById('hvhValV');

    const outHsv = document.getElementById('outHsv');
    const outHsb = document.getElementById('outHsb');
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

    function rgbToHsv(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, v = max;
        const d = max - min;
        s = max === 0 ? 0 : d / max;
        if (max === min) {
            h = 0;
        } else {
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return {
            h: Math.round(h * 360),
            s: Math.round(s * 100),
            v: Math.round(v * 100)
        };
    }

    function update(hex) {
        const rgb = parseHex(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const hsv = rgbToHsv(rgb.r, rgb.g, rgb.b);

        valH.textContent = `${hsv.h}°`;
        valS.textContent = `${hsv.s}%`;
        valV.textContent = `${hsv.v}%`;

        const hexFormatted = hex.startsWith('#') ? hex.toUpperCase() : '#' + hex.toUpperCase();
        previewHex.textContent = hexFormatted;

        const hsvStr = `hsv(${hsv.h}, ${hsv.s}%, ${hsv.v}%)`;
        const hsbStr = `hsb(${hsv.h}, ${hsv.s}%, ${hsv.v}%)`;
        const rgbStr = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;

        outHsv.value = hsvStr;
        outHsb.value = hsbStr;
        outRgb.value = rgbStr;

        previewBox.style.background = hexFormatted;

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

    update('#EC4899');
});
</script>

@endsection

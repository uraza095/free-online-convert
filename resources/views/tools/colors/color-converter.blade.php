@extends('layouts.app', ['title' => 'Color Converter - Universal HEX, RGB, HSL, HSV, CMYK & LAB Converter', 'platforms' => $platforms])

@section('content')
<style>
    .ccvWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ccvHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ccvBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.1) 0%, rgba(99, 102, 241, 0.1) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ccvTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ccvSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ccvCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Universal Input Bar */
    .ccvInputCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .ccvInputLabel {
        font-size: 13.5px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 8px;
        display: block;
    }
    .ccvInputRow {
        display: grid;
        grid-template-columns: 56px 1fr;
        gap: 12px;
        align-items: center;
    }
    .ccvColorPickerNative {
        width: 56px;
        height: 48px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 3px;
        background: #fff;
        cursor: pointer;
    }
    .ccvColorPickerNative::-webkit-color-swatch-wrapper { padding: 0; }
    .ccvColorPickerNative::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .ccvUniversalInput {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        transition: all 0.15s;
    }
    .ccvUniversalInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Formats Conversion Grid */
    .ccvGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 720px) {
        .ccvGrid { grid-template-columns: 1fr; }
    }

    .ccvFormatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ccvFormatMeta {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .ccvFormatName {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .ccvFormatValue {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        font-family: inherit;
    }
    .ccvCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 7px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ccvCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .ccvGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ccvGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ccvGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ccvWrap">
    <div class="ccvHeader">
        <div class="ccvBadge"><i class="fas fa-arrows-rotate"></i> Universal Color Conversion Engine</div>
        <h1 class="ccvTitle">Color Converter</h1>
        <p class="ccvSub">Convert any color format (HEX, RGB, HSL, HSV, CMYK, LAB) with smart auto-detection, live visual preview, and CSS copy buttons.</p>
    </div>

    <div class="ccvCard">
        <div class="ccvInputCard">
            <label class="ccvInputLabel">Enter Any Color Value (HEX, RGB, HSL, CMYK, or CSS Name):</label>
            <div class="ccvInputRow">
                <input type="color" id="ccvPicker" class="ccvColorPickerNative" value="#3B82F6">
                <input type="text" id="ccvInput" class="ccvUniversalInput" value="#3B82F6" placeholder="e.g., #3B82F6, rgb(59, 130, 246), hsl(217, 91%, 60%)...">
            </div>
        </div>

        <div class="ccvGrid">
            <!-- HEX -->
            <div class="ccvFormatBox">
                <div class="ccvFormatMeta">
                    <span class="ccvFormatName">HEX (Hexadecimal)</span>
                    <span class="ccvFormatValue" id="valHex">#3B82F6</span>
                </div>
                <button type="button" class="ccvCopyBtn" onclick="copyVal('valHex', this)">
                    <i class="far fa-copy"></i> Copy
                </button>
            </div>

            <!-- RGB -->
            <div class="ccvFormatBox">
                <div class="ccvFormatMeta">
                    <span class="ccvFormatName">RGB (Red, Green, Blue)</span>
                    <span class="ccvFormatValue" id="valRgb">rgb(59, 130, 246)</span>
                </div>
                <button type="button" class="ccvCopyBtn" onclick="copyVal('valRgb', this)">
                    <i class="far fa-copy"></i> Copy
                </button>
            </div>

            <!-- HSL -->
            <div class="ccvFormatBox">
                <div class="ccvFormatMeta">
                    <span class="ccvFormatName">HSL (Hue, Saturation, Lightness)</span>
                    <span class="ccvFormatValue" id="valHsl">hsl(217, 91%, 60%)</span>
                </div>
                <button type="button" class="ccvCopyBtn" onclick="copyVal('valHsl', this)">
                    <i class="far fa-copy"></i> Copy
                </button>
            </div>

            <!-- HSV / HSB -->
            <div class="ccvFormatBox">
                <div class="ccvFormatMeta">
                    <span class="ccvFormatName">HSV / HSB</span>
                    <span class="ccvFormatValue" id="valHsv">hsv(217, 76%, 96%)</span>
                </div>
                <button type="button" class="ccvCopyBtn" onclick="copyVal('valHsv', this)">
                    <i class="far fa-copy"></i> Copy
                </button>
            </div>

            <!-- CMYK -->
            <div class="ccvFormatBox">
                <div class="ccvFormatMeta">
                    <span class="ccvFormatName">CMYK (Print Inks)</span>
                    <span class="ccvFormatValue" id="valCmyk">cmyk(76%, 47%, 0%, 4%)</span>
                </div>
                <button type="button" class="ccvCopyBtn" onclick="copyVal('valCmyk', this)">
                    <i class="far fa-copy"></i> Copy
                </button>
            </div>

            <!-- CIE LAB -->
            <div class="ccvFormatBox">
                <div class="ccvFormatMeta">
                    <span class="ccvFormatName">CIE-LAB (Perceptual)</span>
                    <span class="ccvFormatValue" id="valLab">lab(56, 14, -65)</span>
                </div>
                <button type="button" class="ccvCopyBtn" onclick="copyVal('valLab', this)">
                    <i class="far fa-copy"></i> Copy
                </button>
            </div>
        </div>

        <div class="ccvGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Supported Color Systems</h4>
            <ul class="ccvGuideList">
                <li><strong>Web & Digital UI:</strong> HEX and RGB are standard across CSS stylesheets, web design, and digital canvas displays.</li>
                <li><strong>Design & Color Harmonies:</strong> HSL and HSV allow you to adjust saturation and lightness while maintaining color identity.</li>
                <li><strong>Physical Printing:</strong> CMYK calculates cyan, magenta, yellow, and black ink percentages for physical printing.</li>
                <li><strong>CIE-LAB:</strong> Device-independent color space based on human visual perception (L = Lightness, a = Green/Red, b = Blue/Yellow).</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ccvInput');
    const picker = document.getElementById('ccvPicker');

    const valHex = document.getElementById('valHex');
    const valRgb = document.getElementById('valRgb');
    const valHsl = document.getElementById('valHsl');
    const valHsv = document.getElementById('valHsv');
    const valCmyk = document.getElementById('valCmyk');
    const valLab = document.getElementById('valLab');

    function hexToRgb(hex) {
        let c = hex.replace('#', '').trim();
        if (c.length === 3) c = c.split('').map(x => x + x).join('');
        const num = parseInt(c, 16);
        return {
            r: (num >> 16) & 255,
            g: (num >> 8) & 255,
            b: num & 255
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const h = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return h.length === 1 ? "0" + h : h;
        }).join('').toUpperCase();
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
        return { h: Math.round(h * 360), s: Math.round(s * 100), v: Math.round(v * 100) };
    }

    function rgbToCmyk(r, g, b) {
        if (r === 0 && g === 0 && b === 0) return { c: 0, m: 0, y: 0, k: 100 };
        const rP = r / 255, gP = g / 255, bP = b / 255;
        const k = 1 - Math.max(rP, gP, bP);
        const c = (1 - rP - k) / (1 - k);
        const m = (1 - gP - k) / (1 - k);
        const y = (1 - bP - k) / (1 - k);
        return { c: Math.round(c * 100), m: Math.round(m * 100), y: Math.round(y * 100), k: Math.round(k * 100) };
    }

    function rgbToLab(r, g, b) {
        // RGB to XYZ
        let r1 = r / 255, g1 = g / 255, b1 = b / 255;
        r1 = (r1 > 0.04045) ? Math.pow((r1 + 0.055) / 1.055, 2.4) : r1 / 12.92;
        g1 = (g1 > 0.04045) ? Math.pow((g1 + 0.055) / 1.055, 2.4) : g1 / 12.92;
        b1 = (b1 > 0.04045) ? Math.pow((b1 + 0.055) / 1.055, 2.4) : b1 / 12.92;

        let x = (r1 * 0.4124 + g1 * 0.3576 + b1 * 0.1805) / 0.95047;
        let y = (r1 * 0.2126 + g1 * 0.7152 + b1 * 0.0722) / 1.00000;
        let z = (r1 * 0.0193 + g1 * 0.1192 + b1 * 0.9505) / 1.08883;

        x = (x > 0.008856) ? Math.pow(x, 1/3) : (7.787 * x) + 16/116;
        y = (y > 0.008856) ? Math.pow(y, 1/3) : (7.787 * y) + 16/116;
        z = (z > 0.008856) ? Math.pow(z, 1/3) : (7.787 * z) + 16/116;

        return {
            l: Math.round((116 * y) - 16),
            a: Math.round(500 * (x - y)),
            b: Math.round(200 * (y - z))
        };
    }

    function parseAnyColor(str) {
        const dummy = document.createElement('div');
        dummy.style.color = str;
        document.body.appendChild(dummy);
        const computed = window.getComputedStyle(dummy).color;
        document.body.removeChild(dummy);

        const m = computed.match(/rgba?\s*\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/i);
        if (m) {
            return { r: parseInt(m[1]), g: parseInt(m[2]), b: parseInt(m[3]) };
        }
        return null;
    }

    function updateOutputs(r, g, b) {
        const hex = rgbToHex(r, g, b);
        const hsl = rgbToHsl(r, g, b);
        const hsv = rgbToHsv(r, g, b);
        const cmyk = rgbToCmyk(r, g, b);
        const lab = rgbToLab(r, g, b);

        valHex.textContent = hex;
        valRgb.textContent = `rgb(${r}, ${g}, ${b})`;
        valHsl.textContent = `hsl(${hsl.h}, ${hsl.s}%, ${hsl.l}%)`;
        valHsv.textContent = `hsv(${hsv.h}, ${hsv.s}%, ${hsv.v}%)`;
        valCmyk.textContent = `cmyk(${cmyk.c}%, ${cmyk.m}%, ${cmyk.y}%, ${cmyk.k}%)`;
        valLab.textContent = `lab(${lab.l}, ${lab.a}, ${lab.b})`;

        picker.value = hex;
    }

    window.copyVal = function(elemId, btn) {
        const text = document.getElementById(elemId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#fff';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#fff';
                btn.style.borderColor = '#cbd5e1';
                btn.style.color = '#334155';
            }, 1800);
        });
    };

    input.addEventListener('input', function() {
        const rgb = parseAnyColor(input.value.trim());
        if (rgb) {
            updateOutputs(rgb.r, rgb.g, rgb.b);
        }
    });

    picker.addEventListener('input', function() {
        input.value = picker.value;
        const rgb = hexToRgb(picker.value);
        updateOutputs(rgb.r, rgb.g, rgb.b);
    });

    updateOutputs(59, 130, 246);
});
</script>

@endsection

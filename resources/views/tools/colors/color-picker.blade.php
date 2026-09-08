@extends('layouts.app', ['title' => $tool['label'] ?? 'Color Picker - Interactive HEX, RGB, HSL, HSV & CMYK Converter', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <style>
        .cpWrap {
            max-width: 1080px;
            margin: 0 auto 30px auto;
            font-family: inherit;
        }
        .cpHeader {
            text-align: center;
            margin-bottom: 28px;
        }
        .cpBadge {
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
        .cpTitle {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 0 0 10px;
            color: #0f172a;
        }
        .cpSub {
            font-size: 15px;
            color: #64748b;
            max-width: 680px;
            margin: 0 auto;
            line-height: 1.5;
        }
        .cpCard {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
            margin-bottom: 24px;
        }

        .cpMainGrid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 28px;
            align-items: start;
        }
        @media (max-width: 900px) {
            .cpMainGrid { grid-template-columns: 1fr; }
        }

        /* Left side: Visual preview & picker */
        .cpVisualBox {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .cpBigPreview {
            height: 180px;
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            background: #33e698;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #0f172a;
            font-weight: 800;
            font-size: 22px;
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.06);
            transition: background 0.1s;
        }
        .cpPreviewSub {
            font-size: 13px;
            font-weight: 600;
            opacity: 0.8;
            margin-top: 4px;
        }
        .cpPickerWrap {
            display: flex;
            gap: 10px;
        }
        .cpNativePicker {
            flex: 1;
            height: 46px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 4px;
            background: #ffffff;
            cursor: pointer;
            outline: none;
        }
        .cpNativePicker::-webkit-color-swatch-wrapper { padding: 0; }
        .cpNativePicker::-webkit-color-swatch { border-radius: 6px; border: 0; }
        .cpEyeBtn {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 0 16px;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s;
        }
        .cpEyeBtn:hover {
            border-color: #0284c7;
            color: #0284c7;
            background: #f0f9ff;
        }

        /* Right side: Multi-format code outputs */
        .cpFormatsList {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .cpFormatRow {
            display: grid;
            grid-template-columns: 80px 1fr 44px;
            gap: 10px;
            align-items: center;
        }
        .cpFormatLabel {
            font-size: 13px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
        }
        .cpInput {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: all 0.15s;
            font-family: inherit;
        }
        .cpInput:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }
        .cpCopyBtn {
            height: 42px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: all 0.15s;
        }
        .cpCopyBtn:hover {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }

        /* Shades and Tints Palette */
        .cpPaletteSection {
            margin-top: 26px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
        }
        .cpPaletteTitle {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .cpSwatchesRow {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 8px;
        }
        @media (max-width: 640px) {
            .cpSwatchesRow { grid-template-columns: repeat(5, 1fr); }
        }
        .cpSwatch {
            height: 44px;
            border-radius: 8px;
            border: 1px solid rgba(0,0,0,0.08);
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            position: relative;
        }
        .cpSwatch:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.12);
        }

        .cpGuideBox {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px;
            margin-top: 24px;
        }
        .cpGuideBox h4 {
            margin: 0 0 12px;
            font-size: 15px;
            color: #0f172a;
        }
        .cpGuideList {
            margin: 0;
            padding-left: 20px;
            color: #475569;
            font-size: 13.5px;
            line-height: 1.6;
        }
    </style>

    <div class="cpWrap" data-hex="{{ $initialHex ?? '' }}">
        <div class="cpHeader">
            <div class="cpBadge"><i class="fas fa-palette"></i> Professional Color Suite</div>
            <h1 class="cpTitle">Color Picker & Converter</h1>
            <p class="cpSub">Pick any color to instantly calculate and convert between HEX, RGB, HSL, HSV, and CMYK with a live preview, shades generator, and 1-click clipboard copy.</p>
        </div>

        <div class="cpCard">
            <div class="cpMainGrid">
                <!-- Left Visual Area -->
                <div class="cpVisualBox">
                    <div class="cpBigPreview" id="cpBigPreview">
                        <span id="cpPreviewHex">#33e698</span>
                        <span class="cpPreviewSub" id="cpPreviewRgb">rgb(51, 230, 152)</span>
                    </div>

                    <div class="cpPickerWrap">
                        <input id="cpNativePicker" class="cpNativePicker" type="color" value="#33e698">
                        <button type="button" class="cpEyeBtn" id="cpEyeDropperBtn" title="Pick color from any pixel on your screen">
                            <i class="fas fa-eye-dropper"></i> Eyedropper
                        </button>
                    </div>
                </div>

                <!-- Right Formats Area -->
                <div class="cpFormatsList">
                    <div class="cpFormatRow">
                        <span class="cpFormatLabel">HEX</span>
                        <input id="cpHexInput" class="cpInput" type="text" value="#33e698" spellcheck="false">
                        <button type="button" class="cpCopyBtn" onclick="copyFormat('cpHexInput', this)" title="Copy HEX">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="cpFormatRow">
                        <span class="cpFormatLabel">RGB</span>
                        <input id="cpRgbInput" class="cpInput" type="text" value="rgb(51, 230, 152)" spellcheck="false">
                        <button type="button" class="cpCopyBtn" onclick="copyFormat('cpRgbInput', this)" title="Copy RGB">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="cpFormatRow">
                        <span class="cpFormatLabel">HSL</span>
                        <input id="cpHslInput" class="cpInput" type="text" value="hsl(154, 78%, 55%)" spellcheck="false">
                        <button type="button" class="cpCopyBtn" onclick="copyFormat('cpHslInput', this)" title="Copy HSL">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="cpFormatRow">
                        <span class="cpFormatLabel">HSV</span>
                        <input id="cpHsvInput" class="cpInput" type="text" value="hsv(154, 78%, 90%)" spellcheck="false">
                        <button type="button" class="cpCopyBtn" onclick="copyFormat('cpHsvInput', this)" title="Copy HSV">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="cpFormatRow">
                        <span class="cpFormatLabel">CMYK</span>
                        <input id="cpCmykInput" class="cpInput" type="text" value="cmyk(78%, 0%, 34%, 10%)" spellcheck="false">
                        <button type="button" class="cpCopyBtn" onclick="copyFormat('cpCmykInput', this)" title="Copy CMYK">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Shades & Tints -->
            <div class="cpPaletteSection">
                <div class="cpPaletteTitle"><i class="fas fa-swatchbook" style="color: #0284c7;"></i> Monochromatic Tints & Shades</div>
                <div class="cpSwatchesRow" id="cpShadesRow">
                    <!-- Populated via JS -->
                </div>
            </div>

            <div class="cpGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Understanding Color Formats</h4>
                <ul class="cpGuideList">
                    <li><strong>HEX:</strong> 6-digit hexadecimal notation standard for HTML and CSS web styling.</li>
                    <li><strong>RGB:</strong> Red, Green, Blue additive color values (0–255) used by digital screens.</li>
                    <li><strong>HSL:</strong> Hue, Saturation, Lightness cylindrical representation — ideal for adjusting brightness and building color palettes.</li>
                    <li><strong>CMYK:</strong> Cyan, Magenta, Yellow, Key (Black) subtractive model used in four-color printing.</li>
                </ul>
            </div>
        </div>
    </div>

    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const picker = document.getElementById('cpNativePicker');
        const eyeBtn = document.getElementById('cpEyeDropperBtn');
        const bigPreview = document.getElementById('cpBigPreview');
        const previewHex = document.getElementById('cpPreviewHex');
        const previewRgb = document.getElementById('cpPreviewRgb');

        const hexInput = document.getElementById('cpHexInput');
        const rgbInput = document.getElementById('cpRgbInput');
        const hslInput = document.getElementById('cpHslInput');
        const hsvInput = document.getElementById('cpHsvInput');
        const cmykInput = document.getElementById('cpCmykInput');
        const shadesRow = document.getElementById('cpShadesRow');

        // Check if EyeDropper API is supported in browser
        if (!('EyeDropper' in window)) {
            eyeBtn.style.display = 'none';
        } else {
            eyeBtn.addEventListener('click', async () => {
                try {
                    const eyeDropper = new EyeDropper();
                    const result = await eyeDropper.open();
                    if (result && result.sRGBHex) {
                        updateFromHex(result.sRGBHex);
                    }
                } catch (e) {}
            });
        }

        function hexToRgb(hex) {
            let c = hex.replace('#', '');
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
            }).join('');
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
            return {
                h: Math.round(h * 360),
                s: Math.round(s * 100),
                l: Math.round(l * 100)
            };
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

        function rgbToCmyk(r, g, b) {
            if (r === 0 && g === 0 && b === 0) {
                return { c: 0, m: 0, y: 0, k: 100 };
            }
            const rPrime = r / 255, gPrime = g / 255, bPrime = b / 255;
            const k = 1 - Math.max(rPrime, gPrime, bPrime);
            const c = (1 - rPrime - k) / (1 - k);
            const m = (1 - gPrime - k) / (1 - k);
            const y = (1 - bPrime - k) / (1 - k);
            return {
                c: Math.round(c * 100),
                m: Math.round(m * 100),
                y: Math.round(y * 100),
                k: Math.round(k * 100)
            };
        }

        function getContrastYIQ(hex) {
            const rgb = hexToRgb(hex);
            const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
            return (yiq >= 128) ? '#0f172a' : '#ffffff';
        }

        function generateShades(hex) {
            const rgb = hexToRgb(hex);
            const shades = [];
            for (let i = 1; i <= 5; i++) {
                // Tints (lighter)
                const factor = i * 0.16;
                const r = Math.round(rgb.r + (255 - rgb.r) * factor);
                const g = Math.round(rgb.g + (255 - rgb.g) * factor);
                const b = Math.round(rgb.b + (255 - rgb.b) * factor);
                shades.unshift(rgbToHex(r, g, b));
            }
            shades.push(hex);
            for (let i = 1; i <= 4; i++) {
                // Shades (darker)
                const factor = 1 - (i * 0.18);
                const r = Math.round(rgb.r * factor);
                const g = Math.round(rgb.g * factor);
                const b = Math.round(rgb.b * factor);
                shades.push(rgbToHex(r, g, b));
            }

            shadesRow.innerHTML = shades.map(s => `
                <div class="cpSwatch" style="background: ${s};" title="Select ${s}" onclick="updateFromHex('${s}')"></div>
            `).join('');
        }

        window.updateFromHex = function(hex) {
            if (!hex.startsWith('#')) hex = '#' + hex;
            if (!/^#[0-9A-Fa-f]{6}$/.test(hex) && !/^#[0-9A-Fa-f]{3}$/.test(hex)) return;

            const rgb = hexToRgb(hex);
            const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
            const hsv = rgbToHsv(rgb.r, rgb.g, rgb.b);
            const cmyk = rgbToCmyk(rgb.r, rgb.g, rgb.b);

            picker.value = hex;
            hexInput.value = hex.toUpperCase();
            rgbInput.value = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
            hslInput.value = `hsl(${hsl.h}, ${hsl.s}%, ${hsl.l}%)`;
            hsvInput.value = `hsv(${hsv.h}, ${hsv.s}%, ${hsv.v}%)`;
            cmykInput.value = `cmyk(${cmyk.c}%, ${cmyk.m}%, ${cmyk.y}%, ${cmyk.k}%)`;

            bigPreview.style.background = hex;
            bigPreview.style.color = getContrastYIQ(hex);
            previewHex.textContent = hex.toUpperCase();
            previewRgb.textContent = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;

            generateShades(hex);
        };

        window.copyFormat = function(inputId, btn) {
            const input = document.getElementById(inputId);
            navigator.clipboard.writeText(input.value).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i>';
                btn.style.background = '#16a34a';
                btn.style.borderColor = '#16a34a';
                btn.style.color = '#fff';
                setTimeout(() => {
                    btn.innerHTML = orig;
                    btn.style.background = '#fff';
                    btn.style.borderColor = '#cbd5e1';
                    btn.style.color = '#475569';
                }, 1500);
            });
        };

        picker.addEventListener('input', function() {
            updateFromHex(picker.value);
        });

        hexInput.addEventListener('input', function() {
            updateFromHex(hexInput.value.trim());
        });

        updateFromHex('#33E698');
    });
    </script>
    
@endsection


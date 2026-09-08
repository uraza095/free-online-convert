@extends('layouts.app', ['title' => $tool['label'] ?? 'HEX to RGB Converter - Free Online Color Code Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <style>
        .htrWrap {
            max-width: 980px;
            margin: 0 auto 30px auto;
            font-family: inherit;
        }
        .htrHeader {
            text-align: center;
            margin-bottom: 28px;
        }
        .htrBadge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%);
            color: #2563eb;
            font-weight: 700;
            font-size: 12px;
            padding: 5px 14px;
            border-radius: 99px;
            margin-bottom: 12px;
        }
        .htrTitle {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 0 0 10px;
            color: #0f172a;
        }
        .htrSub {
            font-size: 15px;
            color: #64748b;
            max-width: 680px;
            margin: 0 auto;
            line-height: 1.5;
        }
        .htrCard {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
            margin-bottom: 24px;
        }

        .htrGrid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 28px;
            align-items: start;
        }
        @media (max-width: 860px) {
            .htrGrid { grid-template-columns: 1fr; }
        }

        /* Left preview */
        .htrPreviewArea {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .htrPreviewCircle {
            height: 180px;
            border-radius: 12px;
            background: #FF0000;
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
        .htrPickerRow {
            display: grid;
            grid-template-columns: 50px 1fr;
            gap: 10px;
            align-items: center;
        }
        .htrNativePicker {
            width: 50px;
            height: 44px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 3px;
            background: #fff;
            cursor: pointer;
        }
        .htrNativePicker::-webkit-color-swatch-wrapper { padding: 0; }
        .htrNativePicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

        .htrInput {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            outline: none;
        }
        .htrInput:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        /* Right Results */
        .htrChannelsGrid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        .htrChannelCard {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            text-align: center;
        }
        .htrChannelKey {
            font-size: 11px;
            font-weight: 800;
            color: #64748b;
            letter-spacing: 0.1em;
            margin-bottom: 6px;
        }
        .htrChannelVal {
            font-size: 32px;
            font-weight: 800;
            color: #2563eb;
            line-height: 1;
        }

        /* Output formats */
        .htrOutputs {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .htrOutputRow {
            display: grid;
            grid-template-columns: 90px 1fr 44px;
            gap: 10px;
            align-items: center;
        }
        .htrOutputLabel {
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
        }
        .htrOutputVal {
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            background: #fff;
            outline: none;
        }
        .htrCopyBtn {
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
        .htrCopyBtn:hover {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }

        .htrGuideBox {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px;
            margin-top: 24px;
        }
        .htrGuideBox h4 {
            margin: 0 0 12px;
            font-size: 15px;
            color: #0f172a;
        }
        .htrGuideList {
            margin: 0;
            padding-left: 20px;
            color: #475569;
            font-size: 13.5px;
            line-height: 1.6;
        }
    </style>

    <div class="htrWrap" data-initial-hex="{{ $initialHex ?? '' }}">
        <div class="htrHeader">
            <div class="htrBadge"><i class="fas fa-arrow-right-arrow-left"></i> Color Code Transformer</div>
            <h1 class="htrTitle">HEX to RGB Converter</h1>
            <p class="htrSub">Convert Hexadecimal color codes (#RGB, #RRGGBB, and #RRGGBBAA) into individual Red, Green, Blue, and Alpha decimal values for CSS.</p>
        </div>

        <div class="htrCard">
            <div class="htrGrid">
                <!-- Left Preview Area -->
                <div class="htrPreviewArea">
                    <div class="htrPreviewCircle" id="htrPreviewCircle">
                        <span id="htrPreviewHex">#FF0000</span>
                    </div>

                    <div class="htrPickerRow">
                        <input type="color" id="htrPicker" class="htrNativePicker" value="#FF0000">
                        <input type="text" id="htrInput" class="htrInput" value="#FF0000" placeholder="#FF0000" spellcheck="false">
                    </div>
                </div>

                <!-- Right Results Area -->
                <div>
                    <div class="htrChannelsGrid">
                        <div class="htrChannelCard">
                            <div class="htrChannelKey" style="color:#ef4444;">RED (R)</div>
                            <div class="htrChannelVal" id="htrValR">255</div>
                        </div>
                        <div class="htrChannelCard">
                            <div class="htrChannelKey" style="color:#10b981;">GREEN (G)</div>
                            <div class="htrChannelVal" id="htrValG">0</div>
                        </div>
                        <div class="htrChannelCard">
                            <div class="htrChannelKey" style="color:#3b82f6;">BLUE (B)</div>
                            <div class="htrChannelVal" id="htrValB">0</div>
                        </div>
                    </div>

                    <div class="htrOutputs">
                        <div class="htrOutputRow">
                            <span class="htrOutputLabel">CSS RGB</span>
                            <input type="text" id="outCssRgb" class="htrOutputVal" value="rgb(255, 0, 0)" readonly>
                            <button type="button" class="htrCopyBtn" onclick="copyInput('outCssRgb', this)">
                                <i class="far fa-copy"></i>
                            </button>
                        </div>

                        <div class="htrOutputRow">
                            <span class="htrOutputLabel">Raw Array</span>
                            <input type="text" id="outRawRgb" class="htrOutputVal" value="255, 0, 0" readonly>
                            <button type="button" class="htrCopyBtn" onclick="copyInput('outRawRgb', this)">
                                <i class="far fa-copy"></i>
                            </button>
                        </div>

                        <div class="htrOutputRow">
                            <span class="htrOutputLabel">CSS HSL</span>
                            <input type="text" id="outCssHsl" class="htrOutputVal" value="hsl(0, 100%, 50%)" readonly>
                            <button type="button" class="htrCopyBtn" onclick="copyInput('outCssHsl', this)">
                                <i class="far fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="htrGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #2563eb;"></i> Conversion Calculation Method</h4>
                <ul class="htrGuideList">
                    <li><strong>Math:</strong> Each pair of hex characters converts from Base-16 to Base-10 decimal: <code>(First Digit × 16) + Second Digit</code>.</li>
                    <li><strong>Example:</strong> Hex <code>#FF0000</code> → Red: <code>(15 × 16) + 15 = 255</code>, Green: <code>0</code>, Blue: <code>0</code>.</li>
                </ul>
            </div>
        </div>
    </div>

    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('htrInput');
        const picker = document.getElementById('htrPicker');
        const previewCircle = document.getElementById('htrPreviewCircle');
        const previewHex = document.getElementById('htrPreviewHex');

        const valR = document.getElementById('htrValR');
        const valG = document.getElementById('htrValG');
        const valB = document.getElementById('htrValB');

        const outCssRgb = document.getElementById('outCssRgb');
        const outRawRgb = document.getElementById('outRawRgb');
        const outCssHsl = document.getElementById('outCssHsl');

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

            valR.textContent = rgb.r;
            valG.textContent = rgb.g;
            valB.textContent = rgb.b;

            const hexFormatted = hex.startsWith('#') ? hex.toUpperCase() : '#' + hex.toUpperCase();
            previewHex.textContent = hexFormatted;

            const rgbStr = rgb.a < 1 ? `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${rgb.a})` : `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
            outCssRgb.value = rgbStr;
            outRawRgb.value = `${rgb.r}, ${rgb.g}, ${rgb.b}`;

            const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
            outCssHsl.value = `hsl(${hsl.h}, ${hsl.s}%, ${hsl.l}%)`;

            previewCircle.style.background = rgbStr;

            // Contrast
            const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
            previewCircle.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';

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

        update('#FF0000');
    });
    </script>
    
@endsection


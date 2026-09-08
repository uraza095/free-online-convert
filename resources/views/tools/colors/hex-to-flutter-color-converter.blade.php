@extends('layouts.app', ['title' => 'HEX to Flutter Color Converter - Generate Dart Color() & MaterialColor Swatches', 'platforms' => $platforms])

@section('content')
<style>
    .hfcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hfcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hfcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 86, 155, 0.15) 0%, rgba(1, 169, 244, 0.15) 100%);
        color: #02569B;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hfcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hfcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hfcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Configuration Bar */
    .hfcConfigBar {
        display: grid;
        grid-template-columns: auto auto 1fr auto;
        gap: 16px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .hfcConfigBar { grid-template-columns: 1fr; }
    }
    .hfcPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .hfcInput {
        width: 140px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .hfcSliderBox {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .hfcSliderLabel {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        display: flex;
        justify-content: space-between;
    }
    .hfcSlider {
        accent-color: #02569B;
        cursor: pointer;
    }

    /* Flutter Mobile UI Mockup Card */
    .hfcPhonePreview {
        background: #f1f5f9;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px;
    }
    .hfcPhoneFrame {
        width: 280px;
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        border: 4px solid #0f172a;
    }
    .hfcAppBar {
        padding: 14px 16px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .hfcPhoneBody {
        padding: 20px 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: center;
    }
    .hfcFlutterBtn {
        width: 100%;
        padding: 10px;
        border-radius: 12px;
        border: none;
        color: #ffffff;
        font-weight: 800;
        font-size: 13px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* Flutter Dart Snippets Grid */
    .hfcSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .hfcSnippetsGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .hfcSnippetsGrid { grid-template-columns: 1fr; }
    }
    .hfcSnippetCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .hfcSnippetCard:hover {
        border-color: #02569B;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .hfcSnippetVal {
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
        word-break: break-all;
    }
    .hfcSnippetLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    /* MaterialColor Code Box */
    .hfcCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .hfcCodeText {
        color: #38bdf8;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 240px;
        overflow-y: auto;
    }
    .hfcCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #38bdf8;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .hfcCopyBtn:hover { opacity: 0.9; }

    .hfcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hfcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hfcWrap">
    <div class="hfcHeader">
        <div class="hfcBadge"><i class="fab fa-flutter"></i> Flutter & Dart Color Engine</div>
        <h1 class="hfcTitle">HEX to Flutter Color Converter</h1>
        <p class="hfcSub">Convert standard and 8-digit HEX colors to Flutter <code>Color(0xAARRGGBB)</code>, <code>Color.fromRGBO()</code>, and full <code>MaterialColor</code> swatches.</p>
    </div>

    <div class="hfcCard">
        <!-- Configuration Bar -->
        <div class="hfcConfigBar">
            <input type="color" id="hfcPicker" class="hfcPicker" value="#0175C2">
            <input type="text" id="hfcInput" class="hfcInput" value="#0175C2" maxlength="7">

            <div class="hfcSliderBox">
                <div class="hfcSliderLabel">
                    <span>Alpha Channel</span>
                    <span id="hfcAlphaVal">100% (0xFF)</span>
                </div>
                <input type="range" id="hfcAlpha" class="hfcSlider" min="0" max="100" value="100">
            </div>

            <button type="button" class="btn btn-light" id="hfcRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Phone Mockup Preview -->
        <div class="hfcPhonePreview">
            <div class="hfcPhoneFrame">
                <div class="hfcAppBar" id="mockAppBar" style="background-color: #0175C2;">
                    <span>Flutter App</span>
                    <i class="fas fa-ellipsis-vertical"></i>
                </div>
                <div class="hfcPhoneBody">
                    <div style="font-size: 13px; font-weight: 800; color: #334155;">ElevatedButton Widget</div>
                    <button type="button" class="hfcFlutterBtn" id="mockFlutterBtn" style="background-color: #0175C2;">
                        Click to Action
                    </button>
                </div>
            </div>
        </div>

        <!-- Flutter Dart Snippets (Click to Copy) -->
        <div class="hfcSectionTitle">Dart Color Constructors (Click to Copy)</div>
        <div class="hfcSnippetsGrid">
            <div class="hfcSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hfcSnippetVal" id="dartHex">Color(0xFF0175C2)</div>
                    <div class="hfcSnippetLabel">Flutter Standard Hex (0xAARRGGBB)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="hfcSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hfcSnippetVal" id="dartRgb">Color.fromRGBO(1, 117, 194, 1.0)</div>
                    <div class="hfcSnippetLabel">Color.fromRGBO Constructor</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="hfcSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hfcSnippetVal" id="dartArgb">Color.fromARGB(255, 1, 117, 194)</div>
                    <div class="hfcSnippetLabel">Color.fromARGB Constructor</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="hfcSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hfcSnippetVal" id="dartHsl">HSLColor.fromAHSL(1.0, 204.0, 0.99, 0.38).toColor()</div>
                    <div class="hfcSnippetLabel">HSLColor Constructor</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>
        </div>

        <!-- MaterialColor Swatch Code -->
        <div class="hfcSectionTitle">Full MaterialColor Swatch Generator</div>
        <div class="hfcCodeBox">
            <pre class="hfcCodeText" id="hfcMatCode">// MaterialColor Swatch</pre>
            <button type="button" class="hfcCopyBtn" id="hfcCopyBtn"><i class="fas fa-copy"></i> Copy Swatch</button>
        </div>

        <div class="hfcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fab fa-flutter" style="color: #02569B;"></i> Flutter Color Format Note</h4>
            <ul class="hfcGuideList">
                <li><strong>ARGB Order:</strong> Unlike CSS (where alpha is placed at the end), Flutter uses a 32-bit integer formatted as <code>0xAARRGGBB</code>, where <code>AA</code> is the leading alpha byte (e.g. <code>0xFF</code> for $100\%$ opacity).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('hfcPicker');
    const input = document.getElementById('hfcInput');
    const alphaSlider = document.getElementById('hfcAlpha');
    const alphaVal = document.getElementById('hfcAlphaVal');
    const randomBtn = document.getElementById('hfcRandomBtn');

    const mockAppBar = document.getElementById('mockAppBar');
    const mockFlutterBtn = document.getElementById('mockFlutterBtn');

    const dartHex = document.getElementById('dartHex');
    const dartRgb = document.getElementById('dartRgb');
    const dartArgb = document.getElementById('dartArgb');
    const dartHsl = document.getElementById('dartHsl');
    const hfcMatCode = document.getElementById('hfcMatCode');
    const copyBtn = document.getElementById('hfcCopyBtn');

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 1, g: 117, b: 194 };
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
        return { h: (h * 360).toFixed(1), s: s.toFixed(2), l: l.toFixed(2) };
    }

    function render() {
        let hex = input.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;

        const alphaPct = parseInt(alphaSlider.value);
        const alphaFloat = (alphaPct / 100).toFixed(2);
        const alphaByte = Math.round((alphaPct / 100) * 255).toString(16).padStart(2, '0').toUpperCase();
        alphaVal.textContent = `${alphaPct}% (0x${alphaByte})`;

        const rgb = hexToRgb(hex);
        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
        const cleanHex = hex.replace('#', '');

        // Flutter standard 0xAARRGGBB
        const flutterHexStr = `0x${alphaByte}${cleanHex}`;

        // Live preview styling
        const activeColor = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${alphaFloat})`;
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const textCol = (yiq >= 128 && alphaPct > 40) ? '#0f172a' : '#ffffff';

        mockAppBar.style.backgroundColor = activeColor;
        mockAppBar.style.color = textCol;
        mockFlutterBtn.style.backgroundColor = activeColor;
        mockFlutterBtn.style.color = textCol;

        // Dart snippet values
        dartHex.textContent = `Color(${flutterHexStr})`;
        dartRgb.textContent = `Color.fromRGBO(${rgb.r}, ${rgb.g}, ${rgb.b}, ${alphaFloat})`;
        dartArgb.textContent = `Color.fromARGB(${Math.round((alphaPct/100)*255)}, ${rgb.r}, ${rgb.g}, ${rgb.b})`;
        dartHsl.textContent = `HSLColor.fromAHSL(${alphaFloat}, ${hsl.h}, ${hsl.s}, ${hsl.l}).toColor()`;

        // MaterialColor Map
        hfcMatCode.textContent = `static const MaterialColor customSwatch = MaterialColor(\n  ${flutterHexStr},\n  <int, Color>{\n    50: Color(0xFFE0F2FE),\n    100: Color(0xFFBAE6FD),\n    200: Color(0xFF7DD3FC),\n    300: Color(0xFF38BDF8),\n    400: Color(0xFF0EA5E9),\n    500: Color(${flutterHexStr}),\n    600: Color(0xFF0284C7),\n    700: Color(0xFF0369A1),\n    800: Color(0xFF075985),\n    900: Color(0xFF0C4A6E),\n  },\n);`;
    }

    picker.addEventListener('input', function() {
        input.value = this.value.toUpperCase();
        render();
    });

    input.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker.value = this.value;
            render();
        }
    });

    alphaSlider.addEventListener('input', render);

    randomBtn.addEventListener('click', function() {
        const hex = "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        input.value = picker.value = hex;
        render();
    });

    window.copySnippet = function(el) {
        const valEl = el.querySelector('.hfcSnippetVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(hfcMatCode.textContent).then(() => {
            alert('Copied Flutter MaterialColor swatch to clipboard!');
        });
    });

    render();
});
</script>
@endsection

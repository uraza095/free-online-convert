@extends('layouts.app', ['title' => 'HEX to Android Color Converter - XML colors.xml & Jetpack Compose', 'platforms' => $platforms])

@section('content')
<style>
    .hacWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hacHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hacBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(61, 220, 132, 0.15) 0%, rgba(16, 185, 129, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hacTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hacSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hacCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Configuration Bar */
    .hacConfigBar {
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
        .hacConfigBar { grid-template-columns: 1fr; }
    }
    .hacPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .hacInput {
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
    .hacSliderBox {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .hacSliderLabel {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        display: flex;
        justify-content: space-between;
    }
    .hacSlider {
        accent-color: #059669;
        cursor: pointer;
    }

    /* Android Material 3 Mockup Frame */
    .hacPhonePreview {
        background: #f1f5f9;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px;
    }
    .hacPhoneFrame {
        width: 280px;
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        border: 4px solid #0f172a;
    }
    .hacTopAppBar {
        padding: 14px 16px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .hacPhoneBody {
        padding: 20px 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: center;
    }
    .hacMaterialBtn {
        width: 100%;
        padding: 12px;
        border-radius: 99px;
        border: none;
        color: #ffffff;
        font-weight: 800;
        font-size: 13px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* Android Code Snippets Grid */
    .hacSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .hacSnippetsGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .hacSnippetsGrid { grid-template-columns: 1fr; }
    }
    .hacSnippetCard {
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
    .hacSnippetCard:hover {
        border-color: #059669;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .hacSnippetVal {
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
        word-break: break-all;
    }
    .hacSnippetLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    /* XML colors.xml Code Box */
    .hacCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .hacCodeText {
        color: #6ee7b7;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 240px;
        overflow-y: auto;
    }
    .hacCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #6ee7b7;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .hacCopyBtn:hover { opacity: 0.9; }

    .hacGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hacGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hacWrap">
    <div class="hacHeader">
        <div class="hacBadge"><i class="fab fa-android"></i> Android XML & Jetpack Compose Generator</div>
        <h1 class="hacTitle">HEX to Android Color Converter</h1>
        <p class="hacSub">Convert HEX colors to Android ARGB <code>#AARRGGBB</code> XML resources, Jetpack Compose <code>Color(0x...)</code>, and Kotlin color objects.</p>
    </div>

    <div class="hacCard">
        <!-- Configuration Bar -->
        <div class="hacConfigBar">
            <input type="color" id="hacPicker" class="hacPicker" value="#059669">
            <input type="text" id="hacInput" class="hacInput" value="#059669" maxlength="7">

            <div class="hacSliderBox">
                <div class="hacSliderLabel">
                    <span>Alpha Opacity</span>
                    <span id="hacAlphaVal">100% (FF)</span>
                </div>
                <input type="range" id="hacAlpha" class="hacSlider" min="0" max="100" value="100">
            </div>

            <button type="button" class="btn btn-light" id="hacRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Android Material 3 Mockup -->
        <div class="hacPhonePreview">
            <div class="hacPhoneFrame">
                <div class="hacTopAppBar" id="mockAppBar" style="background-color: #059669;">
                    <span>Android Material 3</span>
                    <i class="fas fa-bars"></i>
                </div>
                <div class="hacPhoneBody">
                    <div style="font-size: 13px; font-weight: 800; color: #334155;">Button (Filled)</div>
                    <button type="button" class="hacMaterialBtn" id="mockMaterialBtn" style="background-color: #059669;">
                        Primary Action
                    </button>
                </div>
            </div>
        </div>

        <!-- Android Code Snippets (Click to Copy) -->
        <div class="hacSectionTitle">Android Code Formats (Click to Copy)</div>
        <div class="hacSnippetsGrid">
            <div class="hacSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hacSnippetVal" id="xmlColor">&lt;color name="primary"&gt;#FF059669&lt;/color&gt;</div>
                    <div class="hacSnippetLabel">XML Resource (#AARRGGBB)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="hacSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hacSnippetVal" id="composeColor">val Primary = Color(0xFF059669)</div>
                    <div class="hacSnippetLabel">Jetpack Compose Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="hacSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hacSnippetVal" id="kotlinArgb">Color.argb(255, 5, 150, 105)</div>
                    <div class="hacSnippetLabel">Kotlin Color.argb()</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="hacSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hacSnippetVal" id="javaParse">Color.parseColor("#FF059669")</div>
                    <div class="hacSnippetLabel">Java / Kotlin Color.parseColor()</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>
        </div>

        <!-- res/values/colors.xml Snippet -->
        <div class="hacSectionTitle">Complete res/values/colors.xml File</div>
        <div class="hacCodeBox">
            <pre class="hacCodeText" id="hacXmlFile">&lt;?xml version="1.0" encoding="utf-8"?&gt;
&lt;resources&gt;
    &lt;color name="custom_primary"&gt;#FF059669&lt;/color&gt;
    &lt;color name="custom_primary_container"&gt;#33059669&lt;/color&gt;
&lt;/resources&gt;</pre>
            <button type="button" class="hacCopyBtn" id="hacCopyBtn"><i class="fas fa-copy"></i> Copy XML</button>
        </div>

        <div class="hacGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fab fa-android" style="color: #059669;"></i> Android ARGB Color System</h4>
            <ul class="hacGuideList">
                <li><strong>Alpha Preceding:</strong> In Android, colors with transparency always place the Alpha channel first: <code>#AARRGGBB</code>. For example, $50\%$ alpha is <code>#80059669</code>.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('hacPicker');
    const input = document.getElementById('hacInput');
    const alphaSlider = document.getElementById('hacAlpha');
    const alphaVal = document.getElementById('hacAlphaVal');
    const randomBtn = document.getElementById('hacRandomBtn');

    const mockAppBar = document.getElementById('mockAppBar');
    const mockMaterialBtn = document.getElementById('mockMaterialBtn');

    const xmlColor = document.getElementById('xmlColor');
    const composeColor = document.getElementById('composeColor');
    const kotlinArgb = document.getElementById('kotlinArgb');
    const javaParse = document.getElementById('javaParse');
    const hacXmlFile = document.getElementById('hacXmlFile');
    const copyBtn = document.getElementById('hacCopyBtn');

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 5, g: 150, b: 105 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function render() {
        let hex = input.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;

        const alphaPct = parseInt(alphaSlider.value);
        const alphaFloat = (alphaPct / 100).toFixed(2);
        const alphaByte = Math.round((alphaPct / 100) * 255).toString(16).padStart(2, '0').toUpperCase();
        alphaVal.textContent = `${alphaPct}% (${alphaByte})`;

        const rgb = hexToRgb(hex);
        const cleanHex = hex.replace('#', '');

        // Android #AARRGGBB
        const androidHexStr = `#${alphaByte}${cleanHex}`;
        const composeHexStr = `0x${alphaByte}${cleanHex}`;

        // Live preview styling
        const activeColor = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${alphaFloat})`;
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const textCol = (yiq >= 128 && alphaPct > 40) ? '#0f172a' : '#ffffff';

        mockAppBar.style.backgroundColor = activeColor;
        mockAppBar.style.color = textCol;
        mockMaterialBtn.style.backgroundColor = activeColor;
        mockMaterialBtn.style.color = textCol;

        // Snippets
        xmlColor.textContent = `<color name="primary">${androidHexStr}</color>`;
        composeColor.textContent = `val Primary = Color(${composeHexStr})`;
        kotlinArgb.textContent = `Color.argb(${Math.round((alphaPct/100)*255)}, ${rgb.r}, ${rgb.g}, ${rgb.b})`;
        javaParse.textContent = `Color.parseColor("${androidHexStr}")`;

        hacXmlFile.textContent = `<` + `?xml version="1.0" encoding="utf-8"?>\n<resources>\n    <color name="custom_primary">${androidHexStr}</color>\n    <color name="custom_primary_container">#33${cleanHex}</color>\n</resources>`;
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
        const valEl = el.querySelector('.hacSnippetVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(hacXmlFile.textContent).then(() => {
            alert('Copied Android colors.xml to clipboard!');
        });
    });

    render();
});
</script>
@endsection

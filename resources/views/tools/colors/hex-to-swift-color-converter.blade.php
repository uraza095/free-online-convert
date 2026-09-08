@extends('layouts.app', ['title' => 'HEX to Swift Color Converter - SwiftUI Color & UIKit UIColor Code', 'platforms' => $platforms])

@section('content')
<style>
    .hscWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hscHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hscBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(240, 81, 56, 0.15) 0%, rgba(255, 149, 0, 0.15) 100%);
        color: #f05138;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hscTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hscSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hscCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Configuration Bar */
    .hscConfigBar {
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
        .hscConfigBar { grid-template-columns: 1fr; }
    }
    .hscPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .hscInput {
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
    .hscSliderBox {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .hscSliderLabel {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        display: flex;
        justify-content: space-between;
    }
    .hscSlider {
        accent-color: #f05138;
        cursor: pointer;
    }

    /* iOS Mobile Preview Card */
    .hscPhonePreview {
        background: #f1f5f9;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px;
    }
    .hscPhoneFrame {
        width: 280px;
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        border: 4px solid #0f172a;
    }
    .hscNavHeader {
        padding: 14px 16px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .hscPhoneBody {
        padding: 20px 16px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: center;
    }
    .hscSwiftBtn {
        width: 100%;
        padding: 12px;
        border-radius: 14px;
        border: none;
        color: #ffffff;
        font-weight: 800;
        font-size: 13.5px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* Swift Snippets Grid */
    .hscSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .hscSnippetsGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .hscSnippetsGrid { grid-template-columns: 1fr; }
    }
    .hscSnippetCard {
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
    .hscSnippetCard:hover {
        border-color: #f05138;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .hscSnippetVal {
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
        word-break: break-all;
    }
    .hscSnippetLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Swift Extension Code Box */
    .hscCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .hscCodeText {
        color: #fdba74;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 240px;
        overflow-y: auto;
    }
    .hscCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #fdba74;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .hscCopyBtn:hover { opacity: 0.9; }

    .hscGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hscGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hscWrap">
    <div class="hscHeader">
        <div class="hscBadge"><i class="fab fa-swift"></i> Swift & SwiftUI Color Engine</div>
        <h1 class="hscTitle">HEX to Swift Color Converter</h1>
        <p class="hscSub">Convert HEX colors into native SwiftUI <code>Color()</code>, UIKit <code>UIColor()</code>, AppKit <code>NSColor()</code>, and reusable Swift extension initializers.</p>
    </div>

    <div class="hscCard">
        <!-- Configuration Bar -->
        <div class="hscConfigBar">
            <input type="color" id="hscPicker" class="hscPicker" value="#F05138">
            <input type="text" id="hscInput" class="hscInput" value="#F05138" maxlength="7">

            <div class="hscSliderBox">
                <div class="hscSliderLabel">
                    <span>Opacity (Alpha)</span>
                    <span id="hscAlphaVal">1.00 (100%)</span>
                </div>
                <input type="range" id="hscAlpha" class="hscSlider" min="0" max="100" value="100">
            </div>

            <button type="button" class="btn btn-light" id="hscRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- iOS Phone Mockup Preview -->
        <div class="hscPhonePreview">
            <div class="hfcPhoneFrame">
                <div class="hscNavHeader" id="mockNavHeader" style="background-color: #F05138;">
                    <span>SwiftUI View</span>
                    <i class="fas fa-gear"></i>
                </div>
                <div class="hfcPhoneBody">
                    <div style="font-size: 13px; font-weight: 800; color: #334155;">Button("Action")</div>
                    <button type="button" class="hscSwiftBtn" id="mockSwiftBtn" style="background-color: #F05138;">
                        Continue in App
                    </button>
                </div>
            </div>
        </div>

        <!-- Swift Snippets Grid (Click to Copy) -->
        <div class="hscSectionTitle">Swift & Apple Framework Initializers (Click to Copy)</div>
        <div class="hscSnippetsGrid">
            <div class="hscSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hscSnippetVal" id="swiftUiCode">Color(red: 0.94, green: 0.32, blue: 0.22, opacity: 1.0)</div>
                    <div class="hscSnippetLabel">SwiftUI Color (iOS 13+)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="hscSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hscSnippetVal" id="uiKitCode">UIColor(red: 0.94, green: 0.32, blue: 0.22, alpha: 1.0)</div>
                    <div class="hscSnippetLabel">UIKit UIColor (iOS / iPadOS)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="hscSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hscSnippetVal" id="appKitCode">NSColor(srgbRed: 0.94, green: 0.32, blue: 0.22, alpha: 1.0)</div>
                    <div class="hscSnippetLabel">AppKit NSColor (macOS)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="hscSnippetCard" onclick="copySnippet(this)">
                <div>
                    <div class="hscSnippetVal" id="swiftHexExt">Color(hex: "#F05138")</div>
                    <div class="hscSnippetLabel">With Extension Initializer</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>
        </div>

        <!-- Swift Extension Snippet -->
        <div class="hscSectionTitle">Reusable SwiftUI Color(hex:) Extension</div>
        <div class="hscCodeBox">
            <pre class="hscCodeText" id="hscExtCode">import SwiftUI

extension Color {
    init(hex: String) {
        let hex = hex.trimmingCharacters(in: CharacterSet.alphanumerics.inverted)
        var int: UInt64 = 0
        Scanner(string: hex).scanHexInt64(&int)
        let a, r, g, b: UInt64
        switch hex.count {
        case 3: // RGB (12-bit)
            (a, r, g, b) = (255, (int >> 8) * 17, (int >> 4 & 0xF) * 17, (int & 0xF) * 17)
        case 6: // RGB (24-bit)
            (a, r, g, b) = (255, int >> 16, int >> 8 & 0xFF, int & 0xFF)
        case 8: // ARGB (32-bit)
            (a, r, g, b) = (int >> 24, int >> 16 & 0xFF, int >> 8 & 0xFF, int & 0xFF)
        default:
            (a, r, g, b) = (1, 1, 1, 0)
        }
        self.init(
            .sRGB,
            red: Double(r) / 255,
            green: Double(g) / 255,
            blue:  Double(b) / 255,
            opacity: Double(a) / 255
        )
    }
}</pre>
            <button type="button" class="hscCopyBtn" id="hscCopyBtn"><i class="fas fa-copy"></i> Copy Extension</button>
        </div>

        <div class="hscGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fab fa-swift" style="color: #f05138;"></i> Floating-Point Precision in Swift Colors</h4>
            <ul class="hscGuideList">
                <li><strong>Normalized Channels ($0.0 - 1.0$):</strong> Native Apple frameworks (`SwiftUI`, `UIKit`, `AppKit`) require RGB values to be normalized as floats between $0.0$ and $1.0$ rather than byte integers ($0 - 255$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('hscPicker');
    const input = document.getElementById('hscInput');
    const alphaSlider = document.getElementById('hscAlpha');
    const alphaVal = document.getElementById('hscAlphaVal');
    const randomBtn = document.getElementById('hscRandomBtn');

    const mockNavHeader = document.getElementById('mockNavHeader');
    const mockSwiftBtn = document.getElementById('mockSwiftBtn');

    const swiftUiCode = document.getElementById('swiftUiCode');
    const uiKitCode = document.getElementById('uiKitCode');
    const appKitCode = document.getElementById('appKitCode');
    const swiftHexExt = document.getElementById('swiftHexExt');
    const hscExtCode = document.getElementById('hscExtCode');
    const copyBtn = document.getElementById('hscCopyBtn');

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 240, g: 81, b: 56 };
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
        alphaVal.textContent = `${alphaFloat} (${alphaPct}%)`;

        const rgb = hexToRgb(hex);
        const rNorm = (rgb.r / 255).toFixed(2);
        const gNorm = (rgb.g / 255).toFixed(2);
        const bNorm = (rgb.b / 255).toFixed(2);

        // Preview styling
        const activeColor = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${alphaFloat})`;
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const textCol = (yiq >= 128 && alphaPct > 40) ? '#0f172a' : '#ffffff';

        mockNavHeader.style.backgroundColor = activeColor;
        mockNavHeader.style.color = textCol;
        mockSwiftBtn.style.backgroundColor = activeColor;
        mockSwiftBtn.style.color = textCol;

        // Snippets
        swiftUiCode.textContent = `Color(red: ${rNorm}, green: ${gNorm}, blue: ${bNorm}, opacity: ${alphaFloat})`;
        uiKitCode.textContent = `UIColor(red: ${rNorm}, green: ${gNorm}, blue: ${bNorm}, alpha: ${alphaFloat})`;
        appKitCode.textContent = `NSColor(srgbRed: ${rNorm}, green: ${gNorm}, blue: ${bNorm}, alpha: ${alphaFloat})`;
        swiftHexExt.textContent = alphaPct === 100 ? `Color(hex: "${hex}")` : `Color(hex: "${hex}").opacity(${alphaFloat})`;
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
        const valEl = el.querySelector('.hscSnippetVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(hscExtCode.textContent).then(() => {
            alert('Copied SwiftUI Color(hex:) extension code to clipboard!');
        });
    });

    render();
});
</script>
@endsection

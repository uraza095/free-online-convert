@extends('layouts.app', ['title' => 'HEX Color Picker - Hexadecimal Code Selector & CSS Hex Generator', 'platforms' => $platforms])

@section('content')
<style>
    .hcpWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hcpHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hcpBadge {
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
    .hcpTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hcpSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hcpCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .hcpGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 860px) {
        .hcpGrid { grid-template-columns: 1fr; }
    }

    /* Preview Canvas */
    .hcpPreview {
        height: 220px;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.08);
        background: #3B82F6;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 800;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.06);
        transition: background 0.1s;
    }
    .hcpPreviewCode {
        font-size: 32px;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .hcpPreviewAlpha {
        font-size: 13px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Controls */
    .hcpControls {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .hcpSliderGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .hcpSliderLabel {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .hcpRange {
        width: 100%;
        height: 8px;
        border-radius: 5px;
        background: #e2e8f0;
        outline: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .hcpRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #0284c7;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    /* Quick Inputs */
    .hcpInputRow {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 10px;
        margin-top: 10px;
    }
    .hcpHexInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: 0.05em;
        outline: none;
    }
    .hcpHexInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .hcpCopyBtn {
        background: #0284c7;
        color: #fff;
        border: none;
        padding: 0 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .hcpCopyBtn:hover { background: #0369a1; }

    /* Palettes */
    .hcpPresets {
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    .hcpPresetsTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .hcpPresetGrid {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        gap: 8px;
    }
    @media (max-width: 640px) {
        .hcpPresetGrid { grid-template-columns: repeat(4, 1fr); }
    }
    .hcpPresetSwatch {
        height: 44px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.08);
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .hcpPresetSwatch:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    }

    .hcpGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hcpGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .hcpGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hcpWrap">
    <div class="hcpHeader">
        <div class="hcpBadge"><i class="fas fa-hashtag"></i> Hexadecimal Color Master</div>
        <h1 class="hcpTitle">HEX Color Picker</h1>
        <p class="hcpSub">Pick and generate exact 6-digit (#RRGGBB) and 8-digit (#RRGGBBAA with transparency) hexadecimal color codes for modern web design.</p>
    </div>

    <div class="hcpCard">
        <div class="hcpGrid">
            <!-- Left Preview -->
            <div>
                <div class="hcpPreview" id="hcpPreview">
                    <span class="hcpPreviewCode" id="hcpPreviewCode">#3B82F6</span>
                    <span class="hcpPreviewAlpha" id="hcpPreviewAlpha">100% Opacity</span>
                </div>

                <div class="hcpInputRow">
                    <input type="text" id="hcpInputVal" class="hcpHexInput" value="#3B82F6" spellcheck="false">
                    <button type="button" class="hcpCopyBtn" id="hcpCopyBtn">
                        <i class="far fa-copy"></i> Copy HEX
                    </button>
                </div>
            </div>

            <!-- Right Sliders -->
            <div class="hcpControls">
                <div class="hcpSliderGroup">
                    <div class="hcpSliderLabel">
                        <span><strong style="color:#ef4444;">Red (R):</strong> <span id="hcpValR">59</span></span>
                        <span id="hcpHexR">0x3B</span>
                    </div>
                    <input type="range" id="hcpSliderR" class="hcpRange" min="0" max="255" value="59">
                </div>

                <div class="hcpSliderGroup">
                    <div class="hcpSliderLabel">
                        <span><strong style="color:#10b981;">Green (G):</strong> <span id="hcpValG">130</span></span>
                        <span id="hcpHexG">0x82</span>
                    </div>
                    <input type="range" id="hcpSliderG" class="hcpRange" min="0" max="255" value="130">
                </div>

                <div class="hcpSliderGroup">
                    <div class="hcpSliderLabel">
                        <span><strong style="color:#3b82f6;">Blue (B):</strong> <span id="hcpValB">246</span></span>
                        <span id="hcpHexB">0xF6</span>
                    </div>
                    <input type="range" id="hcpSliderB" class="hcpRange" min="0" max="255" value="246">
                </div>

                <div class="hcpSliderGroup">
                    <div class="hcpSliderLabel">
                        <span><strong>Opacity (Alpha):</strong> <span id="hcpValA">100</span>%</span>
                        <span id="hcpHexA">0xFF</span>
                    </div>
                    <input type="range" id="hcpSliderA" class="hcpRange" min="0" max="100" value="100">
                </div>
            </div>
        </div>

        <!-- Popular Web Hex Presets -->
        <div class="hcpPresets">
            <div class="hcpPresetsTitle"><i class="fas fa-palette" style="color: #0284c7;"></i> Popular Web HEX Palettes</div>
            <div class="hcpPresetGrid" id="hcpPresets">
                <!-- Populated via JS -->
            </div>
        </div>

        <div class="hcpGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> How HEX Color Codes Work in CSS</h4>
            <ul class="hcpGuideList">
                <li><strong>6-Digit Format (#RRGGBB):</strong> Pairs of 2 hex characters represent Red, Green, and Blue intensities from <code>00</code> (0) to <code>FF</code> (255).</li>
                <li><strong>8-Digit Format (#RRGGBBAA):</strong> Includes an extra 2 hex digits at the end for opacity (Alpha channel). For example, <code>#3B82F680</code> represents 50% opacity.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderR = document.getElementById('hcpSliderR');
    const sliderG = document.getElementById('hcpSliderG');
    const sliderB = document.getElementById('hcpSliderB');
    const sliderA = document.getElementById('hcpSliderA');

    const valR = document.getElementById('hcpValR');
    const valG = document.getElementById('hcpValG');
    const valB = document.getElementById('hcpValB');
    const valA = document.getElementById('hcpValA');

    const hexR = document.getElementById('hcpHexR');
    const hexG = document.getElementById('hcpHexG');
    const hexB = document.getElementById('hcpHexB');
    const hexA = document.getElementById('hcpHexA');

    const preview = document.getElementById('hcpPreview');
    const previewCode = document.getElementById('hcpPreviewCode');
    const previewAlpha = document.getElementById('hcpPreviewAlpha');
    const inputVal = document.getElementById('hcpInputVal');
    const copyBtn = document.getElementById('hcpCopyBtn');
    const presetsGrid = document.getElementById('hcpPresets');

    const popularHex = [
        '#EF4444', '#F97316', '#F59E0B', '#10B981',
        '#06B6D4', '#3B82F6', '#6366F1', '#8B5CF6',
        '#EC4899', '#0F172A', '#334155', '#64748B',
        '#14B8A6', '#84CC16', '#EAB308', '#6B7280'
    ];

    presetsGrid.innerHTML = popularHex.map(h => `
        <div class="hcpPresetSwatch" style="background: ${h};" title="${h}" onclick="setFromHex('${h}')"></div>
    `).join('');

    function toHex(n) {
        const hex = Math.max(0, Math.min(255, Math.round(n))).toString(16).toUpperCase();
        return hex.length === 1 ? '0' + hex : hex;
    }

    function update() {
        const r = parseInt(sliderR.value);
        const g = parseInt(sliderG.value);
        const b = parseInt(sliderB.value);
        const a = parseInt(sliderA.value);

        valR.textContent = r;
        valG.textContent = g;
        valB.textContent = b;
        valA.textContent = a;

        const hexStrR = toHex(r);
        const hexStrG = toHex(g);
        const hexStrB = toHex(b);
        const alphaHex = toHex((a / 100) * 255);

        hexR.textContent = '0x' + hexStrR;
        hexG.textContent = '0x' + hexStrG;
        hexB.textContent = '0x' + hexStrB;
        hexA.textContent = '0x' + alphaHex;

        let fullHex = `#${hexStrR}${hexStrG}${hexStrB}`;
        if (a < 100) {
            fullHex += alphaHex;
        }

        preview.style.background = `rgba(${r}, ${g}, ${b}, ${a / 100})`;
        previewCode.textContent = fullHex;
        previewAlpha.textContent = `${a}% Opacity`;

        // Adjust text contrast
        const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
        preview.style.color = (yiq >= 128 || a < 40) ? '#0f172a' : '#ffffff';

        inputVal.value = fullHex;
    }

    window.setFromHex = function(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x + x).join('');
        if (clean.length === 6) {
            sliderR.value = parseInt(clean.substring(0, 2), 16);
            sliderG.value = parseInt(clean.substring(2, 4), 16);
            sliderB.value = parseInt(clean.substring(4, 6), 16);
            sliderA.value = 100;
            update();
        } else if (clean.length === 8) {
            sliderR.value = parseInt(clean.substring(0, 2), 16);
            sliderG.value = parseInt(clean.substring(2, 4), 16);
            sliderB.value = parseInt(clean.substring(4, 6), 16);
            sliderA.value = Math.round((parseInt(clean.substring(6, 8), 16) / 255) * 100);
            update();
        }
    };

    [sliderR, sliderG, sliderB, sliderA].forEach(s => s.addEventListener('input', update));

    inputVal.addEventListener('input', function() {
        setFromHex(inputVal.value);
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(inputVal.value).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            copyBtn.style.background = '#16a34a';
            setTimeout(() => {
                copyBtn.innerHTML = orig;
                copyBtn.style.background = '#0284c7';
            }, 1800);
        });
    });

    update();
});
</script>

@endsection

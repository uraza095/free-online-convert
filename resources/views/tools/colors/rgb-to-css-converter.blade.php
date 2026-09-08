@extends('layouts.app', ['title' => 'RGB to CSS Converter - Convert RGB/RGBA to CSS & Tailwind Code', 'platforms' => $platforms])

@section('content')
<style>
    .rtcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rtcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rtcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rtcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rtcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rtcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Universal Omnibox */
    .rtcOmnibox {
        display: flex;
        gap: 12px;
        align-items: center;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 10px 16px;
        margin-bottom: 20px;
    }
    .rtcOmnibox:focus-within {
        border-color: #0284c7;
        background: #ffffff;
    }
    .rtcInput {
        flex: 1;
        border: none;
        background: transparent;
        font-size: 16px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }

    /* 4-Channel Sliders Grid */
    .rtcSlidersGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .rtcSlidersGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .rtcSliderCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
    }
    .rtcSliderHead {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
    }
    .rtcRange {
        width: 100%;
        cursor: pointer;
    }

    /* Live Component Preview */
    .rtcPreviewBox {
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 28px;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: center;
        background-color: #f1f5f9;
        background-image:
            linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
            linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
    }
    .rtcMockBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 13.5px;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .rtcMockCard {
        background: #ffffff;
        padding: 16px 20px;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 800;
    }

    /* Generated CSS Rules Cards Grid */
    .rtcSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 14px;
    }
    .rtcRulesGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    @media (max-width: 768px) {
        .rtcRulesGrid { grid-template-columns: 1fr; }
    }
    .rtcRuleCard {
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
    .rtcRuleCard:hover {
        border-color: #0284c7;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .rtcRuleVal {
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
        word-break: break-all;
    }
    .rtcRuleLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    .rtcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .rtcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="rtcWrap">
    <div class="rtcHeader">
        <div class="rtcBadge"><i class="fas fa-file-code"></i> RGB to CSS Snippets Generator</div>
        <h1 class="rtcTitle">RGB to CSS Converter</h1>
        <p class="rtcSub">Convert standard RGB & RGBA values into instant CSS property rules, box shadows, custom variables, and Tailwind classes.</p>
    </div>

    <div class="rtcCard">
        <!-- Universal Omnibox -->
        <div class="rtcOmnibox">
            <i class="fas fa-terminal" style="color: #0284c7; font-size: 16px;"></i>
            <input type="text" id="rtcOmniInput" class="rtcInput" value="rgba(14, 165, 233, 1)" placeholder="Enter rgb(r, g, b) or rgba(r, g, b, a)...">
            <button type="button" class="btn btn-sm btn-light" id="rtcRandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                Random
            </button>
        </div>

        <!-- 4-Channel Sliders -->
        <div class="rtcSlidersGrid">
            <div class="rtcSliderCard">
                <div class="rtcSliderHead">
                    <span style="color: #ef4444;">Red (R)</span>
                    <span id="rtcValR">14</span>
                </div>
                <input type="range" id="rtcRangeR" class="rtcRange" min="0" max="255" value="14" style="accent-color: #ef4444;">
            </div>
            <div class="rtcSliderCard">
                <div class="rtcSliderHead">
                    <span style="color: #10b981;">Green (G)</span>
                    <span id="rtcValG">165</span>
                </div>
                <input type="range" id="rtcRangeG" class="rtcRange" min="0" max="255" value="165" style="accent-color: #10b981;">
            </div>
            <div class="rtcSliderCard">
                <div class="rtcSliderHead">
                    <span style="color: #3b82f6;">Blue (B)</span>
                    <span id="rtcValB">233</span>
                </div>
                <input type="range" id="rtcRangeB" class="rtcRange" min="0" max="255" value="233" style="accent-color: #3b82f6;">
            </div>
            <div class="rtcSliderCard">
                <div class="rtcSliderHead">
                    <span style="color: #64748b;">Alpha (A)</span>
                    <span id="rtcValA">1.00</span>
                </div>
                <input type="range" id="rtcRangeA" class="rtcRange" min="0" max="100" value="100" style="accent-color: #64748b;">
            </div>
        </div>

        <!-- Live Element Preview -->
        <div class="rtcPreviewBox">
            <button type="button" class="rtcMockBtn" id="mockBtn" style="background-color: rgba(14, 165, 233, 1); color: #ffffff; border: none; box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);">
                Background & Glow
            </button>

            <div class="rtcMockCard" id="mockCard" style="border: 2px solid rgba(14, 165, 233, 1); color: rgba(14, 165, 233, 1);">
                Border & Typography Color
            </div>
        </div>

        <!-- Generated CSS Rules (Click to Copy) -->
        <div class="rtcSectionTitle">Generated CSS Declarations (Click to Copy)</div>
        <div class="rtcRulesGrid">
            <div class="rtcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="rtcRuleVal" id="ruleBg">background-color: rgb(14, 165, 233);</div>
                    <div class="rtcRuleLabel">Background Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="rtcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="rtcRuleVal" id="ruleColor">color: rgb(14, 165, 233);</div>
                    <div class="rtcRuleLabel">Text Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="rtcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="rtcRuleVal" id="ruleBorder">border: 2px solid rgb(14, 165, 233);</div>
                    <div class="rtcRuleLabel">Border Declaration</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="rtcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="rtcRuleVal" id="ruleShadow">box-shadow: 0 10px 25px rgba(14, 165, 233, 0.35);</div>
                    <div class="rtcRuleLabel">Colored Box Shadow</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="rtcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="rtcRuleVal" id="ruleVar">--color-primary: rgba(14, 165, 233, 1);</div>
                    <div class="rtcRuleLabel">CSS Custom Property (Variable)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="rtcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="rtcRuleVal" id="ruleTailwind">bg-[rgb(14,165,233)] text-[rgb(14,165,233)]</div>
                    <div class="rtcRuleLabel">Tailwind CSS Arbitrary Utility</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="rtcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="rtcRuleVal" id="ruleHex">#0EA5E9</div>
                    <div class="rtcRuleLabel">HEX / HEX8 Equivalent</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="rtcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="rtcRuleVal" id="ruleScss">$color-theme: rgba(14, 165, 233, 1);</div>
                    <div class="rtcRuleLabel">SCSS Variable</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>
        </div>

        <div class="rtcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> CSS Color Module Level 4 Modern Syntax</h4>
            <ul class="rtcGuideList">
                <li><strong>Space-Separated Syntax:</strong> Modern CSS also supports space-separated parameters without commas: <code>rgb(14 165 233 / 0.8)</code>.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const omniInput = document.getElementById('rtcOmniInput');
    const rangeR = document.getElementById('rtcRangeR'), valR = document.getElementById('rtcValR');
    const rangeG = document.getElementById('rtcRangeG'), valG = document.getElementById('rtcValG');
    const rangeB = document.getElementById('rtcRangeB'), valB = document.getElementById('rtcValB');
    const rangeA = document.getElementById('rtcRangeA'), valA = document.getElementById('rtcValA');
    const randomBtn = document.getElementById('rtcRandomBtn');

    const mockBtn = document.getElementById('mockBtn');
    const mockCard = document.getElementById('mockCard');

    const ruleBg = document.getElementById('ruleBg');
    const ruleColor = document.getElementById('ruleColor');
    const ruleBorder = document.getElementById('ruleBorder');
    const ruleShadow = document.getElementById('ruleShadow');
    const ruleVar = document.getElementById('ruleVar');
    const ruleTailwind = document.getElementById('ruleTailwind');
    const ruleHex = document.getElementById('ruleHex');
    const ruleScss = document.getElementById('ruleScss');

    function rgbToHex(r, g, b, a) {
        let hex = "#" + [r, g, b].map(x => x.toString(16).padStart(2, '0')).join('').toUpperCase();
        if (a < 1.0) {
            hex += Math.round(a * 255).toString(16).padStart(2, '0').toUpperCase();
        }
        return hex;
    }

    function render() {
        const r = parseInt(rangeR.value);
        const g = parseInt(rangeG.value);
        const b = parseInt(rangeB.value);
        const aPct = parseInt(rangeA.value);
        const aFloat = parseFloat((aPct / 100).toFixed(2));

        valR.textContent = r;
        valG.textContent = g;
        valB.textContent = b;
        valA.textContent = aFloat.toFixed(2);

        const cssColor = aFloat === 1.0 ? `rgb(${r}, ${g}, ${b})` : `rgba(${r}, ${g}, ${b}, ${aFloat})`;
        omniInput.value = cssColor;

        const hexStr = rgbToHex(r, g, b, aFloat);

        // Update preview elements
        const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
        const textCol = (yiq >= 128 && aFloat > 0.4) ? '#0f172a' : '#ffffff';

        mockBtn.style.backgroundColor = cssColor;
        mockBtn.style.color = textCol;
        mockBtn.style.boxShadow = `0 8px 24px rgba(${r}, ${g}, ${b}, 0.35)`;

        mockCard.style.borderColor = cssColor;
        mockCard.style.color = cssColor;

        // Update Rules
        ruleBg.textContent = `background-color: ${cssColor};`;
        ruleColor.textContent = `color: ${cssColor};`;
        ruleBorder.textContent = `border: 2px solid ${cssColor};`;
        ruleShadow.textContent = `box-shadow: 0 10px 25px rgba(${r}, ${g}, ${b}, 0.35);`;
        ruleVar.textContent = `--color-primary: ${cssColor};`;
        ruleTailwind.textContent = `bg-[${cssColor.replace(/\s+/g, '')}] text-[${cssColor.replace(/\s+/g, '')}]`;
        ruleHex.textContent = hexStr;
        ruleScss.textContent = `$color-theme: ${cssColor};`;
    }

    function parseOmni(str) {
        const match = str.match(/rgba?\s*\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*(?:,\s*([\d.]+))?\s*\)/i);
        if (match) {
            rangeR.value = match[1];
            rangeG.value = match[2];
            rangeB.value = match[3];
            rangeA.value = match[4] !== undefined ? Math.round(parseFloat(match[4]) * 100) : 100;
            render();
        }
    }

    [rangeR, rangeG, rangeB, rangeA].forEach(el => el.addEventListener('input', render));
    omniInput.addEventListener('input', () => parseOmni(omniInput.value));

    randomBtn.addEventListener('click', function() {
        rangeR.value = Math.floor(Math.random() * 256);
        rangeG.value = Math.floor(Math.random() * 256);
        rangeB.value = Math.floor(Math.random() * 256);
        rangeA.value = 100;
        render();
    });

    window.copyRule = function(el) {
        const valEl = el.querySelector('.rtcRuleVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    render();
});
</script>
@endsection

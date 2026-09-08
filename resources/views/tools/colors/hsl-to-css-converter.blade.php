@extends('layouts.app', ['title' => 'HSL to CSS Converter - Convert HSL/HSLA to CSS & Tailwind Code', 'platforms' => $platforms])

@section('content')
<style>
    .htcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .htcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .htcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(168, 85, 247, 0.15) 100%);
        color: #c026d3;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .htcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .htcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .htcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Universal Omnibox */
    .htcOmnibox {
        display: flex;
        gap: 12px;
        align-items: center;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 10px 16px;
        margin-bottom: 20px;
    }
    .htcOmnibox:focus-within {
        border-color: #c026d3;
        background: #ffffff;
    }
    .htcInput {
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
    .htcSlidersGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .htcSlidersGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .htcSliderCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
    }
    .htcSliderHead {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
    }
    .htcRange {
        width: 100%;
        cursor: pointer;
    }

    /* Live Component Preview */
    .htcPreviewBox {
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
    .htcMockBtn {
        padding: 10px 22px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 13.5px;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .htcMockCard {
        background: #ffffff;
        padding: 16px 20px;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 800;
    }

    /* Generated CSS Rules Cards Grid */
    .htcSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 14px;
    }
    .htcRulesGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    @media (max-width: 768px) {
        .htcRulesGrid { grid-template-columns: 1fr; }
    }
    .htcRuleCard {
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
    .htcRuleCard:hover {
        border-color: #c026d3;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .htcRuleVal {
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
        word-break: break-all;
    }
    .htcRuleLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    .htcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .htcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="htcWrap">
    <div class="htcHeader">
        <div class="htcBadge"><i class="fas fa-file-code"></i> HSL to CSS Snippets Generator</div>
        <h1 class="htcTitle">HSL to CSS Converter</h1>
        <p class="htcSub">Convert HSL & HSLA color codes into ready-to-paste CSS property rules, box shadows, custom variables, and Tailwind utility classes.</p>
    </div>

    <div class="htcCard">
        <!-- Universal Omnibox -->
        <div class="htcOmnibox">
            <i class="fas fa-terminal" style="color: #c026d3; font-size: 16px;"></i>
            <input type="text" id="htcOmniInput" class="htcInput" value="hsla(280, 85%, 60%, 1)" placeholder="Enter hsl(h, s%, l%) or hsla(h, s%, l%, a)...">
            <button type="button" class="btn btn-sm btn-light" id="htcRandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                Random
            </button>
        </div>

        <!-- 4-Channel Sliders -->
        <div class="htcSlidersGrid">
            <div class="htcSliderCard">
                <div class="htcSliderHead">
                    <span style="color: #c026d3;">Hue (H)</span>
                    <span id="htcValH">280°</span>
                </div>
                <input type="range" id="htcRangeH" class="htcRange" min="0" max="360" value="280" style="accent-color: #c026d3;">
            </div>
            <div class="htcSliderCard">
                <div class="htcSliderHead">
                    <span style="color: #0284c7;">Saturation (S)</span>
                    <span id="htcValS">85%</span>
                </div>
                <input type="range" id="htcRangeS" class="htcRange" min="0" max="100" value="85" style="accent-color: #0284c7;">
            </div>
            <div class="htcSliderCard">
                <div class="htcSliderHead">
                    <span style="color: #f59e0b;">Lightness (L)</span>
                    <span id="htcValL">60%</span>
                </div>
                <input type="range" id="htcRangeL" class="htcRange" min="0" max="100" value="60" style="accent-color: #f59e0b;">
            </div>
            <div class="htcSliderCard">
                <div class="htcSliderHead">
                    <span style="color: #64748b;">Alpha (A)</span>
                    <span id="htcValA">1.00</span>
                </div>
                <input type="range" id="htcRangeA" class="htcRange" min="0" max="100" value="100" style="accent-color: #64748b;">
            </div>
        </div>

        <!-- Live Element Preview -->
        <div class="htcPreviewBox">
            <button type="button" class="htcMockBtn" id="mockBtn" style="background-color: hsla(280, 85%, 60%, 1); color: #ffffff; border: none; box-shadow: 0 6px 20px rgba(180, 70, 229, 0.4);">
                Background & Glow
            </button>

            <div class="htcMockCard" id="mockCard" style="border: 2px solid hsla(280, 85%, 60%, 1); color: hsla(280, 85%, 60%, 1);">
                Border & Typography Color
            </div>
        </div>

        <!-- Generated CSS Rules (Click to Copy) -->
        <div class="htcSectionTitle">Generated CSS Declarations (Click to Copy)</div>
        <div class="htcRulesGrid">
            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleBg">background-color: hsl(280, 85%, 60%);</div>
                    <div class="htcRuleLabel">Background Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleColor">color: hsl(280, 85%, 60%);</div>
                    <div class="htcRuleLabel">Text Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleBorder">border: 2px solid hsl(280, 85%, 60%);</div>
                    <div class="htcRuleLabel">Border Declaration</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleShadow">box-shadow: 0 10px 25px hsla(280, 85%, 60%, 0.35);</div>
                    <div class="htcRuleLabel">Colored Box Shadow</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleVar">--color-primary: hsla(280, 85%, 60%, 1);</div>
                    <div class="htcRuleLabel">CSS Custom Property (Variable)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleTailwind">bg-[hsl(280,85%,60%)] text-[hsl(280,85%,60%)]</div>
                    <div class="htcRuleLabel">Tailwind CSS Arbitrary Utility</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleHex">#B243EE</div>
                    <div class="htcRuleLabel">HEX / HEX8 Equivalent</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleScss">$color-theme: hsla(280, 85%, 60%, 1);</div>
                    <div class="htcRuleLabel">SCSS Variable</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>
        </div>

        <div class="htcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #c026d3;"></i> Benefits of HSL in CSS Architecture</h4>
            <ul class="htcGuideList">
                <li><strong>Dynamic Theming:</strong> HSL allows modifying just the Lightness ($L$) value to derive hover states and dark-mode variants without changing the core Brand Hue ($H$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const omniInput = document.getElementById('htcOmniInput');
    const rangeH = document.getElementById('htcRangeH'), valH = document.getElementById('htcValH');
    const rangeS = document.getElementById('htcRangeS'), valS = document.getElementById('htcValS');
    const rangeL = document.getElementById('htcRangeL'), valL = document.getElementById('htcValL');
    const rangeA = document.getElementById('htcRangeA'), valA = document.getElementById('htcValA');
    const randomBtn = document.getElementById('htcRandomBtn');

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

    function hslToRgb(h, s, l) {
        h /= 360; s /= 100; l /= 100;
        let r, g, b;
        if (s === 0) {
            r = g = b = l;
        } else {
            const hue2rgb = (p, q, t) => {
                if (t < 0) t += 1;
                if (t > 1) t -= 1;
                if (t < 1/6) return p + (q - p) * 6 * t;
                if (t < 1/2) return q;
                if (t < 2/3) return p + (q - p) * (2/3 - t) * 6;
                return p;
            };
            const q = l < 0.5 ? l * (1 + s) : l + s - l * s;
            const p = 2 * l - q;
            r = hue2rgb(p, q, h + 1/3);
            g = hue2rgb(p, q, h);
            b = hue2rgb(p, q, h - 1/3);
        }
        return { r: Math.round(r * 255), g: Math.round(g * 255), b: Math.round(b * 255) };
    }

    function render() {
        const h = parseInt(rangeH.value);
        const s = parseInt(rangeS.value);
        const l = parseInt(rangeL.value);
        const aPct = parseInt(rangeA.value);
        const aFloat = parseFloat((aPct / 100).toFixed(2));

        valH.textContent = `${h}°`;
        valS.textContent = `${s}%`;
        valL.textContent = `${l}%`;
        valA.textContent = aFloat.toFixed(2);

        const cssColor = aFloat === 1.0 ? `hsl(${h}, ${s}%, ${l}%)` : `hsla(${h}, ${s}%, ${l}%, ${aFloat})`;
        omniInput.value = cssColor;

        const rgb = hslToRgb(h, s, l);
        let hexStr = "#" + [rgb.r, rgb.g, rgb.b].map(x => x.toString(16).padStart(2, '0')).join('').toUpperCase();
        if (aFloat < 1.0) hexStr += Math.round(aFloat * 255).toString(16).padStart(2, '0').toUpperCase();

        // Update preview elements
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const textCol = (yiq >= 128 && aFloat > 0.4) ? '#0f172a' : '#ffffff';

        mockBtn.style.backgroundColor = cssColor;
        mockBtn.style.color = textCol;
        mockBtn.style.boxShadow = `0 8px 24px rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.35)`;

        mockCard.style.borderColor = cssColor;
        mockCard.style.color = cssColor;

        // Update Rules
        ruleBg.textContent = `background-color: ${cssColor};`;
        ruleColor.textContent = `color: ${cssColor};`;
        ruleBorder.textContent = `border: 2px solid ${cssColor};`;
        ruleShadow.textContent = `box-shadow: 0 10px 25px hsla(${h}, ${s}%, ${l}%, 0.35);`;
        ruleVar.textContent = `--color-primary: ${cssColor};`;
        ruleTailwind.textContent = `bg-[${cssColor.replace(/\s+/g, '')}] text-[${cssColor.replace(/\s+/g, '')}]`;
        ruleHex.textContent = hexStr;
        ruleScss.textContent = `$color-theme: ${cssColor};`;
    }

    function parseOmni(str) {
        const match = str.match(/hsla?\s*\(\s*(\d+)\s*,\s*(\d+)%?\s*,\s*(\d+)%?(?:,\s*([\d.]+))?\s*\)/i);
        if (match) {
            rangeH.value = match[1];
            rangeS.value = match[2];
            rangeL.value = match[3];
            rangeA.value = match[4] !== undefined ? Math.round(parseFloat(match[4]) * 100) : 100;
            render();
        }
    }

    [rangeH, rangeS, rangeL, rangeA].forEach(el => el.addEventListener('input', render));
    omniInput.addEventListener('input', () => parseOmni(omniInput.value));

    randomBtn.addEventListener('click', function() {
        rangeH.value = Math.floor(Math.random() * 361);
        rangeS.value = Math.floor(Math.random() * 51) + 50;
        rangeL.value = Math.floor(Math.random() * 41) + 40;
        rangeA.value = 100;
        render();
    });

    window.copyRule = function(el) {
        const valEl = el.querySelector('.htcRuleVal');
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

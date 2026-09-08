@extends('layouts.app', ['title' => 'HEX to CSS Converter - Generate Instant CSS Properties & Tailwind Rules', 'platforms' => $platforms])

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
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(14, 165, 233, 0.15) 100%);
        color: #4f46e5;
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

    /* Omnibox & Controls */
    .htcControlBar {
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
        .htcControlBar { grid-template-columns: 1fr; }
    }
    .htcPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .htcInput {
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
    .htcSliderBox {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .htcSliderLabel {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        display: flex;
        justify-content: space-between;
    }
    .htcSlider {
        accent-color: #4f46e5;
        cursor: pointer;
    }

    /* Live Interactive Component Preview */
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
        border-color: #4f46e5;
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
        <div class="htcBadge"><i class="fas fa-file-code"></i> HEX to CSS Snippets Generator</div>
        <h1 class="htcTitle">HEX to CSS Converter</h1>
        <p class="htcSub">Instantly convert any HEX color code into ready-to-paste CSS property declarations, custom properties, and Tailwind utility classes.</p>
    </div>

    <div class="htcCard">
        <!-- Omnibox & Alpha Control -->
        <div class="htcControlBar">
            <input type="color" id="htcPicker" class="htcPicker" value="#4F46E5">
            <input type="text" id="htcInput" class="htcInput" value="#4F46E5" maxlength="9">

            <div class="htcSliderBox">
                <div class="htcSliderLabel">
                    <span>Alpha Opacity</span>
                    <span id="htcAlphaVal">100% (1.00)</span>
                </div>
                <input type="range" id="htcAlpha" class="htcSlider" min="0" max="100" value="100">
            </div>

            <button type="button" class="btn btn-light" id="htcRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Live Element Preview -->
        <div class="htcPreviewBox">
            <button type="button" class="htcMockBtn" id="mockBtn" style="background-color: #4F46E5; color: #ffffff; border: none; box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);">
                Background & Glow
            </button>

            <div class="htcMockCard" id="mockCard" style="border: 2px solid #4F46E5; color: #4F46E5;">
                Border & Typography Color
            </div>
        </div>

        <!-- Ready-to-use CSS Rules (Click to Copy) -->
        <div class="htcSectionTitle">Generated CSS Declarations (Click to Copy)</div>
        <div class="htcRulesGrid">
            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleBg">background-color: #4F46E5;</div>
                    <div class="htcRuleLabel">Background Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleColor">color: #4F46E5;</div>
                    <div class="htcRuleLabel">Text Color</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleBorder">border: 2px solid #4F46E5;</div>
                    <div class="htcRuleLabel">Border Declaration</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleShadow">box-shadow: 0 10px 25px rgba(79, 70, 229, 0.35);</div>
                    <div class="htcRuleLabel">Colored Box Shadow</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleVar">--color-primary: #4F46E5;</div>
                    <div class="htcRuleLabel">CSS Custom Property (Variable)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleTailwind">bg-[#4F46E5] text-[#4F46E5]</div>
                    <div class="htcRuleLabel">Tailwind CSS Arbitrary Utility</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleRgba">rgba(79, 70, 229, 1.00)</div>
                    <div class="htcRuleLabel">CSS RGBA Function</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="htcRuleCard" onclick="copyRule(this)">
                <div>
                    <div class="htcRuleVal" id="ruleScss">$color-theme: #4F46E5;</div>
                    <div class="htcRuleLabel">SCSS Variable</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>
        </div>

        <div class="htcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #4f46e5;"></i> CSS Color Implementation Tips</h4>
            <ul class="htcGuideList">
                <li><strong>Colored Shadows:</strong> Using the matching hue with $25\% - 40\%$ alpha for <code>box-shadow</code> creates a soft, modern neon glow compared to dull black shadows.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('htcPicker');
    const input = document.getElementById('htcInput');
    const alphaSlider = document.getElementById('htcAlpha');
    const alphaVal = document.getElementById('htcAlphaVal');
    const randomBtn = document.getElementById('htcRandomBtn');

    const mockBtn = document.getElementById('mockBtn');
    const mockCard = document.getElementById('mockCard');

    const ruleBg = document.getElementById('ruleBg');
    const ruleColor = document.getElementById('ruleColor');
    const ruleBorder = document.getElementById('ruleBorder');
    const ruleShadow = document.getElementById('ruleShadow');
    const ruleVar = document.getElementById('ruleVar');
    const ruleTailwind = document.getElementById('ruleTailwind');
    const ruleRgba = document.getElementById('ruleRgba');
    const ruleScss = document.getElementById('ruleScss');

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6 && clean.length !== 8) return { r: 0, g: 0, b: 0 };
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
        alphaVal.textContent = `${alphaPct}% (${alphaFloat})`;

        const rgb = hexToRgb(hex);
        const rgbaStr = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${alphaFloat})`;
        const activeColor = alphaPct === 100 ? hex : rgbaStr;

        // Update preview elements
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const textCol = yiq >= 128 ? '#0f172a' : '#ffffff';

        mockBtn.style.backgroundColor = activeColor;
        mockBtn.style.color = textCol;
        mockBtn.style.boxShadow = `0 8px 24px rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.35)`;

        mockCard.style.borderColor = activeColor;
        mockCard.style.color = activeColor;

        // Update Rules
        ruleBg.textContent = `background-color: ${activeColor};`;
        ruleColor.textContent = `color: ${activeColor};`;
        ruleBorder.textContent = `border: 2px solid ${activeColor};`;
        ruleShadow.textContent = `box-shadow: 0 10px 25px rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.35);`;
        ruleVar.textContent = `--color-primary: ${activeColor};`;
        ruleTailwind.textContent = `bg-[${activeColor}] text-[${activeColor}]`;
        ruleRgba.textContent = rgbaStr;
        ruleScss.textContent = `$color-theme: ${activeColor};`;
    }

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

    render();
});
</script>
@endsection

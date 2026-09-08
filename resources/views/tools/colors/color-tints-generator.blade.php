@extends('layouts.app', ['title' => 'Color Tints Generator - Create Lighter Pastel & Tint Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .ctgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ctgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ctgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ctgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ctgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ctgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .ctgControlBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .ctgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ctgPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .ctgPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .ctgPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .ctgInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .ctgInput:focus { border-color: #db2777; }

    .ctgSelect {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .ctgSelect:focus { border-color: #db2777; }

    /* Tint Cards Grid */
    .ctgGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .ctgTintCard {
        height: 180px;
        border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 14px;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        position: relative;
    }
    .ctgTintCard:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .ctgTintBadge {
        position: absolute;
        top: 10px;
        left: 10px;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        background: rgba(0,0,0,0.15);
    }
    .ctgTintHex {
        font-size: 15px;
        font-weight: 800;
        font-family: monospace;
        margin-bottom: 2px;
    }
    .ctgTintRgb {
        font-size: 11px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Export Bar */
    .ctgExportBar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
    }
    .ctgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .ctgBtnSec {
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ctgBtnSec:hover {
        border-color: #db2777;
        color: #db2777;
    }

    .ctgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ctgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ctgWrap">
    <div class="ctgHeader">
        <div class="ctgBadge"><i class="fas fa-sun"></i> Luminance & Pastel Engine</div>
        <h1 class="ctgTitle">Color Tints Generator</h1>
        <p class="ctgSub">Generate precise lighter color tints by mixing any base hue with incremental ratios of pure white. Perfect for soft backgrounds, tags, card surfaces, and pastel themes.</p>
    </div>

    <div class="ctgCard">
        <!-- Control Bar -->
        <div class="ctgControlBar">
            <div class="ctgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Base Color:</label>
                <input type="color" id="ctgPicker" class="ctgPicker" value="#EC4899">
                <input type="text" id="ctgInput" class="ctgInput" value="#EC4899" placeholder="#EC4899" spellcheck="false">
            </div>

            <div class="ctgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Tint Steps:</label>
                <select id="ctgSteps" class="ctgSelect">
                    <option value="6">6 Steps (0% - 100%)</option>
                    <option value="8">8 Steps</option>
                    <option value="10" selected>10 Steps</option>
                    <option value="12">12 Steps</option>
                    <option value="16">16 Steps</option>
                </select>
            </div>
        </div>

        <!-- Tints Grid -->
        <div class="ctgGrid" id="ctgGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Export Bar -->
        <div class="ctgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any card to copy HEX code.
            </span>

            <div class="ctgExportBtns">
                <button type="button" class="ctgBtnSec" id="ctgCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="ctgBtnSec" id="ctgCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Scale
                </button>
                <button type="button" class="ctgBtnSec" id="ctgCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
            </div>
        </div>

        <div class="ctgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #db2777;"></i> Design Guide: Working with Tints</h4>
            <ul class="ctgGuideList">
                <li><strong>What is a Tint?</strong> In color theory, a tint is the mixture of a base color with pure white ($#FFFFFF$), increasing lightness while reducing saturation proportionately.</li>
                <li><strong>UI Applications:</strong> 80–95% tints serve as elegant surface container backgrounds for notification cards, alert banners, and table row zebra-striping.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ctgInput');
    const picker = document.getElementById('ctgPicker');
    const stepsSelect = document.getElementById('ctgSteps');
    const grid = document.getElementById('ctgGrid');

    const copyAllBtn = document.getElementById('ctgCopyAll');
    const copyTailwindBtn = document.getElementById('ctgCopyTailwind');
    const copyCssBtn = document.getElementById('ctgCopyCss');

    let currentTints = [];

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x + x).join('');
        if (clean.length !== 6) return null;
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function mixWithWhite(rgb, whitePercent) {
        const p = whitePercent / 100;
        return {
            r: Math.round(rgb.r + (255 - rgb.r) * p),
            g: Math.round(rgb.g + (255 - rgb.g) * p),
            b: Math.round(rgb.b + (255 - rgb.b) * p)
        };
    }

    function render() {
        const hex = input.value.trim();
        const rgb = hexToRgb(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const count = parseInt(stepsSelect.value);
        currentTints = [];

        for (let i = 0; i <= count; i++) {
            const whitePct = Math.round((i / count) * 100);
            const tintRgb = mixWithWhite(rgb, whitePct);
            const tintHex = rgbToHex(tintRgb.r, tintRgb.g, tintRgb.b);
            currentTints.push({
                percent: whitePct,
                hex: tintHex,
                rgb: tintRgb
            });
        }

        grid.innerHTML = currentTints.map(t => {
            const yiq = ((t.rgb.r * 299) + (t.rgb.g * 587) + (t.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="ctgTintCard" style="background: ${t.hex}; color: ${textColor};" onclick="copyCard('${t.hex}', this)">
                    <div class="ctgTintBadge" style="background: ${badgeBg};">+${t.percent}% White</div>
                    <div class="ctgTintHex">${t.hex}</div>
                    <div class="ctgTintRgb">rgb(${t.rgb.r}, ${t.rgb.g}, ${t.rgb.b})</div>
                </div>
            `;
        }).join('');

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = hex.startsWith('#') ? hex : '#' + hex;
        }
    }

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.ctgTintHex');
            const orig = hexEl.textContent;
            hexEl.textContent = 'COPIED!';
            setTimeout(() => { hexEl.textContent = orig; }, 1200);
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const str = currentTints.map(t => t.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  tint: {\n";
        currentTints.forEach((t, i) => {
            const key = 100 - t.percent === 0 ? 'base' : `${100 - t.percent}`;
            str += `    '${key}': '${t.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        currentTints.forEach(t => {
            str += `  --color-tint-${t.percent}: ${t.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    input.addEventListener('input', render);
    stepsSelect.addEventListener('change', render);
    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        render();
    });

    render();
});
</script>

@endsection

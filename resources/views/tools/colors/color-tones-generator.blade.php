@extends('layouts.app', ['title' => 'Color Tones Generator - Generate Muted & Desaturated Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .ctonWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ctonHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ctonBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(100, 116, 139, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
        color: #475569;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ctonTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ctonSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ctonCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .ctonControlBar {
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
    .ctonControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ctonPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .ctonPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .ctonPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .ctonInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .ctonInput:focus { border-color: #64748b; }

    .ctonSelect {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .ctonSelect:focus { border-color: #64748b; }

    /* Tone Cards Grid */
    .ctonGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .ctonCardItem {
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
    .ctonCardItem:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .ctonBadgeLabel {
        position: absolute;
        top: 10px;
        left: 10px;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .ctonHex {
        font-size: 15px;
        font-weight: 800;
        font-family: monospace;
        margin-bottom: 2px;
    }
    .ctonRgb {
        font-size: 11px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Export Bar */
    .ctonExportBar {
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
    .ctonExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .ctonBtnSec {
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
    .ctonBtnSec:hover {
        border-color: #64748b;
        color: #0f172a;
    }

    .ctonGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ctonGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ctonWrap">
    <div class="ctonHeader">
        <div class="ctonBadge"><i class="fas fa-circle-half-stroke"></i> Neutral Saturation Engine</div>
        <h1 class="ctonTitle">Color Tones Generator</h1>
        <p class="ctonSub">Generate balanced muted and desaturated color tones by mixing any base color with incremental ratios of neutral 50% gray ($#808080$). Ideal for sophisticated, earthy, and low-contrast UI palettes.</p>
    </div>

    <div class="ctonCard">
        <!-- Control Bar -->
        <div class="ctonControlBar">
            <div class="ctonControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Base Color:</label>
                <input type="color" id="ctonPicker" class="ctonPicker" value="#8B5CF6">
                <input type="text" id="ctonInput" class="ctonInput" value="#8B5CF6" placeholder="#8B5CF6" spellcheck="false">
            </div>

            <div class="ctonControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Tone Steps:</label>
                <select id="ctonSteps" class="ctonSelect">
                    <option value="6">6 Steps (0% - 100%)</option>
                    <option value="8">8 Steps</option>
                    <option value="10" selected>10 Steps</option>
                    <option value="12">12 Steps</option>
                    <option value="16">16 Steps</option>
                </select>
            </div>
        </div>

        <!-- Tones Grid -->
        <div class="ctonGrid" id="ctonGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Export Bar -->
        <div class="ctonExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any card to copy HEX code.
            </span>

            <div class="ctonExportBtns">
                <button type="button" class="ctonBtnSec" id="ctonCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="ctonBtnSec" id="ctonCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Scale
                </button>
                <button type="button" class="ctonBtnSec" id="ctonCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
            </div>
        </div>

        <div class="ctonGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #64748b;"></i> What are Color Tones?</h4>
            <ul class="ctonGuideList">
                <li><strong>Definition:</strong> A tone is created strictly by adding <strong>gray</strong> ($#808080$) to a pure hue, which decreases chromatic intensity (saturation) without altering the core perceived temperature.</li>
                <li><strong>Modern UI Usage:</strong> Tones prevent eyestrain in enterprise dashboards and data visualization by neutralizing intense neon hues while preserving distinct hue identity.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ctonInput');
    const picker = document.getElementById('ctonPicker');
    const stepsSelect = document.getElementById('ctonSteps');
    const grid = document.getElementById('ctonGrid');

    const copyAllBtn = document.getElementById('ctonCopyAll');
    const copyTailwindBtn = document.getElementById('ctonCopyTailwind');
    const copyCssBtn = document.getElementById('ctonCopyCss');

    let currentTones = [];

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

    function mixWithGray(rgb, grayPercent) {
        const p = grayPercent / 100;
        const grayVal = 128; // 50% neutral gray
        return {
            r: Math.round(rgb.r + (grayVal - rgb.r) * p),
            g: Math.round(rgb.g + (grayVal - rgb.g) * p),
            b: Math.round(rgb.b + (grayVal - rgb.b) * p)
        };
    }

    function render() {
        const hex = input.value.trim();
        const rgb = hexToRgb(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const count = parseInt(stepsSelect.value);
        currentTones = [];

        for (let i = 0; i <= count; i++) {
            const grayPct = Math.round((i / count) * 100);
            const toneRgb = mixWithGray(rgb, grayPct);
            const toneHex = rgbToHex(toneRgb.r, toneRgb.g, toneRgb.b);
            currentTones.push({
                percent: grayPct,
                hex: toneHex,
                rgb: toneRgb
            });
        }

        grid.innerHTML = currentTones.map(t => {
            const yiq = ((t.rgb.r * 299) + (t.rgb.g * 587) + (t.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="ctonCardItem" style="background: ${t.hex}; color: ${textColor};" onclick="copyCard('${t.hex}', this)">
                    <div class="ctonBadgeLabel" style="background: ${badgeBg};">+${t.percent}% Gray</div>
                    <div class="ctonHex">${t.hex}</div>
                    <div class="ctonRgb">rgb(${t.rgb.r}, ${t.rgb.g}, ${t.rgb.b})</div>
                </div>
            `;
        }).join('');

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = hex.startsWith('#') ? hex : '#' + hex;
        }
    }

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.ctonHex');
            const orig = hexEl.textContent;
            hexEl.textContent = 'COPIED!';
            setTimeout(() => { hexEl.textContent = orig; }, 1200);
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const str = currentTones.map(t => t.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  tone: {\n";
        currentTones.forEach((t, i) => {
            const key = 100 - t.percent === 0 ? 'gray' : `${100 - t.percent}`;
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
        currentTones.forEach(t => {
            str += `  --color-tone-${t.percent}: ${t.hex};\n`;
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

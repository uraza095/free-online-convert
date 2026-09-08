@extends('layouts.app', ['title' => 'Color Shades Generator - Generate Tints, Shades & Tones', 'platforms' => $platforms])

@section('content')
<style>
    .csgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .csgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .csgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .csgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .csgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .csgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .csgControlBar {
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
    .csgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .csgPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .csgPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .csgPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .csgInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .csgInput:focus { border-color: #0284c7; }

    .csgSelect {
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .csgSelect:focus { border-color: #0284c7; }

    /* Shades Display Grids */
    .csgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .csgStrip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(85px, 1fr));
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    .csgCell {
        height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        padding: 10px 6px;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        text-align: center;
    }
    .csgCell:hover {
        transform: scale(1.05);
        z-index: 2;
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        border-radius: 8px;
    }
    .csgCellPercent {
        font-size: 11px;
        font-weight: 800;
        opacity: 0.85;
        margin-bottom: 2px;
    }
    .csgCellHex {
        font-size: 12px;
        font-weight: 800;
        font-family: monospace;
    }

    /* Export Bar */
    .csgExportBar {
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
    .csgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .csgBtnSec {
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
    .csgBtnSec:hover {
        border-color: #0284c7;
        color: #0284c7;
    }

    .csgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .csgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="csgWrap">
    <div class="csgHeader">
        <div class="csgBadge"><i class="fas fa-palette"></i> Tints, Shades & Tones Matrix</div>
        <h1 class="csgTitle">Color Shades Generator</h1>
        <p class="csgSub">Generate monochromatic steps, lighter tints (mixing with white), darker shades (mixing with black), and muted tones (mixing with gray) for any color.</p>
    </div>

    <div class="csgCard">
        <!-- Control Bar -->
        <div class="csgControlBar">
            <div class="csgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Base Color:</label>
                <input type="color" id="csgPicker" class="csgPicker" value="#0284C7">
                <input type="text" id="csgInput" class="csgInput" value="#0284C7" placeholder="#0284C7" spellcheck="false">
            </div>

            <div class="csgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Steps:</label>
                <select id="csgSteps" class="csgSelect">
                    <option value="5">5 Steps</option>
                    <option value="7">7 Steps</option>
                    <option value="10" selected>10 Steps</option>
                    <option value="15">15 Steps</option>
                    <option value="20">20 Steps</option>
                </select>
            </div>
        </div>

        <!-- Tints (Mixing with White) -->
        <div class="csgSectionTitle">
            <span><i class="fas fa-sun" style="color: #0284c7;"></i> Tints (Base mixed with White)</span>
            <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: none;">0% (Base) &rarr; 100% (White)</span>
        </div>
        <div class="csgStrip" id="csgTintsStrip"></div>

        <!-- Shades (Mixing with Black) -->
        <div class="csgSectionTitle">
            <span><i class="fas fa-moon" style="color: #0f172a;"></i> Shades (Base mixed with Black)</span>
            <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: none;">0% (Base) &rarr; 100% (Black)</span>
        </div>
        <div class="csgStrip" id="csgShadesStrip"></div>

        <!-- Tones (Mixing with Gray) -->
        <div class="csgSectionTitle">
            <span><i class="fas fa-circle-half-stroke" style="color: #64748b;"></i> Tones (Base mixed with 50% Gray)</span>
            <span style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: none;">0% (Base) &rarr; 100% (Gray)</span>
        </div>
        <div class="csgStrip" id="csgTonesStrip"></div>

        <!-- Export Bar -->
        <div class="csgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any color cell to copy its HEX value.
            </span>

            <div class="csgExportBtns">
                <button type="button" class="csgBtnSec" id="csgCopyTints">
                    <i class="far fa-copy"></i> Copy Tints HEX
                </button>
                <button type="button" class="csgBtnSec" id="csgCopyShades">
                    <i class="far fa-copy"></i> Copy Shades HEX
                </button>
                <button type="button" class="csgBtnSec" id="csgCopyCssVars">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
            </div>
        </div>

        <div class="csgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Tints, Shades & Tones in Design Systems</h4>
            <ul class="csgGuideList">
                <li><strong>Tints (Lighter):</strong> Adding pure white produces soft background tints, hover overlays, and disabled badge states.</li>
                <li><strong>Shades (Darker):</strong> Adding pure black creates deep borders, active states, and dark mode foreground contrast.</li>
                <li><strong>Tones (Desaturated):</strong> Adding neutral gray creates sophisticated muted variants that avoid visual vibration.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('csgInput');
    const picker = document.getElementById('csgPicker');
    const stepsSelect = document.getElementById('csgSteps');

    const tintsStrip = document.getElementById('csgTintsStrip');
    const shadesStrip = document.getElementById('csgShadesStrip');
    const tonesStrip = document.getElementById('csgTonesStrip');

    const copyTintsBtn = document.getElementById('csgCopyTints');
    const copyShadesBtn = document.getElementById('csgCopyShades');
    const copyCssVarsBtn = document.getElementById('csgCopyCssVars');

    let currentTints = [];
    let currentShades = [];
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

    function mixColors(color1, color2, weight) {
        const p = weight / 100;
        const w = p * 2 - 1;
        const a = 0; // alpha difference

        const w1 = (((w * a === -1) ? w : (w + a) / (1 + w * a)) + 1) / 2.0;
        const w2 = 1 - w1;

        return {
            r: Math.round(color1.r * w2 + color2.r * w1),
            g: Math.round(color1.g * w2 + color2.g * w1),
            b: Math.round(color1.b * w2 + color2.b * w1)
        };
    }

    function generateSteps(baseRgb, targetRgb, stepCount) {
        const arr = [];
        for (let i = 0; i <= stepCount; i++) {
            const percent = Math.round((i / stepCount) * 100);
            const mixed = mixColors(baseRgb, targetRgb, percent);
            const hex = rgbToHex(mixed.r, mixed.g, mixed.b);
            arr.push({ percent, hex, rgb: mixed });
        }
        return arr;
    }

    function renderStrip(container, items) {
        container.innerHTML = items.map(item => {
            const yiq = ((item.rgb.r * 299) + (item.rgb.g * 587) + (item.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';

            return `
                <div class="csgCell" style="background: ${item.hex}; color: ${textColor};" onclick="copyCell('${item.hex}', this)">
                    <div class="csgCellPercent">${item.percent}%</div>
                    <div class="csgCellHex">${item.hex}</div>
                </div>
            `;
        }).join('');
    }

    function render() {
        const hex = input.value.trim();
        const rgb = hexToRgb(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const count = parseInt(stepsSelect.value);

        const white = { r: 255, g: 255, b: 255 };
        const black = { r: 0, g: 0, b: 0 };
        const gray = { r: 128, g: 128, b: 128 };

        currentTints = generateSteps(rgb, white, count);
        currentShades = generateSteps(rgb, black, count);
        currentTones = generateSteps(rgb, gray, count);

        renderStrip(tintsStrip, currentTints);
        renderStrip(shadesStrip, currentShades);
        renderStrip(tonesStrip, currentTones);

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = hex.startsWith('#') ? hex : '#' + hex;
        }
    }

    window.copyCell = function(hex, cell) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = cell.querySelector('.csgCellHex');
            const orig = hexEl.textContent;
            hexEl.textContent = 'COPIED!';
            setTimeout(() => { hexEl.textContent = orig; }, 1200);
        });
    };

    copyTintsBtn.addEventListener('click', function() {
        const str = currentTints.map(c => c.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTintsBtn.innerHTML;
            copyTintsBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTintsBtn.innerHTML = orig; }, 1500);
        });
    });

    copyShadesBtn.addEventListener('click', function() {
        const str = currentShades.map(c => c.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyShadesBtn.innerHTML;
            copyShadesBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyShadesBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssVarsBtn.addEventListener('click', function() {
        let str = ":root {\n";
        currentTints.forEach((t, i) => { str += `  --color-tint-${t.percent}: ${t.hex};\n`; });
        currentShades.forEach((s, i) => { str += `  --color-shade-${s.percent}: ${s.hex};\n`; });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssVarsBtn.innerHTML;
            copyCssVarsBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssVarsBtn.innerHTML = orig; }, 1500);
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

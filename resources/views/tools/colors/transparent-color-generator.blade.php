@extends('layouts.app', ['title' => 'Transparent Color Generator - Alpha Scales, Glassmorphism & Transparency Codes', 'platforms' => $platforms])

@section('content')
<style>
    .tcgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .tcgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tcgBadge {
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
    .tcgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tcgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tcgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Base Color Controls */
    .tcgControlBar {
        display: flex;
        gap: 16px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .tcgPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .tcgInput {
        width: 140px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .tcgInput:focus { border-color: #0284c7; }

    /* Glassmorphism Mockup Preview */
    .tcgGlassContainer {
        position: relative;
        height: 200px;
        border-radius: 18px;
        overflow: hidden;
        margin-bottom: 28px;
        background: linear-gradient(135deg, #f43f5e 0%, #8b5cf6 50%, #0ea5e9 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .tcgGlassCard {
        width: 90%;
        max-width: 500px;
        padding: 20px 24px;
        border-radius: 16px;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.3);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
        color: #ffffff;
        text-align: center;
        transition: all 0.2s;
    }
    .tcgGlassTitle {
        font-size: 18px;
        font-weight: 900;
        margin-bottom: 4px;
    }
    .tcgGlassDesc {
        font-size: 13px;
        opacity: 0.9;
        font-family: monospace;
    }

    /* 11-Step Transparency Scale Table */
    .tcgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .tcgGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 12px;
        margin-bottom: 28px;
    }
    .tcgStepCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tcgStepCard:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.06);
        border-color: #0284c7;
    }
    .tcgCheckerSwatch {
        height: 60px;
        position: relative;
        background-color: #f1f5f9;
        background-image:
            linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
            linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 12px 12px;
        background-position: 0 0, 0 6px, 6px -6px, -6px 0px;
    }
    .tcgSwatchFill {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        font-family: monospace;
    }
    .tcgStepMeta {
        padding: 10px 12px;
        background: #ffffff;
    }
    .tcgStepPct {
        font-size: 12px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .tcgStepHex8 {
        font-size: 11px;
        font-family: monospace;
        color: #64748b;
    }

    .tcgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .tcgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="tcgWrap">
    <div class="tcgHeader">
        <div class="tcgBadge"><i class="fas fa-layer-group"></i> 11-Step Alpha Scale & Glassmorphism</div>
        <h1 class="tcgTitle">Transparent Color Generator</h1>
        <p class="tcgSub">Generate complete transparency scales (0% to 100% in 10% increments), live frosted glassmorphism mockups, and 8-digit HEX8 codes.</p>
    </div>

    <div class="tcgCard">
        <!-- Base Color Controls -->
        <div class="tcgControlBar">
            <input type="color" id="tcgPicker" class="tcgPicker" value="#0EA5E9">
            <input type="text" id="tcgInput" class="tcgInput" value="#0EA5E9" maxlength="7">

            <button type="button" class="btn btn-light" id="tcgRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer; margin-left: auto;">
                <i class="fas fa-arrows-rotate"></i> Random Color
            </button>
        </div>

        <!-- Glassmorphism Live UI Preview -->
        <div class="tcgGlassContainer">
            <div class="tcgGlassCard" id="tcgGlassCard" style="background-color: rgba(14, 165, 233, 0.4);">
                <div class="tcgGlassTitle">Glassmorphism UI Preview</div>
                <div class="tcgGlassDesc" id="tcgGlassDesc">background: rgba(14, 165, 233, 0.4); backdrop-filter: blur(12px);</div>
            </div>
        </div>

        <!-- Transparency Scale Grid -->
        <div class="tcgSectionTitle">
            <span>11-Step Transparency Scale (Click Swatch to Copy CSS)</span>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="tcgCopyAllBtn" style="font-size: 11px; font-weight: 800; border-radius: 6px; padding: 4px 10px; cursor: pointer;">
                <i class="fas fa-copy"></i> Copy CSS Scale
            </button>
        </div>

        <div class="tcgGrid" id="tcgGrid">
            <!-- Generated by JS -->
        </div>

        <div class="tcgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Transparency Scale in Modern Design</h4>
            <ul class="tcgGuideList">
                <li><strong>Glassmorphism:</strong> Achieved by layering <code>rgba(..., 0.3 - 0.6)</code> over vibrant backgrounds combined with <code>backdrop-filter: blur(...)</code> and subtle border highlights.</li>
                <li><strong>8-Digit Hex Byte:</strong> Alpha percentage corresponds directly to an 8-bit hex suffix from <code>00</code> ($0\%$) to <code>FF</code> ($100\%$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('tcgPicker');
    const input = document.getElementById('tcgInput');
    const randomBtn = document.getElementById('tcgRandomBtn');
    const glassCard = document.getElementById('tcgGlassCard');
    const glassDesc = document.getElementById('tcgGlassDesc');
    const grid = document.getElementById('tcgGrid');
    const copyAllBtn = document.getElementById('tcgCopyAllBtn');

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 0, g: 0, b: 0 };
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

    function renderScale() {
        const hex = input.value;
        const rgb = hexToRgb(hex);
        const cleanHex = hex.replace('#', '').toUpperCase();

        // Update Glassmorphism card
        const glassBg = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.45)`;
        glassCard.style.backgroundColor = glassBg;
        glassDesc.textContent = `background: ${glassBg}; backdrop-filter: blur(12px);`;

        const steps = [100, 90, 80, 75, 70, 60, 50, 40, 30, 25, 20, 10, 5, 0];
        const cards = [];

        steps.forEach(pct => {
            const alphaFloat = (pct / 100).toFixed(2);
            const alphaByte = Math.round((pct / 100) * 255);
            const alphaHex = alphaByte.toString(16).padStart(2, '0').toUpperCase();
            const hex8 = `#${cleanHex}${alphaHex}`;
            const rgba = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${alphaFloat})`;

            const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
            const textCol = (yiq >= 128 && pct > 40) ? '#0f172a' : '#ffffff';

            cards.push(`
                <div class="tcgStepCard" onclick="copyStep('${rgba}')" title="Click to copy ${rgba}">
                    <div class="tcgCheckerSwatch">
                        <div class="tcgSwatchFill" style="background-color: ${rgba}; color: ${textCol};">
                            ${rgba}
                        </div>
                    </div>
                    <div class="tcgStepMeta">
                        <div class="tcgStepPct">${pct}% Opacity</div>
                        <div class="tcgStepHex8">${hex8}</div>
                    </div>
                </div>
            `);
        });

        grid.innerHTML = cards.join('');
    }

    window.copyStep = function(rgba) {
        navigator.clipboard.writeText(rgba).then(() => {
            alert(`Copied CSS: ${rgba}`);
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const hex = input.value;
        const rgb = hexToRgb(hex);
        const steps = [100, 90, 80, 70, 60, 50, 40, 30, 20, 10, 0];
        const lines = steps.map(pct => `--color-alpha-${pct}: rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${(pct/100).toFixed(2)});`);
        navigator.clipboard.writeText(lines.join('\n')).then(() => {
            alert('Copied 11-step CSS Variable transparency scale to clipboard!');
        });
    });

    picker.addEventListener('input', function() {
        input.value = this.value.toUpperCase();
        renderScale();
    });

    input.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker.value = this.value;
            renderScale();
        }
    });

    randomBtn.addEventListener('click', function() {
        const r = Math.floor(Math.random() * 256);
        const g = Math.floor(Math.random() * 256);
        const b = Math.floor(Math.random() * 256);
        const hex = rgbToHex(r, g, b);
        input.value = hex;
        picker.value = hex;
        renderScale();
    });

    renderScale();
});
</script>
@endsection

@extends('layouts.app', ['title' => 'Color Harmony Generator - Color Wheel Harmonies & Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .chgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .chgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .chgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .chgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .chgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .chgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .chgControlBar {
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
    .chgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .chgPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .chgPicker::-webkit-color-swatch-wrapper { padding: 0; }
    .chgPicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .chgInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .chgInput:focus { border-color: #4f46e5; }

    .chgRandomBtn {
        height: 40px;
        padding: 0 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .chgRandomBtn:hover {
        border-color: #4f46e5;
        color: #4f46e5;
    }

    /* Harmony Tabs */
    .chgTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }
    .chgTabBtn {
        padding: 9px 16px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .chgTabBtn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .chgTabBtn.active {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    /* Main Area: Wheel + Swatches */
    .chgWorkspaceGrid {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 24px;
        align-items: center;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .chgWorkspaceGrid { grid-template-columns: 1fr; }
    }

    .chgWheelContainer {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
    }
    #chgWheelCanvas {
        border-radius: 50%;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    /* Swatches Grid */
    .chgSwatchGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 14px;
    }
    .chgSwatchCard {
        height: 200px;
        border-radius: 14px;
        border: 1px solid rgba(0,0,0,0.06);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 16px;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .chgSwatchCard:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(0,0,0,0.12);
    }
    .chgSwatchTag {
        font-size: 10.5px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .chgSwatchHex {
        font-size: 20px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.02em;
    }
    .chgSwatchHsl {
        font-size: 11.5px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* UI Live Demo */
    .chgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .chgDemoBox {
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        display: grid;
        grid-template-columns: 1fr 220px;
        gap: 20px;
        align-items: center;
    }
    @media (max-width: 680px) {
        .chgDemoBox { grid-template-columns: 1fr; }
    }

    /* Export Bar */
    .chgExportBar {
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
    .chgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .chgBtnSec {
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
    .chgBtnSec:hover {
        border-color: #4f46e5;
        color: #4f46e5;
    }

    .chgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .chgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="chgWrap">
    <div class="chgHeader">
        <div class="chgBadge"><i class="fas fa-palette"></i> All-In-One Color Theory Suite</div>
        <h1 class="chgTitle">Color Harmony Generator</h1>
        <p class="chgSub">Explore the 7 foundational color harmonies on an interactive geometric color wheel: Complementary, Analogous, Triadic, Tetradic, Split-Complementary, Square, and Monochromatic.</p>
    </div>

    <div class="chgCard">
        <!-- Control Bar -->
        <div class="chgControlBar">
            <div class="chgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Base Seed Color:</label>
                <input type="color" id="chgPicker" class="chgPicker" value="#4F46E5">
                <input type="text" id="chgInput" class="chgInput" value="#4F46E5" placeholder="#4F46E5" spellcheck="false">
            </div>

            <button type="button" class="chgRandomBtn" id="chgRandomBtn">
                <i class="fas fa-dice"></i> Random
            </button>
        </div>

        <!-- Harmony Selection Tabs -->
        <div class="chgTabs" id="chgTabs">
            <button type="button" class="chgTabBtn active" data-mode="complementary">Complementary (180°)</button>
            <button type="button" class="chgTabBtn" data-mode="analogous">Analogous (±30°)</button>
            <button type="button" class="chgTabBtn" data-mode="triadic">Triadic (120°)</button>
            <button type="button" class="chgTabBtn" data-mode="split">Split-Complementary (150°/210°)</button>
            <button type="button" class="chgTabBtn" data-mode="tetradic">Tetradic Rectangle</button>
            <button type="button" class="chgTabBtn" data-mode="square">Square (90°)</button>
            <button type="button" class="chgTabBtn" data-mode="monochromatic">Monochromatic</button>
        </div>

        <!-- Wheel + Swatches Workspace -->
        <div class="chgWorkspaceGrid">
            <div class="chgWheelContainer">
                <canvas id="chgWheelCanvas" width="200" height="200"></canvas>
                <span style="font-size: 11px; font-weight: 700; color: #64748b; margin-top: 10px;" id="chgWheelLabel">
                    Interactive Geometry
                </span>
            </div>

            <div class="chgSwatchGrid" id="chgSwatchGrid">
                <!-- Populated via JS -->
            </div>
        </div>

        <!-- UI Component Demo Box -->
        <div class="chgSectionTitle">Live Harmony UI Preview</div>
        <div class="chgDemoBox" id="chgDemoBox">
            <div>
                <span id="chgDemoBadge" style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px;">Accent Tag</span>
                <h3 style="margin: 0 0 6px; font-size: 18px; font-weight: 800;" id="chgDemoTitle">Harmonious Interface</h3>
                <p style="margin: 0; font-size: 13.5px; opacity: 0.9;" id="chgDemoDesc">Evaluating contrast, balance, and legibility across your active harmony scheme.</p>
            </div>
            <div style="text-align: right;">
                <button type="button" id="chgDemoBtn" style="padding: 12px 20px; border-radius: 10px; font-weight: 800; font-size: 13.5px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 100%;">
                    Primary Action
                </button>
            </div>
        </div>

        <!-- Export Bar -->
        <div class="chgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any swatch to copy HEX code.
            </span>

            <div class="chgExportBtns">
                <button type="button" class="chgBtnSec" id="chgCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="chgBtnSec" id="chgCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="chgBtnSec" id="chgCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
            </div>
        </div>

        <div class="chgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #4f46e5;"></i> The Science of Color Harmony</h4>
            <ul class="chgGuideList">
                <li><strong>Harmonic Angles:</strong> Color harmonies are mathematical geometric arrangements across the 360° chromatic circle, invented by Sir Isaac Newton and perfected by Johannes Itten.</li>
                <li><strong>Balance & Function:</strong> Use high-contrast schemes (Complementary, Split) for CTA and conversion surfaces, and low-contrast schemes (Analogous, Monochromatic) for calming content backdrops.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('chgInput');
    const picker = document.getElementById('chgPicker');
    const randomBtn = document.getElementById('chgRandomBtn');
    const tabs = document.getElementById('chgTabs');
    const swatchGrid = document.getElementById('chgSwatchGrid');
    const canvas = document.getElementById('chgWheelCanvas');
    const wheelLabel = document.getElementById('chgWheelLabel');

    const demoBox = document.getElementById('chgDemoBox');
    const demoBadge = document.getElementById('chgDemoBadge');
    const demoBtn = document.getElementById('chgDemoBtn');

    const copyAllBtn = document.getElementById('chgCopyAll');
    const copyCssBtn = document.getElementById('chgCopyCss');
    const copyTailwindBtn = document.getElementById('chgCopyTailwind');

    let currentMode = 'complementary';
    let currentPalette = [];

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

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, l = (max + min) / 2;
        if (max === min) {
            h = s = 0;
        } else {
            const d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return { h: Math.round(h * 360), s: Math.round(s * 100), l: Math.round(l * 100) };
    }

    function hslToRgb(h, s, l) {
        h = ((h % 360) + 360) % 360;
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
        return {
            r: Math.round(r * 255),
            g: Math.round(g * 255),
            b: Math.round(b * 255)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function drawColorWheel(angles) {
        const ctx = canvas.getContext('2d');
        const width = canvas.width;
        const height = canvas.height;
        const centerX = width / 2;
        const centerY = height / 2;
        const radius = width / 2 - 8;

        ctx.clearRect(0, 0, width, height);

        // Draw color wheel gradient circle
        for (let angle = 0; angle < 360; angle += 1) {
            const startAngle = (angle - 1) * Math.PI / 180;
            const endAngle = (angle + 1) * Math.PI / 180;
            ctx.beginPath();
            ctx.moveTo(centerX, centerY);
            ctx.arc(centerX, centerY, radius, startAngle, endAngle);
            ctx.closePath();
            ctx.fillStyle = `hsl(${angle}, 90%, 55%)`;
            ctx.fill();
        }

        // Inner white cutout for donut look
        ctx.beginPath();
        ctx.arc(centerX, centerY, radius * 0.5, 0, 2 * Math.PI);
        ctx.fillStyle = '#ffffff';
        ctx.fill();

        // Connect angle pointers
        if (angles.length > 1) {
            ctx.beginPath();
            angles.forEach((deg, idx) => {
                const rad = (deg - 90) * Math.PI / 180;
                const px = centerX + Math.cos(rad) * (radius * 0.75);
                const py = centerY + Math.sin(rad) * (radius * 0.75);
                if (idx === 0) ctx.moveTo(px, py);
                else ctx.lineTo(px, py);
            });
            ctx.closePath();
            ctx.strokeStyle = 'rgba(15, 23, 42, 0.7)';
            ctx.lineWidth = 2;
            ctx.stroke();
        }

        // Draw node circles
        angles.forEach((deg, idx) => {
            const rad = (deg - 90) * Math.PI / 180;
            const px = centerX + Math.cos(rad) * (radius * 0.75);
            const py = centerY + Math.sin(rad) * (radius * 0.75);

            ctx.beginPath();
            ctx.arc(px, py, idx === 0 ? 7 : 5.5, 0, 2 * Math.PI);
            ctx.fillStyle = idx === 0 ? '#ffffff' : '#0f172a';
            ctx.strokeStyle = '#0f172a';
            ctx.lineWidth = 2.5;
            ctx.fill();
            ctx.stroke();
        });
    }

    function render() {
        const hex = input.value.trim();
        const rgb = hexToRgb(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
        let swatches = [];
        let wheelAngles = [];

        if (currentMode === 'complementary') {
            const compH = (hsl.h + 180) % 360;
            const compRgb = hslToRgb(compH, hsl.s, hsl.l);
            swatches = [
                { label: 'Base (0°)', hex: rgbToHex(rgb.r, rgb.g, rgb.b), rgb, hsl },
                { label: 'Complement (180°)', hex: rgbToHex(compRgb.r, compRgb.g, compRgb.b), rgb: compRgb, hsl: { h: compH, s: hsl.s, l: hsl.l } }
            ];
            wheelAngles = [hsl.h, compH];
        } else if (currentMode === 'analogous') {
            const hPrev = (hsl.h - 30 + 360) % 360;
            const hNext = (hsl.h + 30) % 360;
            const rgbPrev = hslToRgb(hPrev, hsl.s, hsl.l);
            const rgbNext = hslToRgb(hNext, hsl.s, hsl.l);
            swatches = [
                { label: 'Adjacent (-30°)', hex: rgbToHex(rgbPrev.r, rgbPrev.g, rgbPrev.b), rgb: rgbPrev, hsl: { h: hPrev, s: hsl.s, l: hsl.l } },
                { label: 'Base (0°)', hex: rgbToHex(rgb.r, rgb.g, rgb.b), rgb, hsl },
                { label: 'Adjacent (+30°)', hex: rgbToHex(rgbNext.r, rgbNext.g, rgbNext.b), rgb: rgbNext, hsl: { h: hNext, s: hsl.s, l: hsl.l } }
            ];
            wheelAngles = [hsl.h, hPrev, hNext];
        } else if (currentMode === 'triadic') {
            const h2 = (hsl.h + 120) % 360;
            const h3 = (hsl.h + 240) % 360;
            const rgb2 = hslToRgb(h2, hsl.s, hsl.l);
            const rgb3 = hslToRgb(h3, hsl.s, hsl.l);
            swatches = [
                { label: 'Primary (0°)', hex: rgbToHex(rgb.r, rgb.g, rgb.b), rgb, hsl },
                { label: 'Secondary (120°)', hex: rgbToHex(rgb2.r, rgb2.g, rgb2.b), rgb: rgb2, hsl: { h: h2, s: hsl.s, l: hsl.l } },
                { label: 'Tertiary (240°)', hex: rgbToHex(rgb3.r, rgb3.g, rgb3.b), rgb: rgb3, hsl: { h: h3, s: hsl.s, l: hsl.l } }
            ];
            wheelAngles = [hsl.h, h2, h3];
        } else if (currentMode === 'split') {
            const h2 = (hsl.h + 150) % 360;
            const h3 = (hsl.h + 210) % 360;
            const rgb2 = hslToRgb(h2, hsl.s, hsl.l);
            const rgb3 = hslToRgb(h3, hsl.s, hsl.l);
            swatches = [
                { label: 'Base (0°)', hex: rgbToHex(rgb.r, rgb.g, rgb.b), rgb, hsl },
                { label: 'Split 1 (150°)', hex: rgbToHex(rgb2.r, rgb2.g, rgb2.b), rgb: rgb2, hsl: { h: h2, s: hsl.s, l: hsl.l } },
                { label: 'Split 2 (210°)', hex: rgbToHex(rgb3.r, rgb3.g, rgb3.b), rgb: rgb3, hsl: { h: h3, s: hsl.s, l: hsl.l } }
            ];
            wheelAngles = [hsl.h, h2, h3];
        } else if (currentMode === 'tetradic') {
            const h2 = (hsl.h + 60) % 360;
            const h3 = (hsl.h + 180) % 360;
            const h4 = (hsl.h + 240) % 360;
            const rgb2 = hslToRgb(h2, hsl.s, hsl.l);
            const rgb3 = hslToRgb(h3, hsl.s, hsl.l);
            const rgb4 = hslToRgb(h4, hsl.s, hsl.l);
            swatches = [
                { label: 'A (0°)', hex: rgbToHex(rgb.r, rgb.g, rgb.b), rgb, hsl },
                { label: 'B (+60°)', hex: rgbToHex(rgb2.r, rgb2.g, rgb2.b), rgb: rgb2, hsl: { h: h2, s: hsl.s, l: hsl.l } },
                { label: 'A\' (+180°)', hex: rgbToHex(rgb3.r, rgb3.g, rgb3.b), rgb: rgb3, hsl: { h: h3, s: hsl.s, l: hsl.l } },
                { label: 'B\' (+240°)', hex: rgbToHex(rgb4.r, rgb4.g, rgb4.b), rgb: rgb4, hsl: { h: h4, s: hsl.s, l: hsl.l } }
            ];
            wheelAngles = [hsl.h, h2, h3, h4];
        } else if (currentMode === 'square') {
            const h2 = (hsl.h + 90) % 360;
            const h3 = (hsl.h + 180) % 360;
            const h4 = (hsl.h + 270) % 360;
            const rgb2 = hslToRgb(h2, hsl.s, hsl.l);
            const rgb3 = hslToRgb(h3, hsl.s, hsl.l);
            const rgb4 = hslToRgb(h4, hsl.s, hsl.l);
            swatches = [
                { label: 'Node 1 (0°)', hex: rgbToHex(rgb.r, rgb.g, rgb.b), rgb, hsl },
                { label: 'Node 2 (+90°)', hex: rgbToHex(rgb2.r, rgb2.g, rgb2.b), rgb: rgb2, hsl: { h: h2, s: hsl.s, l: hsl.l } },
                { label: 'Node 3 (+180°)', hex: rgbToHex(rgb3.r, rgb3.g, rgb3.b), rgb: rgb3, hsl: { h: h3, s: hsl.s, l: hsl.l } },
                { label: 'Node 4 (+270°)', hex: rgbToHex(rgb4.r, rgb4.g, rgb4.b), rgb: rgb4, hsl: { h: h4, s: hsl.s, l: hsl.l } }
            ];
            wheelAngles = [hsl.h, h2, h3, h4];
        } else if (currentMode === 'monochromatic') {
            const l1 = Math.max(15, hsl.l - 30);
            const l2 = Math.max(25, hsl.l - 15);
            const l3 = hsl.l;
            const l4 = Math.min(85, hsl.l + 15);
            const l5 = Math.min(95, hsl.l + 30);
            [l1, l2, l3, l4, l5].forEach((lVal, i) => {
                const sRgb = hslToRgb(hsl.h, hsl.s, lVal);
                swatches.push({
                    label: `L: ${lVal}%`,
                    hex: rgbToHex(sRgb.r, sRgb.g, sRgb.b),
                    rgb: sRgb,
                    hsl: { h: hsl.h, s: hsl.s, l: lVal }
                });
            });
            wheelAngles = [hsl.h];
        }

        currentPalette = swatches;

        // Render Swatches
        swatchGrid.innerHTML = swatches.map(item => {
            const yiq = ((item.rgb.r * 299) + (item.rgb.g * 587) + (item.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="chgSwatchCard" style="background: ${item.hex}; color: ${textColor};" onclick="copyCard('${item.hex}', this)">
                    <div class="chgSwatchTag" style="background: ${badgeBg};">${item.label}</div>
                    <div>
                        <div class="chgSwatchHex">${item.hex}</div>
                        <div class="chgSwatchHsl">hsl(${item.hsl.h}°, ${item.hsl.s}%, ${item.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        // Draw Color Wheel Canvas
        drawColorWheel(wheelAngles);
        wheelLabel.textContent = `${currentMode.toUpperCase()} (${wheelAngles.length} NODES)`;

        // UI Mockup Demo
        const c1 = swatches[0];
        const c2 = swatches.length > 1 ? swatches[1] : swatches[0];
        const c3 = swatches.length > 2 ? swatches[2] : (swatches.length > 1 ? swatches[1] : swatches[0]);

        const y1 = ((c1.rgb.r * 299) + (c1.rgb.g * 587) + (c1.rgb.b * 114)) / 1000;
        const y2 = ((c2.rgb.r * 299) + (c2.rgb.g * 587) + (c2.rgb.b * 114)) / 1000;
        const y3 = ((c3.rgb.r * 299) + (c3.rgb.g * 587) + (c3.rgb.b * 114)) / 1000;

        demoBox.style.background = c1.hex;
        demoBox.style.color = y1 >= 128 ? '#0f172a' : '#ffffff';

        demoBadge.style.background = c2.hex;
        demoBadge.style.color = y2 >= 128 ? '#0f172a' : '#ffffff';

        demoBtn.style.background = c3.hex;
        demoBtn.style.color = y3 >= 128 ? '#0f172a' : '#ffffff';

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = swatches[0].hex;
        }
    }

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.chgSwatchHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const str = currentPalette.map(t => t.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = `:root {\n  /* Harmony: ${currentMode} */\n`;
        currentPalette.forEach((t, i) => {
            str += `  --color-harmony-${i + 1}: ${t.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = `colors: {\n  harmony: {\n`;
        currentPalette.forEach((t, i) => {
            str += `    '${i + 1}': '${t.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    tabs.addEventListener('click', function(e) {
        const btn = e.target.closest('.chgTabBtn');
        if (!btn) return;
        tabs.querySelectorAll('.chgTabBtn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentMode = btn.getAttribute('data-mode');
        render();
    });

    randomBtn.addEventListener('click', function() {
        const rHex = '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        input.value = rHex;
        picker.value = rHex;
        render();
    });

    input.addEventListener('input', render);
    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        render();
    });

    render();
});
</script>
@endsection

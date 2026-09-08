@extends('layouts.app', ['title' => 'Image Color Picker - Precision Pixel Magnifier & Eyedropper', 'platforms' => $platforms])

@section('content')
<style>
    .icpWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .icpHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .icpBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .icpTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .icpSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .icpCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Drag & Drop Upload Zone */
    .icpDropZone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        margin-bottom: 24px;
        transition: all 0.15s;
    }
    .icpDropZone:hover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .icpUploadIcon {
        font-size: 40px;
        color: #059669;
        margin-bottom: 12px;
    }

    /* Interactive Workspace */
    .icpWorkspace {
        display: none;
        margin-bottom: 24px;
    }
    .icpGrid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 840px) {
        .icpGrid { grid-template-columns: 1fr; }
    }
    .icpCanvasWrapper {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #0f172a;
        text-align: center;
        position: relative;
        cursor: crosshair;
    }
    .icpCanvas {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    /* Magnifier Loupe Overlay */
    .icpLoupe {
        position: absolute;
        width: 110px;
        height: 110px;
        border: 3px solid #ffffff;
        border-radius: 50%;
        box-shadow: 0 8px 24px rgba(0,0,0,0.35);
        pointer-events: none;
        display: none;
        overflow: hidden;
        background: #000;
        z-index: 10;
    }
    .icpLoupeCanvas {
        width: 100%;
        height: 100%;
    }
    .icpLoupeReticle {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 10px;
        height: 10px;
        transform: translate(-50%, -50%);
        border: 1.5px solid #ff0055;
        border-radius: 2px;
        box-shadow: 0 0 4px rgba(0,0,0,0.8);
    }

    /* Color Values Panel */
    .icpInspectorBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        background: #f8fafc;
    }
    .icpLiveSwatch {
        height: 90px;
        border-radius: 10px;
        border: 1px solid rgba(0,0,0,0.08);
        margin-bottom: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .icpCodeRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-top: 1px solid #e2e8f0;
        font-size: 13px;
    }
    .icpCodeLabel {
        font-weight: 700;
        color: #64748b;
    }
    .icpCodeVal {
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        cursor: pointer;
    }
    .icpCodeVal:hover {
        color: #059669;
        text-decoration: underline;
    }

    /* Clicked History Palette Bar */
    .icpSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .icpHistoryGrid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
        min-height: 50px;
    }
    .icpHistoryCard {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .icpHistoryCard:hover {
        transform: translateY(-2px);
        border-color: #059669;
    }
    .icpHistoryDot {
        width: 18px;
        height: 18px;
        border-radius: 4px;
        border: 1px solid rgba(0,0,0,0.1);
    }
    .icpHistoryHex {
        font-size: 12.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
    }

    /* Export Bar */
    .icpExportBar {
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
    .icpExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .icpBtnSec {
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
    .icpBtnSec:hover {
        border-color: #059669;
        color: #059669;
    }

    .icpGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .icpGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="icpWrap">
    <div class="icpHeader">
        <div class="icpBadge"><i class="fas fa-magnifying-glass-plus"></i> 10x Zoom Eyedropper Loupe</div>
        <h1 class="icpTitle">Image Color Picker</h1>
        <p class="icpSub">Pick precise pixel color codes from any image with a floating optical zoom magnifier loupe and build custom color history palettes instantly.</p>
    </div>

    <div class="icpCard">
        <!-- Upload Zone -->
        <div class="icpDropZone" id="icpDropZone" onclick="document.getElementById('icpFileInput').click()">
            <i class="fas fa-eye-dropper icpUploadIcon"></i>
            <div style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Upload Image to Activate Color Picker</div>
            <div style="font-size: 13px; color: #64748b;">Supports PNG, JPG, WEBP, and SVG (100% Client-Side Private)</div>
            <input type="file" id="icpFileInput" accept="image/*" style="display: none;">
        </div>

        <!-- Interactive Workspace -->
        <div class="icpWorkspace" id="icpWorkspace">
            <div class="icpGrid">
                <!-- Canvas with Loupe -->
                <div class="icpCanvasWrapper" id="icpCanvasWrapper">
                    <canvas id="icpCanvas" class="icpCanvas"></canvas>
                    <div class="icpLoupe" id="icpLoupe">
                        <canvas id="icpLoupeCanvas" class="icpLoupeCanvas" width="110" height="110"></canvas>
                        <div class="icpLoupeReticle"></div>
                    </div>
                </div>

                <!-- Inspector Card -->
                <div class="icpInspectorBox">
                    <h3 style="margin: 0 0 12px; font-size: 15px; font-weight: 800; color: #0f172a;">Selected Color</h3>
                    <div class="icpLiveSwatch" id="icpLiveSwatch" style="background: #059669;"></div>

                    <div class="icpCodeRow">
                        <span class="icpCodeLabel">HEX</span>
                        <span class="icpCodeVal" id="icpHexVal" title="Click to copy">#059669</span>
                    </div>
                    <div class="icpCodeRow">
                        <span class="icpCodeLabel">RGB</span>
                        <span class="icpCodeVal" id="icpRgbVal" title="Click to copy">rgb(5, 150, 105)</span>
                    </div>
                    <div class="icpCodeRow">
                        <span class="icpCodeLabel">HSL</span>
                        <span class="icpCodeVal" id="icpHslVal" title="Click to copy">hsl(161°, 94%, 30%)</span>
                    </div>
                    <div class="icpCodeRow">
                        <span class="icpCodeLabel">HSV</span>
                        <span class="icpCodeVal" id="icpHsvVal" title="Click to copy">hsv(161°, 97%, 59%)</span>
                    </div>
                    <div class="icpCodeRow">
                        <span class="icpCodeLabel">CMYK</span>
                        <span class="icpCodeVal" id="icpCmykVal" title="Click to copy">cmyk(97%, 0%, 30%, 41%)</span>
                    </div>
                </div>
            </div>

            <!-- Clicked Swatches History -->
            <div class="icpSectionTitle" style="margin-top: 24px; display: flex; justify-content: space-between; align-items: center;">
                <span>Clicked Color History</span>
                <button type="button" class="btn btn-sm btn-link" id="icpClearHist" style="font-size: 12px; color: #ef4444; font-weight: 700; border: none; background: transparent; cursor: pointer;">
                    Clear History
                </button>
            </div>
            <div class="icpHistoryGrid" id="icpHistoryGrid">
                <!-- Rendered by JS -->
            </div>

            <!-- Export Bar -->
            <div class="icpExportBar">
                <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                    <i class="far fa-copy"></i> Click any history chip or code to copy.
                </span>

                <div class="icpExportBtns">
                    <button type="button" class="icpBtnSec" id="icpCopyAll">
                        <i class="far fa-copy"></i> Copy All History
                    </button>
                    <button type="button" class="icpBtnSec" id="icpCopyCss">
                        <i class="fas fa-code"></i> CSS Variables
                    </button>
                    <button type="button" class="icpBtnSec" id="icpCopyTailwind">
                        <i class="fas fa-wind"></i> Tailwind Config
                    </button>
                </div>
            </div>
        </div>

        <div class="icpGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #059669;"></i> Pixel-Perfect Eyedropper Tips</h4>
            <ul class="icpGuideList">
                <li><strong>10x Zoom Loupe:</strong> Hover over the canvas to inspect tiny borders, gradients, and micro-details with individual pixel grid lines.</li>
                <li><strong>Click to Save:</strong> Clicking anywhere on the image locks the color into your permanent history log.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('icpFileInput');
    const workspace = document.getElementById('icpWorkspace');
    const wrapper = document.getElementById('icpCanvasWrapper');
    const canvas = document.getElementById('icpCanvas');
    const ctx = canvas.getContext('2d');

    const loupe = document.getElementById('icpLoupe');
    const loupeCanvas = document.getElementById('icpLoupeCanvas');
    const loupeCtx = loupeCanvas.getContext('2d');

    const liveSwatch = document.getElementById('icpLiveSwatch');
    const hexVal = document.getElementById('icpHexVal');
    const rgbVal = document.getElementById('icpRgbVal');
    const hslVal = document.getElementById('icpHslVal');
    const hsvVal = document.getElementById('icpHsvVal');
    const cmykVal = document.getElementById('icpCmykVal');

    const historyGrid = document.getElementById('icpHistoryGrid');
    const clearHistBtn = document.getElementById('icpClearHist');

    const copyAllBtn = document.getElementById('icpCopyAll');
    const copyCssBtn = document.getElementById('icpCopyCss');
    const copyTailwindBtn = document.getElementById('icpCopyTailwind');

    let loadedImage = null;
    let pickedHistory = [];

    fileInput.addEventListener('change', function(e) {
        if (!e.target.files.length) return;
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(evt) {
            const img = new Image();
            img.onload = function() {
                loadedImage = img;
                renderImage();
                workspace.style.display = 'block';
            };
            img.src = evt.target.result;
        };
        reader.readAsDataURL(file);
    });

    function renderImage() {
        const maxW = 600;
        const scale = Math.min(1, maxW / loadedImage.width);
        canvas.width = Math.round(loadedImage.width * scale);
        canvas.height = Math.round(loadedImage.height * scale);
        ctx.drawImage(loadedImage, 0, 0, canvas.width, canvas.height);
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

    function rgbToHsv(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        const d = max - min;
        let h = 0, s = max === 0 ? 0 : d / max, v = max;
        if (max !== min) {
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return { h: Math.round(h * 360), s: Math.round(s * 100), v: Math.round(v * 100) };
    }

    function rgbToCmyk(r, g, b) {
        let c = 1 - (r / 255), m = 1 - (g / 255), y = 1 - (b / 255);
        let k = Math.min(c, Math.min(m, y));
        if (k === 1) return { c: 0, m: 0, y: 0, k: 100 };
        c = Math.round(((c - k) / (1 - k)) * 100);
        m = Math.round(((m - k) / (1 - k)) * 100);
        y = Math.round(((y - k) / (1 - k)) * 100);
        k = Math.round(k * 100);
        return { c, m, y, k };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function updateColors(r, g, b) {
        const hex = rgbToHex(r, g, b);
        const hsl = rgbToHsl(r, g, b);
        const hsv = rgbToHsv(r, g, b);
        const cmyk = rgbToCmyk(r, g, b);

        liveSwatch.style.background = hex;
        hexVal.textContent = hex;
        rgbVal.textContent = `rgb(${r}, ${g}, ${b})`;
        hslVal.textContent = `hsl(${hsl.h}°, ${hsl.s}%, ${hsl.l}%)`;
        hsvVal.textContent = `hsv(${hsv.h}°, ${hsv.s}%, ${hsv.v}%)`;
        cmykVal.textContent = `cmyk(${cmyk.c}%, ${cmyk.m}%, ${cmyk.y}%, ${cmyk.k}%)`;
    }

    canvas.addEventListener('mousemove', function(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;

        const x = Math.floor((e.clientX - rect.left) * scaleX);
        const y = Math.floor((e.clientY - rect.top) * scaleY);

        if (x >= 0 && x < canvas.width && y >= 0 && y < canvas.height) {
            const pixel = ctx.getImageData(x, y, 1, 1).data;
            updateColors(pixel[0], pixel[1], pixel[2]);

            // Render 10x Zoom Loupe
            loupe.style.display = 'block';
            loupe.style.left = (e.clientX - rect.left - 55) + 'px';
            loupe.style.top = (e.clientY - rect.top - 55) + 'px';

            loupeCtx.imageSmoothingEnabled = false;
            loupeCtx.clearRect(0, 0, 110, 110);
            loupeCtx.drawImage(canvas, x - 5, y - 5, 11, 11, 0, 0, 110, 110);
        }
    });

    canvas.addEventListener('mouseleave', function() {
        loupe.style.display = 'none';
    });

    canvas.addEventListener('click', function(e) {
        const hex = hexVal.textContent;
        if (!pickedHistory.includes(hex)) {
            pickedHistory.unshift(hex);
            if (pickedHistory.length > 12) pickedHistory.pop();
            renderHistory();
        }
    });

    function renderHistory() {
        if (!pickedHistory.length) {
            historyGrid.innerHTML = `<span style="font-size: 13px; color: #94a3b8; font-style: italic;">Click anywhere on the image to save colors to history.</span>`;
            return;
        }

        historyGrid.innerHTML = pickedHistory.map(hex => {
            return `
                <div class="icpHistoryCard" onclick="copyHistHex('${hex}', this)">
                    <div class="icpHistoryDot" style="background: ${hex};"></div>
                    <span class="icpHistoryHex">${hex}</span>
                </div>
            `;
        }).join('');
    }

    window.copyHistHex = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = el.querySelector('.icpHistoryHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1000);
            }
        });
    };

    [hexVal, rgbVal, hslVal, hsvVal, cmykVal].forEach(el => {
        el.addEventListener('click', function() {
            navigator.clipboard.writeText(this.textContent).then(() => {
                const orig = el.textContent;
                el.textContent = 'COPIED!';
                setTimeout(() => { el.textContent = orig; }, 1000);
            });
        });
    });

    clearHistBtn.addEventListener('click', function() {
        pickedHistory = [];
        renderHistory();
    });

    copyAllBtn.addEventListener('click', function() {
        const str = pickedHistory.join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        pickedHistory.forEach((hex, i) => {
            str += `  --picked-color-${i + 1}: ${hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  picked: {\n";
        pickedHistory.forEach((hex, i) => {
            str += `    '${i + 1}': '${hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    renderHistory();
});
</script>
@endsection

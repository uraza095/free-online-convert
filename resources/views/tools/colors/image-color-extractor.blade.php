@extends('layouts.app', ['title' => 'Image Color Extractor - Interactive Eyedropper & Palette Picker', 'platforms' => $platforms])

@section('content')
<style>
    .iceWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .iceHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iceBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(236, 72, 153, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .iceTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iceSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iceCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Drag & Drop Upload Zone */
    .iceDropZone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        margin-bottom: 24px;
        transition: all 0.15s;
    }
    .iceDropZone:hover {
        border-color: #9333ea;
        background: #faf5ff;
    }
    .iceUploadIcon {
        font-size: 40px;
        color: #9333ea;
        margin-bottom: 12px;
    }

    /* Interactive Canvas & Eyedropper Workspace */
    .iceWorkspace {
        display: none;
        margin-bottom: 24px;
    }
    .iceGrid {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 820px) {
        .iceGrid { grid-template-columns: 1fr; }
    }
    .iceCanvasContainer {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #0f172a;
        text-align: center;
        position: relative;
        cursor: crosshair;
    }
    .iceCanvas {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    /* Live Hover Eyedropper Card */
    .iceInspectCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        background: #f8fafc;
    }
    .iceLiveSwatch {
        height: 100px;
        border-radius: 10px;
        border: 1px solid rgba(0,0,0,0.08);
        margin-bottom: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        transition: background 0.05s;
    }
    .iceCodeRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-top: 1px solid #e2e8f0;
        font-size: 13px;
    }
    .iceCodeLabel {
        font-weight: 700;
        color: #64748b;
    }
    .iceCodeVal {
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        cursor: pointer;
    }
    .iceCodeVal:hover {
        color: #9333ea;
        text-decoration: underline;
    }

    /* Dominant Percentage Breakdown Bar */
    .iceSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .iceDistBar {
        display: flex;
        height: 32px;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.06);
    }
    .iceDistSlice {
        height: 100%;
        transition: width 0.3s;
        cursor: pointer;
    }

    /* Extracted Swatches Grid */
    .iceSwatchesGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }
    .iceSwatchCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .iceSwatchCard:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }
    .iceSwatchColor {
        height: 70px;
        width: 100%;
    }
    .iceSwatchMeta {
        padding: 10px;
        text-align: center;
    }
    .iceSwatchHex {
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
    }
    .iceSwatchPercent {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        margin-top: 2px;
    }

    /* Export Bar */
    .iceExportBar {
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
    .iceExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .iceBtnSec {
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
    .iceBtnSec:hover {
        border-color: #9333ea;
        color: #9333ea;
    }

    .iceGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .iceGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="iceWrap">
    <div class="iceHeader">
        <div class="iceBadge"><i class="fas fa-crosshairs"></i> Pixel Eyedropper & Frequency Engine</div>
        <h1 class="iceTitle">Image Color Extractor</h1>
        <p class="iceSub">Hover or click anywhere on your image to pinpoint exact pixel color values, or extract the overall proportional color distribution bar automatically.</p>
    </div>

    <div class="iceCard">
        <!-- Upload Zone -->
        <div class="iceDropZone" id="iceDropZone" onclick="document.getElementById('iceFileInput').click()">
            <i class="fas fa-image iceUploadIcon"></i>
            <div style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Upload Image to Inspect & Extract</div>
            <div style="font-size: 13px; color: #64748b;">JPG, PNG, WEBP, and SVG formats supported (100% Client-Side Processing)</div>
            <input type="file" id="iceFileInput" accept="image/*" style="display: none;">
        </div>

        <!-- Interactive Workspace -->
        <div class="iceWorkspace" id="iceWorkspace">
            <div class="iceGrid">
                <!-- Interactive Canvas -->
                <div class="iceCanvasContainer">
                    <canvas id="iceCanvas" class="iceCanvas"></canvas>
                </div>

                <!-- Live Inspect Panel -->
                <div class="iceInspectCard">
                    <h3 style="margin: 0 0 12px; font-size: 15px; font-weight: 800; color: #0f172a;">Eyedropper Inspector</h3>
                    <div class="iceLiveSwatch" id="iceLiveSwatch" style="background: #3B82F6;"></div>

                    <div class="iceCodeRow">
                        <span class="iceCodeLabel">HEX</span>
                        <span class="iceCodeVal" id="iceHexVal" title="Click to copy">#3B82F6</span>
                    </div>
                    <div class="iceCodeRow">
                        <span class="iceCodeLabel">RGB</span>
                        <span class="iceCodeVal" id="iceRgbVal" title="Click to copy">rgb(59, 130, 246)</span>
                    </div>
                    <div class="iceCodeRow">
                        <span class="iceCodeLabel">HSL</span>
                        <span class="iceCodeVal" id="iceHslVal" title="Click to copy">hsl(217°, 91%, 60%)</span>
                    </div>
                    <div class="iceCodeRow">
                        <span class="iceCodeLabel">CMYK</span>
                        <span class="iceCodeVal" id="iceCmykVal" title="Click to copy">cmyk(76%, 47%, 0%, 4%)</span>
                    </div>
                </div>
            </div>

            <!-- Proportional Frequency Bar -->
            <div class="iceSectionTitle" style="margin-top: 24px;">Dominant Color Proportions</div>
            <div class="iceDistBar" id="iceDistBar">
                <!-- Rendered by JS -->
            </div>

            <!-- Extracted Palette Swatches -->
            <div class="iceSectionTitle">Extracted Key Colors</div>
            <div class="iceSwatchesGrid" id="iceSwatchesGrid">
                <!-- Rendered by JS -->
            </div>

            <!-- Export Bar -->
            <div class="iceExportBar">
                <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                    <i class="far fa-copy"></i> Click any swatch to copy HEX.
                </span>

                <div class="iceExportBtns">
                    <button type="button" class="iceBtnSec" id="iceCopyAll">
                        <i class="far fa-copy"></i> Copy All HEX
                    </button>
                    <button type="button" class="iceBtnSec" id="iceCopyCss">
                        <i class="fas fa-code"></i> CSS Variables
                    </button>
                    <button type="button" class="iceBtnSec" id="iceCopyTailwind">
                        <i class="fas fa-wind"></i> Tailwind Config
                    </button>
                </div>
            </div>
        </div>

        <div class="iceGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #9333ea;"></i> Eyedropper & Extraction Tips</h4>
            <ul class="iceGuideList">
                <li><strong>Interactive Eyedropper:</strong> Move your mouse over any section of the image canvas to inspect precise pixel color codes in real time.</li>
                <li><strong>Proportional Frequency:</strong> The distribution bar demonstrates the percentage breakdown of major chromatic clusters across your visual.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('iceFileInput');
    const workspace = document.getElementById('iceWorkspace');
    const canvas = document.getElementById('iceCanvas');
    const ctx = canvas.getContext('2d');

    const liveSwatch = document.getElementById('iceLiveSwatch');
    const hexVal = document.getElementById('iceHexVal');
    const rgbVal = document.getElementById('iceRgbVal');
    const hslVal = document.getElementById('iceHslVal');
    const cmykVal = document.getElementById('iceCmykVal');

    const distBar = document.getElementById('iceDistBar');
    const swatchesGrid = document.getElementById('iceSwatchesGrid');

    const copyAllBtn = document.getElementById('iceCopyAll');
    const copyCssBtn = document.getElementById('iceCopyCss');
    const copyTailwindBtn = document.getElementById('iceCopyTailwind');

    let loadedImage = null;
    let extractedPalette = [];

    fileInput.addEventListener('change', function(e) {
        if (!e.target.files.length) return;
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(evt) {
            const img = new Image();
            img.onload = function() {
                loadedImage = img;
                renderImage();
                extractStats();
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

    function updateInspector(r, g, b) {
        const hex = rgbToHex(r, g, b);
        const hsl = rgbToHsl(r, g, b);
        const cmyk = rgbToCmyk(r, g, b);

        liveSwatch.style.background = hex;
        hexVal.textContent = hex;
        rgbVal.textContent = `rgb(${r}, ${g}, ${b})`;
        hslVal.textContent = `hsl(${hsl.h}°, ${hsl.s}%, ${hsl.l}%)`;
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
            updateInspector(pixel[0], pixel[1], pixel[2]);
        }
    });

    function extractStats() {
        const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        const buckets = {};
        let total = 0;

        for (let i = 0; i < imgData.length; i += 4) {
            if (imgData[i + 3] < 128) continue;
            const r = Math.round(imgData[i] / 24) * 24;
            const g = Math.round(imgData[i + 1] / 24) * 24;
            const b = Math.round(imgData[i + 2] / 24) * 24;
            const key = `${r},${g},${b}`;
            buckets[key] = (buckets[key] || 0) + 1;
            total++;
        }

        const sorted = Object.keys(buckets).map(k => {
            const [r, g, b] = k.split(',').map(Number);
            return { r, g, b, count: buckets[k], pct: Math.round((buckets[k] / total) * 100) };
        }).sort((a, b) => b.count - a.count);

        extractedPalette = [];
        for (const item of sorted) {
            if (extractedPalette.length >= 6) break;
            const isDistinct = extractedPalette.every(ep => {
                const dist = Math.sqrt(Math.pow(ep.r - item.r, 2) + Math.pow(ep.g - item.g, 2) + Math.pow(ep.b - item.b, 2));
                return dist > 40;
            });
            if (isDistinct || extractedPalette.length === 0) {
                extractedPalette.push({
                    r: item.r,
                    g: item.g,
                    b: item.b,
                    pct: Math.max(5, item.pct),
                    hex: rgbToHex(item.r, item.g, item.b)
                });
            }
        }

        // Render Distribution Bar
        distBar.innerHTML = extractedPalette.map(item => {
            return `<div class="iceDistSlice" style="background: ${item.hex}; flex: ${item.pct};" title="${item.hex} (${item.pct}%)" onclick="updateInspector(${item.r}, ${item.g}, ${item.b})"></div>`;
        }).join('');

        // Render Swatches Grid
        swatchesGrid.innerHTML = extractedPalette.map(item => {
            return `
                <div class="iceSwatchCard" onclick="copyHexCode('${item.hex}', this)">
                    <div class="iceSwatchColor" style="background: ${item.hex};"></div>
                    <div class="iceSwatchMeta">
                        <div class="iceSwatchHex">${item.hex}</div>
                        <div class="iceSwatchPercent">${item.pct}% Area</div>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyHexCode = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = el.querySelector('.iceSwatchHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    [hexVal, rgbVal, hslVal, cmykVal].forEach(el => {
        el.addEventListener('click', function() {
            navigator.clipboard.writeText(this.textContent).then(() => {
                const orig = el.textContent;
                el.textContent = 'COPIED!';
                setTimeout(() => { el.textContent = orig; }, 1000);
            });
        });
    });

    copyAllBtn.addEventListener('click', function() {
        const str = extractedPalette.map(c => c.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        extractedPalette.forEach((c, i) => {
            str += `  --color-image-${i + 1}: ${c.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  imagePalette: {\n";
        extractedPalette.forEach((c, i) => {
            str += `    '${i + 1}': '${c.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });
});
</script>
@endsection

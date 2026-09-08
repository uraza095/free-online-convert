@extends('layouts.app', ['title' => 'PNG Palette Extractor - Extract Themed Color Palettes Online', 'platforms' => $platforms])

@section('content')
<style>
    .pngPalWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngPalHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngPalBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngPalTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngPalSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngPalCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngPalDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngPalDropzone:hover, .pngPalDropzone.dragover {
        border-color: #4f46e5;
        background: #eef2ff;
    }
    .pngPalDropIcon {
        width: 64px;
        height: 64px;
        background: #e0e7ff;
        color: #4f46e5;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .pngPalWorkspace {
        display: none;
    }

    /* Theme Tabs */
    .themeTabs {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 8px;
        margin-bottom: 20px;
    }
    .themeTabBtn {
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.15s;
    }
    .themeTabBtn.active {
        background: #4f46e5;
        color: #ffffff;
    }

    /* Palette Bar */
    .paletteBar {
        display: flex;
        height: 64px;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }
    .paletteBarSegment {
        flex: 1;
        cursor: pointer;
        transition: flex 0.2s;
    }
    .paletteBarSegment:hover { flex: 1.4; }

    /* Swatches Grid */
    .swatchGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .swatchCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .swatchPreview {
        height: 52px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .swatchInfo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: monospace;
        font-size: 13px;
        font-weight: 700;
    }
    .swatchBtn {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 11px;
        cursor: pointer;
        font-weight: 700;
    }
    .swatchBtn:hover { background: #e2e8f0; }

    /* Export Box */
    .exportBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 16px;
    }
    .exportHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .exportCode {
        color: #f8fafc;
        font-family: monospace;
        font-size: 12px;
        margin: 0;
        max-height: 160px;
        overflow-y: auto;
        white-space: pre-wrap;
    }
    .actionBtn {
        background: #4f46e5;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .actionBtn:hover { background: #4338ca; }

    .pngPalGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngPalGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngPalWrap">
    <div class="pngPalHeader">
        <div class="pngPalBadge"><i class="fas fa-swatchbook"></i> Multi-Theme Harmonic Palette Analyzer</div>
        <h1 class="pngPalTitle">PNG Palette Extractor</h1>
        <p class="pngPalSub">Extract comprehensive Vibrant, Pastel, Dark, and Muted color schemes directly from any PNG graphic with 1-click Tailwind, JSON, and CSS code export.</p>
    </div>

    <div class="pngPalCard">
        <!-- Dropzone -->
        <div class="pngPalDropzone" id="pngPalDropzone">
            <input type="file" id="pngPalFileInput" accept="image/png,.png,image/*" style="display: none;">
            <div class="pngPalDropIcon"><i class="fas fa-layer-group"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to generate themed color palettes</p>
        </div>

        <!-- Workspace -->
        <div class="pngPalWorkspace" id="pngPalWorkspace">
            <!-- Theme Tabs -->
            <div class="themeTabs">
                <button type="button" class="themeTabBtn active" data-theme="vibrant"><i class="fas fa-sparkles"></i> Vibrant</button>
                <button type="button" class="themeTabBtn" data-theme="pastel"><i class="fas fa-cloud-sun"></i> Pastel / Light</button>
                <button type="button" class="themeTabBtn" data-theme="dark"><i class="fas fa-moon"></i> Deep / Dark</button>
                <button type="button" class="themeTabBtn" data-theme="muted"><i class="fas fa-leaf"></i> Muted / Earthy</button>
            </div>

            <!-- Palette Bar -->
            <div class="paletteBar" id="paletteBar"></div>

            <!-- Swatches Grid -->
            <div class="swatchGrid" id="swatchGrid"></div>

            <!-- Export Box -->
            <div class="exportBox">
                <div class="exportHeader">
                    <span style="color: #e2e8f0; font-size: 13px; font-weight: 800;"><i class="fab fa-js" style="color: #facc15;"></i> JSON & Tailwind Config</span>
                    <button type="button" class="actionBtn" id="copyJsonBtn"><i class="fas fa-copy"></i> Copy JSON Palette</button>
                </div>
                <pre class="exportCode" id="exportCode"></pre>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngPalGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Themed Palette Generation Modes</h4>
            <ul class="pngPalGuideList">
                <li><strong>Vibrant Mood:</strong> High-saturation, high-contrast swatches for UI action buttons and hero highlights.</li>
                <li><strong>Pastel & Dark Profiles:</strong> Ideal for designing harmonious light mode and dark mode interface systems directly from brand assets.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngPalDropzone');
    const fileInput = document.getElementById('pngPalFileInput');
    const workspace = document.getElementById('pngPalWorkspace');

    const themeTabBtns = document.querySelectorAll('.themeTabBtn');
    const paletteBar = document.getElementById('paletteBar');
    const swatchGrid = document.getElementById('swatchGrid');
    const exportCode = document.getElementById('exportCode');
    const copyJsonBtn = document.getElementById('copyJsonBtn');

    let loadedImg = null;
    let allPixels = [];
    let currentTheme = 'vibrant';

    dropzone.addEventListener('click', () => fileInput.click());

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });

    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            handleFile(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFile(this.files[0]);
        }
    });

    function handleFile(file) {
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                loadedImg = img;
                extractRawPixels();
                workspace.style.display = 'block';
                renderThemePalette();
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function extractRawPixels() {
        const maxDim = 100;
        let w = loadedImg.naturalWidth;
        let h = loadedImg.naturalHeight;
        if (w > maxDim || h > maxDim) {
            const scale = Math.min(maxDim / w, maxDim / h);
            w = Math.max(1, Math.round(w * scale));
            h = Math.max(1, Math.round(h * scale));
        }

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(loadedImg, 0, 0, w, h);

        const data = ctx.getImageData(0, 0, w, h).data;
        allPixels = [];

        for (let i = 0; i < data.length; i += 4) {
            if (data[i + 3] < 128) continue; // ignore transparent
            allPixels.push([data[i], data[i + 1], data[i + 2]]);
        }
    }

    themeTabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            themeTabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTheme = this.dataset.theme;
            renderThemePalette();
        });
    });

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
        return [h * 360, s * 100, l * 100];
    }

    function rgbToHex(r, g, b) {
        return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1).toUpperCase();
    }

    function renderThemePalette() {
        if (allPixels.length === 0) return;

        // Filter pixels based on current theme
        let filtered = allPixels.filter(p => {
            const [h, s, l] = rgbToHsl(p[0], p[1], p[2]);
            if (currentTheme === 'vibrant') return s > 40 && l > 20 && l < 85;
            if (currentTheme === 'pastel') return l >= 65 && s > 15;
            if (currentTheme === 'dark') return l <= 40;
            if (currentTheme === 'muted') return s <= 45 && l >= 25 && l <= 75;
            return true;
        });

        if (filtered.length < 5) filtered = allPixels;

        // Bucket clustering
        const map = {};
        filtered.forEach(p => {
            const r = Math.round(p[0] / 16) * 16;
            const g = Math.round(p[1] / 16) * 16;
            const b = Math.round(p[2] / 16) * 16;
            const k = `${r},${g},${b}`;
            map[k] = (map[k] || 0) + 1;
        });

        const sorted = Object.entries(map).sort((a, b) => b[1] - a[1]);
        const swatches = [];

        for (let i = 0; i < sorted.length; i++) {
            const [rgbStr] = sorted[i];
            const [r, g, b] = rgbStr.split(',').map(Number);

            let isDistinct = true;
            for (let j = 0; j < swatches.length; j++) {
                const s = swatches[j];
                const dist = Math.sqrt((r - s.r)**2 + (g - s.g)**2 + (b - s.b)**2);
                if (dist < 40) { isDistinct = false; break; }
            }
            if (isDistinct || swatches.length === 0) {
                swatches.push({
                    r: r,
                    g: g,
                    b: b,
                    hex: rgbToHex(r, g, b),
                    hsl: rgbToHsl(r, g, b)
                });
            }
            if (swatches.length >= 6) break;
        }

        // Render Bar
        paletteBar.innerHTML = '';
        swatchGrid.innerHTML = '';

        const jsonExport = {
            theme: currentTheme,
            palette: swatches.map((s, idx) => ({ name: `color-${idx + 1}`, hex: s.hex, rgb: `rgb(${s.r}, ${s.g}, ${s.b})` }))
        };

        swatches.forEach((col, idx) => {
            const seg = document.createElement('div');
            seg.className = 'paletteBarSegment';
            seg.style.backgroundColor = col.hex;
            seg.title = col.hex;
            paletteBar.appendChild(seg);

            const card = document.createElement('div');
            card.className = 'swatchCard';
            card.innerHTML = `
                <div class="swatchPreview" style="background-color: ${col.hex};"></div>
                <div class="swatchInfo">
                    <span>${col.hex}</span>
                    <button type="button" class="swatchBtn" onclick="copySwatch('${col.hex}')">Copy</button>
                </div>
                <div style="font-size: 11px; color: #64748b; font-family: monospace;">rgb(${col.r}, ${col.g}, ${col.b})</div>
            `;
            swatchGrid.appendChild(card);
        });

        exportCode.textContent = JSON.stringify(jsonExport, null, 2);
    }

    window.copySwatch = function(hex) {
        navigator.clipboard.writeText(hex).then(() => {
            const btn = event.currentTarget;
            btn.textContent = 'Copied!';
            setTimeout(() => { btn.textContent = 'Copy'; }, 1500);
        });
    };

    copyJsonBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(exportCode.textContent).then(() => {
            copyJsonBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyJsonBtn.innerHTML = '<i class="fas fa-copy"></i> Copy JSON Palette';
            }, 2000);
        });
    });
});
</script>
@endsection

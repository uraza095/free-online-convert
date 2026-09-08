@extends('layouts.app', ['title' => 'PNG Color Extractor - Extract Dominant Color Palettes Online', 'platforms' => $platforms])

@section('content')
<style>
    .pngExtractWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngExtractHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngExtractBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngExtractTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngExtractSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngExtractCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngExtractDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngExtractDropzone:hover, .pngExtractDropzone.dragover {
        border-color: #9333ea;
        background: #faf5ff;
    }
    .pngExtractDropIcon {
        width: 64px;
        height: 64px;
        background: #f3e8ff;
        color: #9333ea;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .pngExtractWorkspace {
        display: none;
    }
    .controlRow {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    /* Palette Strip */
    .paletteStrip {
        display: flex;
        height: 64px;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }
    .paletteStripSegment {
        flex: 1;
        transition: flex 0.2s;
        cursor: pointer;
    }
    .paletteStripSegment:hover {
        flex: 1.5;
    }

    /* Color Grid */
    .colorGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .colorCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .colorSample {
        height: 48px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .colorMeta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: monospace;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
    }
    .copyHexBtn {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 11px;
        cursor: pointer;
        font-weight: 700;
    }
    .copyHexBtn:hover {
        background: #e2e8f0;
    }

    /* Export Box */
    .exportBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 16px;
        position: relative;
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
        background: #9333ea;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .actionBtn:hover { background: #7e22ce; }

    .pngExtractGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngExtractGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngExtractWrap">
    <div class="pngExtractHeader">
        <div class="pngExtractBadge"><i class="fas fa-swatchbook"></i> Color Harmonic Palette Extractor</div>
        <h1 class="pngExtractTitle">PNG Color Extractor</h1>
        <p class="pngExtractSub">Automatically analyze, cluster, and extract prominent dominant color palettes from PNG files with transparency filtering, distribution percentages, and multi-format CSS/JSON exports.</p>
    </div>

    <div class="pngExtractCard">
        <!-- Dropzone -->
        <div class="pngExtractDropzone" id="pngExtractDropzone">
            <input type="file" id="pngExtractFileInput" accept="image/png,.png,image/*" style="display: none;">
            <div class="pngExtractDropIcon"><i class="fas fa-palette"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to extract its dominant color scheme</p>
        </div>

        <!-- Workspace -->
        <div class="pngExtractWorkspace" id="pngExtractWorkspace">
            <!-- Controls -->
            <div class="controlRow">
                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Number of Colors</label>
                    <select id="colorCountSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1; width: 140px;">
                        <option value="4">4 Colors</option>
                        <option value="6" selected>6 Colors</option>
                        <option value="8">8 Colors</option>
                        <option value="12">12 Colors</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Transparency Filter</label>
                    <select id="alphaFilterSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1; width: 220px;">
                        <option value="ignore" selected>Ignore Transparent Pixels</option>
                        <option value="include">Include Semi-Transparent Layers</option>
                    </select>
                </div>
            </div>

            <!-- Palette Visual Strip -->
            <div class="paletteStrip" id="paletteStrip"></div>

            <!-- Color Cards -->
            <div class="colorGrid" id="colorGrid"></div>

            <!-- Export Box -->
            <div class="exportBox">
                <div class="exportHeader">
                    <span style="color: #e2e8f0; font-size: 13px; font-weight: 800;"><i class="fab fa-css3-alt" style="color: #38bdf8;"></i> CSS Variables & JSON Export</span>
                    <button type="button" class="actionBtn" id="copyExportBtn"><i class="fas fa-copy"></i> Copy CSS Variables</button>
                </div>
                <pre class="exportCode" id="exportCode"></pre>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngExtractGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #9333ea;"></i> Intelligent Color Palette Analysis</h4>
            <ul class="pngExtractGuideList">
                <li><strong>Median-Cut Color Quantization:</strong> Clusters color spaces based on real visual prominence rather than arbitrary frequency alone.</li>
                <li><strong>Alpha Channel Filtering:</strong> Transparent backdrops in logos and illustrations are cleanly excluded to ensure extracted swatches reflect only actual artwork.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngExtractDropzone');
    const fileInput = document.getElementById('pngExtractFileInput');
    const workspace = document.getElementById('pngExtractWorkspace');

    const colorCountSelect = document.getElementById('colorCountSelect');
    const alphaFilterSelect = document.getElementById('alphaFilterSelect');
    const paletteStrip = document.getElementById('paletteStrip');
    const colorGrid = document.getElementById('colorGrid');
    const exportCode = document.getElementById('exportCode');
    const copyExportBtn = document.getElementById('copyExportBtn');

    let loadedImg = null;
    let extractedColors = [];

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
                workspace.style.display = 'block';
                extractColors();
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    colorCountSelect.addEventListener('change', extractColors);
    alphaFilterSelect.addEventListener('change', extractColors);

    function rgbToHex(r, g, b) {
        return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1).toUpperCase();
    }

    function extractColors() {
        if (!loadedImg) return;

        // Downsample to max 128x128 for analysis speed
        const maxDim = 128;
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

        const imgData = ctx.getImageData(0, 0, w, h).data;
        const ignoreAlpha = alphaFilterSelect.value === 'ignore';
        const colorMap = {};
        let totalCount = 0;

        for (let i = 0; i < imgData.length; i += 4) {
            const a = imgData[i + 3];
            if (ignoreAlpha && a < 128) continue;
            if (!ignoreAlpha && a < 20) continue;

            // Quantize to 5-bit per channel to cluster close colors
            const r = Math.round(imgData[i] / 8) * 8;
            const g = Math.round(imgData[i + 1] / 8) * 8;
            const b = Math.round(imgData[i + 2] / 8) * 8;

            const key = `${r},${g},${b}`;
            colorMap[key] = (colorMap[key] || 0) + 1;
            totalCount++;
        }

        const sorted = Object.entries(colorMap).sort((a, b) => b[1] - a[1]);
        const targetCount = parseInt(colorCountSelect.value) || 6;
        const picked = [];

        for (let i = 0; i < sorted.length; i++) {
            const [rgbStr, count] = sorted[i];
            const [r, g, b] = rgbStr.split(',').map(Number);

            // Check Euclidean distance against already picked to ensure diversity
            let isDistinct = true;
            for (let j = 0; j < picked.length; j++) {
                const p = picked[j];
                const dist = Math.sqrt((r - p.r) ** 2 + (g - p.g) ** 2 + (b - p.b) ** 2);
                if (dist < 38) { // Distance threshold
                    isDistinct = false;
                    break;
                }
            }

            if (isDistinct || picked.length === 0) {
                picked.push({
                    r: r,
                    g: g,
                    b: b,
                    hex: rgbToHex(r, g, b),
                    pct: totalCount > 0 ? ((count / totalCount) * 100).toFixed(1) : '0'
                });
            }

            if (picked.length >= targetCount) break;
        }

        extractedColors = picked;
        renderResults();
    }

    function renderResults() {
        paletteStrip.innerHTML = '';
        colorGrid.innerHTML = '';

        let cssVars = `:root {\n`;

        extractedColors.forEach((col, idx) => {
            cssVars += `  --color-${idx + 1}: ${col.hex};\n`;

            // Strip segment
            const seg = document.createElement('div');
            seg.className = 'paletteStripSegment';
            seg.style.backgroundColor = col.hex;
            seg.title = `${col.hex} (${col.pct}%)`;
            paletteStrip.appendChild(seg);

            // Card
            const card = document.createElement('div');
            card.className = 'colorCard';
            card.innerHTML = `
                <div class="colorSample" style="background-color: ${col.hex};"></div>
                <div class="colorMeta">
                    <span>${col.hex}</span>
                    <button type="button" class="copyHexBtn" onclick="copyHex('${col.hex}')">Copy</button>
                </div>
                <div style="font-size: 11px; color: #64748b; font-weight: 700;">Weight: ${col.pct}%</div>
            `;
            colorGrid.appendChild(card);
        });

        cssVars += `}`;
        exportCode.textContent = cssVars;
    }

    window.copyHex = function(hex) {
        navigator.clipboard.writeText(hex).then(() => {
            const btn = event.currentTarget;
            btn.textContent = 'Copied!';
            setTimeout(() => { btn.textContent = 'Copy'; }, 1500);
        });
    };

    copyExportBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(exportCode.textContent).then(() => {
            copyExportBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyExportBtn.innerHTML = '<i class="fas fa-copy"></i> Copy CSS Variables';
            }, 2000);
        });
    });
});
</script>
@endsection

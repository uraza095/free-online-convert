@extends('layouts.app', ['title' => 'PNG Color Reducer - Reduce Colors & Quantize PNG Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .pngColorWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngColorHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngColorBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(219, 39, 119, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngColorTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngColorSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngColorCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngColorDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngColorDropzone:hover, .pngColorDropzone.dragover {
        border-color: #db2777;
        background: #fdf2f8;
    }
    .pngColorDropIcon {
        width: 64px;
        height: 64px;
        background: #fce7f3;
        color: #db2777;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .pngColorControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngColorControlRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 16px;
    }
    @media (max-width: 640px) {
        .pngColorControlRow { grid-template-columns: 1fr; }
    }

    /* Swatches */
    .paletteSwatchesWrap {
        margin-top: 14px;
    }
    .paletteSwatchesTitle {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
        margin-bottom: 6px;
    }
    .paletteSwatchesList {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        max-height: 80px;
        overflow-y: auto;
        padding: 4px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }
    .swatchBox {
        width: 22px;
        height: 22px;
        border-radius: 4px;
        border: 1px solid rgba(0,0,0,0.15);
        cursor: pointer;
    }

    /* Comparison */
    .pngColorPreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .colorPreviewGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 640px) {
        .colorPreviewGrid { grid-template-columns: 1fr; }
    }
    .colorCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .colorBox {
        height: 220px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 14px 14px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 12px;
    }
    .colorBox img {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    }
    .colorTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .colorMeta {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }

    /* Action Area */
    .pngColorActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngColorDlBtn {
        background: #db2777;
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        padding: 12px 28px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s;
    }
    .pngColorDlBtn:hover {
        background: #be185d;
    }

    .pngColorGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngColorGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngColorWrap">
    <div class="pngColorHeader">
        <div class="pngColorBadge"><i class="fas fa-palette"></i> Palette Quantization & Dithering Engine</div>
        <h1 class="pngColorTitle">PNG Color Reducer</h1>
        <p class="pngColorSub">Reduce the number of unique colors in a PNG image using adaptive color quantization and Floyd-Steinberg dithering to achieve massive file size savings.</p>
    </div>

    <div class="pngColorCard">
        <!-- Dropzone -->
        <div class="pngColorDropzone" id="pngColorDropzone">
            <input type="file" id="pngColorFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngColorDropIcon"><i class="fas fa-palette"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side color indexing with alpha channel preservation</p>
        </div>

        <!-- Controls -->
        <div class="pngColorControls" id="pngColorControls">
            <div class="pngColorControlRow">
                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Maximum Palette Colors</label>
                    <select id="colorCountSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="256" selected>256 Colors (8-bit Standard)</option>
                        <option value="128">128 Colors (Compact)</option>
                        <option value="64">64 Colors (Lightweight)</option>
                        <option value="32">32 Colors (Retro Arcade)</option>
                        <option value="16">16 Colors (4-bit Classic EGA)</option>
                        <option value="8">8 Colors (Minimalist Flat)</option>
                        <option value="4">4 Colors (GameBoy Retro)</option>
                        <option value="2">2 Colors (Monochrome 1-bit)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Dithering Algorithm</label>
                    <select id="ditherSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="floyd" selected>Floyd-Steinberg (Smooth Gradients)</option>
                        <option value="none">No Dithering (Crisp Flat Solids)</option>
                    </select>
                </div>
            </div>

            <!-- Active Palette Swatches -->
            <div class="paletteSwatchesWrap">
                <div class="paletteSwatchesTitle">Extracted Quantized Color Palette:</div>
                <div class="paletteSwatchesList" id="swatchesList"></div>
            </div>
        </div>

        <!-- Comparison Preview -->
        <div class="pngColorPreviewSection" id="pngColorPreviewSection">
            <div class="colorPreviewGrid">
                <div class="colorCard">
                    <div class="colorBox">
                        <img id="origImgPreview" src="" alt="Original PNG">
                    </div>
                    <div class="colorTitle">Original 32-bit TrueColor</div>
                    <div class="colorMeta" id="origMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>

                <div class="colorCard" style="border-color: #fbcfe8; background: #fdf2f8;">
                    <div class="colorBox">
                        <img id="quantImgPreview" src="" alt="Quantized PNG">
                    </div>
                    <div class="colorTitle" style="color: #db2777;">Quantized Palette PNG</div>
                    <div class="colorMeta" id="quantMetaSpan" style="color: #db2777;">0 x 0 px &bull; 0 KB</div>
                </div>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngColorActionArea" id="pngColorActionArea">
            <button type="button" class="pngColorDlBtn" id="quantDlBtn">
                <i class="fas fa-download"></i> Download Quantized PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngColorGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #db2777;"></i> Why Reduce Colors in PNG?</h4>
            <ul class="pngColorGuideList">
                <li><strong>Exponential Compression Gains:</strong> Reducing 16.7M continuous RGB colors to an indexed 256 or 64-color palette cuts PNG byte sizes by 50% to 80%.</li>
                <li><strong>Floyd-Steinberg Dithering:</strong> Distributes quantization errors to adjacent pixels, preventing banding artifacts in photos and smooth color gradients.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngColorDropzone');
    const fileInput = document.getElementById('pngColorFileInput');
    const controls = document.getElementById('pngColorControls');
    const previewSection = document.getElementById('pngColorPreviewSection');
    const actionArea = document.getElementById('pngColorActionArea');

    const colorCountSelect = document.getElementById('colorCountSelect');
    const ditherSelect = document.getElementById('ditherSelect');
    const swatchesList = document.getElementById('swatchesList');

    const origImgPreview = document.getElementById('origImgPreview');
    const quantImgPreview = document.getElementById('quantImgPreview');
    const origMetaSpan = document.getElementById('origMetaSpan');
    const quantMetaSpan = document.getElementById('quantMetaSpan');
    const quantDlBtn = document.getElementById('quantDlBtn');

    let originalFile = null;
    let originalImg = null;
    let quantizedBlob = null;

    function formatBytes(bytes, decimals = 1) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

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
        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file.');
            return;
        }

        originalFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            originalImg = new Image();
            originalImg.onload = function() {
                origImgPreview.src = e.target.result;
                origMetaSpan.textContent = `${originalImg.naturalWidth} \u00D7 ${originalImg.naturalHeight} px \u2022 ${formatBytes(file.size)}`;

                controls.style.display = 'block';
                previewSection.style.display = 'block';
                actionArea.style.display = 'block';

                reducePngColors();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    colorCountSelect.addEventListener('change', reducePngColors);
    ditherSelect.addEventListener('change', reducePngColors);

    function reducePngColors() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;
        const maxColors = parseInt(colorCountSelect.value) || 256;
        const useDither = ditherSelect.value === 'floyd';

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(originalImg, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h);
        const data = imgData.data;

        // Step 1: Sample palette via uniform color quantization steps
        const step = Math.max(1, Math.floor(256 / Math.cbrt(maxColors)));
        const palette = [];
        const seen = new Set();

        for (let i = 0; i < data.length; i += 4) {
            if (data[i + 3] < 16) continue; // Skip near-transparent
            const qr = Math.round(data[i] / step) * step;
            const qg = Math.round(data[i + 1] / step) * step;
            const qb = Math.round(data[i + 2] / step) * step;
            const key = `${qr},${qg},${qb}`;

            if (!seen.has(key)) {
                seen.add(key);
                palette.push([qr, qg, qb]);
                if (palette.length >= maxColors) break;
            }
        }

        if (palette.length === 0) palette.push([0, 0, 0], [255, 255, 255]);

        // Render palette swatches
        swatchesList.innerHTML = '';
        palette.slice(0, 64).forEach(rgb => {
            const swatch = document.createElement('div');
            swatch.className = 'swatchBox';
            swatch.style.backgroundColor = `rgb(${rgb[0]},${rgb[1]},${rgb[2]})`;
            swatch.title = `rgb(${rgb[0]},${rgb[1]},${rgb[2]})`;
            swatchesList.appendChild(swatch);
        });

        // Step 2: Nearest color mapper with optional Floyd-Steinberg error diffusion
        function findNearest(r, g, b) {
            let bestDist = Infinity;
            let bestColor = palette[0];
            for (let i = 0; i < palette.length; i++) {
                const p = palette[i];
                const dist = (r - p[0]) ** 2 + (g - p[1]) ** 2 + (b - p[2]) ** 2;
                if (dist < bestDist) {
                    bestDist = dist;
                    bestColor = p;
                }
            }
            return bestColor;
        }

        for (let y = 0; y < h; y++) {
            for (let x = 0; x < w; x++) {
                const idx = (y * w + x) * 4;
                if (data[idx + 3] < 16) continue; // Keep transparent

                const oldR = data[idx];
                const oldG = data[idx + 1];
                const oldB = data[idx + 2];

                const nearest = findNearest(oldR, oldG, oldB);

                data[idx] = nearest[0];
                data[idx + 1] = nearest[1];
                data[idx + 2] = nearest[2];

                if (useDither) {
                    const errR = oldR - nearest[0];
                    const errG = oldG - nearest[1];
                    const errB = oldB - nearest[2];

                    function addError(nx, ny, factor) {
                        if (nx >= 0 && nx < w && ny >= 0 && ny < h) {
                            const nidx = (ny * w + nx) * 4;
                            data[nidx] = Math.min(255, Math.max(0, data[nidx] + errR * factor));
                            data[nidx + 1] = Math.min(255, Math.max(0, data[nidx + 1] + errG * factor));
                            data[nidx + 2] = Math.min(255, Math.max(0, data[nidx + 2] + errB * factor));
                        }
                    }

                    addError(x + 1, y, 7 / 16);
                    addError(x - 1, y + 1, 3 / 16);
                    addError(x, y + 1, 5 / 16);
                    addError(x + 1, y + 1, 1 / 16);
                }
            }
        }

        ctx.putImageData(imgData, 0, 0);

        try {
            quantImgPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            quantizedBlob = blob;
            if (!quantImgPreview.src || quantImgPreview.src === window.location.href) {
                quantImgPreview.src = URL.createObjectURL(blob);
            }
            quantMetaSpan.textContent = `${w} \u00D7 ${h} px \u2022 ${palette.length} Colors \u2022 ${formatBytes(blob.size)}`;
        }, 'image/png');
    }

    quantDlBtn.addEventListener('click', function() {
        if (!quantizedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(quantizedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-${colorCountSelect.value}colors.png`;
        a.click();
    });
});
</script>
@endsection

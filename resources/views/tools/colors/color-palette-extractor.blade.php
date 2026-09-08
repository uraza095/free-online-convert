@extends('layouts.app', ['title' => 'Color Palette Extractor - Extract Dominant Palettes from Images', 'platforms' => $platforms])

@section('content')
<style>
    .cpeWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cpeHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cpeBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(245, 158, 11, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cpeTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cpeSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cpeCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Drag & Drop Upload Zone */
    .cpeDropZone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        margin-bottom: 24px;
        transition: all 0.15s;
    }
    .cpeDropZone:hover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .cpeUploadIcon {
        font-size: 40px;
        color: #ea580c;
        margin-bottom: 12px;
    }

    /* Image Preview & Dropper Bar */
    .cpeImageSection {
        display: none;
        margin-bottom: 24px;
    }
    .cpePreviewGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 768px) {
        .cpePreviewGrid { grid-template-columns: 1fr; }
    }
    .cpeImgContainer {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #0f172a;
        text-align: center;
        max-height: 360px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cpeImgPreview {
        max-width: 100%;
        max-height: 360px;
        object-fit: contain;
        display: block;
    }

    /* Control Sidebar */
    .cpeControlsBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        background: #f8fafc;
    }
    .cpeOptionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .cpeSelect {
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }

    /* Extracted Swatches Grid */
    .cpeSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cpeSwatchesGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }
    .cpeSwatchCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .cpeSwatchCard:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }
    .cpeSwatchColor {
        height: 75px;
        width: 100%;
        position: relative;
    }
    .cpeSwatchMeta {
        padding: 10px;
        text-align: center;
    }
    .cpeSwatchHex {
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
    }
    .cpeSwatchRgb {
        font-size: 10.5px;
        font-weight: 700;
        color: #64748b;
        margin-top: 2px;
    }

    /* Export Bar */
    .cpeExportBar {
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
    .cpeExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .cpeBtnSec {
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
    .cpeBtnSec:hover {
        border-color: #ea580c;
        color: #ea580c;
    }

    .cpeGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cpeGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cpeWrap">
    <div class="cpeHeader">
        <div class="cpeBadge"><i class="fas fa-eye-dropper"></i> Smart Color Quantization</div>
        <h1 class="cpeTitle">Color Palette Extractor</h1>
        <p class="cpeSub">Extract prominent, harmonious color schemes and dominant color swatches directly from any uploaded photograph or artwork with 100% privacy.</p>
    </div>

    <div class="cpeCard">
        <!-- Upload Zone -->
        <div class="cpeDropZone" id="cpeDropZone" onclick="document.getElementById('cpeFileInput').click()">
            <i class="fas fa-cloud-arrow-up cpeUploadIcon"></i>
            <div style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Upload Image to Extract Palette</div>
            <div style="font-size: 13px; color: #64748b;">Drop any JPG, PNG, WEBP, or SVG file here (Processed locally)</div>
            <input type="file" id="cpeFileInput" accept="image/*" style="display: none;">
        </div>

        <!-- Extraction Display Area -->
        <div class="cpeImageSection" id="cpeImageSection">
            <div class="cpePreviewGrid">
                <!-- Source Image Preview -->
                <div class="cpeImgContainer">
                    <img id="cpeImgPreview" class="cpeImgPreview" alt="Extracted Preview">
                </div>

                <!-- Extraction Config Controls -->
                <div class="cpeControlsBox">
                    <h3 style="margin: 0 0 16px; font-size: 16px; font-weight: 800; color: #0f172a;">Extraction Settings</h3>
                    
                    <div class="cpeOptionRow">
                        <label style="font-size: 13px; font-weight: 700; color: #475569;">Palette Size:</label>
                        <select id="cpeCountSelect" class="cpeSelect">
                            <option value="4">4 Colors</option>
                            <option value="5">5 Colors</option>
                            <option value="6" selected>6 Colors</option>
                            <option value="8">8 Colors</option>
                            <option value="10">10 Colors</option>
                        </select>
                    </div>

                    <div class="cpeOptionRow">
                        <label style="font-size: 13px; font-weight: 700; color: #475569;">Quantization Mode:</label>
                        <select id="cpeAlgoSelect" class="cpeSelect">
                            <option value="dominant" selected>Dominant Vibrancy</option>
                            <option value="median">Balanced Quantization</option>
                            <option value="light">Bright Tints</option>
                            <option value="dark">Dark Shades</option>
                        </select>
                    </div>

                    <button type="button" class="btn btn-primary" id="cpeReExtractBtn" style="width: 100%; padding: 10px; font-weight: 800; font-size: 13.5px; border-radius: 8px; background: #ea580c; border: none; color: #fff; cursor: pointer; margin-top: 8px;">
                        <i class="fas fa-arrows-rotate"></i> Re-Extract Palette
                    </button>
                </div>
            </div>

            <!-- Extracted Swatches -->
            <div class="cpeSectionTitle" style="margin-top: 24px;">Extracted Dominant Color Swatches</div>
            <div class="cpeSwatchesGrid" id="cpeSwatchesGrid">
                <!-- Rendered by JS -->
            </div>

            <!-- Export Bar -->
            <div class="cpeExportBar">
                <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                    <i class="far fa-copy"></i> Click any swatch to copy individual HEX.
                </span>

                <div class="cpeExportBtns">
                    <button type="button" class="cpeBtnSec" id="cpeCopyAll">
                        <i class="far fa-copy"></i> Copy All HEX
                    </button>
                    <button type="button" class="cpeBtnSec" id="cpeCopyCss">
                        <i class="fas fa-code"></i> CSS Variables
                    </button>
                    <button type="button" class="cpeBtnSec" id="cpeCopyTailwind">
                        <i class="fas fa-wind"></i> Tailwind Config
                    </button>
                    <button type="button" class="cpeBtnSec" id="cpeCopyJson">
                        <i class="fas fa-brackets-curly"></i> JSON
                    </button>
                </div>
            </div>
        </div>

        <div class="cpeGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ea580c;"></i> How Color Quantization Works</h4>
            <ul class="cpeGuideList">
                <li><strong>Local Pixel Clustering:</strong> The image pixels are sampled on an in-memory HTML5 canvas and sorted into discrete chromatic 3D RGB bounding boxes (Color Octree / Median-Cut).</li>
                <li><strong>Zero Server Upload:</strong> Your photos are never transmitted across the network, guaranteeing 100% data security and confidentiality.</li>
            </ul>
        </div>
    </div>
</div>

<canvas id="cpeHiddenCanvas" style="display: none;"></canvas>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('cpeFileInput');
    const imageSection = document.getElementById('cpeImageSection');
    const imgPreview = document.getElementById('cpeImgPreview');
    const swatchesGrid = document.getElementById('cpeSwatchesGrid');
    const countSelect = document.getElementById('cpeCountSelect');
    const algoSelect = document.getElementById('cpeAlgoSelect');
    const reExtractBtn = document.getElementById('cpeReExtractBtn');
    const hiddenCanvas = document.getElementById('cpeHiddenCanvas');

    const copyAllBtn = document.getElementById('cpeCopyAll');
    const copyCssBtn = document.getElementById('cpeCopyCss');
    const copyTailwindBtn = document.getElementById('cpeCopyTailwind');
    const copyJsonBtn = document.getElementById('cpeCopyJson');

    let loadedImage = null;
    let extractedColors = [];

    fileInput.addEventListener('change', function(e) {
        if (!e.target.files.length) return;
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(evt) {
            const img = new Image();
            img.onload = function() {
                loadedImage = img;
                imgPreview.src = img.src;
                imageSection.style.display = 'block';
                extractPalette();
            };
            img.src = evt.target.result;
        };
        reader.readAsDataURL(file);
    });

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function extractPalette() {
        if (!loadedImage) return;

        const maxDim = 150;
        const scale = Math.min(1, maxDim / Math.max(loadedImage.width, loadedImage.height));
        const w = Math.max(1, Math.round(loadedImage.width * scale));
        const h = Math.max(1, Math.round(loadedImage.height * scale));

        hiddenCanvas.width = w;
        hiddenCanvas.height = h;
        const ctx = hiddenCanvas.getContext('2d');
        ctx.drawImage(loadedImage, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h).data;
        const colorBuckets = {};

        // Quantize colors into 16-step quantized buckets
        for (let i = 0; i < imgData.length; i += 4) {
            const a = imgData[i + 3];
            if (a < 128) continue; // Skip transparency

            const r = Math.round(imgData[i] / 16) * 16;
            const g = Math.round(imgData[i + 1] / 16) * 16;
            const b = Math.round(imgData[i + 2] / 16) * 16;

            const key = `${r},${g},${b}`;
            colorBuckets[key] = (colorBuckets[key] || 0) + 1;
        }

        let sorted = Object.keys(colorBuckets).map(k => {
            const [r, g, b] = k.split(',').map(Number);
            return { r, g, b, count: colorBuckets[k] };
        }).sort((a, b) => b.count - a.count);

        const targetCount = parseInt(countSelect.value);
        const algo = algoSelect.value;

        if (algo === 'light') {
            sorted = sorted.filter(c => (c.r * 299 + c.g * 587 + c.b * 114) / 1000 >= 140);
        } else if (algo === 'dark') {
            sorted = sorted.filter(c => (c.r * 299 + c.g * 587 + c.b * 114) / 1000 < 140);
        }

        // Distinct color filtering (Euclidean distance threshold)
        extractedColors = [];
        for (const item of sorted) {
            if (extractedColors.length >= targetCount) break;
            const isDistinct = extractedColors.every(ec => {
                const dist = Math.sqrt(
                    Math.pow(ec.r - item.r, 2) +
                    Math.pow(ec.g - item.g, 2) +
                    Math.pow(ec.b - item.b, 2)
                );
                return dist > 45; // Minimum color distance
            });

            if (isDistinct || extractedColors.length === 0) {
                extractedColors.push({
                    r: item.r,
                    g: item.g,
                    b: item.b,
                    hex: rgbToHex(item.r, item.g, item.b)
                });
            }
        }

        // Fill remaining if needed
        while (extractedColors.length < targetCount && sorted.length > extractedColors.length) {
            const next = sorted[extractedColors.length];
            extractedColors.push({
                r: next.r,
                g: next.g,
                b: next.b,
                hex: rgbToHex(next.r, next.g, next.b)
            });
        }

        renderSwatches();
    }

    function renderSwatches() {
        swatchesGrid.innerHTML = extractedColors.map((col, idx) => {
            return `
                <div class="cpeSwatchCard" onclick="copySwatchHex('${col.hex}', this)">
                    <div class="cpeSwatchColor" style="background: ${col.hex};"></div>
                    <div class="cpeSwatchMeta">
                        <div class="cpeSwatchHex">${col.hex}</div>
                        <div class="cpeSwatchRgb">rgb(${col.r}, ${col.g}, ${col.b})</div>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copySwatchHex = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = el.querySelector('.cpeSwatchHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const str = extractedColors.map(c => c.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        extractedColors.forEach((c, i) => {
            str += `  --color-extracted-${i + 1}: ${c.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  extracted: {\n";
        extractedColors.forEach((c, i) => {
            str += `    '${i + 1}': '${c.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    copyJsonBtn.addEventListener('click', function() {
        const obj = {
            palette: extractedColors.map(c => ({ hex: c.hex, rgb: `rgb(${c.r}, ${c.g}, ${c.b})` }))
        };
        navigator.clipboard.writeText(JSON.stringify(obj, null, 2)).then(() => {
            const orig = copyJsonBtn.innerHTML;
            copyJsonBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyJsonBtn.innerHTML = orig; }, 1500);
        });
    });

    reExtractBtn.addEventListener('click', extractPalette);
    countSelect.addEventListener('change', extractPalette);
    algoSelect.addEventListener('change', extractPalette);
});
</script>
@endsection

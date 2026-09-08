@extends('layouts.app', ['title' => 'Color Palette From Image - Extract & Export Photo Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .cpfiWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cpfiHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cpfiBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(168, 85, 247, 0.15) 100%);
        color: #6366f1;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cpfiTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cpfiSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cpfiCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Drag & Drop Upload Zone */
    .cpfiDropZone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        margin-bottom: 24px;
        transition: all 0.15s;
    }
    .cpfiDropZone:hover {
        border-color: #6366f1;
        background: #f5f3ff;
    }
    .cpfiUploadIcon {
        font-size: 40px;
        color: #6366f1;
        margin-bottom: 12px;
    }

    /* Workspace */
    .cpfiWorkspace {
        display: none;
        margin-bottom: 24px;
    }

    /* Visual Export Card (The generated palette image) */
    .cpfiExportCardPreview {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        margin-bottom: 24px;
    }
    .cpfiImageBanner {
        width: 100%;
        height: 260px;
        border-radius: 12px;
        object-fit: cover;
        display: block;
        margin-bottom: 16px;
    }
    .cpfiSwatchesRow {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
    }
    @media (max-width: 640px) {
        .cpfiSwatchesRow { grid-template-columns: 1fr 1fr; }
    }
    .cpfiSwatchBox {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
        text-align: center;
    }
    .cpfiSwatchBlock {
        height: 70px;
        width: 100%;
        position: relative;
    }
    .cpfiSwatchMeta {
        padding: 8px 4px;
    }
    .cpfiSwatchHex {
        font-size: 12.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
    }
    .cpfiSwatchLock {
        position: absolute;
        top: 6px;
        right: 6px;
        background: rgba(255,255,255,0.85);
        border: none;
        border-radius: 6px;
        width: 26px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        color: #475569;
        cursor: pointer;
    }
    .cpfiSwatchLock.locked {
        background: #0f172a;
        color: #ffffff;
    }

    /* Action Controls Bar */
    .cpfiActionBar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
    }
    .cpfiExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .cpfiBtnSec {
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
    .cpfiBtnSec:hover {
        border-color: #6366f1;
        color: #6366f1;
    }

    .cpfiGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cpfiGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cpfiWrap">
    <div class="cpfiHeader">
        <div class="cpfiBadge"><i class="fas fa-camera"></i> Photographic Palette Studio</div>
        <h1 class="cpfiTitle">Color Palette From Image</h1>
        <p class="cpfiSub">Extract a beautiful cohesive 5-swatch color palette from your photos, lock individual tones, and export shareable palette cards as high-res PNG images or CSS.</p>
    </div>

    <div class="cpfiCard">
        <!-- Upload Zone -->
        <div class="cpfiDropZone" id="cpfiDropZone" onclick="document.getElementById('cpfiFileInput').click()">
            <i class="fas fa-camera cpfiUploadIcon"></i>
            <div style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Upload Photo to Extract Palette</div>
            <div style="font-size: 13px; color: #64748b;">Supports PNG, JPG, WEBP, and SVG (100% Client-Side Processing)</div>
            <input type="file" id="cpfiFileInput" accept="image/*" style="display: none;">
        </div>

        <!-- Interactive Workspace -->
        <div class="cpfiWorkspace" id="cpfiWorkspace">
            <!-- Palette Card Container -->
            <div class="cpfiExportCardPreview" id="cpfiExportCardPreview">
                <img id="cpfiImageBanner" class="cpfiImageBanner" alt="Extracted Photo Banner">
                
                <div class="cpfiSwatchesRow" id="cpfiSwatchesRow">
                    <!-- Rendered by JS -->
                </div>
            </div>

            <!-- Action Controls Bar -->
            <div class="cpfiActionBar">
                <button type="button" class="btn btn-primary" id="cpfiReshuffleBtn" style="padding: 9px 18px; font-weight: 800; font-size: 13px; border-radius: 8px; background: #6366f1; border: none; color: #fff; cursor: pointer;">
                    <i class="fas fa-arrows-rotate"></i> Re-Sample Unlocked Colors
                </button>

                <div class="cpfiExportBtns">
                    <button type="button" class="cpfiBtnSec" id="cpfiDownloadPng" style="background: #f5f3ff; color: #6366f1; border-color: #c7d2fe;">
                        <i class="fas fa-download"></i> Download PNG Card
                    </button>
                    <button type="button" class="cpfiBtnSec" id="cpfiCopyAll">
                        <i class="far fa-copy"></i> Copy HEX
                    </button>
                    <button type="button" class="cpfiBtnSec" id="cpfiCopyCss">
                        <i class="fas fa-code"></i> CSS
                    </button>
                    <button type="button" class="cpfiBtnSec" id="cpfiCopyTailwind">
                        <i class="fas fa-wind"></i> Tailwind
                    </button>
                </div>
            </div>
        </div>

        <div class="cpfiGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #6366f1;"></i> Creating Professional Photo Palettes</h4>
            <ul class="cpfiGuideList">
                <li><strong>Lock Favorite Tones:</strong> Click the padlock icon on any swatch to keep that exact color while re-sampling alternative tones from the image.</li>
                <li><strong>Shareable PNG Export:</strong> The "Download PNG Card" feature renders your image and color swatches together into a high-res graphic ready for social media or client presentation decks.</li>
            </ul>
        </div>
    </div>
</div>

<canvas id="cpfiHiddenCanvas" style="display: none;"></canvas>
<canvas id="cpfiExportCanvas" style="display: none;"></canvas>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('cpfiFileInput');
    const workspace = document.getElementById('cpfiWorkspace');
    const imageBanner = document.getElementById('cpfiImageBanner');
    const swatchesRow = document.getElementById('cpfiSwatchesRow');
    const reshuffleBtn = document.getElementById('cpfiReshuffleBtn');
    const hiddenCanvas = document.getElementById('cpfiHiddenCanvas');
    const exportCanvas = document.getElementById('cpfiExportCanvas');

    const downloadPngBtn = document.getElementById('cpfiDownloadPng');
    const copyAllBtn = document.getElementById('cpfiCopyAll');
    const copyCssBtn = document.getElementById('cpfiCopyCss');
    const copyTailwindBtn = document.getElementById('cpfiCopyTailwind');

    let loadedImage = null;
    let poolColors = [];
    let activeSwatches = [
        { hex: '#6366F1', locked: false },
        { hex: '#8B5CF6', locked: false },
        { hex: '#EC4899', locked: false },
        { hex: '#F59E0B', locked: false },
        { hex: '#10B981', locked: false }
    ];

    fileInput.addEventListener('change', function(e) {
        if (!e.target.files.length) return;
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(evt) {
            const img = new Image();
            img.onload = function() {
                loadedImage = img;
                imageBanner.src = img.src;
                sampleImagePool();
                workspace.style.display = 'block';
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

    function sampleImagePool() {
        const maxDim = 150;
        const scale = Math.min(1, maxDim / Math.max(loadedImage.width, loadedImage.height));
        const w = Math.max(1, Math.round(loadedImage.width * scale));
        const h = Math.max(1, Math.round(loadedImage.height * scale));

        hiddenCanvas.width = w;
        hiddenCanvas.height = h;
        const ctx = hiddenCanvas.getContext('2d');
        ctx.drawImage(loadedImage, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h).data;
        const buckets = {};

        for (let i = 0; i < imgData.length; i += 4) {
            if (imgData[i + 3] < 128) continue;
            const r = Math.round(imgData[i] / 20) * 20;
            const g = Math.round(imgData[i + 1] / 20) * 20;
            const b = Math.round(imgData[i + 2] / 20) * 20;
            const key = `${r},${g},${b}`;
            buckets[key] = (buckets[key] || 0) + 1;
        }

        const sorted = Object.keys(buckets).map(k => {
            const [r, g, b] = k.split(',').map(Number);
            return { r, g, b, count: buckets[k], hex: rgbToHex(r, g, b) };
        }).sort((a, b) => b.count - a.count);

        poolColors = [];
        for (const item of sorted) {
            if (poolColors.length >= 25) break;
            const isDistinct = poolColors.every(pc => {
                const dist = Math.sqrt(Math.pow(pc.r - item.r, 2) + Math.pow(pc.g - item.g, 2) + Math.pow(pc.b - item.b, 2));
                return dist > 35;
            });
            if (isDistinct || poolColors.length === 0) {
                poolColors.push(item);
            }
        }

        reshufflePalette();
    }

    function reshufflePalette() {
        if (!poolColors.length) return;

        const available = [...poolColors].sort(() => Math.random() - 0.5);
        let availIdx = 0;

        activeSwatches = activeSwatches.map(swatch => {
            if (swatch.locked) return swatch;
            const chosen = available[availIdx % available.length];
            availIdx++;
            return { hex: chosen.hex, locked: false };
        });

        renderSwatches();
    }

    function renderSwatches() {
        swatchesRow.innerHTML = activeSwatches.map((swatch, idx) => {
            const lockClass = swatch.locked ? 'locked' : '';
            const lockIcon = swatch.locked ? 'fa-lock' : 'fa-lock-open';
            return `
                <div class="cpfiSwatchBox">
                    <div class="cpfiSwatchBlock" style="background: ${swatch.hex};">
                        <button type="button" class="cpfiSwatchLock ${lockClass}" onclick="toggleLock(${idx})" title="Lock/Unlock Color">
                            <i class="fas ${lockIcon}"></i>
                        </button>
                    </div>
                    <div class="cpfiSwatchMeta">
                        <div class="cpfiSwatchHex">${swatch.hex}</div>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.toggleLock = function(idx) {
        activeSwatches[idx].locked = !activeSwatches[idx].locked;
        renderSwatches();
    };

    reshuffleBtn.addEventListener('click', reshufflePalette);

    copyAllBtn.addEventListener('click', function() {
        const str = activeSwatches.map(s => s.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        activeSwatches.forEach((s, i) => {
            str += `  --photo-color-${i + 1}: ${s.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  photoPalette: {\n";
        activeSwatches.forEach((s, i) => {
            str += `    '${i + 1}': '${s.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    downloadPngBtn.addEventListener('click', function() {
        if (!loadedImage) return;

        const w = 1200;
        const h = 900;
        exportCanvas.width = w;
        exportCanvas.height = h;
        const ctx = exportCanvas.getContext('2d');

        // Background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, w, h);

        // Draw top image
        const imgH = 680;
        ctx.drawImage(loadedImage, 40, 40, w - 80, imgH);

        // Draw Swatches Row
        const swatchW = (w - 80) / 5;
        const swatchH = 120;
        const swatchY = imgH + 55;

        activeSwatches.forEach((s, i) => {
            const x = 40 + i * swatchW;
            ctx.fillStyle = s.hex;
            ctx.fillRect(x, swatchY, swatchW - 10, swatchH);

            // Hex Text
            ctx.fillStyle = '#0f172a';
            ctx.font = 'bold 16px monospace';
            ctx.textAlign = 'center';
            ctx.fillText(s.hex, x + (swatchW - 10)/2, swatchY + swatchH + 24);
        });

        // Trigger download
        const link = document.createElement('a');
        link.download = 'photo-color-palette.png';
        link.href = exportCanvas.toDataURL('image/png');
        link.click();
    });
});
</script>
@endsection

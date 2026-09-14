@extends('layouts.app', ['title' => 'PNG Resizer - Resize PNG Images Online in Seconds', 'platforms' => $platforms])

@section('content')
<style>
    .pngResizeWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngResizeHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngResizeBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(249, 115, 22, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngResizeTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngResizeSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngResizeCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngResizeDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngResizeDropzone:hover, .pngResizeDropzone.dragover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .pngResizeDropIcon {
        width: 64px;
        height: 64px;
        background: #ffedd5;
        color: #ea580c;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .pngResizeControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngInputGrid {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
    }
    @media (max-width: 580px) {
        .pngInputGrid { grid-template-columns: 1fr; }
    }
    .pngNumInput {
        width: 100%;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .pngNumInput:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }
    .pngLockBtn {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        transition: all 0.15s;
    }
    .pngLockBtn.active {
        border-color: #ea580c;
        background: #fff7ed;
        color: #ea580c;
    }

    /* Quick Preset Chips */
    .pngChipGrid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }
    .pngChip {
        padding: 6px 14px;
        border-radius: 99px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .pngChip:hover {
        border-color: #ea580c;
        color: #ea580c;
        background: #fff7ed;
    }

    /* Preview Canvas Area */
    .pngPreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .pngCanvasWrapper {
        min-height: 280px;
        max-height: 480px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 16px;
        margin-bottom: 12px;
    }
    .pngCanvasWrapper img {
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 4px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .pngDimBar {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        padding: 0 4px;
    }

    /* Download Action */
    .pngResizeActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngResizeDlBtn {
        background: #ea580c;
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
    .pngResizeDlBtn:hover {
        background: #c2410c;
    }

    .pngResizeGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngResizeGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngResizeWrap">
    <div class="pngResizeHeader">
        <div class="pngResizeBadge"><i class="fas fa-ruler-combined"></i> Pixel-Perfect High-DPI Scaling</div>
        <h1 class="pngResizeTitle">PNG Resizer</h1>
        <p class="pngResizeSub">Resize PNG images by exact dimensions, percentages, or social media presets with aspect ratio lock and transparent background preservation.</p>
    </div>

    <div class="pngResizeCard">
        <!-- Dropzone -->
        <div class="pngResizeDropzone" id="pngResizeDropzone">
            <input type="file" id="pngResizeFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngResizeDropIcon"><i class="fas fa-expand"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG to Resize</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Preserves high quality transparency & sharpness</p>
        </div>

        <!-- Controls -->
        <div class="pngResizeControls" id="pngResizeControls">
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 8px;">Target Dimensions (Pixels):</div>
            <div class="pngInputGrid">
                <div>
                    <label style="font-size: 11.5px; font-weight: 700; color: #64748b; margin-bottom: 4px; display: block;">Width (px)</label>
                    <input type="number" id="widthInput" class="pngNumInput" placeholder="Width">
                </div>

                <div style="text-align: center; padding-top: 18px;">
                    <button type="button" class="pngLockBtn active" id="aspectLockBtn" title="Toggle Aspect Ratio Lock">
                        <i class="fas fa-link"></i>
                    </button>
                </div>

                <div>
                    <label style="font-size: 11.5px; font-weight: 700; color: #64748b; margin-bottom: 4px; display: block;">Height (px)</label>
                    <input type="number" id="heightInput" class="pngNumInput" placeholder="Height">
                </div>
            </div>

            <!-- Percentage Scale Presets -->
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 8px;">Scale Percentage:</div>
            <div class="pngChipGrid">
                <button type="button" class="pngChip" data-scale="0.25">25% (Small)</button>
                <button type="button" class="pngChip" data-scale="0.50">50% (Half)</button>
                <button type="button" class="pngChip" data-scale="0.75">75%</button>
                <button type="button" class="pngChip" data-scale="1.0">100% (Original)</button>
                <button type="button" class="pngChip" data-scale="1.5">150%</button>
                <button type="button" class="pngChip" data-scale="2.0">200% (2x HD)</button>
            </div>

            <!-- Social Media Presets -->
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 8px;">Popular Presets:</div>
            <div class="pngChipGrid">
                <button type="button" class="pngChip" data-w="1280" data-h="720">YouTube Thumbnail (1280x720)</button>
                <button type="button" class="pngChip" data-w="1080" data-h="1080">Instagram Square (1080x1080)</button>
                <button type="button" class="pngChip" data-w="1080" data-h="1920">Story / TikTok (1080x1920)</button>
                <button type="button" class="pngChip" data-w="1500" data-h="500">Twitter Banner (1500x500)</button>
                <button type="button" class="pngChip" data-w="512" data-h="512">Favicon / App Icon (512x512)</button>
            </div>
        </div>

        <!-- Preview Canvas -->
        <div class="pngPreviewSection" id="pngPreviewSection">
            <div class="pngCanvasWrapper">
                <img id="resizedPreview" src="" alt="Resized PNG Preview">
            </div>
            <div class="pngDimBar">
                <span>Original: <span id="origDimLabel" style="color: #64748b;">0 x 0</span></span>
                <span style="color: #ea580c;">New: <span id="newDimLabel">0 x 0</span></span>
            </div>
        </div>

        <!-- Action -->
        <div class="pngResizeActionArea" id="pngResizeActionArea">
            <button type="button" class="pngResizeDlBtn" id="resizeDlBtn">
                <i class="fas fa-download"></i> Download Resized PNG
            </button>
        </div>

        <!-- Guide -->
        <div class="pngResizeGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-info-circle" style="color: #ea580c;"></i> How PNG Resizing Works</h4>
            <ul class="pngResizeGuideList">
                <li><strong>Aspect Ratio Lock:</strong> Automatically recalculates proportional height when you modify width to prevent stretching or skewing.</li>
                <li><strong>Lossless Bicubic Scaling:</strong> Uses HTML5 canvas bicubic filtering for smooth downsampling and anti-aliased edges.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngResizeDropzone');
    const fileInput = document.getElementById('pngResizeFileInput');
    const controls = document.getElementById('pngResizeControls');
    const previewSection = document.getElementById('pngPreviewSection');
    const actionArea = document.getElementById('pngResizeActionArea');

    const widthInput = document.getElementById('widthInput');
    const heightInput = document.getElementById('heightInput');
    const aspectLockBtn = document.getElementById('aspectLockBtn');
    const scaleChips = document.querySelectorAll('[data-scale]');
    const presetChips = document.querySelectorAll('[data-w]');

    const resizedPreview = document.getElementById('resizedPreview');
    const origDimLabel = document.getElementById('origDimLabel');
    const newDimLabel = document.getElementById('newDimLabel');
    const resizeDlBtn = document.getElementById('resizeDlBtn');

    let originalFile = null;
    let originalImg = null;
    let isLocked = true;
    let aspectRatio = 1;
    let resizedBlob = null;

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
            alert('Please select an image file.');
            return;
        }

        originalFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            originalImg = new Image();
            originalImg.onload = function() {
                aspectRatio = originalImg.naturalWidth / originalImg.naturalHeight;
                widthInput.value = originalImg.naturalWidth;
                heightInput.value = originalImg.naturalHeight;
                origDimLabel.textContent = `${originalImg.naturalWidth} x ${originalImg.naturalHeight} px`;

                controls.style.display = 'block';
                previewSection.style.display = 'block';
                actionArea.style.display = 'block';

                renderResized();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    aspectLockBtn.addEventListener('click', function() {
        isLocked = !isLocked;
        this.classList.toggle('active', isLocked);
        this.innerHTML = isLocked ? '<i class="fas fa-link"></i>' : '<i class="fas fa-link-slash"></i>';
    });

    widthInput.addEventListener('input', function() {
        if (isLocked && aspectRatio > 0) {
            const w = parseInt(this.value) || 0;
            heightInput.value = Math.round(w / aspectRatio);
        }
        renderResized();
    });

    heightInput.addEventListener('input', function() {
        if (isLocked && aspectRatio > 0) {
            const h = parseInt(this.value) || 0;
            widthInput.value = Math.round(h * aspectRatio);
        }
        renderResized();
    });

    scaleChips.forEach(chip => {
        chip.addEventListener('click', function() {
            if (!originalImg) return;
            const factor = parseFloat(this.dataset.scale);
            widthInput.value = Math.round(originalImg.naturalWidth * factor);
            heightInput.value = Math.round(originalImg.naturalHeight * factor);
            renderResized();
        });
    });

    presetChips.forEach(chip => {
        chip.addEventListener('click', function() {
            widthInput.value = this.dataset.w;
            heightInput.value = this.dataset.h;
            renderResized();
        });
    });

    function renderResized() {
        if (!originalImg) return;

        const targetW = Math.max(1, parseInt(widthInput.value) || 1);
        const targetH = Math.max(1, parseInt(heightInput.value) || 1);

        newDimLabel.textContent = `${targetW} x ${targetH} px`;

        const canvas = document.createElement('canvas');
        canvas.width = targetW;
        canvas.height = targetH;
        const ctx = canvas.getContext('2d');
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';

        ctx.drawImage(originalImg, 0, 0, targetW, targetH);

        try {
            resizedPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            resizedBlob = blob;
            if (!resizedPreview.src || resizedPreview.src === window.location.href) {
                resizedPreview.src = URL.createObjectURL(blob);
            }
        }, 'image/png');
    }

    resizeDlBtn.addEventListener('click', function() {
        if (!resizedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(resizedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-${widthInput.value}x${heightInput.value}.png`;
        a.click();
    });
});
</script>
@endsection

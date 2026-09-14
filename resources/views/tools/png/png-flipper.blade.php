@extends('layouts.app', ['title' => 'PNG Flipper - Flip PNG Images Horizontally & Vertically', 'platforms' => $platforms])

@section('content')
<style>
    .pngFlipWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngFlipHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngFlipBadge {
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
    .pngFlipTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngFlipSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngFlipCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngFlipDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngFlipDropzone:hover, .pngFlipDropzone.dragover {
        border-color: #9333ea;
        background: #faf5ff;
    }
    .pngFlipDropIcon {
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

    /* Controls */
    .pngFlipControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngFlipBtnGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    @media (max-width: 640px) {
        .pngFlipBtnGrid { grid-template-columns: 1fr; }
    }
    .pngFlipToggleBtn {
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        text-align: center;
        cursor: pointer;
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.15s;
    }
    .pngFlipToggleBtn:hover {
        border-color: #9333ea;
        color: #9333ea;
    }
    .pngFlipToggleBtn.active {
        border-color: #9333ea;
        background: #faf5ff;
        color: #9333ea;
    }

    /* Preview Section */
    .pngFlipPreviewSection {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .pngFlipCanvasWrapper {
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
    .pngFlipCanvasWrapper img {
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 4px;
    }
    .pngFlipStatus {
        font-size: 13px;
        font-weight: 800;
        color: #64748b;
    }

    /* Action Area */
    .pngFlipActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngFlipDlBtn {
        background: #9333ea;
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
    .pngFlipDlBtn:hover {
        background: #7e22ce;
    }

    .pngFlipGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngFlipGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngFlipWrap">
    <div class="pngFlipHeader">
        <div class="pngFlipBadge"><i class="fas fa-arrows-left-right"></i> Instant Mirror & Invert Utility</div>
        <h1 class="pngFlipTitle">PNG Flipper</h1>
        <p class="pngFlipSub">Mirror flip PNG images horizontally (left to right) or vertically (upside down) while maintaining 100% transparent alpha channels.</p>
    </div>

    <div class="pngFlipCard">
        <!-- Dropzone -->
        <div class="pngFlipDropzone" id="pngFlipDropzone">
            <input type="file" id="pngFlipFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngFlipDropIcon"><i class="fas fa-arrows-left-right-to-line"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG to Flip</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Preserves transparent background & crisp edges</p>
        </div>

        <!-- Controls -->
        <div class="pngFlipControls" id="pngFlipControls">
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 10px;">Select Mirror / Flip Mode:</div>
            <div class="pngFlipBtnGrid">
                <button type="button" class="pngFlipToggleBtn" id="flipHBtn">
                    <i class="fas fa-arrows-left-right"></i> Flip Horizontally
                </button>
                <button type="button" class="pngFlipToggleBtn" id="flipVBtn">
                    <i class="fas fa-arrows-up-down"></i> Flip Vertically
                </button>
                <button type="button" class="pngFlipToggleBtn" id="resetFlipBtn" style="color: #64748b;">
                    <i class="fas fa-rotate-left"></i> Reset Original
                </button>
            </div>
        </div>

        <!-- Preview Canvas -->
        <div class="pngFlipPreviewSection" id="pngFlipPreviewSection">
            <div class="pngFlipCanvasWrapper">
                <img id="flippedPreview" src="" alt="Flipped PNG Preview">
            </div>
            <div class="pngFlipStatus" id="pngFlipStatus">
                Current Status: Original Orientation
            </div>
        </div>

        <!-- Action -->
        <div class="pngFlipActionArea" id="pngFlipActionArea">
            <button type="button" class="pngFlipDlBtn" id="flipDlBtn">
                <i class="fas fa-download"></i> Download Flipped PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngFlipGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-info-circle" style="color: #9333ea;"></i> When to Use PNG Flipper?</h4>
            <ul class="pngFlipGuideList">
                <li><strong>Character & Mascot Direction:</strong> Mirror avatars, characters, or directional UI arrows without redrawing them.</li>
                <li><strong>Reflection & Shadow Effects:</strong> Flip logos vertically to create realistic web reflection underlays with transparency.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngFlipDropzone');
    const fileInput = document.getElementById('pngFlipFileInput');
    const controls = document.getElementById('pngFlipControls');
    const previewSection = document.getElementById('pngFlipPreviewSection');
    const actionArea = document.getElementById('pngFlipActionArea');

    const flipHBtn = document.getElementById('flipHBtn');
    const flipVBtn = document.getElementById('flipVBtn');
    const resetFlipBtn = document.getElementById('resetFlipBtn');

    const flippedPreview = document.getElementById('flippedPreview');
    const pngFlipStatus = document.getElementById('pngFlipStatus');
    const flipDlBtn = document.getElementById('flipDlBtn');

    let originalFile = null;
    let originalImg = null;
    let flipH = false;
    let flipV = false;
    let flippedBlob = null;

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
                controls.style.display = 'block';
                previewSection.style.display = 'block';
                actionArea.style.display = 'block';

                resetFlip();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function resetFlip() {
        flipH = false;
        flipV = false;
        flipHBtn.classList.remove('active');
        flipVBtn.classList.remove('active');
        renderFlip();
    }

    flipHBtn.addEventListener('click', () => {
        flipH = !flipH;
        flipHBtn.classList.toggle('active', flipH);
        renderFlip();
    });

    flipVBtn.addEventListener('click', () => {
        flipV = !flipV;
        flipVBtn.classList.toggle('active', flipV);
        renderFlip();
    });

    resetFlipBtn.addEventListener('click', resetFlip);

    function renderFlip() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;

        let statusText = [];
        if (flipH) statusText.push('Flipped Horizontally (Left-Right)');
        if (flipV) statusText.push('Flipped Vertically (Upside Down)');
        if (statusText.length === 0) statusText.push('Original Orientation');

        pngFlipStatus.textContent = `Current Mode: ${statusText.join(' + ')}`;

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');

        ctx.translate(w / 2, h / 2);
        ctx.scale(flipH ? -1 : 1, flipV ? -1 : 1);
        ctx.drawImage(originalImg, -w / 2, -h / 2);

        try {
            flippedPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            flippedBlob = blob;
            if (!flippedPreview.src || flippedPreview.src === window.location.href) {
                flippedPreview.src = URL.createObjectURL(blob);
            }
        }, 'image/png');
    }

    flipDlBtn.addEventListener('click', function() {
        if (!flippedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(flippedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        const suffix = (flipH && flipV) ? 'flipped-hv' : flipH ? 'flipped-h' : flipV ? 'flipped-v' : 'original';
        a.download = `${origName}-${suffix}.png`;
        a.click();
    });
});
</script>
@endsection
